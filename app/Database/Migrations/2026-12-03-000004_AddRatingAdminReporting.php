<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRatingAdminReporting extends Migration
{
    public function up(): void
    {
        // F-10 PRD §3/F-10: rating 1–5 + komentar; buka ulang maks 1; auto Ditutup 7 hari.
        $this->forge->addColumn('pengaduan', [
            'rating' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true],
            'komentar' => ['type' => 'TEXT', 'null' => true],
            'reopened_count' => ['type' => 'INT', 'null' => false, 'default' => 0],
            'reopened_at' => ['type' => 'DATETIME', 'null' => true],
            'rating_at' => ['type' => 'DATETIME', 'null' => true],
            'closed_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('pengaduan', [
            'rating', 'komentar', 'reopened_count', 'reopened_at', 'rating_at', 'closed_at',
        ]);
    }
}
