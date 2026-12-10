<?php

namespace Tests\Feature\Auth;

use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'kelas' => 'X-1',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard_siswa', absolute: false));
        $this->assertDatabaseHas('table_siswa', [
            'email' => 'test@example.com',
            'nama_lengkap' => 'Test User',
            'Asal Kelas' => 'X-1',
        ]);
        $this->get(route('dashboard_siswa'))->assertOk();
    }

    public function test_registered_student_can_log_in_and_cannot_choose_another_role(): void
    {
        $this->post('/register', [
            'name' => 'Registered Student',
            'email' => '  Student.Example@Example.com ',
            'kelas' => 'X RPL 1',
            'role' => 'admin',
            'password' => 'StudentPass123',
            'password_confirmation' => 'StudentPass123',
        ])->assertRedirect(route('dashboard_siswa', absolute: false));

        $student = DB::table('table_siswa')->where('email', 'student.example@example.com')->first();

        $this->assertNotNull($student);
        $this->assertSame('Registered Student', $student->nama_lengkap);
        $this->assertSame('X RPL 1', $student->{'Asal Kelas'});
        $this->assertTrue(Hash::check('StudentPass123', $student->password));
        $this->assertDatabaseMissing('users', ['email' => 'student.example@example.com']);

        $this->post('/logout')->assertRedirect('/login');
        $this->post('/login', [
            'email' => ' Student.Example@Example.com ',
            'password' => 'StudentPass123',
        ])->assertRedirect(route('dashboard_siswa', absolute: false));

        $this->assertAuthenticated();
        $this->get(route('dashboard_siswa'))->assertOk()->assertSee('Registered Student');
    }

    public function test_registration_rejects_emails_reserved_for_staff_accounts(): void
    {
        DB::table('table_guru_bp')->insert([
            'nama_lengkap' => 'Test Guru',
            'email' => 'staff@example.com',
            'password' => bcrypt('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->post('/register', [
            'name' => 'Test Student',
            'email' => 'staff@example.com',
            'kelas' => 'X-1',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('table_siswa', ['email' => 'staff@example.com']);
    }
}
