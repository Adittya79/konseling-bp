<?php

namespace Tests\Feature;

use App\Models\BookMandiri;
use App\Models\CatatanKonseling;
use App\Models\DaftarSiswaWalas;
use App\Models\GuruBp;
use App\Models\JadwalKonseling;
use App\Models\RoleAccount;
use App\Models\RujukanWalas;
use App\Models\siswa;
use App\Models\User;
use App\Models\Walas;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_account_can_login_and_is_redirected_to_its_dashboard(): void
    {
        User::create([
            'name' => 'Application Admin',
            'email' => 'admin@example.test',
            'password' => 'AdminPass12345',
            'role' => 'admin',
        ]);

        $this->post(route('login'), [
            'email' => 'admin@example.test',
            'password' => 'AdminPass12345',
        ])
            ->assertRedirect(route('admin.dashboard', absolute: false))
            ->assertSessionHas('login_success', 'Selamat datang, Application Admin!');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Application Admin')
            ->assertSee('id="login-success-toast"', false)
            ->assertSee('Login berhasil');
    }

    public function test_seeded_admin_account_is_marked_as_admin_and_can_login(): void
    {
        $this->seed(AdminSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin1@gmail.com',
            'role' => 'admin',
        ]);

        $this->post(route('login'), [
            'email' => 'admin1@gmail.com',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_admin_can_create_role_accounts_and_view_student_booking_names(): void
    {
        $admin = User::create([
            'name' => 'Application Admin',
            'email' => 'admin@example.test',
            'password' => 'AdminPass12345',
            'role' => 'admin',
        ]);
        $this->actingAs(RoleAccount::fromRole('admin', (object) $admin->getAttributes()));

        $this->post(route('admin.users.store'), [
            'nama_lengkap' => 'Admin Added Student',
            'email' => 'student@example.test',
            'password' => 'StudentPass123',
            'role' => 'siswa',
            'kelas' => 'XI-2',
        ])->assertRedirect();

        $student = siswa::where('email', 'student@example.test')->firstOrFail();
        $this->assertSame('XI-2', $student->{'Asal Kelas'});
        $this->assertTrue(Hash::check('StudentPass123', $student->password));

        BookMandiri::create([
            'id_siswa' => $student->id,
            'kategori' => 'individu',
            'alasan' => 'Membutuhkan bimbingan',
            'status' => 'pending',
        ]);
        $otherStudent = siswa::create([
            'nama_lengkap' => 'Unrelated Admin Search Student',
            'email' => 'unrelated-student@example.test',
            'password' => bcrypt('password'),
            'Asal Kelas' => 'XII-1',
        ]);
        BookMandiri::create([
            'id_siswa' => $otherStudent->id,
            'kategori' => 'karir',
            'alasan' => 'Unrelated appointment',
            'status' => 'pending',
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin Added Student')
            ->assertSee('Membutuhkan bimbingan')
            ->assertSee('student@example.test')
            ->assertDontSee($student->password);

        $this->get(route('admin.dashboard', [
            'user_search' => 'Admin Added Student',
            'booking_search' => 'No matching booking',
        ]))
            ->assertOk()
            ->assertSee('Admin Added Student')
            ->assertDontSee('Unrelated Admin Search Student');

        $this->get(route('admin.dashboard', ['booking_search' => 'Membutuhkan bimbingan']))
            ->assertOk()
            ->assertSee('Membutuhkan bimbingan')
            ->assertDontSee('Unrelated appointment');
    }

    public function test_admin_dashboard_lists_student_and_walas_submissions(): void
    {
        $admin = User::create([
            'name' => 'Submission Admin',
            'email' => 'submission-admin@example.test',
            'password' => 'AdminPass12345',
            'role' => 'admin',
        ]);
        $student = siswa::create([
            'nama_lengkap' => 'Student Submission',
            'email' => 'student-submission@example.test',
            'password' => bcrypt('password'),
            'Asal Kelas' => 'X-1',
        ]);
        BookMandiri::create([
            'id_siswa' => $student->id,
            'kategori' => 'individu',
            'alasan' => 'Alasan pengajuan siswa',
            'status' => 'pending',
        ]);
        $wali = Walas::create([
            'nama_lengkap' => 'Referral Wali',
            'email' => 'referral-wali@example.test',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        $rosterStudent = DaftarSiswaWalas::create([
            'id_walas' => $wali->id,
            'nama_siswa' => 'Referred Student',
            'kelas' => 'X-1',
            'no_hp_orang_tua' => '08123456789',
        ]);
        RujukanWalas::create([
            'id_walas' => $wali->id,
            'id_daftar_siswa_walas' => $rosterStudent->id,
            'alasan' => 'Alasan rujukan wali kelas',
            'status' => 'pending',
        ]);

        $this->actingAs(RoleAccount::fromRole('admin', (object) $admin->getAttributes()))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pengajuan Konseling Siswa & Wali Kelas')
            ->assertSee('Pengajuan siswa')
            ->assertSee('Rujukan wali kelas')
            ->assertSee('Alasan pengajuan siswa')
            ->assertSee('Alasan rujukan wali kelas');
    }

    public function test_admin_report_filters_completed_sessions_by_week_month_and_year(): void
    {
        $admin = User::create([
            'name' => 'Report Admin',
            'email' => 'report-admin@example.test',
            'password' => 'AdminPass12345',
            'role' => 'admin',
        ]);
        $teachers = [
            GuruBp::create([
                'nama_lengkap' => 'Report Teacher One',
                'email' => 'report-teacher-one@example.test',
                'password' => bcrypt('password'),
                'tingkat' => '10',
            ]),
            GuruBp::create([
                'nama_lengkap' => 'Report Teacher Two',
                'email' => 'report-teacher-two@example.test',
                'password' => bcrypt('password'),
                'tingkat' => '11',
            ]),
        ];
        $sessions = [
            [$teachers[0], '2026-12-09 10:00:00'],
            [$teachers[1], '2026-12-01 10:00:00'],
            [$teachers[0], '2026-11-30 10:00:00'],
            [$teachers[1], '2025-12-31 10:00:00'],
        ];

        foreach ($sessions as $index => [$teacher, $completedAt]) {
            $student = siswa::create([
                'nama_lengkap' => 'Report Student '.($index + 1),
                'email' => 'report-student-'.($index + 1).'@example.test',
                'password' => bcrypt('password'),
                'Asal Kelas' => 'X-'.($index + 1),
            ]);
            $booking = BookMandiri::create([
                'id_siswa' => $student->id,
                'kategori' => 'individu',
                'alasan' => 'Report test session '.($index + 1),
                'status' => 'approved',
            ]);
            $schedule = JadwalKonseling::create([
                'id_book_mandiri' => $booking->id,
                'id_guru_bp' => $teacher->id,
                'jadwal_konseling' => $completedAt,
                'selesai_pada' => $completedAt,
            ]);
            if ($index === 0) {
                CatatanKonseling::create([
                    'id_guru_bp' => $teacher->id,
                    'id_siswa' => $student->id,
                    'id_jadwal_konseling' => $schedule->id,
                    'catatan' => 'Detail lengkap catatan sesi',
                    'tingkat_masalah' => 'sedang',
                    'tindak_lanjut' => 'Jadwalkan evaluasi lanjutan',
                ]);
            }
        }

        $this->actingAs(RoleAccount::fromRole('admin', (object) $admin->getAttributes()));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.rekap_konseling'))
            ->assertDontSee('Total sesi selesai');

        $this->get(route('admin.rekap_konseling', [
            'report_period' => 'week',
            'report_date' => '2026-12-07',
        ]))
            ->assertOk()
            ->assertSee('Rekap Sesi Konseling Guru BP')
            ->assertViewHas('totalCompletedSessions', 1)
            ->assertViewHas('completedSessions', fn ($sessions): bool => $sessions->total() === 1)
            ->assertViewHas('teacherSummaries', fn ($summaries): bool => $summaries->count() === 1
                && $summaries->first()->guruBp->is($teachers[0]));

        $this->get(route('admin.rekap_konseling', [
            'report_period' => 'month',
            'report_date' => '2026-12-07',
        ]))
            ->assertOk()
            ->assertViewHas('totalCompletedSessions', 2);

        $this->get(route('admin.rekap_konseling', [
            'report_period' => 'year',
            'report_date' => '2026-12-07',
        ]))
            ->assertOk()
            ->assertViewHas('totalCompletedSessions', 3);

        $this->get(route('admin.rekap_konseling', [
            'report_period' => 'all',
            'report_date' => '2026-12-07',
        ]))
            ->assertOk()
            ->assertSee('Lihat detail rekap')
            ->assertSee('Detail lengkap catatan sesi')
            ->assertSee('Jadwalkan evaluasi lanjutan')
            ->assertViewHas('totalCompletedSessions', 4);

        $export = $this->get(route('admin.rekap_konseling.export', [
            'report_period' => 'week',
            'report_date' => '2026-12-07',
        ]));
        $export->assertOk();
        $this->assertStringContainsString(
            'attachment; filename=rekap-konseling-week-2026-12-07.csv',
            (string) $export->headers->get('content-disposition')
        );
        $csv = $export->streamedContent();
        $this->assertStringContainsString('Detail lengkap catatan sesi', $csv);
        $this->assertStringContainsString('Report Student 1', $csv);
        $this->assertStringNotContainsString('Report Student 3', $csv);
        $this->assertStringContainsString('Waktu selesai', $csv);

        $this->get(route('admin.rekap_konseling.export.pdf', [
            'report_period' => 'week',
            'report_date' => '2026-12-07',
        ]))
            ->assertOk()
            ->assertViewHas('completedSessions', fn ($sessions): bool => $sessions->count() === 1)
            ->assertSee('Detail lengkap catatan sesi')
            ->assertSee('window.print()', false);

        $firstSession = JadwalKonseling::where('selesai_pada', '2026-12-09 10:00:00')->firstOrFail();
        $singleCsvResponse = $this->get(route('admin.rekap_konseling.export.single.csv', $firstSession->id))
            ->assertOk();
        $singleCsv = $singleCsvResponse->streamedContent();
        $this->assertStringContainsString('Detail lengkap catatan sesi', $singleCsv);
        $this->assertStringNotContainsString('Report Student 2', $singleCsv);

        $this->get(route('admin.rekap_konseling.export.single.pdf', $firstSession->id))
            ->assertOk()
            ->assertViewHas('completedSessions', fn ($sessions): bool => $sessions->count() === 1)
            ->assertSee('Detail lengkap catatan sesi');

        $this->get(route('admin.rekap_konseling.export.single.csv', 999999))->assertNotFound();
    }

    public function test_non_admin_cannot_open_admin_dashboard_or_create_users(): void
    {
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Test Guru',
            'email' => 'guru@example.test',
            'password' => Hash::make('TeacherPass123'),
            'tingkat' => '10',
        ]);
        $this->actingAs(RoleAccount::fromRole('guru_bp', (object) $teacher->getAttributes()));

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.rekap_konseling.export'))->assertForbidden();
        $this->post(route('admin.users.store'), [])->assertForbidden();
    }

    public function test_admin_can_assign_a_grade_and_whatsapp_number_to_guru_bp_accounts(): void
    {
        $admin = User::create([
            'name' => 'Application Admin',
            'email' => 'admin@example.test',
            'password' => 'AdminPass12345',
            'role' => 'admin',
        ]);
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Guru Tingkat 10',
            'email' => 'guru@example.test',
            'password' => Hash::make('TeacherPass123'),
        ]);
        $this->actingAs(RoleAccount::fromRole('admin', (object) $admin->getAttributes()));

        $this->patch(route('admin.guru_bp.update', $teacher->id), [
            'tingkat' => '12',
            'no_wa' => '---',
        ])->assertSessionHasErrors('no_wa');

        $this->patch(route('admin.guru_bp.update', $teacher->id), [
            'tingkat' => '12',
            'no_wa' => '+62 812-3456-7890',
        ])->assertRedirect();

        $this->assertDatabaseHas($teacher->getTable(), [
            'id' => $teacher->id,
            'tingkat' => '12',
            'no_wa' => '+62 812-3456-7890',
        ]);

        $this->post(route('admin.users.store'), [
            'nama_lengkap' => 'Guru Tingkat 11',
            'email' => 'guru11@example.test',
            'password' => 'TeacherPass123',
            'role' => 'guru_bp',
            'tingkat' => '11',
            'no_wa' => '081234567890',
        ])->assertRedirect();

        $this->assertDatabaseHas($teacher->getTable(), [
            'email' => 'guru11@example.test',
            'tingkat' => '11',
            'no_wa' => '081234567890',
        ]);
    }

    public function test_admin_can_edit_and_delete_accounts_and_see_guru_bp_grade(): void
    {
        $admin = User::create([
            'name' => 'Account Admin',
            'email' => 'account-admin@example.test',
            'password' => Hash::make('AdminPass12345'),
            'role' => 'admin',
        ]);
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Account Teacher',
            'email' => 'account-teacher@example.test',
            'password' => Hash::make('TeacherPass123'),
            'tingkat' => '10',
            'no_wa' => '081234567890',
        ]);
        $wali = Walas::create([
            'nama_lengkap' => 'Account Wali',
            'email' => 'account-wali@example.test',
            'password' => Hash::make('WaliPass123'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        $this->actingAs(RoleAccount::fromRole('admin', (object) $admin->getAttributes()));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tingkat 10');

        $this->patch(route('admin.users.update', ['role' => 'wali_kelas', 'id' => $wali->id]), [
            'nama_lengkap' => 'Edited Wali',
            'email' => 'edited-wali@example.test',
            'kelas' => 'XI-2',
        ])->assertRedirect();

        $updatedWali = Walas::findOrFail($wali->id);
        $this->assertSame('Edited Wali', $updatedWali->nama_lengkap);
        $this->assertSame('edited-wali@example.test', $updatedWali->email);
        $this->assertSame('XI-2', $updatedWali->kelas_yang_diwalikelasi);

        $this->patch(route('admin.users.update', ['role' => 'guru_bp', 'id' => $teacher->id]), [
            'nama_lengkap' => 'Edited Teacher',
            'email' => 'edited-teacher@example.test',
            'tingkat' => '12',
            'no_wa' => '081298765432',
            'password' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas($teacher->getTable(), [
            'id' => $teacher->id,
            'nama_lengkap' => 'Edited Teacher',
            'tingkat' => '12',
            'no_wa' => '081298765432',
        ]);

        $this->delete(route('admin.users.destroy', ['role' => 'guru_bp', 'id' => $teacher->id]))
            ->assertRedirect();
        $this->assertDatabaseMissing($teacher->getTable(), ['id' => $teacher->id]);

        $this->delete(route('admin.users.destroy', ['role' => 'admin', 'id' => $admin->id]))
            ->assertSessionHasErrors('account');
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin']);
    }
}
