<?php

namespace Tests\Feature;

use App\Models\PengaduanModel;
use App\Services\SlaService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class Commit5Test extends CIUnitTestCase
{
    use FeatureTestTrait;
    use DatabaseTestTrait;

    protected $DBGroup = 'tests';
    protected $namespace = 'App';
    protected $migrate = true;
    protected $refresh = true;

    public function testRatingClosesTicket(): void
    {
        $id = $this->createTicket('Selesai', 'mahasiswa');
        $response = $this->callWithCsrf('POST', '/pengaduan/tiket/' . $id . '/nilai', [
            'rating' => '5', 'komentar' => 'baik', 'puas' => '1',
        ], ['userId' => 1, 'role' => 'mahasiswa']);

        $response->assertRedirect();
        $row = model(PengaduanModel::class)->find($id);
        $this->assertSame('Ditutup', $row['status']);
        $this->assertSame(5, (int) $row['rating']);
        $this->assertNotNull($row['closed_at']);
    }

    public function testReopenMaxOnce(): void
    {
        $id = $this->createTicket('Selesai', 'mahasiswa');
        $this->callWithCsrf('POST', '/pengaduan/tiket/' . $id . '/nilai', ['rating' => '2', 'komentar' => '', 'puas' => '0'], ['userId' => 1, 'role' => 'mahasiswa']);
        $this->assertSame('Dibuka Kembali', model(PengaduanModel::class)->find($id)['status']);

        // Simulasikan selesai lagi lalu tidak puas kedua kali.
        model(PengaduanModel::class)->transition($id, 'Selesai', 'Petugas', null, 'petugas');
        $response = $this->callWithCsrf('POST', '/pengaduan/tiket/' . $id . '/nilai', ['rating' => '1', 'komentar' => '', 'puas' => '0'], ['userId' => 1, 'role' => 'mahasiswa']);
        $response->assertRedirect();
        $this->assertSame('Selesai', model(PengaduanModel::class)->find($id)['status']);
    }

    public function testAutoCloseAfterSevenDays(): void
    {
        $id = $this->createTicket('Selesai', 'mahasiswa');
        model(PengaduanModel::class)->update($id, ['waktu_selesai' => date('Y-m-d H:i:s', time() - 8 * 86400)]);

        (new SlaService())->scan();

        $this->assertSame('Ditutup', model(PengaduanModel::class)->find($id)['status']);
        $this->assertSame(1, $this->db->table('audit_logs')->where('action', 'ticket_auto_closed')->countAllResults());
    }

    public function testAdminCanCreateKategoriSla(): void
    {
        $unitId = (int) $this->db->table('units')->where('slug', 'akademik')->get()->getRowArray()['id'];
        $response = $this->callWithCsrf('POST', '/admin/kategori', [
            'id' => '0', 'name' => 'Test Kategori', 'slug' => 'test-kategori', 'first_response_days' => '2', 'completion_days' => '7',
            'default_unit_id' => (string) $unitId, 'sensitivity' => 'normal', 'note' => '',
        ], ['userId' => 1, 'role' => 'admin']);

        $response->assertRedirect();
        $this->assertSame(1, $this->db->table('kategori')->where('slug', 'test-kategori')->countAllResults());
        $this->assertSame(1, $this->db->table('audit_logs')->where('action', 'category_created')->countAllResults());
    }

    public function testPimpinanDashboardDoesNotExposePrivateData(): void
    {
        $this->createTicket('Baru', 'mahasiswa');
        $response = $this->withSession(['userId' => 1, 'role' => 'pimpinan'])->get('/pimpinan');

        $response->assertOK();
        $response->assertSee('Dashboard Pimpinan');
        $response->assertSee('Jumlah per kategori');
        $response->assertDontSee('Uraian test rahasia');
    }

    public function testPimpinanCanExportCsv(): void
    {
        $this->createTicket('Baru', 'mahasiswa');
        $response = $this->withSession(['userId' => 1, 'role' => 'pimpinan'])->get('/pimpinan/ekspor');

        $response->assertOK();
        $this->assertStringContainsString('text/csv', (string) $response->response()->getHeaderLine('Content-Type'));
        $this->assertStringContainsString('total_ticket', $response->getBody());
    }

    private function createTicket(string $status, string $role): int
    {
        $kategoriId = (int) $this->db->table('kategori')->where('slug', 'akademik')->get()->getRowArray()['id'];
        $unitId = (int) $this->db->table('units')->where('slug', 'akademik')->get()->getRowArray()['id'];
        $roleId = (int) $this->db->table('roles')->where('slug', $role)->get()->getRowArray()['id'];
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insert([
            'id' => 1, 'nim_nip' => 'T1000', 'name' => 'User', 'email' => 'u1000@kampus.ac.id',
            'password_hash' => password_hash('password123', PASSWORD_DEFAULT), 'role_id' => $roleId, 'unit' => null, 'prodi' => null, 'status_active' => 1, 'created_at' => $now, 'updated_at' => $now,
        ]);

        model(PengaduanModel::class)->insert([
            'ticket_number' => 'PM-2026-T' . random_int(100, 999), 'user_id' => 1, 'kategori_id' => $kategoriId, 'unit_id' => $unitId,
            'judul' => 'Test', 'uraian' => service('encrypter')->encrypt('Uraian test rahasia'), 'anonim' => 0, 'access_code_hash' => null,
            'status' => $status, 'prioritas' => 'normal', 'first_response_due_at' => $now, 'sla_deadline' => $now, 'created_at' => $now, 'updated_at' => $now, 'waktu_selesai' => $status === 'Selesai' ? $now : null,
        ]);

        return (int) model(PengaduanModel::class)->getInsertID();
    }

    /**
     * @param array<string, mixed> $params
     * @param array<string, mixed> $session
     */
    private function callWithCsrf(string $method, string $uri, array $params, array $session)
    {
        $security = service('security');
        $tokenName = $security->getTokenName();
        $token = $security->getHash() ?? '';

        return $this->withSession($session)->call($method, $uri, $params + [$tokenName => $token]);
    }
}
