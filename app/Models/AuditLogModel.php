<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

// PRD §5 "Audit log tidak dapat diubah" + §6. Append-only; tidak ada update/delete.
final class AuditLogModel extends Model
{
    protected $table = 'audit_logs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id', 'action', 'object_type', 'object_id', 'ip_address', 'created_at'];

    public function record(
        string $action,
        string $objectType,
        ?string $objectId = null,
        ?int $userId = null,
        ?string $ipAddress = null,
    ): void {
        if ($userId === null && ! is_cli()) {
            $sessionUserId = session('userId');
            $userId = is_int($sessionUserId) ? $sessionUserId : null;
        }

        $this->insert([
            'user_id' => $userId,
            'action' => $action,
            'object_type' => $objectType,
            'object_id' => $objectId,
            'ip_address' => $ipAddress,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    // Audit log tidak dapat diubah.
    public function update($id = null, $data = null): bool
    {
        throw new RuntimeException('audit_logs append-only; update dilarang.');
    }

    public function delete($id = null, bool $purge = false): bool
    {
        throw new RuntimeException('audit_logs append-only; delete dilarang.');
    }
}
