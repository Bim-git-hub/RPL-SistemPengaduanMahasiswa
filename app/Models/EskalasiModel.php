<?php

namespace App\Models;

use CodeIgniter\Model;

class EskalasiModel extends Model
{
    protected $table = 'eskalasi';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['pengaduan_id', 'type', 'message', 'notified_user_id', 'created_at'];
}
