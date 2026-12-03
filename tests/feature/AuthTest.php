<?php

namespace Tests\Feature;

use App\Models\AuditLogModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AuthTest extends CIUnitTestCase
{
    use FeatureTestTrait;
    use DatabaseTestTrait;

    protected $DBGroup = 'tests';
    protected $namespace = 'App';
    protected $migrate = true;
    protected $refresh = true;

    private string $email = 'admin@kampus.ac.id';
    private string $password = 'password123';

    protected function setUp(): void
    {
        parent::setUp();

        $this->db->table('users')->insert([
            'nim_nip' => 'NIP123',
            'name' => 'Admin Kampus',
            'email' => $this->email,
            'password_hash' => password_hash($this->password, PASSWORD_DEFAULT),
            'role_id' => $this->adminRoleId(),
            'unit' => 'Admin',
            'prodi' => null,
            'status_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function testUnauthenticatedHomeRedirectsToLogin(): void
    {
        $this->get('/home')->assertRedirectTo('/login');
    }

    public function testAdminRouteRequiresRole(): void
    {
        $this->withSession(['userId' => 1, 'role' => 'mahasiswa'])
            ->get('/admin')
            ->assertRedirectTo('/home');
    }

    public function testLoginSuccessAuditsAndStartsSession(): void
    {
        $response = $this->postLogin($this->email, $this->password);

        $response->assertRedirectTo('/home');

        $this->assertSame(1, $this->db->table('audit_logs')->where('action', 'login_success')->countAllResults());
        $this->assertSame(1, $this->db->table('login_attempts')->where('success', 1)->countAllResults());
    }

    public function testFailedLoginAuditsAndRecordsAttempt(): void
    {
        $this->postLogin($this->email, 'salah-password')->assertRedirect();

        $this->assertSame(1, $this->db->table('audit_logs')->where('action', 'login_failed')->countAllResults());
        $this->assertSame(1, $this->db->table('login_attempts')->where('success', 0)->countAllResults());
    }

    public function testLoginLockoutAfterFiveFailures(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postLogin($this->email, 'salah-password');
        }

        $response = $this->postLogin($this->email, $this->password);
        $response->assertRedirect();
        $response->assertSessionHas('error', 'Terlalu banyak percobaan. Coba lagi 15 menit.');

        $this->assertSame(1, $this->db->table('audit_logs')->where('action', 'login_locked')->countAllResults());
    }

    public function testAuditLogIsAppendOnly(): void
    {
        $audit = model(AuditLogModel::class);
        $audit->record('login_success', 'user', '1', 1, '127.0.0.1');

        $this->expectException(\RuntimeException::class);
        $audit->update(1, ['action' => 'x']);
    }

    private function postLogin(string $email, string $password)
    {
        $security = service('security');
        $tokenName = $security->getTokenName();
        $token = $security->getHash() ?? '';

        return $this->call('POST', '/login', [
            'email' => $email,
            'password' => $password,
            $tokenName => $token,
        ]);
    }

    private function adminRoleId(): int
    {
        $row = $this->db->table('roles')->where('slug', 'admin')->get()->getRowArray();

        return (int) ($row['id'] ?? 0);
    }
}
