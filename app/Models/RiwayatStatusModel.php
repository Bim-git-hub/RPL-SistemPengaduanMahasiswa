<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatStatusModel extends Model
{
    protected $table = 'riwayat_status';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['pengaduan_id', 'status_lama', 'status_baru', 'pelaku', 'pelaku_id', 'pelaku_role', 'waktu', 'alasan'];
}
