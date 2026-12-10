<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WalasLoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['session.driver' => 'database']);

        Schema::create('table_guru_bp', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('tingkat', 2)->nullable();
            $table->string('no_wa', 50)->nullable();
        });

        Schema::create('table_walas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('Kelas Yang Di Walikelasi');
        });

        Schema::create('table_siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('Asal Kelas');
        });

        Schema::create('table_kontak_walas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_walas');
            $table->string('nama_siswa');
            $table->string('kelas');
            $table->string('no_hp');
            $table->string('email')->nullable();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('table_book_mandiri', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_siswa');
            $table->string('status');
        });

        Schema::create('table_catatan_konseling', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_guru_bp');
            $table->unsignedBigInteger('id_siswa');
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('table_rujukan_walas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_walas');
            $table->unsignedBigInteger('id_daftar_siswa_walas')->nullable();
            $table->string('no_wa', 50)->nullable();
            $table->text('alasan');
            $table->string('status', 20)->default('pending');
            $table->string('nama_walas_pengirim')->nullable();
            $table->string('kelas_walas_pengirim', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('table_jadwal_konseling', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_book_mandiri')->nullable()->unique();
            $table->unsignedBigInteger('id_rujukan_walas')->nullable()->unique();
            $table->dateTime('jadwal_diajukan')->nullable();
            $table->unsignedBigInteger('id_guru_bp')->nullable();
            $table->dateTime('jadwal_konseling')->nullable();
            $table->timestamps();
        });

        DB::table('table_walas')->insert([
            'nama_lengkap' => 'Wali Kelas',
            'email' => 'walas@example.test',
            'password' => Hash::make('password123'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
    }

    public function test_walas_remains_authenticated_after_login_redirect(): void
    {
        $response = $this->post('/login', [
            'email' => 'walas@example.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/walas/dashboard_walas')
            ->assertSessionHas('login_success', 'Selamat datang, Wali Kelas!');
        $this->assertDatabaseHas('sessions', ['user_id' => 'wali_kelas:1']);

        $this->get('/walas/dashboard_walas')
            ->assertOk()
            ->assertSee('id="login-success-toast"', false)
            ->assertSee('text-green-600', false);
    }
}
