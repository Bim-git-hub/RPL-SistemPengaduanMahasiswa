<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginAttemptModel extends Model
{
    protected $table = 'login_attempts';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['email', 'ip_address', 'success', 'attempted_at'];

    public function failedCount(string $email, int $seconds = 900): int
    {
        $since = date('Y-m-d H:i:s', time() - $seconds);

        return $this->where('email', $email)
            ->where('success', 0)
            ->where('attempted_at >=', $since)
            ->countAllResults();
    }

    public function record(string $email, string $ipAddress, bool $success): void
    {
        $this->insert([
            'email' => $email,
            'ip_address' => $ipAddress,
            'success' => $success ? 1 : 0,
            'attempted_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function clearFailures(string $email): void
    {
        $this->where('email', $email)->where('success', 0)->delete();
    }
}
