<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\LoginAttemptModel;
use App\Models\RoleModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    private const MAX_FAILED_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 900;

    public function showLogin(): string
    {
        return view('auth/login', ['errors' => session()->getFlashdata('errors') ?? []]);
    }

    public function attemptLogin(): RedirectResponse
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $ipAddress = $this->request->getIPAddress();

        $rules = [
            'email' => 'required|valid_email|max_length[191]',
            'password' => 'required|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $attempts = model(LoginAttemptModel::class);
        $audit = model(AuditLogModel::class);

        if ($attempts->failedCount($email, self::LOCKOUT_SECONDS) >= self::MAX_FAILED_ATTEMPTS) {
            $audit->record('login_locked', 'user', $email, null, $ipAddress);

            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan. Coba lagi 15 menit.');
        }

        $users = model(UserModel::class);
        $user = $users->findByEmail($email);

        if ($user === null || (int) $user['status_active'] !== 1 || ! password_verify($password, $user['password_hash'])) {
            $attempts->record($email, $ipAddress, false);
            $audit->record('login_failed', 'user', $user !== null ? (string) $user['id'] : $email, $user !== null ? (int) $user['id'] : null, $ipAddress);

            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi salah.');
        }

        $attempts->record($email, $ipAddress, true);
        $attempts->clearFailures($email);

        $roleSlug = model(RoleModel::class)->slugFor((int) $user['role_id']) ?? 'mahasiswa';

        session()->regenerate();
        session()->set([
            'userId' => (int) $user['id'],
            'nim' => $user['nim_nip'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $roleSlug,
            'unit' => $user['unit'],
            'prodi' => $user['prodi'],
        ]);

        $audit->record('login_success', 'user', (string) $user['id'], (int) $user['id'], $ipAddress);

        return redirect()->to('/home');
    }

    public function logout(): RedirectResponse
    {
        $userId = session('userId');
        model(AuditLogModel::class)->record('logout', 'user', is_int($userId) ? (string) $userId : null, is_int($userId) ? $userId : null, $this->request->getIPAddress());

        session()->destroy();

        return redirect()->to('/login');
    }
}
