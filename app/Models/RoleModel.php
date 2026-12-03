<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['slug', 'name'];

    public function slugFor(int $roleId): ?string
    {
        $row = $this->select('slug')->find($roleId);

        return $row['slug'] ?? null;
    }

    public function idForSlug(string $slug): ?int
    {
        $row = $this->select('id')->where('slug', $slug)->first();

        return isset($row['id']) ? (int) $row['id'] : null;
    }
}
