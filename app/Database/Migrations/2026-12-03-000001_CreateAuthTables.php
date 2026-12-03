<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuthTables extends Migration
{
    public function up(): void
    {
        // Roles RBAC. Satu peran per pengguna; PRD §3 + Petugas Satgas F-15.
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'slug'       => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => false],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug', 'roles_slug_unique');
        $this->forge->createTable('roles', true);

        $this->db->table('roles')->insertBatch([
            ['slug' => 'mahasiswa', 'name' => 'Mahasiswa', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['slug' => 'petugas',   'name' => 'Petugas unit', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['slug' => 'admin',     'name' => 'Admin/Koordinator layanan', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['slug' => 'pimpinan',  'name' => 'Pimpinan', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['slug' => 'satgas',    'name' => 'Petugas Satgas', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ]);

        // Pengguna. PRD F-01: NIM/NIP, nama, email, peran, unit, status aktif; prodi auto SSO.
        // SSO tidak dikonfigurasi; password lokal = fallback email kampus (PRD §7). `password_hash`.
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nim_nip'       => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 191, 'null' => false],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'role_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'unit'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'prodi'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'status_active' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => false, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('email', 'users_email_unique');
        $this->forge->addUniqueKey('nim_nip', 'users_nim_nip_unique');
        $this->forge->addKey('role_id', false, false, 'users_role_id_idx');
        $this->forge->createTable('users', true);

        // Pembatasan percobaan login PRD §5 Keamanan.
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'email'        => ['type' => 'VARCHAR', 'constraint' => 191, 'null' => false],
            'ip_address'   => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => false],
            'success'      => ['type' => 'TINYINT', 'constraint' => 1, 'null' => false, 'default' => 0],
            'attempted_at' => ['type' => 'DATETIME', 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('email', false, false, 'login_attempts_email_idx');
        $this->forge->addKey('attempted_at', false, false, 'login_attempts_attempted_at_idx');
        $this->forge->createTable('login_attempts', true);

        // Audit log tidak dapat diubah PRD §5 + §6. Tabel append-only; model tidak expose update/delete.
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'action'      => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => false],
            'object_type' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => false],
            'object_id'   => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('user_id', false, false, 'audit_logs_user_id_idx');
        $this->forge->addKey('action', false, false, 'audit_logs_action_idx');
        $this->forge->addKey('created_at', false, false, 'audit_logs_created_at_idx');
        $this->forge->createTable('audit_logs', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('audit_logs', true);
        $this->forge->dropTable('login_attempts', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('roles', true);
    }
}
