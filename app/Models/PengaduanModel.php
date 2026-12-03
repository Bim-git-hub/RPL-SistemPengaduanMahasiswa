<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaduanModel extends Model
{
    protected $table = 'pengaduan';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = [
        'ticket_number', 'user_id', 'kategori_id', 'unit_id', 'judul', 'uraian', 'anonim',
        'access_code_hash', 'status', 'prioritas', 'first_response_due_at', 'sla_deadline',
        'waktu_respons', 'waktu_selesai', 'sla_paused_at', 'sla_paused_seconds',
        'sla_reminder_sent_at', 'sla_escalated_at', 'first_response_reminder_sent_at', 'first_response_escalated_at',
        'rating', 'komentar', 'reopened_count', 'reopened_at', 'rating_at', 'closed_at',
    ];

    public function findByTicketNumber(string $ticketNumber): ?array
    {
        $row = $this->where('ticket_number', $ticketNumber)->first();

        return $row ?: null;
    }

    public function decryptUraian(array $pengaduan): array
    {
        if (isset($pengaduan['uraian']) && $pengaduan['uraian'] !== '') {
            $pengaduan['uraian'] = service('encrypter')->decrypt($pengaduan['uraian']);
        }

        return $pengaduan;
    }

    // Status PRD §3 + riwayat status. `pelaku`, `alasan`. `waktu_respons/waktu_selesai`.
    public function transition(
        int $pengaduanId,
        string $statusBaru,
        ?string $pelaku = null,
        ?int $pelakuId = null,
        ?string $pelakuRole = null,
        ?string $alasan = null,
    ): void {
        $pengaduan = $this->find($pengaduanId);
        if ($pengaduan === null) {
            return;
        }

        $statusLama = (string) $pengaduan['status'];
        $now = date('Y-m-d H:i:s');
        $update = ['status' => $statusBaru, 'updated_at' => $now];

        if ($pengaduan['waktu_respons'] === null && in_array($statusBaru, ['Diverifikasi', 'Diproses'], true)) {
            $update['waktu_respons'] = $now;
        }
        if (in_array($statusBaru, ['Selesai'], true)) {
            $update['waktu_selesai'] = $now;
        }
        if (in_array($statusBaru, ['Ditutup', 'Ditolak'], true)) {
            $update['waktu_selesai'] = $pengaduan['waktu_selesai'] ?? $now;
            $update['closed_at'] = $now;
        }
        if ($statusBaru === 'Dibuka Kembali') {
            $update['waktu_selesai'] = null;
            $update['closed_at'] = null;
        }

        // Menunggu Pelapor: SLA berhenti sementara PRD §3.
        if ($statusBaru === 'Menunggu Pelapor' && $statusLama !== 'Menunggu Pelapor' && empty($pengaduan['sla_paused_at'])) {
            $update['sla_paused_at'] = $now;
        }
        if ($statusLama === 'Menunggu Pelapor' && $statusBaru !== 'Menunggu Pelapor' && ! empty($pengaduan['sla_paused_at'])) {
            $pausedAt = strtotime((string) $pengaduan['sla_paused_at']);
            $pausedSeconds = max(0, time() - ($pausedAt === false ? time() : $pausedAt));
            $update['sla_paused_seconds'] = ((int) $pengaduan['sla_paused_seconds']) + $pausedSeconds;
            $update['sla_paused_at'] = null;

            // Deadline disimpan; `sla_paused_seconds` dipakai SlaService menggeser batas saat scan.
        }

        $this->update($pengaduanId, $update);

        model(RiwayatStatusModel::class)->insert([
            'pengaduan_id' => $pengaduanId,
            'status_lama' => $statusLama,
            'status_baru' => $statusBaru,
            'pelaku' => $pelaku ?? (string) session('name', 'Sistem'),
            'pelaku_id' => $pelakuId ?? (is_int(session('userId')) ? session('userId') : null),
            'pelaku_role' => $pelakuRole ?? (string) session('role', 'sistem'),
            'waktu' => $now,
            'alasan' => $alasan,
        ]);
    }

    // SLA usulan hari kerja PRD §3. Libur kampus belum diketahui; hanya Sabtu/Minggu.
    public static function addWorkingDays(\DateTimeImmutable $start, int $days): string
    {
        $date = $start;
        $added = 0;

        while ($added < $days) {
            $date = $date->modify('+1 day');
            if ((int) $date->format('N') < 6) {
                $added++;
            }
        }

        return $date->format('Y-m-d H:i:s');
    }
}
