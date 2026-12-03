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
