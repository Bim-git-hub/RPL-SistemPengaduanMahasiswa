<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\KategoriModel;
use App\Models\RoleModel;
use App\Models\UnitModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

// F-11 PRD. `role:admin`. Kelola kategori, unit, SLA, akun petugas. Perubahan audit.
class Admin extends BaseController
{
    public function kategori(): string
    {
        return view('admin/kategori', [
            'kategori' => model(KategoriModel::class)->orderBy('name', 'ASC')->findAll(),
            'unit' => model(UnitModel::class)->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function saveKategori(): RedirectResponse
    {
        $rules = [
            'name' => 'required|max_length[150]',
            'slug' => 'required|max_length[80]',
            'first_response_days' => 'required|integer|greater_than_equal_to[0]',
            'completion_days' => 'permit_empty|integer|greater_than_equal_to[0]',
            'default_unit_id' => 'permit_empty|integer',
            'sensitivity' => 'required|in_list[normal,sensitif]',
            'note' => 'permit_empty|max_length[255]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $id = (int) $this->request->getPost('id');
        $completionDays = $this->request->getPost('completion_days');
        $defaultUnitId = $this->request->getPost('default_unit_id');
        $data = [
            'name' => (string) $this->request->getPost('name'),
            'slug' => (string) $this->request->getPost('slug'),
            'first_response_days' => (int) $this->request->getPost('first_response_days'),
            'completion_days' => $completionDays === '' || $completionDays === null ? null : (int) $completionDays,
            'default_unit_id' => $defaultUnitId === '' || $defaultUnitId === null ? null : (int) $defaultUnitId,
            'sensitivity' => (string) $this->request->getPost('sensitivity'),
            'note' => (string) $this->request->getPost('note') ?: null,
        ];

        $model = model(KategoriModel::class);
        if ($id > 0) {
            $model->update($id, $data);
            $action = 'category_updated';
        } else {
            $model->insert($data);
            $id = (int) $model->getInsertID();
            $action = 'category_created';
        }

        // F-11 + PRD audit log. SLA perubahan tercatat.
        model(AuditLogModel::class)->record($action, 'kategori', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return redirect()->back()->with('message', 'Kategori + SLA disimpan.');
    }

    public function unit(): string
    {
        return view('admin/unit', ['unit' => model(UnitModel::class)->orderBy('name', 'ASC')->findAll()]);
    }

    public function saveUnit(): RedirectResponse
    {
        if (! $this->validate(['name' => 'required|max_length[100]', 'slug' => 'required|max_length[50]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $id = (int) $this->request->getPost('id');
        $data = ['name' => (string) $this->request->getPost('name'), 'slug' => (string) $this->request->getPost('slug')];
        $model = model(UnitModel::class);

        if ($id > 0) {
            $model->update($id, $data);
            $action = 'unit_updated';
        } else {
            $model->insert($data);
            $id = (int) $model->getInsertID();
            $action = 'unit_created';
        }

        model(AuditLogModel::class)->record($action, 'unit', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return redirect()->back()->with('message', 'Unit disimpan.');
    }

    public function pengguna(): string
    {
        return view('admin/pengguna', [
            'pengguna' => model(UserModel::class)
                ->select('users.*, roles.name as role_name')
                ->join('roles', 'roles.id = users.role_id', 'left')
                ->orderBy('users.email', 'ASC')
                ->findAll(500),
            'roles' => model(RoleModel::class)->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function savePengguna(): RedirectResponse
    {
        $id = (int) $this->request->getPost('id');
        $rules = [
            'nim_nip' => 'permit_empty|max_length[32]',
            'name' => 'required|max_length[150]',
            'email' => 'required|valid_email|max_length[191]',
            'role_id' => 'required|integer',
            'unit' => 'permit_empty|max_length[100]',
            'prodi' => 'permit_empty|max_length[100]',
            'status_active' => 'required|in_list[0,1]',
        ];

        if ($id === 0) {
            $rules['password'] = 'required|min_length[8]';
        } else {
            $rules['password'] = 'permit_empty|min_length[8]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $existingEmail = model(UserModel::class)->where('email', $email)->first();
        if ($existingEmail !== null && (int) $existingEmail['id'] !== $id) {
            return redirect()->back()->withInput()->with('errors', ['email' => 'Email sudah dipakai.']);
        }

        $data = [
            'nim_nip' => (string) $this->request->getPost('nim_nip') ?: null,
            'name' => (string) $this->request->getPost('name'),
            'email' => $email,
            'role_id' => (int) $this->request->getPost('role_id'),
            'unit' => (string) $this->request->getPost('unit') ?: null,
            'prodi' => (string) $this->request->getPost('prodi') ?: null,
            'status_active' => (int) $this->request->getPost('status_active'),
        ];

        $password = (string) $this->request->getPost('password');
        $model = model(UserModel::class);

        if ($id > 0) {
            if ($password !== '') {
                $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            }
            $model->update($id, $data);
            $action = 'user_updated';
        } else {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            $model->insert($data);
            $id = (int) $model->getInsertID();
            $action = 'user_created';
        }

        model(AuditLogModel::class)->record($action, 'user', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return redirect()->back()->with('message', 'Pengguna disimpan.');
    }
}
