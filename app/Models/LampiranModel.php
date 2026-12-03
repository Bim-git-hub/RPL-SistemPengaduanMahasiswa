<?php

namespace App\Models;

use CodeIgniter\Model;

class LampiranModel extends Model
{
    protected $table = 'lampiran';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['pengaduan_id', 'tanggapan_id', 'original_name', 'mime_type', 'size', 'storage_path', 'is_encrypted', 'created_at'];
}
