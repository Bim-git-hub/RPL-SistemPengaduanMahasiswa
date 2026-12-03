<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

// RBAC. Pakai `filter => role:admin` atau `role:admin,pimpinan`. Tidak ada peran = 403.
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session('userId') === null) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $allowed = is_array($arguments) ? $arguments : [];
        $role = (string) session('role', '');

        if ($role === '' || ! in_array($role, $allowed, true)) {
            return redirect()->to('/home')->with('error', 'Akses ditolak: peran tidak memiliki hak ini.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
