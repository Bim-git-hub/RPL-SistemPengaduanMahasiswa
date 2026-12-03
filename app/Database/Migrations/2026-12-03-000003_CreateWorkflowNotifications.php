<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWorkflowNotifications extends Migration
{
    public function up(): void
    {
        // Alur + SLA + F-05. `waktu_respons`, `waktu_selesai`, `rating` rating commit 5.
        $this->forge->addColumn('pengaduan', [
            'waktu_respons' => ['type' => 'DATETIME', 'null' => true],
            'waktu_selesai' => ['type' => 'DATETIME', 'null' => true],
            'sla_paused_at' => ['type' => 'DATETIME', 'null' => true], // Menunggu Pelapor: SLA berhenti sementara
            'sla_paused_seconds' => ['type' => 'INT', 'null' => false, 'default' => 0],
            'sla_reminder_sent_at' => ['type' => 'DATETIME', 'null' => true],
            'sla_escalated_at' => ['type' => 'DATETIME', 'null' => true],
            'first_response_reminder_sent_at' => ['type' => 'DATETIME', 'null' => true],
            'first_response_escalated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        // Tanggapan PRD §6/F-07. `jenis` publik/catatan_internal. Catatan internal tidak tampil pelapor.
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'pengaduan_id' => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'penulis' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'penulis_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'penulis_role' => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => false],
            'isi' => ['type' => 'TEXT', 'null' => false], // tanggapan publik/internal; PRD security scaffold, encryption opsional
            'jenis' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false, 'default' => 'publik'],
            'waktu' => ['type' => 'DATETIME', 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('pengaduan_id', false, false, 'tanggapan_pengaduan_id_idx');
        $this->forge->addKey('jenis', false, false, 'tanggapan_jenis_idx');
        $this->forge->createTable('tanggapan', true);

        // Lampiran tanggapan mahasiswa/petugas F-05. `tanggapan_id` opsional.
        $this->forge->addColumn('lampiran', [
            'tanggapan_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        ]);
        // SQLite/MySQL index optional; not required for workflow.

        // Riwayat status PRD §6. `status_lama`, `status_baru`, `pelaku`, `waktu`, `alasan`.
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'pengaduan_id' => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'status_lama' => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'status_baru' => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => false],
            'pelaku' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'pelaku_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'pelaku_role' => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => false],
            'waktu' => ['type' => 'DATETIME', 'null' => false],
            'alasan' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('pengaduan_id', false, false, 'riwayat_status_pengaduan_id_idx');
        $this->forge->addKey('waktu', false, false, 'riwayat_status_waktu_idx');
        $this->forge->createTable('riwayat_status', true);

        // Notifikasi in-app + email PRD §6. `read_at`, `email_status`.
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id' => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'event' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => false],
            'title' => ['type' => 'VARCHAR', 'constraint' => 191, 'null' => false],
            'message' => ['type' => 'TEXT', 'null' => false],
            'object_type' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => false],
            'object_id' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'read_at' => ['type' => 'DATETIME', 'null' => true],
            'email_status' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false, 'default' => 'skipped'],
            'created_at' => ['type' => 'DATETIME', 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('user_id', false, false, 'notifications_user_id_idx');
        $this->forge->addKey('read_at', false, false, 'notifications_read_at_idx');
        $this->forge->addKey('event', false, false, 'notifications_event_idx');
        $this->forge->createTable('notifications', true);

        // Eskalasi F-08 PRD §6 ke Admin + kepala unit. `type`, `waktu`.
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'pengaduan_id' => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'type' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => false],
            'message' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'notified_user_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('pengaduan_id', false, false, 'eskalasi_pengaduan_id_idx');
        $this->forge->addKey('type', false, false, 'eskalasi_type_idx');
        $this->forge->createTable('eskalasi', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('eskalasi', true);
        $this->forge->dropTable('notifications', true);
        $this->forge->dropTable('riwayat_status', true);
        $this->forge->dropColumn('lampiran', 'tanggapan_id');
        $this->forge->dropTable('tanggapan', true);
        $this->forge->dropColumn('pengaduan', [
            'waktu_respons', 'waktu_selesai', 'sla_paused_at', 'sla_paused_seconds',
            'sla_reminder_sent_at', 'sla_escalated_at', 'first_response_reminder_sent_at', 'first_response_escalated_at',
        ]);
    }
}
