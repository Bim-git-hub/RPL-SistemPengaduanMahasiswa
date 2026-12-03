<?php

namespace App\Libraries;

use App\Models\NotificationModel;
use App\Models\RoleModel;
use App\Models\UnitModel;
use App\Models\UserModel;

// PRD F-09 + §6: in-app + email SMTP. In-app selalu; email best-effort bila SMTP tersedia.
final class Notifier
{
    public function notify(?int $userId, string $event, string $title, string $message, string $objectType, ?string $objectId = null): void
    {
        if ($userId === null || $userId <= 0) {
            return; // Anonim: tidak simpan identitas; pelapor cek nomor tiket + kode akses.
        }

        $notificationModel = model(NotificationModel::class);
        $notificationModel->insert([
            'user_id' => $userId,
            'event' => $event,
            'title' => $title,
            'message' => $message,
            'object_type' => $objectType,
            'object_id' => $objectId,
            'read_at' => null,
            'email_status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $notificationId = (int) $notificationModel->getInsertID();

        $emailStatus = $this->sendEmail($userId, $title, $message);
        $notificationModel->update($notificationId, ['email_status' => $emailStatus]);
    }

    public function notifyReporter(array $pengaduan, string $event, string $title, string $message): void
    {
        // Untuk anonim `user_id=NULL`; tidak ada notifikasi terkait identitas. PRD F-03/F-09.
        $this->notify(isset($pengaduan['user_id']) ? (int) $pengaduan['user_id'] : null, $event, $title, $message, 'pengaduan', (string) ($pengaduan['id'] ?? ''));
    }

    public function notifyUnit(array $pengaduan, string $event, string $title, string $message): void
    {
        $userIds = $this->unitUserIds($pengaduan);
        foreach ($userIds as $userId) {
            $this->notify($userId, $event, $title, $message, 'pengaduan', (string) ($pengaduan['id'] ?? ''));
        }
    }

    public function notifyAdmin(string $event, string $title, string $message, string $objectType = 'pengaduan', ?string $objectId = null): void
    {
        foreach ($this->roleUserIds('admin') as $userId) {
            $this->notify($userId, $event, $title, $message, $objectType, $objectId);
        }
    }

    public function notifySatgas(array $pengaduan, string $event, string $title, string $message): void
    {
        foreach ($this->roleUserIds('satgas') as $userId) {
            $this->notify($userId, $event, $title, $message, 'pengaduan', (string) ($pengaduan['id'] ?? ''));
        }
    }

    /**
     * @return list<int>
     */
    private function unitUserIds(array $pengaduan): array
    {
        $db = db_connect();
        $unitName = null;

        if (! empty($pengaduan['unit_id'])) {
            $unit = model(UnitModel::class)->find((int) $pengaduan['unit_id']);
            $unitName = $unit['name'] ?? null;
        }

        $roleId = model(RoleModel::class)->idForSlug('petugas');
        $builder = $db->table('users')->select('id')->where('role_id', $roleId)->where('status_active', 1);
        if ($unitName !== null) {
            $builder->where('unit', $unitName);
        }

        return array_map(static fn (array $row): int => (int) $row['id'], $builder->get()->getResultArray());
    }

    /**
     * @return list<int>
     */
    private function roleUserIds(string $roleSlug): array
    {
        $roleId = model(RoleModel::class)->idForSlug($roleSlug);
        $rows = db_connect()->table('users')->select('id')->where('role_id', $roleId)->where('status_active', 1)->get()->getResultArray();

        return array_map(static fn (array $row): int => (int) $row['id'], $rows);
    }

    private function sendEmail(int $userId, string $subject, string $message): string
    {
        $user = model(UserModel::class)->findById($userId);
        if ($user === null || empty($user['email'])) {
            return 'skipped';
        }

        try {
            $email = service('email');
            $config = config('Email');
            $email->setFrom($config->fromEmail ?: 'noreply@kampus.ac.id', $config->fromName ?: 'Sistem Pengaduan Mahasiswa');
            $email->setTo((string) $user['email']);
            $email->setSubject($subject);
            $email->setMessage($message);

            return $email->send(false) ? 'sent' : 'failed'; // PRD email + in-app; email butuh SMTP.
        } catch (\Throwable) {
            return 'failed';
        }
    }
}
