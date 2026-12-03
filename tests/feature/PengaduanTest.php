<?php

namespace Tests\Feature;

use App\Models\PengaduanModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class PengaduanTest extends CIUnitTestCase
{
    use FeatureTestTrait;
    use DatabaseTestTrait;

    protected $DBGroup = 'tests';
    protected $namespace = 'App';
    protected $migrate = true;
    protected $refresh = true;

    public function testKategoriDanUraianWajib(): void
    {
        $response = $this->postPengaduan(['uraian' => 'uraian tanpa kategori']);

        $response->assertRedirect();
        $this->assertSame(0, $this->db->table('pengaduan')->countAllResults());
    }

    public function testCreatePengaduanMengenkripsiUraianDanMembuatSla(): void
    {
        $kategoriId = $this->kategoriId('akademik');
        $uraian = 'Nilai KRS saya belum muncul di sistem.';

        $this->postPengaduan([
            'kategori_id' => (string) $kategoriId,
            'judul' => 'KRS',
            'uraian' => $uraian,
        ])->assertRedirectTo('/pengaduan/konfirmasi');

        $row = $this->db->table('pengaduan')->get()->getRowArray();

        $this->assertSame('Baru', $row['status']);
        $this->assertSame('PM-', substr($row['ticket_number'], 0, 3));
        $this->assertNotSame($uraian, $row['uraian']);
        $this->assertSame($uraian, service('encrypter')->decrypt($row['uraian']));
        $this->assertNotNull($row['first_response_due_at']);
        $this->assertNotNull($row['sla_deadline']);
        $this->assertNotNull($row['user_id']); // non-anonim
        $this->assertSame(1, $this->db->table('audit_logs')->where('action', 'pengaduan_created')->countAllResults());
    }

    public function testAnonimTidakMenyimpanIdentitasDiTabelTerlihatPetugas(): void
    {
        $this->postPengaduan([
            'kategori_id' => (string) $this->kategoriId('kekerasan-pelecehan-perundungan'),
            'uraian' => 'Kasus sensitif.',
            'anonim' => '1',
        ])->assertRedirectTo('/pengaduan/konfirmasi');

        $row = $this->db->table('pengaduan')->get()->getRowArray();

        $this->assertSame(1, (int) $row['anonim']);
        $this->assertNull($row['user_id']); // PRD §5/§6/F-03
        $this->assertNotNull($row['access_code_hash']);
        $this->assertSame(64, strlen((string) $row['access_code_hash'])); // SHA-256, bukan plaintext
        $this->assertSame('tinggi', $row['prioritas']);
        $this->assertSame(1, $this->db->table('audit_logs')->where('action', 'pengaduan_created')->countAllResults()); // audit tanpa user untuk anonim
        $this->assertNull($this->db->table('audit_logs')->where('action', 'pengaduan_created')->get()->getRowArray()['user_id']);
    }

    public function testRoleMahasiswaRequired(): void
    {
        $this->withSession(['userId' => 1, 'role' => 'petugas'])
            ->get('/pengaduan/buat')
            ->assertRedirectTo('/home');
    }

    public function testAddWorkingDaysSkipsWeekend(): void
    {
        $start = new \DateTimeImmutable('2026-12-04 09:00:00'); // Jumat

        $this->assertSame('2026-12-07 09:00:00', PengaduanModel::addWorkingDays($start, 1));
        $this->assertSame('2026-12-11 09:00:00', PengaduanModel::addWorkingDays($start, 5));
    }

    /**
     * @param array<string, mixed> $params
     */
    private function postPengaduan(array $params)
    {
        $security = service('security');
        $tokenName = $security->getTokenName();
        $token = $security->getHash() ?? '';

        $user = $this->db->table('users')->where('email', 'demo@kampus.ac.id')->get()->getRowArray();
        $userId = (int) ($user['id'] ?? $this->createMahasiswa());

        return $this->withSession(['userId' => $userId, 'role' => 'mahasiswa'])
            ->call('POST', '/pengaduan', $params + [$tokenName => $token]);
    }

    private function createMahasiswa(): int
    {
        $roleId = (int) $this->db->table('roles')->where('slug', 'mahasiswa')->get()->getRowArray()['id'];

        $this->db->table('users')->insert([
            'nim_nip' => '12345',
            'name' => 'Mahasiswa Demo',
            'email' => 'demo@kampus.ac.id',
            'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
            'role_id' => $roleId,
            'unit' => null,
            'prodi' => 'Teknik Informatika',
            'status_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->insertID();
    }

    private function kategoriId(string $slug): int
    {
        return (int) $this->db->table('kategori')->where('slug', $slug)->get()->getRowArray()['id'];
    }
}
