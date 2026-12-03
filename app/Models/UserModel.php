<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = [
        'nim_nip', 'name', 'email', 'password_hash', 'role_id', 'unit', 'prodi', 'status_active',
    ];

    public function findByEmail(string $email): ?array
    {
        $row = $this->where('email', $email)->first();

        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $row = $this->find($id);

        return $row ?: null;
    }
}
