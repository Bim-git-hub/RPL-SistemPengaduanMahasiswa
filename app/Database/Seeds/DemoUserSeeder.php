<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

// Akun demo lokal/staging untuk semua peran. Jangan pakai di produksi. Password `DEMO_PASSWORD` atau demo12345.
final class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $password = password_hash((string) env('DEMO_PASSWORD', 'demo12345'), PASSWORD_DEFAULT);

        $accounts = [
            ['role' => 'mahasiswa', 'email' => 'demo.mahasiswa@kampus.ac.id', 'name' => 'Demo Mahasiswa', 'nim_nip' => 'DEMO-MAHASISWA', 'unit' => null, 'prodi' => 'Sistem Informasi'],
            ['role' => 'petugas',   'email' => 'demo.petugas@kampus.ac.id',   'name' => 'Demo Petugas Akademik', 'nim_nip' => 'DEMO-PETUGAS',   'unit' => 'Akademik', 'prodi' => null],
            ['role' => 'petugas',   'email' => 'demo.petugas.prodi@kampus.ac.id', 'name' => 'Demo Petugas Prodi', 'nim_nip' => 'DEMO-PETUGAS-PRODI', 'unit' => 'Prodi', 'prodi' => null],
            ['role' => 'petugas',   'email' => 'demo.petugas.keuangan@kampus.ac.id', 'name' => 'Demo Petugas Keuangan', 'nim_nip' => 'DEMO-PETUGAS-KEUANGAN', 'unit' => 'Keuangan', 'prodi' => null],
            ['role' => 'petugas',   'email' => 'demo.petugas.sarpras@kampus.ac.id', 'name' => 'Demo Petugas Sarpras', 'nim_nip' => 'DEMO-PETUGAS-SARPRAS', 'unit' => 'Sarana dan Prasarana', 'prodi' => null],
            ['role' => 'petugas',   'email' => 'demo.petugas.kemahasiswaan@kampus.ac.id', 'name' => 'Demo Petugas Kemahasiswaan', 'nim_nip' => 'DEMO-PETUGAS-KEMAHASISWAAN', 'unit' => 'Kemahasiswaan', 'prodi' => null],
            ['role' => 'admin',     'email' => 'demo.admin@kampus.ac.id',     'name' => 'Demo Admin', 'nim_nip' => 'DEMO-ADMIN',     'unit' => 'Admin', 'prodi' => null],
            ['role' => 'pimpinan',  'email' => 'demo.pimpinan@kampus.ac.id',  'name' => 'Demo Pimpinan', 'nim_nip' => 'DEMO-PIMPINAN',  'unit' => null, 'prodi' => null],
            ['role' => 'satgas',    'email' => 'demo.satgas@kampus.ac.id',    'name' => 'Demo Satgas', 'nim_nip' => 'DEMO-SATGAS',    'unit' => 'Satgas', 'prodi' => null],
        ];

        foreach ($accounts as $account) {
            $roleRow = $this->db->table('roles')->select('id')->where('slug', $account['role'])->get()->getRowArray();
            $roleId = (int) ($roleRow['id'] ?? 0);

            if ($roleId === 0) {
                throw new \RuntimeException('Role belum ada: ' . $account['role']);
            }

            $data = [
                'nim_nip' => $account['nim_nip'],
                'name' => $account['name'],
                'email' => $account['email'],
                'password_hash' => $password,
                'role_id' => $roleId,
                'unit' => $account['unit'],
                'prodi' => $account['prodi'],
                'status_active' => 1,
                'updated_at' => $now,
            ];

            $exists = $this->db->table('users')->where('email', $account['email'])->get()->getRowArray();
            if ($exists) {
                $this->db->table('users')->where('id', $exists['id'])->update($data);
            } else {
                $this->db->table('users')->insert($data + ['created_at' => $now]);
            }
        }
    }
}
