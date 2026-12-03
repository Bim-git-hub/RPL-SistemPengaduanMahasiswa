<?php

namespace App\Services;

use App\Libraries\Notifier;
use App\Models\AuditLogModel;
use App\Models\EskalasiModel;
use App\Models\PengaduanModel;

// F-08 PRD: pengingat 75% SLA; eskalasi saat lewat; Menunggu Pelapor SLA pause. Cron `php spark sla:scan`.
final class SlaService
{
    public function scan(): int
    {
        $now = time();
        $count = 0;
        $pengaduanModel = model(PengaduanModel::class);
        $notifier = new Notifier();
        $activeStatuses = ['Baru', 'Diverifikasi', 'Diproses', 'Menunggu Pelapor'];

        $rows = $pengaduanModel->whereIn('status', $activeStatuses)->findAll();

        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $paused = ! empty($row['sla_paused_at']) || $row['status'] === 'Menunggu Pelapor';
            $ticket = $row['ticket_number'];

            // Respons pertama.
            if (empty($row['waktu_respons']) && ! empty($row['first_response_due_at'])) {
                $start = strtotime((string) $row['created_at']) ?: $now;
                $due = strtotime((string) $row['first_response_due_at']) ?: $now;
                $due += (int) ($row['sla_paused_seconds'] ?? 0);

                if (! $paused && empty($row['first_response_reminder_sent_at']) && $this->reachedReminder($start, $due, $now)) {
                    $notifier->notifyUnit($row, 'sla_mendekati', 'SLA respons pertama mendekati batas', "Tiket {$ticket} mencapai 75% SLA respons pertama.");
                    $notifier->notifyAdmin('sla_mendekati', 'SLA respons pertama mendekati batas', "Tiket {$ticket} mencapai 75% SLA respons pertama.", 'pengaduan', (string) $id);
                    $pengaduanModel->update($id, ['first_response_reminder_sent_at' => date('Y-m-d H:i:s')]);
                    $count++;
                }

                if (! $paused && empty($row['first_response_escalated_at']) && $now >= $due) {
                    $this->escalate($notifier, $pengaduanModel, $row, 'sla_respons_pertama_terlewati', 'SLA respons pertama terlewati');
                    $pengaduanModel->update($id, ['first_response_escalated_at' => date('Y-m-d H:i:s')]);
                    $count++;
                }
            }

            // Penyelesaian.
            if (! in_array($row['status'], ['Selesai', 'Ditutup', 'Ditolak'], true) && ! empty($row['sla_deadline'])) {
                $start = strtotime((string) $row['created_at']) ?: $now;
                $due = strtotime((string) $row['sla_deadline']) ?: $now;
                $due += (int) ($row['sla_paused_seconds'] ?? 0);

                if (! $paused && empty($row['sla_reminder_sent_at']) && $this->reachedReminder($start, $due, $now)) {
                    $notifier->notifyUnit($row, 'sla_mendekati', 'SLA penyelesaian mendekati batas', "Tiket {$ticket} mencapai 75% SLA penyelesaian.");
                    $notifier->notifyAdmin('sla_mendekati', 'SLA penyelesaian mendekati batas', "Tiket {$ticket} mencapai 75% SLA penyelesaian.", 'pengaduan', (string) $id);
                    $pengaduanModel->update($id, ['sla_reminder_sent_at' => date('Y-m-d H:i:s')]);
                    $count++;
                }

                if (! $paused && empty($row['sla_escalated_at']) && $now >= $due) {
                    $this->escalate($notifier, $pengaduanModel, $row, 'sla_terlewati', 'SLA penyelesaian terlewati');
                    $pengaduanModel->update($id, ['sla_escalated_at' => date('Y-m-d H:i:s')]);
                    $count++;
                }
            }

            // Sensitif dirujuk Satgas PRD §3/F-15; pemberitahuan saat tiket dibuat + SLA eskalasi.
        }

        $count += $this->closeResolvedWithoutReply($pengaduanModel, $notifier, $now);

        return $count;
    }

    // PRD §3/F-10: Ditutup pelapor puas atau tidak merespons 7 hari.
    private function closeResolvedWithoutReply(PengaduanModel $pengaduanModel, Notifier $notifier, int $now): int
    {
        $count = 0;
        $cutoff = date('Y-m-d H:i:s', $now - 7 * 86400);
        $rows = $pengaduanModel->where('status', 'Selesai')->where('waktu_selesai <=', $cutoff)->findAll(200);

        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $pengaduanModel->transition($id, 'Ditutup', 'Sistem', null, 'sistem', 'Pelapor tidak merespons 7 hari');
            $notifier->notifyReporter($row, 'tiket_ditutup', 'Tiket ditutup', 'Tiket ' . $row['ticket_number'] . ' ditutup otomatis karena tidak merespons 7 hari.');
            model(AuditLogModel::class)->record('ticket_auto_closed', 'pengaduan', (string) $id, null, null);
            $count++;
        }

        return $count;
    }

    private function reachedReminder(int $start, int $due, int $now): bool
    {
        $window = max(1, $due - $start);
        $reminderAt = $start + (int) floor($window * 0.75);

        return $now >= $reminderAt && $now < $due;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function escalate(Notifier $notifier, PengaduanModel $pengaduanModel, array $row, string $type, string $title): void
    {
        $id = (int) $row['id'];
        $ticket = $row['ticket_number'];
        $message = "Tiket {$ticket}: {$title}. Eskalasi ke kepala unit dan Admin.";
        $unitName = null;

        if (! empty($row['unit_id'])) {
            $unit = model(\App\Models\UnitModel::class)->find((int) $row['unit_id']);
            $unitName = $unit['name'] ?? null;
        }

        // PRD F-08 + §6: eskalasi ke kepala unit + Admin. `users.role petugas` + unit kepala sederhana.
        $notifier->notifyUnit($row, 'eskalasi', $title, $message);
        $notifier->notifyAdmin('eskalasi', $title, $message, 'pengaduan', (string) $id);
        if ($unitName !== null) {
            // Kepala unit belum punya role terpisah; unit petugas + Admin sudah notified. PRD asumsi kepala unit.
        }

        model(EskalasiModel::class)->insert([
            'pengaduan_id' => $id,
            'type' => $type,
            'message' => $message,
            'notified_user_id' => null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        model(AuditLogModel::class)->record('sla_escalation', 'pengaduan', (string) $id, null, null);
    }
}
