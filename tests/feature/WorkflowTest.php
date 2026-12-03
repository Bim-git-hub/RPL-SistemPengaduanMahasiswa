<?php

namespace Tests\Feature;

use App\Models\PengaduanModel;
use App\Services\SlaService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class WorkflowTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $DBGroup = 'tests';
    protected $namespace = 'App';
    protected $migrate = true;
    protected $refresh = true;

    public function testStatusTransitionHistoryAndSlaPauseResume(): void
    {
        $id = $this->createPengaduan('Diproses');
        $model = model(PengaduanModel::class);

        $model->update($id, ['sla_deadline' => date('Y-m-d H:i:s', time() + 3600), 'first_response_due_at' => date('Y-m-d H:i:s', time() + 3600), 'waktu_respons' => date('Y-m-d H:i:s')]);
        $model->transition($id, 'Menunggu Pelapor', 'Petugas', null, 'petugas', 'Minta info');
        $paused = $model->find($id);
        $this->assertSame('Menunggu Pelapor', $paused['status']);
        $this->assertNotNull($paused['sla_paused_at']);

        // `sla_deadline` tetap; `sla_paused_seconds` dipakai SlaService. Resume → Diproses.
        $model->transition($id, 'Diproses', 'Mahasiswa', null, 'mahasiswa', 'Pelapor membalas');
        $resumed = $model->find($id);
        $this->assertSame('Diproses', $resumed['status']);
        $this->assertNull($resumed['sla_paused_at']);
        $this->assertGreaterThanOrEqual(0, (int) $resumed['sla_paused_seconds']);

        $history = $this->db->table('riwayat_status')->where('pengaduan_id', $id)->orderBy('id', 'ASC')->get()->getResultArray();
        $this->assertSame('Menunggu Pelapor', $history[count($history) - 2]['status_baru']);
        $this->assertSame('Diproses', $history[count($history) - 1]['status_baru']);
        $this->assertSame('Pelapor membalas', $history[count($history) - 1]['alasan']);
    }

    public function testSlaScanEscalatesPastDeadline(): void
    {
        $id = $this->createPengaduan('Diproses');
        model(PengaduanModel::class)->update($id, [
            'created_at' => date('Y-m-d H:i:s', time() - 10 * 86400),
            'first_response_due_at' => date('Y-m-d H:i:s', time() - 86400),
            'sla_deadline' => date('Y-m-d H:i:s', time() - 86400),
            'waktu_respons' => date('Y-m-d H:i:s', time() - 9 * 86400),
        ]);

        $count = (new SlaService())->scan();

        $this->assertGreaterThanOrEqual(1, $count);
        $this->assertSame(1, $this->db->table('eskalasi')->where('pengaduan_id', $id)->where('type', 'sla_terlewati')->countAllResults());
        $this->assertSame(1, $this->db->table('audit_logs')->where('action', 'sla_escalation')->countAllResults());
    }

    public function testMenungguPelaporPausesSlaScan(): void
    {
        $id = $this->createPengaduan('Menunggu Pelapor');
        model(PengaduanModel::class)->update($id, [
            'sla_paused_at' => date('Y-m-d H:i:s'),
            'sla_deadline' => date('Y-m-d H:i:s', time() - 86400),
            'first_response_due_at' => date('Y-m-d H:i:s', time() - 86400),
        ]);

        (new SlaService())->scan();

        $this->assertSame(0, $this->db->table('eskalasi')->where('pengaduan_id', $id)->countAllResults());
    }

    private function createPengaduan(string $status): int
    {
        $kategoriId = (int) $this->db->table('kategori')->where('slug', 'akademik')->get()->getRowArray()['id'];
        $unitId = (int) $this->db->table('units')->where('slug', 'akademik')->get()->getRowArray()['id'];
        $now = date('Y-m-d H:i:s');

        model(PengaduanModel::class)->insert([
            'ticket_number' => 'PM-2026-TEST' . random_int(100, 999),
            'user_id' => null,
            'kategori_id' => $kategoriId,
            'unit_id' => $unitId,
            'judul' => 'Test',
            'uraian' => service('encrypter')->encrypt('Uraian test'),
            'anonim' => 1,
            'access_code_hash' => hash('sha256', 'code'),
            'status' => $status,
            'prioritas' => 'normal',
            'first_response_due_at' => $now,
            'sla_deadline' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (int) model(PengaduanModel::class)->getInsertID();
    }
}
