<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_unassigned_users_cannot_authenticate_to_a_role_dashboard(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
    }

    public function test_guru_bp_account_is_redirected_to_its_dashboard(): void
    {
        $this->assertRoleLoginRedirectsTo('guru_bp', 'table_guru_bp', 'dashboard_bk');
    }

    public function test_wali_kelas_account_is_redirected_to_its_dashboard(): void
    {
        $this->assertRoleLoginRedirectsTo('wali_kelas', 'table_walas', 'walas.dashboard_walas');
    }

    public function test_siswa_account_is_redirected_to_its_dashboard(): void
    {
        $this->assertRoleLoginRedirectsTo('siswa', 'table_siswa', 'dashboard_siswa');
    }

    public function test_role_account_can_use_remember_me(): void
    {
        $this->assertRoleLoginRedirectsTo('siswa', 'table_siswa', 'dashboard_siswa', true);

        $this->assertNotEmpty(DB::table('table_siswa')->where('email', 'siswa@example.com')->value('remember_token'));
    }

    public function test_students_cannot_access_the_guru_bp_dashboard(): void
    {
        $this->assertRoleLoginRedirectsTo('siswa', 'table_siswa', 'dashboard_siswa');

        $this->get('/dashboard')->assertForbidden();
    }

    public function test_unassigned_user_sessions_cannot_access_role_dashboards(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertForbidden();
    }

    public function test_login_fails_when_credentials_match_multiple_roles(): void
    {
        $password = Hash::make('password');

        DB::table('table_guru_bp')->insert([
            'nama_lengkap' => 'Test Guru',
            'email' => 'shared@example.com',
            'password' => $password,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('table_walas')->insert([
            'nama_lengkap' => 'Test Wali',
            'email' => 'shared@example.com',
            'password' => $password,
            'Kelas Yang Di Walikelasi' => 'X-1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->post('/login', [
            'email' => 'shared@example.com',
            'password' => 'password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/login')
            ->assertSessionHas('logout_success', true);
        $this->get('/login')
            ->assertOk()
            ->assertSee('login-page-transition-in', false);
    }

    private function assertRoleLoginRedirectsTo(string $role, string $table, string $dashboard, bool $remember = false): void
    {
        $account = [
            'nama_lengkap' => 'Test '.$role,
            'email' => $role.'@example.com',
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if ($table === 'table_walas') {
            $account['Kelas Yang Di Walikelasi'] = 'X-1';
        } elseif ($table === 'table_siswa') {
            $account['Asal Kelas'] = 'X-1';
        }

        DB::table($table)->insert($account);

        $response = $this->post('/login', [
            'email' => $role.'@example.com',
            'password' => 'password',
            'remember' => $remember,
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route($dashboard, absolute: false));
        $response->assertSessionHas('login_success');
        $this->get(route($dashboard))
            ->assertOk()
            ->assertSee('id="login-success-toast"', false)
            ->assertSee('Login berhasil');
        $this->get('/profile')->assertOk();
        $this->assertAuthenticated();
    }
}
