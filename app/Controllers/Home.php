<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function home(): string
    {
        return view('home', ['user' => $this->currentUser()]);
    }

    public function admin(): string
    {
        return view('home', ['user' => $this->currentUser(), 'area' => 'Panel Admin (RBAC: admin)']);
    }

    public function pimpinan(): string
    {
        return view('home', ['user' => $this->currentUser(), 'area' => 'Dashboard Pimpinan (RBAC: pimpinan)']);
    }

    public function satgas(): string
    {
        return view('home', ['user' => $this->currentUser(), 'area' => 'Jalur Satgas (RBAC: satgas)']);
    }

    /**
     * @return array<string, mixed>
     */
    private function currentUser(): array
    {
        return [
            'userId' => session('userId'),
            'nim' => session('nim'),
            'name' => session('name'),
            'email' => session('email'),
            'role' => session('role'),
            'unit' => session('unit'),
            'prodi' => session('prodi'),
        ];
    }
}
