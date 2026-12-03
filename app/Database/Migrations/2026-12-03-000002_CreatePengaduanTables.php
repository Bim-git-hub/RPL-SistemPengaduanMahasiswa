<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengaduanTables extends Migration
{
    public function up(): void
    {
        // Unit penanggung jawab PRD §3/§6. Satu unit default per kategori.
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug', 'units_slug_unique');
        $this->forge->createTable('units', true);

        $now = date('Y-m-d H:i:s');
        $units = [
            ['name' => 'Prodi', 'slug' => 'prodi'],
            ['name' => 'Akademik', 'slug' => 'akademik'],
            ['name' => 'Keuangan', 'slug' => 'keuangan'],
            ['name' => 'Sarana dan Prasarana', 'slug' => 'sarpras'],
            ['name' => 'Kemahasiswaan', 'slug' => 'kemahasiswaan'],
            ['name' => 'Satgas', 'slug' => 'satgas'],
        ];
        foreach ($units as $unit) {
            $this->db->table('units')->insert($unit + ['created_at' => $now, 'updated_at' => $now]);
        }

        // Kategori + SLA usulan PRD §3 (hari kerja; perlu disesuaikan kebijakan kampus PRD §7).
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => false],
            'first_response_days' => ['type' => 'INT', 'null' => false, 'default' => 2],
            'completion_days' => ['type' => 'INT', 'null' => true],
            'default_unit_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'sensitivity' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false, 'default' => 'normal'],
            'note' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug', 'kategori_slug_unique');
        $this->forge->addKey('default_unit_id', false, false, 'kategori_default_unit_id_idx');
        $this->forge->createTable('kategori', true);

        $unitId = fn (string $slug): int => (int) ($this->db->table('units')->select('id')->where('slug', $slug)->get()->getRowArray()['id'] ?? 0);

        $categories = [
            ['name' => 'Akademik (nilai, KRS, jadwal)', 'slug' => 'akademik', 'first_response_days' => 2, 'completion_days' => 7, 'default_unit_id' => $unitId('akademik'), 'sensitivity' => 'normal', 'note' => null],
            ['name' => 'Keuangan (UKT, beasiswa)', 'slug' => 'keuangan', 'first_response_days' => 2, 'completion_days' => 10, 'default_unit_id' => $unitId('keuangan'), 'sensitivity' => 'normal', 'note' => null],
            ['name' => 'Sarana dan prasarana', 'slug' => 'sarana-dan-prasarana', 'first_response_days' => 3, 'completion_days' => 14, 'default_unit_id' => $unitId('sarpras'), 'sensitivity' => 'normal', 'note' => null],
            ['name' => 'Layanan administrasi', 'slug' => 'layanan-administrasi', 'first_response_days' => 2, 'completion_days' => 5, 'default_unit_id' => $unitId('akademik'), 'sensitivity' => 'normal', 'note' => null],
            ['name' => 'Kekerasan, pelecehan, perundungan', 'slug' => 'kekerasan-pelecehan-perundungan', 'first_response_days' => 1, 'completion_days' => null, 'default_unit_id' => $unitId('satgas'), 'sensitivity' => 'sensitif', 'note' => 'Prioritas tinggi; dirujuk ke Satgas, update tiap 5 hari. Bukan proses disipliner/etik formal.'],
        ];
        foreach ($categories as $category) {
            $this->db->table('kategori')->insert($category + ['created_at' => $now, 'updated_at' => $now]);
        }

        // Pengaduan PRD F-02/F-03 + §6.
        // ANONIMITAS: untuk `anonim=1`, `user_id` NULL dan tidak disimpan identitas pelapor di tabel terlihat petugas.
        // `access_code_hash` = SHA-256 kode akses acak; kode plaintext hanya ditampilkan sekali, tidak disimpan.
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'ticket_number' => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => false],
            'user_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'kategori_id' => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'unit_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'judul' => ['type' => 'VARCHAR', 'constraint' => 191, 'null' => true],
            'uraian' => ['type' => 'TEXT', 'null' => false], // disimpan terenkripsi CI4 Encryption
            'anonim' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => false, 'default' => 0],
            'access_code_hash' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'status' => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => false, 'default' => 'Baru'],
            'prioritas' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false, 'default' => 'normal'],
            'first_response_due_at' => ['type' => 'DATETIME', 'null' => true],
            'sla_deadline' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('ticket_number', 'pengaduan_ticket_number_unique');
        $this->forge->addKey('user_id', false, false, 'pengaduan_user_id_idx');
        $this->forge->addKey('kategori_id', false, false, 'pengaduan_kategori_id_idx');
        $this->forge->addKey('unit_id', false, false, 'pengaduan_unit_id_idx');
        $this->forge->addKey('status', false, false, 'pengaduan_status_idx');
        $this->forge->createTable('pengaduan', true);

        // Lampiran PRD F-02 + §6. Maks 5 file, 10 MB/file, PDF/JPG/PNG/MP4. File terenkripsi at rest.
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'pengaduan_id' => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'original_name' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'mime_type' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'size' => ['type' => 'INT', 'null' => false],
            'storage_path' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'is_encrypted' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => false, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('pengaduan_id', false, false, 'lampiran_pengaduan_id_idx');
        $this->forge->createTable('lampiran', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('lampiran', true);
        $this->forge->dropTable('pengaduan', true);
        $this->forge->dropTable('kategori', true);
        $this->forge->dropTable('units', true);
    }
}
