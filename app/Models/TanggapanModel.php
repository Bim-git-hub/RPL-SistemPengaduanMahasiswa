<?php

namespace App\Models;

use CodeIgniter\Model;

class TanggapanModel extends Model
{
    protected $table = 'tanggapan';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['pengaduan_id', 'penulis', 'penulis_id', 'penulis_role', 'isi', 'jenis', 'waktu'];
}
