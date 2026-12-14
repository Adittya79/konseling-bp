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
use App\Models\Walas;
use App\Services\SchoolGradeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\Feature\Auth\CreatesStudentAccount;
use Tests\TestCase;

class RoleRoutesTest extends TestCase
{
    use CreatesStudentAccount;
    use RefreshDatabase;

    public function test_school_class_names_are_mapped_to_their_grade_levels(): void
    {
        $this->assertSame('10', SchoolGradeService::fromClass('X RPL 2'));
        $this->assertSame('11', SchoolGradeService::fromClass('XI RPL 2'));
        $this->assertSame('12', SchoolGradeService::fromClass('XII RPL 2'));
        $this->assertSame('12', SchoolGradeService::fromClass('12 RPL 2'));
        $this->assertNull(SchoolGradeService::fromClass('RPL 2'));
    }

    public function test_student_can_submit_a_counseling_booking(): void
    {
        $student = $this->createStudentAccount();
        GuruBp::create([
            'nama_lengkap' => 'Guru Tingkat 10',
            'email' => 'guru-10@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
            'no_wa' => '08123456789',
        ]);

        $this->actingAs($student)
            ->get(route('buat_konseling'))
            ->assertOk()
            ->assertSee('datetime-local')
            ->assertSee('tingkat 10');

        $this->actingAs($student)
            ->post(route('store_konseling'), [
                'kategori' => 'individu',
                'no_wa' => '08123456789',
                'alasan' => 'Membutuhkan bimbingan',
                'jadwal_diajukan' => now()->addDay()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('dashboard_siswa'));

        $this->assertDatabaseHas('table_book_mandiri', [
            'id_siswa' => $student->getKey(),
            'kategori' => 'individu',
            'no_wa' => '08123456789',
            'alasan' => 'Membutuhkan bimbingan',
        ]);
        $this->assertDatabaseHas('table_jadwal_konseling', [
            'id_book_mandiri' => BookMandiri::firstOrFail()->id,
            'jadwal_konseling' => null,
        ]);

        $this->assertDatabaseHas('table_siswa', [
            'id' => $student->getKey(),
            'no_wa' => '08123456789',
        ]);

        $this->get(route('dashboard_siswa'))
            ->assertOk()
            ->assertSee('id="pengajuan-whatsapp-modal"', false)
            ->assertSee('Pengajuan berhasil dikirim')
            ->assertSee('Chat Guru Tingkat 10 via WhatsApp')
            ->assertSee('href="https://wa.me/628123456789?text=', false)
            ->assertSee('Assalamu%27alaikum', false)
            ->assertSee('Konseling+Individu', false)
            ->assertSee('Mohon+bantuannya', false)
            ->assertSee('Membutuhkan bimbingan')
            ->assertSee('Individu');

        $this->get(route('dashboard_siswa'))
            ->assertOk()
            ->assertDontSee('id="pengajuan-whatsapp-modal"', false);

        $otherBooking = BookMandiri::create([
            'id_siswa' => $student->getKey(),
            'kategori' => 'karir',
            'alasan' => 'Explore career options',
            'status' => 'pending',
        ]);
        JadwalKonseling::create([
            'id_book_mandiri' => $otherBooking->id,
            'jadwal_diajukan' => now()->addDays(2),
        ]);

        $this->get(route('dashboard_siswa', ['search' => 'Explore career']))
            ->assertOk()
            ->assertSee('Explore career options')
            ->assertDontSee('Membutuhkan bimbingan')
            ->assertSee('name="search" value="Explore career"', false);
    }

    public function test_guru_bp_confirms_student_request_with_a_schedule(): void
    {
        $student = $this->createStudentAccount();
        $requestedSchedule = now()->addDays(2)->startOfHour();
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Test Guru',
            'email' => 'guru-jadwal@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
            'no_wa' => '08123456789',
        ]);
        $this->actingAs($student)
            ->post(route('store_konseling'), [
                'kategori' => 'individu',
                'no_wa' => '08123456789',
                'alasan' => 'Membutuhkan jadwal konseling',
                'jadwal_diajukan' => $requestedSchedule->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('dashboard_siswa'));

        $booking = BookMandiri::firstOrFail();
        $teacherAccount = RoleAccount::fromRole('guru_bp', (object) $teacher->getAttributes());
        $schedule = now()->addDays(3)->startOfHour();

        $this->actingAs($teacherAccount)
            ->patch(route('update_status_book', $booking->id), [
                'status' => 'approved',
                'jadwal_konseling' => $schedule->format('Y-m-d\TH:i'),
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('table_book_mandiri', [
            'id' => $booking->id,
            'status' => 'approved',
            'no_wa' => '08123456789',
        ]);
        $this->assertDatabaseHas('table_jadwal_konseling', [
            'id_book_mandiri' => $booking->id,
            'jadwal_diajukan' => $requestedSchedule->format('Y-m-d H:i:s'),
            'jadwal_konseling' => $schedule->format('Y-m-d H:i:s'),
            'id_guru_bp' => $teacher->id,
        ]);
    }

    public function test_requests_are_routed_by_student_grade_and_claimed_by_first_teacher_to_confirm(): void
    {
        $student = siswa::create([
            'nama_lengkap' => 'Student Grade Eleven',
            'email' => 'grade-eleven@example.com',
            'password' => bcrypt('password'),
            'Asal Kelas' => 'XI RPL 2',
        ]);
        $teacherOne = GuruBp::create([
            'nama_lengkap' => 'Guru BP Sebelas A',
            'email' => 'guru11a@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '11',
            'no_wa' => '081111111111',
        ]);
        $teacherTwo = GuruBp::create([
            'nama_lengkap' => 'Guru BP Sebelas B',
            'email' => 'guru11b@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '11',
            'no_wa' => '082222222222',
        ]);
        $teacherTen = GuruBp::create([
            'nama_lengkap' => 'Guru BP Sepuluh',
            'email' => 'guru10@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
        ]);

        $this->actingAs(RoleAccount::fromRole('siswa', (object) $student->getAttributes()))
            ->post(route('store_konseling'), [
                'kategori' => 'individu',
                'no_wa' => '08123456789',
                'alasan' => 'Perlu konseling tingkat sebelas',
                'jadwal_diajukan' => now()->addDays(3)->startOfHour()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('dashboard_siswa'));

        $booking = BookMandiri::firstOrFail();
        $this->actingAs(RoleAccount::fromRole('guru_bp', (object) $teacherOne->getAttributes()))
            ->get(route('inbox'))
            ->assertSee('Student Grade Eleven');
        $this->actingAs(RoleAccount::fromRole('guru_bp', (object) $teacherTwo->getAttributes()))
            ->get(route('inbox'))
            ->assertSee('Student Grade Eleven');
        $this->actingAs(RoleAccount::fromRole('guru_bp', (object) $teacherTen->getAttributes()))
            ->get(route('inbox'))
            ->assertDontSee('Student Grade Eleven');

        $newSchedule = now()->addDays(5)->startOfHour();
        $this->actingAs(RoleAccount::fromRole('guru_bp', (object) $teacherOne->getAttributes()))
            ->patch(route('update_status_book', $booking->id), [
                'status' => 'approved',
                'jadwal_konseling' => $newSchedule->format('Y-m-d\TH:i'),
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('table_jadwal_konseling', [
            'id_book_mandiri' => $booking->id,
            'id_guru_bp' => $teacherOne->id,
            'jadwal_konseling' => $newSchedule->format('Y-m-d H:i:s'),
        ]);

        $this->actingAs(RoleAccount::fromRole('guru_bp', (object) $teacherTwo->getAttributes()))
            ->get(route('inbox'))
            ->assertDontSee('Student Grade Eleven');
        $this->patch(route('update_status_book', $booking->id), [
            'status' => 'approved',
            'jadwal_konseling' => now()->addDays(7)->startOfHour()->format('Y-m-d\TH:i'),
        ])->assertStatus(409);

        $rescheduled = now()->addDays(6)->startOfHour();
        $this->actingAs(RoleAccount::fromRole('guru_bp', (object) $teacherOne->getAttributes()))
            ->patch(route('update_status_book', $booking->id), [
                'status' => 'approved',
                'jadwal_konseling' => $rescheduled->format('Y-m-d\TH:i'),
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('table_jadwal_konseling', [
            'id_book_mandiri' => $booking->id,
            'id_guru_bp' => $teacherOne->id,
            'jadwal_konseling' => $rescheduled->format('Y-m-d H:i:s'),
        ]);
    }

    public function test_guru_bp_manually_completes_an_offline_session_before_it_is_archived(): void
    {
        $student = siswa::create([
            'nama_lengkap' => 'Past Appointment Student',
            'email' => 'past-student@example.com',
            'password' => bcrypt('password'),
            'Asal Kelas' => 'X-1',
            'no_wa' => '08123456789',
        ]);
        $booking = BookMandiri::create([
            'id_siswa' => $student->id,
            'kategori' => 'individu',
            'no_wa' => '08123456789',
            'alasan' => 'Jadwal lama yang tetap tersimpan',
            'status' => 'approved',
        ]);
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Test Guru',
            'email' => 'guru-arsip@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
        ]);
        $schedule = JadwalKonseling::create([
            'id_book_mandiri' => $booking->id,
            'jadwal_konseling' => now()->subHour(),
            'id_guru_bp' => $teacher->id,
        ]);
        $teacherAccount = RoleAccount::fromRole('guru_bp', (object) $teacher->getAttributes());

        $this->actingAs($teacherAccount)
            ->get(route('inbox'))
            ->assertOk()
            ->assertSee('Past Appointment Student')
            ->assertSee('Tandai Sesi Selesai');

        $this->post(route('store_catatan_konseling'), [
            'target_siswa' => 'siswa:'.$student->id,
            'id_jadwal_konseling' => $schedule->id,
            'catatan' => 'Catatan sebelum status selesai',
            'tingkat_masalah' => 'sedang',
        ])->assertSessionHasErrors('id_jadwal_konseling');

        $this->post(route('complete_counseling_session', $schedule->id))
            ->assertRedirect(route('catatan_konseling', [
                'target_siswa' => 'siswa:'.$student->id,
                'id_jadwal_konseling' => $schedule->id,
            ]));

        $this->assertNotNull($schedule->fresh()->selesai_pada);
        $this->get(route('inbox'))
            ->assertOk()
            ->assertDontSee('Past Appointment Student');
        $this->get(route('catatan_konseling', [
            'target_siswa' => 'siswa:'.$student->id,
            'id_jadwal_konseling' => $schedule->id,
        ]))
            ->assertOk()
            ->assertSee('Past Appointment Student - X-1 (Akun siswa)')
            ->assertSee('value="siswa:'.$student->id.'" selected', false)
            ->assertSee('value="'.$schedule->id.'" selected', false);

        $this->assertDatabaseHas('table_book_mandiri', [
            'id' => $booking->id,
            'status' => 'approved',
            'alasan' => 'Jadwal lama yang tetap tersimpan',
        ]);

        $this->actingAs(RoleAccount::fromRole('siswa', (object) $student->getAttributes()))
            ->get(route('dashboard_siswa'))
            ->assertOk()
            ->assertSee('Sesi selesai');
    }

    public function test_approved_booking_without_a_schedule_remains_available_to_schedule(): void
    {
        $student = siswa::create([
            'nama_lengkap' => 'Approved Without Schedule',
            'email' => 'no-schedule@example.com',
            'password' => bcrypt('password'),
            'Asal Kelas' => 'X-1',
        ]);
        BookMandiri::create([
            'id_siswa' => $student->id,
            'kategori' => 'individu',
            'alasan' => 'Minta dijadwalkan',
            'status' => 'approved',
        ]);
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Test Guru',
            'email' => 'guru-no-schedule@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
        ]);
        $teacherAccount = RoleAccount::fromRole('guru_bp', (object) $teacher->getAttributes());

        $this->actingAs($teacherAccount)
            ->get(route('inbox'))
            ->assertOk()
            ->assertSee('Approved Without Schedule')
            ->assertSee('Diterima - Belum Dijadwalkan')
            ->assertSee('Konfirmasi &amp; Ambil Tanggung Jawab', false);
    }

    public function test_guru_bp_can_save_a_counseling_note(): void
    {
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Test Guru',
            'email' => 'guru@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
        ]);
        $student = siswa::create([
            'nama_lengkap' => 'Test Student',
            'email' => 'siswa@example.com',
            'password' => bcrypt('password'),
            'Asal Kelas' => 'X-1',
        ]);
        $booking = BookMandiri::create([
            'id_siswa' => $student->id,
            'kategori' => 'individu',
            'alasan' => 'Sesi konseling',
            'status' => 'approved',
        ]);
        $schedule = JadwalKonseling::create([
            'id_book_mandiri' => $booking->id,
            'jadwal_konseling' => now()->subHour(),
            'id_guru_bp' => $teacher->id,
        ]);
        $account = RoleAccount::fromRole('guru_bp', (object) $teacher->getAttributes());

        $this->actingAs($account)
            ->post(route('complete_counseling_session', $schedule->id))
            ->assertRedirect(route('catatan_konseling', [
                'target_siswa' => 'siswa:'.$student->id,
                'id_jadwal_konseling' => $schedule->id,
            ]));

        $this->actingAs($account)
            ->get(route('rekap_konseling'))
            ->assertOk()
            ->assertSee('href="'.route('catatan_konseling').'"', false)
            ->assertSee('+ Tambah Catatan Baru')
            ->assertDontSee('name="target_siswa"', false);

        $this->get(route('catatan_konseling'))
            ->assertOk()
            ->assertSee('Test Student - X-1 (Akun siswa)')
            ->assertSee('id="student-search"', false)
            ->assertSee('name="target_siswa"', false)
            ->assertSee('name="tingkat_masalah"', false)
            ->assertSee('name="catatan"', false)
            ->assertSee('name="tindak_lanjut"', false);

        $this->post(route('store_catatan_konseling'), [
            'target_siswa' => 'siswa:'.$student->id,
            'id_jadwal_konseling' => $schedule->id,
            'catatan' => 'Membutuhkan bimbingan',
            'tingkat_masalah' => 'sedang',
            'tindak_lanjut' => 'Jadwalkan sesi',
        ])
            ->assertRedirect(route('catatan_konseling'));

        $this->assertDatabaseHas('table_catatan_konseling', [
            'id_guru_bp' => $teacher->id,
            'id_siswa' => $student->id,
            'id_jadwal_konseling' => $schedule->id,
            'catatan' => 'Membutuhkan bimbingan',
        ]);
        $otherStudent = siswa::create([
            'nama_lengkap' => 'Other Note Student',
            'email' => 'other-note@example.com',
            'password' => bcrypt('password'),
            'Asal Kelas' => 'X-1',
        ]);
        CatatanKonseling::create([
            'id_guru_bp' => $teacher->id,
            'id_siswa' => $otherStudent->id,
            'catatan' => 'Unrelated note content',
            'tingkat_masalah' => 'rendah',
        ]);
        $this->get(route('catatan_konseling'))
            ->assertOk()
            ->assertSee('Catatan sesi konseling berhasil disimpan.');
        $this->get(route('rekap_konseling'))
            ->assertOk()
            ->assertSee('Membutuhkan bimbingan');
        $this->get(route('rekap_konseling', ['search' => 'Membutuhkan bimbingan']))
            ->assertOk()
            ->assertSee('Membutuhkan bimbingan')
            ->assertDontSee('Unrelated note content');

        $this->get(route('dashboard_bk'))
            ->assertOk()
            ->assertSee('Membutuhkan bimbingan')
            ->assertSee('Test Student');
        $this->get(route('dashboard_bk', ['search' => 'Membutuhkan bimbingan']))
            ->assertOk()
            ->assertSee('Membutuhkan bimbingan')
            ->assertDontSee('Unrelated note content');

        $otherTeacher = GuruBp::create([
            'nama_lengkap' => 'Guru Tingkat 10 Lain',
            'email' => 'guru-lain@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
        ]);
        $this->actingAs(RoleAccount::fromRole('guru_bp', (object) $otherTeacher->getAttributes()))
            ->get(route('catatan_konseling'))
            ->assertOk()
            ->assertDontSee('Membutuhkan bimbingan')
            ->assertSee('Test Student - X-1 (Akun siswa)');
    }

    public function test_guru_bp_rekap_filters_notes_by_week_month_and_year(): void
    {
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Period Report Teacher',
            'email' => 'period-report-teacher@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
        ]);
        $completedDates = [
            '2026-12-09 10:00:00',
            '2026-12-01 10:00:00',
            '2026-11-30 10:00:00',
            '2025-12-31 10:00:00',
        ];
        $wali = Walas::create([
            'nama_lengkap' => 'Report Referral Wali',
            'email' => 'report-referral-wali@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);

        foreach ($completedDates as $index => $completedAt) {
            if ($index === 0) {
                $student = DaftarSiswaWalas::create([
                    'id_walas' => $wali->id,
                    'nama_siswa' => 'Period Referral Student',
                    'kelas' => 'X-1',
                    'no_hp_orang_tua' => '08123456789',
                ]);
                $referral = RujukanWalas::create([
                    'id_walas' => $wali->id,
                    'id_daftar_siswa_walas' => $student->id,
                    'alasan' => 'Report referral reason',
                    'status' => 'approved',
                    'nama_walas_pengirim' => $wali->nama_lengkap,
                    'kelas_walas_pengirim' => 'X-1',
                ]);
                $schedule = JadwalKonseling::create([
                    'id_rujukan_walas' => $referral->id,
                    'id_guru_bp' => $teacher->id,
                    'jadwal_konseling' => $completedAt,
                    'selesai_pada' => $completedAt,
                ]);
                $noteStudent = ['id_daftar_siswa_walas' => $student->id];
            } else {
                $student = siswa::create([
                    'nama_lengkap' => 'Period Student '.($index + 1),
                    'email' => 'period-student-'.($index + 1).'@example.com',
                    'password' => bcrypt('password'),
                    'Asal Kelas' => 'X-1',
                ]);
                $booking = BookMandiri::create([
                    'id_siswa' => $student->id,
                    'kategori' => 'individu',
                    'alasan' => 'Period report session '.($index + 1),
                    'status' => 'approved',
                ]);
                $schedule = JadwalKonseling::create([
                    'id_book_mandiri' => $booking->id,
                    'id_guru_bp' => $teacher->id,
                    'jadwal_konseling' => $completedAt,
                    'selesai_pada' => $completedAt,
                ]);
                $noteStudent = ['id_siswa' => $student->id];
            }

            CatatanKonseling::create([
                'id_guru_bp' => $teacher->id,
                'id_jadwal_konseling' => $schedule->id,
                'catatan' => 'Period report note '.($index + 1),
                'tingkat_masalah' => 'rendah',
            ] + $noteStudent);
        }

        $account = RoleAccount::fromRole('guru_bp', (object) $teacher->getAttributes());
        $this->actingAs($account);

        $this->get(route('rekap_konseling', ['period' => 'week', 'date' => '2026-12-07']))
            ->assertOk()
            ->assertViewHas('rekaplist', fn ($notes): bool => $notes->total() === 1)
            ->assertSee('Period report note 1')
            ->assertSee('Report referral reason')
            ->assertDontSee('Period report note 2');

        $this->get(route('rekap_konseling', ['period' => 'month', 'date' => '2026-12-07']))
            ->assertOk()
            ->assertViewHas('rekaplist', fn ($notes): bool => $notes->total() === 2);

        $this->get(route('rekap_konseling', ['period' => 'year', 'date' => '2026-12-07']))
            ->assertOk()
            ->assertViewHas('rekaplist', fn ($notes): bool => $notes->total() === 3);

        $this->get(route('rekap_konseling', ['period' => 'all', 'date' => '2026-12-07']))
            ->assertOk()
            ->assertViewHas('rekaplist', fn ($notes): bool => $notes->total() === 4);

        $csvResponse = $this->get(route('rekap_konseling.export.csv', [
            'period' => 'week',
            'date' => '2026-12-07',
        ]));
        $csvResponse->assertOk();
        $csv = $csvResponse->streamedContent();
        $this->assertStringContainsString('Period report note 1', $csv);
        $this->assertStringContainsString('Report referral reason', $csv);
        $this->assertStringNotContainsString('Period report note 2', $csv);

        $this->get(route('rekap_konseling.export.pdf', [
            'period' => 'week',
            'date' => '2026-12-07',
        ]))
            ->assertOk()
            ->assertViewHas('rekaplist', fn ($notes): bool => $notes->count() === 1)
            ->assertSee('Period report note 1')
            ->assertSee('window.print()', false);

        $firstNote = CatatanKonseling::where('id_guru_bp', $teacher->id)->firstOrFail();
        $singleCsvResponse = $this->get(route('rekap_konseling.export.single.csv', $firstNote->id))
            ->assertOk();
        $singleCsv = $singleCsvResponse->streamedContent();
        $this->assertStringContainsString('Period report note 1', $singleCsv);
        $this->assertStringNotContainsString('Period report note 2', $singleCsv);

        $this->get(route('rekap_konseling.export.single.pdf', $firstNote->id))
            ->assertOk()
            ->assertViewHas('rekaplist', fn ($notes): bool => $notes->count() === 1)
            ->assertSee('Detail Catatan Konseling')
            ->assertSee('Period report note 1')
            ->assertSee('Report referral reason');

        $otherTeacher = GuruBp::create([
            'nama_lengkap' => 'Other Period Teacher',
            'email' => 'other-period-teacher@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
        ]);
        $otherCsv = $this->actingAs(RoleAccount::fromRole('guru_bp', (object) $otherTeacher->getAttributes()))
            ->get(route('rekap_konseling.export.csv'))
            ->assertOk()
            ->streamedContent();
        $this->assertStringNotContainsString('Period report note 1', $otherCsv);
        $this->get(route('rekap_konseling.export.single.csv', $firstNote->id))->assertNotFound();
        $this->get(route('rekap_konseling.export.single.pdf', $firstNote->id))->assertNotFound();
    }

    public function test_guru_bp_can_add_documentation_without_a_scheduled_session(): void
    {
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Test Guru',
            'email' => 'guru@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
        ]);
        $wali = Walas::create([
            'nama_lengkap' => 'Test Wali',
            'email' => 'wali@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        $student = DaftarSiswaWalas::create([
            'id_walas' => $wali->id,
            'nama_siswa' => 'Roster Student',
            'kelas' => 'X-1',
            'no_hp_orang_tua' => '08123456789',
        ]);

        $this->actingAs(RoleAccount::fromRole('guru_bp', (object) $teacher->getAttributes()))
            ->get(route('catatan_konseling'))
            ->assertOk()
            ->assertSee('Roster Student - X-1 (Daftar siswa wali kelas)');

        $this->post(route('store_catatan_konseling'), [
            'target_siswa' => 'roster:'.$student->id,
            'catatan' => 'Dokumentasi konseling mandiri',
            'tingkat_masalah' => 'rendah',
            'tindak_lanjut' => 'Pantau perkembangan siswa',
        ])
            ->assertRedirect(route('catatan_konseling'));

        $this->assertDatabaseHas('table_catatan_konseling', [
            'id_guru_bp' => $teacher->id,
            'id_siswa' => null,
            'id_daftar_siswa_walas' => $student->id,
            'id_jadwal_konseling' => null,
            'catatan' => 'Dokumentasi konseling mandiri',
            'tingkat_masalah' => 'rendah',
            'tindak_lanjut' => 'Pantau perkembangan siswa',
        ]);

        $this->get(route('rekap_konseling'))
            ->assertOk()
            ->assertSee('Alasan Pengajuan / Rujukan')
            ->assertSee('Catatan mandiri')
            ->assertSee('data-reason="-"', false)
            ->assertSee('Detail')
            ->assertSee('data-note-detail', false)
            ->assertSee('data-note="Dokumentasi konseling mandiri"', false)
            ->assertSee('data-type="Catatan mandiri"', false)
            ->assertSee('id="note-detail-dialog"', false)
            ->assertSee('Detail Catatan Konseling');
    }

    public function test_wali_kelas_can_create_a_student_referral(): void
    {
        $wali = Walas::create([
            'nama_lengkap' => 'Test Wali',
            'email' => 'wali@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        $student = DaftarSiswaWalas::create([
            'id_walas' => $wali->id,
            'nama_siswa' => 'Test Student',
            'kelas' => 'X-1',
            'no_hp_siswa' => '08123456789',
            'no_hp_orang_tua' => '08234567890',
        ]);
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Test Guru BP',
            'email' => 'guru@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
            'no_wa' => '08123456789',
        ]);
        $account = RoleAccount::fromRole('wali_kelas', (object) $wali->getAttributes());

        $this->actingAs($account)
            ->get(route('walas.buat_rujukan'))
            ->assertOk()
            ->assertSee('id="no_hp_siswa"', false)
            ->assertSee('id="no_hp_orang_tua"', false)
            ->assertSee('readonly', false)
            ->assertSee('data-no-hp-siswa="08123456789"', false)
            ->assertSee('data-no-hp-orang-tua="08234567890"', false);

        $requestedSchedule = now()->addDays(2)->startOfHour();
        $this->post(route('walas.store_rujukan'), [
            'id_daftar_siswa_walas' => $student->id,
            'no_wa' => '08999999999',
            'alasan' => 'Perlu pendampingan',
            'jadwal_diajukan' => $requestedSchedule->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('walas.dashboard_walas'));

        $this->assertDatabaseHas('table_rujukan_walas', [
            'id_walas' => $wali->id,
            'id_daftar_siswa_walas' => $student->id,
            'no_wa' => '08123456789',
            'no_hp_siswa' => '08123456789',
            'no_hp_orang_tua' => '08234567890',
            'nama_walas_pengirim' => 'Test Wali',
            'kelas_walas_pengirim' => 'X-1',
            'alasan' => 'Perlu pendampingan',
        ]);

        $this->get(route('walas.dashboard_walas'))
            ->assertOk()
            ->assertSee('Perlu pendampingan')
            ->assertSee('Test Student')
            ->assertSee('Chat Test Guru BP via WhatsApp');

        $teacherAccount = RoleAccount::fromRole('guru_bp', (object) $teacher->getAttributes());

        $this->actingAs($teacherAccount)
            ->get(route('inbox'))
            ->assertOk()
            ->assertSee('Test Student')
            ->assertSee('X-1')
            ->assertSee('08123456789')
            ->assertSee('08234567890')
            ->assertSee('Siswa:')
            ->assertSee('Orang Tua:')
            ->assertSee('Perlu pendampingan');

        $schedule = now()->addDays(4)->startOfHour();
        $this->post(route('update_status_referral', RujukanWalas::firstOrFail()->id), [
            'status' => 'approved',
            'jadwal_konseling' => $schedule->format('Y-m-d\TH:i'),
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('table_rujukan_walas', [
            'id' => RujukanWalas::firstOrFail()->id,
            'status' => 'approved',
            'nama_walas_pengirim' => 'Test Wali',
            'kelas_walas_pengirim' => 'X-1',
        ]);
        $this->assertDatabaseHas('table_jadwal_konseling', [
            'id_rujukan_walas' => RujukanWalas::firstOrFail()->id,
            'jadwal_diajukan' => $requestedSchedule->format('Y-m-d H:i:s'),
            'jadwal_konseling' => $schedule->format('Y-m-d H:i:s'),
            'id_guru_bp' => $teacher->id,
        ]);

        $this->get(route('inbox'))
            ->assertOk()
            ->assertSee('Jadwal Disetujui')
            ->assertSee('Test Wali')
            ->assertSee('X-1');

        JadwalKonseling::where('id_rujukan_walas', RujukanWalas::firstOrFail()->id)
            ->update(['jadwal_konseling' => now()->subMinute()]);
        $referralScheduleId = JadwalKonseling::where(
            'id_rujukan_walas',
            RujukanWalas::firstOrFail()->id
        )->value('id');
        $this->post(route('complete_counseling_session', $referralScheduleId))
            ->assertRedirect(route('catatan_konseling', [
                'target_siswa' => 'roster:'.$student->id,
                'id_jadwal_konseling' => $referralScheduleId,
            ]));

        $this->post(route('store_catatan_konseling'), [
            'target_siswa' => 'roster:'.$student->id,
            'id_jadwal_konseling' => $referralScheduleId,
            'catatan' => 'Catatan sesi dari rujukan',
            'tingkat_masalah' => 'sedang',
        ])->assertRedirect(route('catatan_konseling'));

        $this->assertDatabaseHas('table_catatan_konseling', [
            'id_guru_bp' => $teacher->id,
            'id_siswa' => null,
            'id_daftar_siswa_walas' => $student->id,
            'catatan' => 'Catatan sesi dari rujukan',
        ]);
        $this->actingAs(RoleAccount::fromRole('wali_kelas', (object) $wali->getAttributes()))
            ->get(route('walas.dashboard_walas'))
            ->assertOk()
            ->assertSee('Sesi selesai');

        $referralColumns = Schema::getColumnListing(
            (new RujukanWalas)->getTable()
        );
        $this->assertContains('id_daftar_siswa_walas', $referralColumns);
        $this->assertContains('no_hp_siswa', $referralColumns);
        $this->assertContains('no_hp_orang_tua', $referralColumns);
        $this->assertContains('nama_walas_pengirim', $referralColumns);
        $this->assertContains('kelas_walas_pengirim', $referralColumns);
        $this->assertNotContains('id_siswa', $referralColumns);
        $this->assertNotContains('tanggal_rujukan', $referralColumns);
        $this->assertNotContains('jadwal_konseling', $referralColumns);
    }

    public function test_wali_cannot_refer_a_student_from_another_walis_roster(): void
    {
        $wali = Walas::create([
            'nama_lengkap' => 'Wali Pertama',
            'email' => 'wali-pertama@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        $waliLain = Walas::create([
            'nama_lengkap' => 'Wali Kedua',
            'email' => 'wali-kedua@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        $siswaWaliLain = DaftarSiswaWalas::create([
            'id_walas' => $waliLain->id,
            'nama_siswa' => 'Siswa Wali Lain',
            'kelas' => 'X-1',
            'no_hp_orang_tua' => '08123456789',
        ]);
        $account = RoleAccount::fromRole('wali_kelas', (object) $wali->getAttributes());

        $this->actingAs($account)
            ->post(route('walas.store_rujukan'), [
                'id_daftar_siswa_walas' => $siswaWaliLain->id,
                'alasan' => 'Perlu pendampingan',
            ])
            ->assertSessionHasErrors('id_daftar_siswa_walas');

        $this->assertDatabaseMissing('table_rujukan_walas', [
            'id_walas' => $wali->id,
        ]);
    }

    public function test_wali_can_delete_only_students_in_its_roster(): void
    {
        $wali = Walas::create([
            'nama_lengkap' => 'Roster Owner',
            'email' => 'roster-owner@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        $student = DaftarSiswaWalas::create([
            'id_walas' => $wali->id,
            'nama_siswa' => 'Roster Student',
            'kelas' => 'X-1',
            'no_hp_siswa' => '08111111111',
            'no_hp_orang_tua' => '08222222222',
            'nis' => 'X1001',
        ]);
        $otherWali = Walas::create([
            'nama_lengkap' => 'Other Owner',
            'email' => 'other-owner@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-2',
        ]);
        $otherStudent = DaftarSiswaWalas::create([
            'id_walas' => $otherWali->id,
            'nama_siswa' => 'Other Owner Student',
            'kelas' => 'X-2',
            'no_hp_siswa' => '08333333333',
            'no_hp_orang_tua' => '08444444444',
        ]);

        $account = RoleAccount::fromRole('wali_kelas', (object) $wali->getAttributes());
        $this->actingAs($account)
            ->get(route('walas.daftar_siswa'))
            ->assertOk()
            ->assertSee('Hapus')
            ->assertDontSee('Ubah Data Siswa')
            ->assertDontSee('data-open-modal', false);

        $this->delete(route('walas.destroy_siswa', $student->id))->assertRedirect();
        $this->assertDatabaseMissing($student->getTable(), ['id' => $student->id]);

        $this->delete(route('walas.destroy_siswa', $otherStudent->id))->assertNotFound();
    }

    public function test_wali_can_view_edit_and_delete_a_pending_referral(): void
    {
        $wali = Walas::create([
            'nama_lengkap' => 'Referral Owner',
            'email' => 'referral-owner@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        $student = DaftarSiswaWalas::create([
            'id_walas' => $wali->id,
            'nama_siswa' => 'Referral Student',
            'kelas' => 'X-1',
            'no_hp_siswa' => '08123456789',
            'no_hp_orang_tua' => '08234567890',
            'nis' => 'X1001',
        ]);
        $referral = RujukanWalas::create([
            'id_walas' => $wali->id,
            'id_daftar_siswa_walas' => $student->id,
            'no_wa' => '08123456789',
            'no_hp_siswa' => '08123456789',
            'no_hp_orang_tua' => '08234567890',
            'nama_walas_pengirim' => 'Referral Owner',
            'kelas_walas_pengirim' => 'X-1',
            'alasan' => 'Alasan sebelum edit',
            'status' => 'pending',
        ]);
        $requestedSchedule = now()->addDays(3)->startOfHour();
        JadwalKonseling::create([
            'id_rujukan_walas' => $referral->id,
            'jadwal_diajukan' => $requestedSchedule,
        ]);

        $this->actingAs(RoleAccount::fromRole('wali_kelas', (object) $wali->getAttributes()))
            ->get(route('walas.dashboard_walas'))
            ->assertOk()
            ->assertSee('Lihat detail')
            ->assertSee('08234567890')
            ->assertSee('X1001');

        $updatedSchedule = now()->addDays(5)->startOfHour();
        $this->patch(route('walas.rujukan.update', $referral->id), [
            'id_daftar_siswa_walas' => $student->id,
            'alasan' => 'Alasan setelah edit',
            'jadwal_diajukan' => $updatedSchedule->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $this->assertDatabaseHas($referral->getTable(), [
            'id' => $referral->id,
            'alasan' => 'Alasan setelah edit',
        ]);
        $this->assertDatabaseHas((new JadwalKonseling)->getTable(), [
            'id_rujukan_walas' => $referral->id,
            'jadwal_diajukan' => $updatedSchedule->format('Y-m-d H:i:s'),
        ]);

        $this->delete(route('walas.rujukan.destroy', $referral->id))->assertRedirect();
        $this->assertDatabaseMissing($referral->getTable(), ['id' => $referral->id]);
        $this->assertDatabaseMissing((new JadwalKonseling)->getTable(), ['id_rujukan_walas' => $referral->id]);
    }

    public function test_wali_kelas_student_list_only_shows_students_in_its_class(): void
    {
        $wali = Walas::create([
            'nama_lengkap' => 'Test Wali',
            'email' => 'wali@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        DaftarSiswaWalas::create([
            'id_walas' => $wali->id,
            'nama_siswa' => 'Test Student',
            'kelas' => 'X-1',
            'no_hp_siswa' => '08123456789',
            'no_hp_orang_tua' => '08234567890',
            'nis' => 'X1001',
        ]);
        DaftarSiswaWalas::create([
            'id_walas' => $wali->id,
            'nama_siswa' => 'Other Class Student',
            'kelas' => 'X-2',
            'no_hp_siswa' => '08123456780',
            'no_hp_orang_tua' => '08123456780',
        ]);
        $account = RoleAccount::fromRole('wali_kelas', (object) $wali->getAttributes());

        $this->actingAs($account)
            ->get(route('walas.daftar_siswa'))
            ->assertOk()
            ->assertSee('Test Student')
            ->assertSee('08123456789')
            ->assertSee('08234567890')
            ->assertSee('No. HP Siswa')
            ->assertSee('X1001')
            ->assertSee('Belum Konseling')
            ->assertSee('No. HP Orang Tua')
            ->assertSee('Status Konseling')
            ->assertDontSee('NISN')
            ->assertDontSee('Email', false)
            ->assertDontSee('Other Class Student');
    }

    public function test_wali_roster_shows_counseling_status_from_student_notes(): void
    {
        $wali = Walas::create([
            'nama_lengkap' => 'Test Wali',
            'email' => 'wali@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        $studentWithNotes = DaftarSiswaWalas::create([
            'id_walas' => $wali->id,
            'nama_siswa' => 'Counseled Student',
            'kelas' => 'X-1',
            'no_hp_orang_tua' => '08123456789',
        ]);
        DaftarSiswaWalas::create([
            'id_walas' => $wali->id,
            'nama_siswa' => 'Student Without Notes',
            'kelas' => 'X-1',
            'no_hp_orang_tua' => '08123456780',
        ]);
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Test Guru',
            'email' => 'guru@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
        ]);
        CatatanKonseling::create([
            'id_guru_bp' => $teacher->id,
            'id_daftar_siswa_walas' => $studentWithNotes->id,
            'catatan' => 'Catatan konseling',
            'tingkat_masalah' => 'rendah',
        ]);

        $rosterColumns = Schema::getColumnListing('table_kontak_walas');
        $this->assertContains('no_hp_siswa', $rosterColumns);
        $this->assertContains('no_hp_orang_tua', $rosterColumns);
        $this->assertContains('nis', $rosterColumns);
        $this->assertNotContains('nisn', $rosterColumns);
        $this->assertNotContains('email', $rosterColumns);

        $this->actingAs(RoleAccount::fromRole('wali_kelas', (object) $wali->getAttributes()))
            ->get(route('walas.daftar_siswa'))
            ->assertOk()
            ->assertSee('Counseled Student')
            ->assertSee('Sudah Konseling')
            ->assertSee('Belum Konseling');
    }

    public function test_wali_kelas_can_add_student_contact_to_its_roster(): void
    {
        $wali = Walas::create([
            'nama_lengkap' => 'Test Wali',
            'email' => 'wali@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        $account = RoleAccount::fromRole('wali_kelas', (object) $wali->getAttributes());

        $this->actingAs($account)
            ->post(route('walas.store_siswa'), [
                'nama_siswa' => 'Roster Student',
                'no_hp_siswa' => '08123456789',
                'no_hp_orang_tua' => '08234567890',
                'nis' => 'X1002',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('table_kontak_walas', [
            'id_walas' => $wali->id,
            'nama_siswa' => 'Roster Student',
            'kelas' => 'X-1',
            'no_hp_siswa' => '08123456789',
            'no_hp_orang_tua' => '08234567890',
            'nis' => 'X1002',
        ]);
    }

    public function test_wali_dashboard_search_filters_referrals_without_changing_statistics(): void
    {
        $wali = Walas::create([
            'nama_lengkap' => 'Search Wali',
            'email' => 'search-wali@example.com',
            'password' => bcrypt('password'),
            'Kelas Yang Di Walikelasi' => 'X-1',
        ]);
        $matchingStudent = DaftarSiswaWalas::create([
            'id_walas' => $wali->id,
            'nama_siswa' => 'Searchable Student',
            'kelas' => 'X-1',
            'no_hp_orang_tua' => '08123456789',
        ]);
        $otherStudent = DaftarSiswaWalas::create([
            'id_walas' => $wali->id,
            'nama_siswa' => 'Unrelated Student',
            'kelas' => 'X-1',
            'no_hp_orang_tua' => '08123456780',
        ]);
        foreach ([
            [$matchingStudent, 'Searchable referral reason'],
            [$otherStudent, 'Unrelated referral reason'],
        ] as [$student, $reason]) {
            RujukanWalas::create([
                'id_walas' => $wali->id,
                'id_daftar_siswa_walas' => $student->id,
                'no_wa' => $student->no_hp_orang_tua,
                'alasan' => $reason,
                'status' => 'pending',
                'nama_walas_pengirim' => $wali->nama_lengkap,
                'kelas_walas_pengirim' => 'X-1',
            ]);
        }

        $this->actingAs(RoleAccount::fromRole('wali_kelas', (object) $wali->getAttributes()))
            ->get(route('walas.dashboard_walas', ['search' => 'Searchable']))
            ->assertOk()
            ->assertSee('Searchable Student')
            ->assertDontSee('Unrelated Student')
            ->assertSee('2 Rujukan')
            ->assertSee('name="search" value="Searchable"', false);
    }

    public function test_guru_bp_inbox_search_filters_requests_by_student(): void
    {
        $teacher = GuruBp::create([
            'nama_lengkap' => 'Inbox Search Teacher',
            'email' => 'inbox-search-teacher@example.com',
            'password' => bcrypt('password'),
            'tingkat' => '10',
        ]);
        $matchingStudent = siswa::create([
            'nama_lengkap' => 'Needle Inbox Student',
            'email' => 'needle-inbox@example.com',
            'password' => bcrypt('password'),
            'Asal Kelas' => 'X-1',
        ]);
        $otherStudent = siswa::create([
            'nama_lengkap' => 'Other Inbox Student',
            'email' => 'other-inbox@example.com',
            'password' => bcrypt('password'),
            'Asal Kelas' => 'X-1',
        ]);
        foreach ([
            [$matchingStudent, 'Matching inbox reason'],
            [$otherStudent, 'Other inbox reason'],
        ] as [$student, $reason]) {
            BookMandiri::create([
                'id_siswa' => $student->id,
                'kategori' => 'individu',
                'alasan' => $reason,
                'status' => 'pending',
            ]);
        }

        $this->actingAs(RoleAccount::fromRole('guru_bp', (object) $teacher->getAttributes()))
            ->get(route('inbox', ['search' => 'Needle']))
            ->assertOk()
            ->assertSee('Needle Inbox Student')
            ->assertDontSee('Other Inbox Student')
            ->assertSee('name="search" value="Needle"', false);
    }
}
