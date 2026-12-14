<?php

namespace App\Http\Controllers;

use App\Models\BookMandiri;
use App\Models\CatatanKonseling;
use App\Models\DaftarSiswaWalas;
use App\Models\GuruBp;
use App\Models\JadwalKonseling;
use App\Models\RujukanWalas;
use App\Models\siswa;
use App\Services\SchoolGradeService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuruBpController extends Controller
{
    public function dashboard(Request $request): View
    {
        $guruBp = GuruBp::findOrFail(auth()->user()->getKey());
        [$bookings, $referrals] = $this->activeAppointmentsFor($guruBp);
        $activeBookings = $bookings->filter(fn (BookMandiri $booking): bool => $booking->status === 'pending');
        $activeReferrals = $referrals->filter(fn (RujukanWalas $referral): bool => $referral->status === 'pending');

        $statistik = [
            'total_konseling' => CatatanKonseling::where('id_guru_bp', $guruBp->id)->count(),
            'siswa_terkonseling' => CatatanKonseling::where('id_guru_bp', $guruBp->id)
                ->get(['id_siswa', 'id_daftar_siswa_walas'])
                ->map(fn (CatatanKonseling $note): string => $note->id_siswa !== null
                    ? 'account:'.$note->id_siswa
                    : 'roster:'.$note->id_daftar_siswa_walas)
                ->unique()
                ->count(),
            'pengajuan_masuk' => $activeBookings->count() + $activeReferrals->count(),
            'jadwal_hari_ini' => $bookings->filter(fn (BookMandiri $booking): bool => $this->isTodaySchedule($booking->jadwal))->count()
                + $referrals->filter(fn (RujukanWalas $referral): bool => $this->isTodaySchedule($referral->jadwal))->count(),
        ];

        $search = trim((string) $request->input('search', ''));
        $notesQuery = CatatanKonseling::with(['siswa', 'daftarSiswaWalas'])
            ->where('id_guru_bp', $guruBp->id);
        if ($search !== '') {
            $this->applyNoteSearch($notesQuery, $search);
        }
        $siswakonseling = $notesQuery
            ->latest()
            ->take(10)
            ->get();
        $inboxCount = $bookings->count() + $referrals->count();

        return view('content.bp.dashboard', compact('statistik', 'siswakonseling', 'inboxCount', 'guruBp', 'search'));
    }

    public function inbox(Request $request): View
    {
        $guruBp = GuruBp::findOrFail(auth()->user()->getKey());
        [$bookings, $referrals] = $this->activeAppointmentsFor($guruBp);

        $booking = $bookings->map(function (BookMandiri $item) use ($guruBp): array {
            return [
                'id' => $item->id,
                'type' => 'booking',
                'can_update' => $this->canManageAppointment($item->status, $item->jadwal, $guruBp),
                'tipe' => 'Pengajuan Mandiri',
                'nama' => $item->siswa->nama_lengkap ?? 'Siswa Tidak Ditemukan',
                'kelas' => $item->siswa->{'Asal Kelas'} ?? '-',
                'no_wa' => $item->no_wa ?: ($item->siswa->no_wa ?? null),
                'no_hp_siswa' => $item->no_wa ?: ($item->siswa->no_wa ?? null),
                'no_hp_orang_tua' => null,
                'sumber' => match ($item->kategori) {
                    'individu' => 'Konseling Individu',
                    'kelompok' => 'Bimbingan Kelompok',
                    'karir' => 'Konsultasi Karier / Studi',
                    default => 'Pengajuan Mandiri',
                },
                'alasan' => $item->alasan,
                'waktu' => $item->created_at,
                'jadwal_diajukan' => $item->jadwal?->jadwal_diajukan,
                'jadwal' => $item->jadwal?->jadwal_konseling,
                'schedule_id' => $item->jadwal?->id,
                'can_complete' => $this->canCompleteSession($item->status, $item->jadwal, $guruBp),
                'penanggung_jawab' => $item->jadwal?->guruBp?->nama_lengkap,
                'status' => $item->status,
            ];
        });

        $rujukan = $referrals->map(function (RujukanWalas $item) use ($guruBp): array {
            return [
                'id' => $item->id,
                'type' => 'referral',
                'can_update' => $this->canManageAppointment($item->status, $item->jadwal, $guruBp),
                'tipe' => 'Rujukan Wali Kelas',
                'nama' => $item->daftarSiswaWalas?->nama_siswa ?? 'Siswa Tidak Ditemukan',
                'kelas' => $item->daftarSiswaWalas?->kelas ?? '-',
                'no_wa' => $item->no_wa
                    ?: $item->no_hp_siswa
                    ?: $item->no_hp_orang_tua
                    ?: $item->daftarSiswaWalas?->no_hp_siswa
                    ?: $item->daftarSiswaWalas?->no_hp_orang_tua,
                'no_hp_siswa' => $item->no_hp_siswa
                    ?: $item->daftarSiswaWalas?->no_hp_siswa,
                'no_hp_orang_tua' => $item->no_hp_orang_tua
                    ?: $item->daftarSiswaWalas?->no_hp_orang_tua,
                'sumber' => 'Rujukan Wali Kelas',
                'pengirim' => $item->nama_walas_pengirim,
                'pengirim_kelas' => $item->kelas_walas_pengirim,
                'alasan' => $item->alasan,
                'waktu' => $item->created_at,
                'jadwal_diajukan' => $item->jadwal?->jadwal_diajukan,
                'jadwal' => $item->jadwal?->jadwal_konseling,
                'schedule_id' => $item->jadwal?->id,
                'can_complete' => $this->canCompleteSession($item->status, $item->jadwal, $guruBp),
                'penanggung_jawab' => $item->jadwal?->guruBp?->nama_lengkap,
                'status' => $item->status,
            ];
        });

        $inboxlist = $booking->concat($rujukan)->sortByDesc('waktu')->values();
        $inboxlist = $inboxlist->map(function (array $item): array {
            $item['wa_siswa_url'] = $this->whatsappUrl($item['no_hp_siswa']);
            $item['wa_orang_tua_url'] = $this->whatsappUrl($item['no_hp_orang_tua']);
            $item['status_raw'] = $item['status'];
            $item['is_reschedule'] = $item['status'] === 'approved' && $item['jadwal'] !== null;
            $item['status'] = match (true) {
                $item['is_reschedule'] => 'Jadwal Disetujui',
                $item['status'] === 'approved' => 'Diterima - Belum Dijadwalkan',
                $item['status'] === 'pending' => 'Menunggu',
                $item['status'] === 'rejected' => 'Ditolak',
                default => 'Tidak diketahui',
            };
            $item['jadwal'] = $item['jadwal'] ?? null;
            $item['jadwal_diajukan'] = $item['jadwal_diajukan'] ?? null;
            $item['pengirim'] = $item['pengirim'] ?? null;
            $item['pengirim_kelas'] = $item['pengirim_kelas'] ?? null;

            return $item;
        });
        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $inboxlist = $inboxlist->filter(fn (array $item): bool => $this->matchesSearch([
                $item['nama'],
                $item['kelas'],
                $item['no_wa'],
                $item['no_hp_siswa'],
                $item['no_hp_orang_tua'],
                $item['sumber'],
                $item['alasan'],
                $item['status'],
                $item['pengirim'],
                $item['pengirim_kelas'],
                $item['penanggung_jawab'],
            ], $search))->values();
        }

        return view('content.bp.inbox', compact('inboxlist', 'guruBp', 'search'));
    }

    public function rekap(Request $request): View
    {
        $guruBp = GuruBp::findOrFail(auth()->user()->getKey());
        [$search, $period, $periodDate] = $this->validatedRekapFilters($request);
        $rekaplist = $this->counselingNotesQuery($guruBp, $search, $period, $periodDate)
            ->latest()
            ->paginate(15)
            ->withQueryString();
        [$bookings, $referrals] = $this->activeAppointmentsFor($guruBp);
        $inboxCount = $bookings->count() + $referrals->count();

        return view('content.bp.rekap_konseling', compact(
            'rekaplist',
            'inboxCount',
            'search',
            'period',
            'periodDate'
        ));
    }

    public function exportRekapCsv(Request $request): StreamedResponse
    {
        $guruBp = GuruBp::findOrFail(auth()->user()->getKey());
        [$search, $period, $periodDate] = $this->validatedRekapFilters($request);

        return $this->streamRekapCsv(
            $this->counselingNotesQuery($guruBp, $search, $period, $periodDate),
            $guruBp,
            'rekap-konseling-guru-bp-'.$period.'-'.$periodDate.'.csv'
        );
    }

    public function exportSingleRekapCsv(int $id): StreamedResponse
    {
        $guruBp = GuruBp::findOrFail(auth()->user()->getKey());
        $note = $this->counselingNotesQuery($guruBp, '', 'all', now()->toDateString())->findOrFail($id);

        return $this->streamRekapCsv(
            $this->counselingNotesQuery($guruBp, '', 'all', now()->toDateString())->whereKey($id),
            $guruBp,
            'rekap-konseling-catatan-'.$note->id.'.csv'
        );
    }

    public function exportSingleRekapPdf(int $id): View
    {
        $guruBp = GuruBp::findOrFail(auth()->user()->getKey());
        $note = $this->counselingNotesQuery($guruBp, '', 'all', now()->toDateString())->findOrFail($id);

        return view('content.bp.rekap_konseling_print', [
            'guruBp' => $guruBp,
            'rekaplist' => collect([$note]),
            'search' => '',
            'period' => 'all',
            'periodDate' => now()->toDateString(),
            'reportTitle' => 'Detail Catatan Konseling #'.$note->id,
        ]);
    }

    private function streamRekapCsv(Builder $query, GuruBp $guruBp, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($guruBp, $query): void {
            $output = fopen('php://output', 'wb');
            if ($output === false) {
                throw new \RuntimeException('Tidak dapat membuka aliran untuk ekspor rekap konseling.');
            }

            if (fwrite($output, "\xEF\xBB\xBF") === false) {
                throw new \RuntimeException('Gagal menulis penanda UTF-8 pada ekspor rekap konseling.');
            }

            $this->writeRekapCsvRow($output, [
                'Guru BP',
                'Tingkat Guru BP',
                'Nama siswa',
                'Kelas',
                'Sumber siswa',
                'Tanggal sesi/catatan',
                'Tingkat masalah',
                'Alasan pengajuan / rujukan',
                'Catatan konseling',
                'Tindak lanjut',
                'No. HP siswa',
                'No. HP orang tua',
            ]);

            $query->chunkById(200, function (EloquentCollection $notes) use ($guruBp, $output): void {
                foreach ($notes as $note) {
                    $this->writeRekapCsvRow($output, $this->rekapCsvRow($guruBp, $note));
                }
            }, 'id');

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportRekapPdf(Request $request): View
    {
        $guruBp = GuruBp::findOrFail(auth()->user()->getKey());
        [$search, $period, $periodDate] = $this->validatedRekapFilters($request);
        $rekaplist = $this->counselingNotesQuery($guruBp, $search, $period, $periodDate)
            ->latest()
            ->get();

        return view('content.bp.rekap_konseling_print', compact(
            'guruBp',
            'rekaplist',
            'search',
            'period',
            'periodDate'
        ) + ['reportTitle' => 'Rekap Hasil Konseling']);
    }

    private function rekapCsvRow(GuruBp $guruBp, CatatanKonseling $note): array
    {
        $rosterStudent = $note->daftarSiswaWalas;
        $date = $note->jadwal?->selesai_pada
            ?? $note->jadwal?->jadwal_konseling
            ?? $note->created_at;

        return [
            $guruBp->nama_lengkap,
            $guruBp->tingkat ?? '',
            $note->siswa?->nama_lengkap ?? $rosterStudent?->nama_siswa ?? 'Siswa tidak ditemukan',
            $note->siswa?->{'Asal Kelas'} ?? $rosterStudent?->kelas ?? '',
            $note->siswa ? 'Akun siswa' : ($rosterStudent ? 'Daftar siswa wali kelas' : ''),
            $date ? Carbon::parse($date)->format('Y-m-d H:i:s') : '',
            $note->tingkat_masalah ?? '',
            $note->jadwal?->booking?->alasan ?? $note->jadwal?->rujukanWalas?->alasan ?? '',
            $note->catatan ?? '',
            $note->tindak_lanjut ?? '',
            $note->siswa?->no_wa ?? $rosterStudent?->no_hp_siswa ?? '',
            $rosterStudent?->no_hp_orang_tua ?? '',
        ];
    }

    private function writeRekapCsvRow(mixed $handle, array $row): void
    {
        $safeRow = array_map(
            fn (mixed $value): string => self::spreadsheetSafeValue($value),
            $row
        );

        if (fputcsv($handle, $safeRow, ',', '"', '') === false) {
            throw new \RuntimeException('Gagal menulis baris ekspor rekap konseling.');
        }
    }

    public function catatan(Request $request): View
    {
        $guruBp = GuruBp::findOrFail(auth()->user()->getKey());
        $selectedStudent = old('target_siswa', $request->query('target_siswa'));
        $selectedSession = old('id_jadwal_konseling', $request->query('id_jadwal_konseling'));
        $tingkatGuru = in_array((string) $guruBp->tingkat, ['10', '11', '12'], true)
            ? (string) $guruBp->tingkat
            : null;
        $studentOptions = siswa::orderBy('nama_lengkap')
            ->get()
            ->filter(fn (siswa $student): bool => $tingkatGuru === null
                || SchoolGradeService::fromClass($student->{'Asal Kelas'}) === $tingkatGuru)
            ->map(fn (siswa $student): array => [
                'value' => 'siswa:'.$student->id,
                'name' => $student->nama_lengkap,
                'class' => $student->{'Asal Kelas'},
                'source' => 'Akun siswa',
            ])
            ->concat(
                DaftarSiswaWalas::orderBy('nama_siswa')
                    ->get()
                    ->filter(fn (DaftarSiswaWalas $student): bool => $tingkatGuru === null
                        || SchoolGradeService::fromClass($student->kelas) === $tingkatGuru)
                    ->map(fn (DaftarSiswaWalas $student): array => [
                        'value' => 'roster:'.$student->id,
                        'name' => $student->nama_siswa,
                        'class' => $student->kelas,
                        'source' => 'Daftar siswa wali kelas',
                    ])
            )
            ->sortBy('name')
            ->values();
        $completedSessions = JadwalKonseling::with(['booking.siswa', 'rujukanWalas.daftarSiswaWalas'])
            ->where('id_guru_bp', $guruBp->id)
            ->whereNotNull('selesai_pada')
            ->whereDoesntHave('catatanKonseling')
            ->latest('jadwal_konseling')
            ->get()
            ->filter(function (JadwalKonseling $schedule): bool {
                $hasBooking = $schedule->booking?->status === 'approved' && $schedule->booking->siswa !== null;
                $hasReferral = $schedule->rujukanWalas?->status === 'approved'
                    && $schedule->rujukanWalas->daftarSiswaWalas !== null;

                return $hasBooking !== $hasReferral;
            })
            ->map(function (JadwalKonseling $schedule): array {
                $booking = $schedule->booking?->status === 'approved'
                    && $schedule->booking->siswa !== null
                    ? $schedule->booking
                    : null;
                $student = $booking?->siswa;
                $referral = $schedule->rujukanWalas?->status === 'approved'
                    && $schedule->rujukanWalas->daftarSiswaWalas !== null
                    ? $schedule->rujukanWalas
                    : null;
                $rosterStudent = $referral?->daftarSiswaWalas;

                return [
                    'id' => $schedule->id,
                    'target' => $booking
                        ? 'siswa:'.$booking->id_siswa
                        : 'roster:'.$referral->id_daftar_siswa_walas,
                    'name' => $student?->nama_lengkap ?? $rosterStudent?->nama_siswa,
                    'class' => $student?->{'Asal Kelas'} ?? $rosterStudent?->kelas,
                    'scheduled_at' => $schedule->jadwal_konseling,
                ];
            })
            ->values();
        [$bookings, $referrals] = $this->activeAppointmentsFor($guruBp);
        $inboxCount = $bookings->count() + $referrals->count();

        return view('content.bp.catatan', compact(
            'guruBp',
            'studentOptions',
            'completedSessions',
            'inboxCount',
            'selectedStudent',
            'selectedSession'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $scheduleTable = (new JadwalKonseling)->getTable();
        $validatedData = $request->validate([
            'target_siswa' => ['required', 'string', 'regex:/^(siswa|roster):[1-9][0-9]*$/'],
            'id_jadwal_konseling' => ['nullable', 'integer', Rule::exists($scheduleTable, 'id')],
            'catatan' => ['required', 'string'],
            'tingkat_masalah' => 'required|in:rendah,sedang,tinggi',
            'tindak_lanjut' => 'nullable|string',
        ]);

        $guruBp = GuruBp::findOrFail($request->user()->getKey());
        [$studentType, $studentId] = explode(':', $validatedData['target_siswa'], 2);
        $studentId = (int) $studentId;

        DB::transaction(function () use ($validatedData, $guruBp, $studentType, $studentId): void {
            if ($studentType === 'siswa') {
                $student = siswa::query()->whereKey($studentId)->lockForUpdate()->first();
                $studentClass = $student?->{'Asal Kelas'};
            } else {
                $student = DaftarSiswaWalas::query()->whereKey($studentId)->lockForUpdate()->first();
                $studentClass = $student?->kelas;
            }

            if ($studentClass === null) {
                throw ValidationException::withMessages([
                    'target_siswa' => 'Siswa yang dipilih tidak ditemukan.',
                ]);
            }

            if (in_array((string) $guruBp->tingkat, ['10', '11', '12'], true)
                && SchoolGradeService::fromClass($studentClass) !== (string) $guruBp->tingkat) {
                throw ValidationException::withMessages([
                    'target_siswa' => 'Siswa yang dipilih bukan dari tingkat tanggung jawab Anda.',
                ]);
            }

            $schedule = null;
            if (! empty($validatedData['id_jadwal_konseling'])) {
                $schedule = JadwalKonseling::with(['booking.siswa', 'rujukanWalas.daftarSiswaWalas'])
                    ->whereKey($validatedData['id_jadwal_konseling'])
                    ->where('id_guru_bp', $guruBp->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($schedule->selesai_pada === null) {
                    throw ValidationException::withMessages([
                        'id_jadwal_konseling' => 'Tandai sesi selesai di kotak masuk setelah konseling tatap muka dilakukan.',
                    ]);
                }

                if ($schedule->catatanKonseling()->exists()) {
                    throw ValidationException::withMessages([
                        'id_jadwal_konseling' => 'Sesi ini sudah memiliki catatan konseling.',
                    ]);
                }

                $matchesBooking = $studentType === 'siswa'
                    && $schedule->booking?->status === 'approved'
                    && (int) $schedule->booking->id_siswa === $studentId;
                $matchesReferral = $studentType === 'roster'
                    && $schedule->rujukanWalas?->status === 'approved'
                    && (int) $schedule->rujukanWalas->id_daftar_siswa_walas === $studentId;

                if (! ($matchesBooking xor $matchesReferral)) {
                    throw ValidationException::withMessages([
                        'id_jadwal_konseling' => 'Jadwal tersebut bukan milik siswa yang dipilih.',
                    ]);
                }
            }

            CatatanKonseling::create([
                'id_guru_bp' => $guruBp->id,
                'id_siswa' => $studentType === 'siswa' ? $studentId : null,
                'id_daftar_siswa_walas' => $studentType === 'roster' ? $studentId : null,
                'id_jadwal_konseling' => $schedule?->id,
                'catatan' => $validatedData['catatan'],
                'tingkat_masalah' => $validatedData['tingkat_masalah'],
                'tindak_lanjut' => $validatedData['tindak_lanjut'] ?? null,
            ]);
        });

        return redirect()->route('catatan_konseling')->with('success', 'Catatan sesi konseling berhasil disimpan.');
    }

    public function updateStatusBook(Request $request, $id)
    {
        return $this->decideAppointment($request, BookMandiri::class, (int) $id, 'Pengajuan siswa');
    }

    public function updateStatusReferral(Request $request, $id)
    {
        return $this->decideAppointment($request, RujukanWalas::class, (int) $id, 'Rujukan wali kelas');
    }

    public function completeSession(Request $request, int $id): RedirectResponse
    {
        $guruBp = GuruBp::findOrFail($request->user()->getKey());

        $targetStudent = DB::transaction(function () use ($guruBp, $id): string {
            $schedule = JadwalKonseling::with(['booking.siswa', 'rujukanWalas.daftarSiswaWalas'])
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $hasBooking = $schedule->booking?->status === 'approved'
                && $schedule->booking->siswa !== null;
            $hasReferral = $schedule->rujukanWalas?->status === 'approved'
                && $schedule->rujukanWalas->daftarSiswaWalas !== null;
            abort_unless($hasBooking !== $hasReferral, 409, 'Sesi ini bukan jadwal konseling yang disetujui.');
            abort_unless($schedule->jadwal_konseling !== null, 409, 'Sesi belum memiliki jadwal.');

            $studentClass = $hasBooking
                ? $schedule->booking->siswa->{'Asal Kelas'}
                : $schedule->rujukanWalas->daftarSiswaWalas->kelas;
            abort_unless(
                SchoolGradeService::fromClass($studentClass) === (string) $guruBp->tingkat,
                403,
                'Sesi ini tidak ditujukan untuk tingkat Anda.'
            );
            abort_unless(
                $schedule->id_guru_bp === null || (int) $schedule->id_guru_bp === (int) $guruBp->id,
                409,
                'Sesi ini sudah menjadi tanggung jawab Guru BP lain.'
            );
            abort_unless($schedule->selesai_pada === null, 409, 'Sesi ini sudah ditandai selesai.');

            $schedule->id_guru_bp ??= $guruBp->id;
            $schedule->selesai_pada = now();
            $schedule->save();

            return $hasBooking
                ? 'siswa:'.$schedule->booking->id_siswa
                : 'roster:'.$schedule->rujukanWalas->id_daftar_siswa_walas;
        });

        return redirect()->route('catatan_konseling', [
            'target_siswa' => $targetStudent,
            'id_jadwal_konseling' => $id,
        ])->with(
            'success',
            'Sesi ditandai selesai. Anda dapat langsung membuat catatan konseling di halaman ini.'
        );
    }

    /**
     * @param  class-string<BookMandiri|RujukanWalas>  $appointmentClass
     */
    private function decideAppointment(Request $request, string $appointmentClass, int $id, string $label)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'jadwal_konseling' => [
                Rule::requiredIf($request->input('status') === 'approved'),
                'nullable',
                'date',
                'after:now',
            ],
        ]);

        $guruBp = GuruBp::findOrFail($request->user()->getKey());

        DB::transaction(function () use ($appointmentClass, $id, $validated, $guruBp): void {
            /** @var BookMandiri|RujukanWalas $appointment */
            $appointment = $appointmentClass::query()->whereKey($id)->lockForUpdate()->firstOrFail();
            $schedule = $appointment->jadwal()->lockForUpdate()->first();
            $class = $appointment instanceof BookMandiri
                ? $appointment->siswa?->{'Asal Kelas'}
                : $appointment->daftarSiswaWalas?->kelas;

            abort_unless(
                SchoolGradeService::fromClass($class) === (string) $guruBp->tingkat,
                403,
                'Pengajuan ini tidak ditujukan untuk tingkat Anda.'
            );
            abort_unless(
                $schedule?->id_guru_bp === null || (int) $schedule->id_guru_bp === (int) $guruBp->id,
                409,
                'Pengajuan ini sudah menjadi tanggung jawab Guru BP lain.'
            );

            if ($validated['status'] === 'rejected') {
                abort_unless($appointment->status === 'pending', 409, 'Hanya pengajuan yang belum diproses yang dapat ditolak.');
                $appointment->update(['status' => 'rejected']);

                return;
            }

            abort_unless(
                $appointment->status === 'pending' || $appointment->status === 'approved',
                409,
                'Pengajuan ini sudah diproses.'
            );

            $appointment->update(['status' => 'approved']);
            $schedule ??= new JadwalKonseling;
            $schedule->fill([
                'jadwal_diajukan' => $schedule->jadwal_diajukan
                    ?? Carbon::parse($validated['jadwal_konseling']),
                'jadwal_konseling' => Carbon::parse($validated['jadwal_konseling']),
                'id_guru_bp' => $guruBp->id,
            ]);

            if ($appointment instanceof BookMandiri) {
                $schedule->id_book_mandiri = $appointment->id;
                $schedule->id_rujukan_walas = null;
            } else {
                $schedule->id_rujukan_walas = $appointment->id;
                $schedule->id_book_mandiri = null;
            }

            $schedule->save();
        });

        $message = $validated['status'] === 'approved'
            ? $label.' disetujui. Anda menjadi penanggung jawab; jadwal konseling telah dikonfirmasi atau diperbarui.'
            : $label.' ditolak.';

        return back()->with('success', $message);
    }

    /**
     * @return array{0: Collection<int, BookMandiri>, 1: Collection<int, RujukanWalas>}
     */
    private function activeAppointmentsFor(GuruBp $guruBp): array
    {
        $bookings = BookMandiri::with(['siswa', 'jadwal.guruBp'])
            ->whereIn('status', ['pending', 'approved'])
            ->latest()
            ->get()
            ->filter(fn (BookMandiri $booking): bool => $this->isVisibleToTeacher(
                $booking->status,
                $booking->jadwal,
                $booking->siswa?->{'Asal Kelas'},
                $guruBp
            ))
            ->values();

        $referrals = RujukanWalas::with(['daftarSiswaWalas', 'jadwal.guruBp'])
            ->whereIn('status', ['pending', 'approved'])
            ->latest()
            ->get()
            ->filter(fn (RujukanWalas $referral): bool => $this->isVisibleToTeacher(
                $referral->status,
                $referral->jadwal,
                $referral->daftarSiswaWalas?->kelas,
                $guruBp
            ))
            ->values();

        return [$bookings, $referrals];
    }

    private function isVisibleToTeacher(
        string $status,
        ?JadwalKonseling $schedule,
        ?string $class,
        GuruBp $guruBp
    ): bool {
        if (SchoolGradeService::fromClass($class) !== (string) $guruBp->tingkat) {
            return false;
        }

        if ($status === 'pending') {
            return true;
        }

        if ($schedule?->selesai_pada !== null) {
            return false;
        }

        return $schedule?->id_guru_bp === null || (int) $schedule->id_guru_bp === (int) $guruBp->id;
    }

    private function canManageAppointment(string $status, ?JadwalKonseling $schedule, GuruBp $guruBp): bool
    {
        return $status === 'pending'
            || ($status === 'approved'
                && ($schedule?->id_guru_bp === null || (int) $schedule->id_guru_bp === (int) $guruBp->id));
    }

    private function canCompleteSession(
        string $status,
        ?JadwalKonseling $schedule,
        GuruBp $guruBp
    ): bool {
        return $status === 'approved'
            && $schedule?->jadwal_konseling !== null
            && $schedule->selesai_pada === null
            && ($schedule->id_guru_bp === null || (int) $schedule->id_guru_bp === (int) $guruBp->id);
    }

    /**
     * @return array{0: string, 1: string, 2: string}
     */
    private function validatedRekapFilters(Request $request): array
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'period' => ['nullable', Rule::in(['all', 'week', 'month', 'year'])],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        return [
            trim((string) ($validated['search'] ?? '')),
            $validated['period'] ?? 'all',
            $validated['date'] ?? now()->toDateString(),
        ];
    }

    private function counselingNotesQuery(
        GuruBp $guruBp,
        string $search,
        string $period,
        string $periodDate
    ): Builder {
        $periodBounds = $this->periodBounds($period, $periodDate);
        $query = CatatanKonseling::with([
            'siswa',
            'daftarSiswaWalas',
            'jadwal.booking',
            'jadwal.rujukanWalas',
        ])
            ->where('id_guru_bp', $guruBp->id);

        if ($search !== '') {
            $this->applyNoteSearch($query, $search);
        }

        if ($periodBounds['start'] !== null && $periodBounds['end'] !== null) {
            $query->where(function (Builder $query) use ($periodBounds): void {
                $query->whereHas('jadwal', function (Builder $scheduleQuery) use ($periodBounds): void {
                    $scheduleQuery->whereNotNull('selesai_pada')
                        ->whereBetween('selesai_pada', [
                            $periodBounds['start'],
                            $periodBounds['end'],
                        ]);
                })->orWhere(function (Builder $standaloneNoteQuery) use ($periodBounds): void {
                    $standaloneNoteQuery->whereNull('id_jadwal_konseling')
                        ->whereBetween('created_at', [
                            $periodBounds['start'],
                            $periodBounds['end'],
                        ]);
                });
            });
        }

        return $query;
    }

    private static function spreadsheetSafeValue(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return preg_match('/^[\s]*[=+\-@]/u', $value) === 1 ? "'".$value : $value;
    }

    private function applyNoteSearch(Builder $query, string $search): Builder
    {
        $like = '%'.$search.'%';

        return $query->where(function (Builder $query) use ($like): void {
            $query->where('catatan', 'like', $like)
                ->orWhere('tingkat_masalah', 'like', $like)
                ->orWhere('tindak_lanjut', 'like', $like)
                ->orWhereHas('siswa', function (Builder $studentQuery) use ($like): void {
                    $studentQuery->where('nama_lengkap', 'like', $like)
                        ->orWhere('Asal Kelas', 'like', $like);
                })
                ->orWhereHas('daftarSiswaWalas', function (Builder $studentQuery) use ($like): void {
                    $studentQuery->where('nama_siswa', 'like', $like)
                        ->orWhere('kelas', 'like', $like);
                })
                ->orWhereHas('jadwal.booking', function (Builder $bookingQuery) use ($like): void {
                    $bookingQuery->where('alasan', 'like', $like);
                })
                ->orWhereHas('jadwal.rujukanWalas', function (Builder $referralQuery) use ($like): void {
                    $referralQuery->where('alasan', 'like', $like);
                });
        });
    }

    /**
     * @return array{start: ?Carbon, end: ?Carbon}
     */
    private function periodBounds(string $period, string $date): array
    {
        $referenceDate = Carbon::parse($date);

        return match ($period) {
            'week' => [
                'start' => $referenceDate->copy()->startOfWeek(Carbon::MONDAY),
                'end' => $referenceDate->copy()->endOfWeek(Carbon::SUNDAY),
            ],
            'month' => [
                'start' => $referenceDate->copy()->startOfMonth(),
                'end' => $referenceDate->copy()->endOfMonth(),
            ],
            'year' => [
                'start' => $referenceDate->copy()->startOfYear(),
                'end' => $referenceDate->copy()->endOfYear(),
            ],
            default => ['start' => null, 'end' => null],
        };
    }

    private function matchesSearch(array $values, string $search): bool
    {
        foreach ($values as $value) {
            if ($value !== null && stripos((string) $value, $search) !== false) {
                return true;
            }
        }

        return false;
    }

    private function isTodaySchedule(?JadwalKonseling $schedule): bool
    {
        return $schedule?->jadwal_konseling !== null
            && Carbon::parse($schedule->jadwal_konseling)->isToday()
            && Carbon::parse($schedule->jadwal_konseling)->isFuture();
    }

    private function whatsappUrl(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (! str_starts_with($digits, '62')) {
            $digits = '62'.$digits;
        }

        return 'https://wa.me/'.$digits;
    }
}
