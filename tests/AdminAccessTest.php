<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;

final class AdminAccessTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        $db = Database::connect('tests');
        $db->query('CREATE TABLE IF NOT EXISTS db_users (id INTEGER PRIMARY KEY, name TEXT NOT NULL, email TEXT NOT NULL, password_hash TEXT NOT NULL, role TEXT NOT NULL, last_login_at TEXT, created_at TEXT, updated_at TEXT)');
        $db->query('CREATE TABLE IF NOT EXISTS db_admin_invitations (id INTEGER PRIMARY KEY AUTOINCREMENT, email TEXT NOT NULL, role TEXT NOT NULL, token_hash TEXT NOT NULL UNIQUE, expires_at TEXT NOT NULL, used_at TEXT, created_at TEXT NOT NULL)');
        $db->table('admin_invitations')->emptyTable();
        $db->query('CREATE TABLE IF NOT EXISTS db_inquiries (id INTEGER PRIMARY KEY, status TEXT NOT NULL)');
        $db->table('users')->emptyTable();
        $db->table('users')->insertBatch([
            ['id' => 1, 'name' => 'Administrator', 'email' => 'admin@example.test', 'password_hash' => password_hash('example password 123', PASSWORD_DEFAULT), 'role' => 'admin'],
            ['id' => 2, 'name' => 'Owner', 'email' => 'owner@example.test', 'password_hash' => password_hash('example password 456', PASSWORD_DEFAULT), 'role' => 'super_admin'],
        ]);
    }

    public function testUnauthenticatedUserIsRedirected(): void
    {
        $this->withSession([])->get('admin/team')->assertRedirectTo(site_url('admin/login'));
    }

    public function testAdminCannotManageTeamEvenWithStaleSuperAdminSession(): void
    {
        $this->withSession(['cms_user_id' => 1, 'cms_user_role' => 'super_admin'])->get('admin/team')->assertStatus(403);
    }

    public function testSuperAdminCanViewTeam(): void
    {
        $response = $this->withSession(['cms_user_id' => 2, 'cms_user_role' => 'admin'])->get('admin/team');
        $response->assertStatus(200);
        $response->assertSee('Team members');
    }

    public function testDeletedAccountLosesAccess(): void
    {
        Database::connect('tests')->table('users')->where('id', 2)->delete();
        $this->withSession(['cms_user_id' => 2, 'cms_user_role' => 'super_admin'])->get('admin/team')->assertRedirectTo(site_url('admin/login'));
    }

    public function testAdminCannotCreateAnAccount(): void
    {
        $this->csrf();
        $this->withSession(['cms_user_id' => 1])->post('admin/team/create', ['name' => 'Intruder', 'email' => 'intruder@example.test', 'role' => 'super_admin', 'password' => 'long password 123', 'confirmation' => 'long password 123'])->assertStatus(403);
        $this->assertSame(0, Database::connect('tests')->table('users')->where('email', 'intruder@example.test')->countAllResults());
    }

    public function testInvitationCreatesAccountOnlyWhenAcceptedAndCannotBeReused(): void
    {
        $this->csrf();
        $response = $this->withSession(['cms_user_id' => 2])->withHeaders(['X-CSRF-TOKEN' => csrf_hash(), 'X-Requested-With' => 'XMLHttpRequest'])->post('admin/team/create', ['email' => 'new@example.test', 'role' => 'admin']);
        $response->assertStatus(200);
        $payload = json_decode($response->getJSON(), true);
        $this->assertTrue($payload['success']);
        $token = basename($payload['url']);
        $db = Database::connect('tests');
        $this->assertSame(0, $db->table('users')->where('email', 'new@example.test')->countAllResults());
        $this->assertSame(hash('sha256', $token), $db->table('admin_invitations')->get()->getRowArray()['token_hash']);
        $this->csrf();
        $this->withSession([])->post('admin/invitation/' . $token, ['name' => 'New Admin', 'password' => 'long password 123', 'confirmation' => 'long password 123', 'role' => 'super_admin'])->assertRedirectTo(site_url('admin/login'));
        $user = $db->table('users')->where('email', 'new@example.test')->get()->getRowArray();
        $this->assertTrue(password_verify('long password 123', $user['password_hash']));
        $this->assertSame('admin', $user['role']);
        $this->csrf();
        $this->withSession([])->post('admin/invitation/' . $token, ['name' => 'Other', 'password' => 'long password 456', 'confirmation' => 'long password 456'])->assertRedirect();
        $this->assertSame(1, $db->table('users')->where('email', 'new@example.test')->countAllResults());
    }

    public function testExpiredInvitationCannotCreateAccount(): void
    {
        $token = str_repeat('a', 64);
        $db = Database::connect('tests');
        $db->table('admin_invitations')->insert(['email' => 'expired@example.test', 'role' => 'admin', 'token_hash' => hash('sha256', $token), 'expires_at' => '2020-01-01 00:00:00', 'created_at' => '2019-12-31 00:00:00']);
        $this->csrf();
        $this->withSession([])->post('admin/invitation/' . $token, ['name' => 'Expired', 'password' => 'long password 123', 'confirmation' => 'long password 123'])->assertRedirect();
        $this->assertSame(0, $db->table('users')->where('email', 'expired@example.test')->countAllResults());
    }

    public function testSuperAdminCannotRemoveAnotherSuperAdmin(): void
    {
        Database::connect('tests')->table('users')->insert(['id' => 3, 'name' => 'Other Owner', 'email' => 'other@example.test', 'password_hash' => 'unused', 'role' => 'super_admin']);
        $this->csrf();
        $this->withSession(['cms_user_id' => 2])->post('admin/team/3/remove')->assertRedirect();
        $this->assertSame(1, Database::connect('tests')->table('users')->where('id', 3)->countAllResults());
    }

    public function testValidCredentialsSignIn(): void
    {
        $this->csrf();
        $this->withSession([])->post('admin/login', ['email' => 'owner@example.test', 'password' => 'example password 456'])->assertRedirectTo(site_url('admin'));
        $this->assertSame(2, (int) session('cms_user_id'));
    }

    public function testInvalidCredentialsDoNotSignIn(): void
    {
        $this->csrf();
        $this->withSession([])->post('admin/login', ['email' => 'owner@example.test', 'password' => 'incorrect password'])->assertRedirect();
        $this->assertNull(session('cms_user_id'));
    }

    private function csrf(): void
    {
        $_COOKIE['csrf_cookie_name'] = csrf_hash();
        $this->withHeaders(['X-CSRF-TOKEN' => csrf_hash()]);
    }
}
