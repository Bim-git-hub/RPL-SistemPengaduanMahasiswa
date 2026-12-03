<?php

namespace App\Commands;

use App\Services\SlaService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

final class SlaScan extends BaseCommand
{
    protected $group = 'App';
    protected $name = 'sla:scan';
    protected $description = 'Pengingat 75% SLA + eskalasi otomatis. Jalankan cron. PRD F-08.';

    public function run(array $params): void
    {
        $count = (new SlaService())->scan();
        CLI::write("SLA scan selesai; {$count} event diproses.");
    }
}
