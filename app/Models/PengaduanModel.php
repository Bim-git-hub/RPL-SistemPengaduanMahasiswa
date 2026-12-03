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
