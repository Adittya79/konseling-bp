<?php

namespace App\Http\Controllers;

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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $userSearch = trim((string) $request->input('user_search', ''));
        $bookingSearch = trim((string) $request->input('booking_search', ''));
        $adminList = User::where('role', 'admin')->latest()->get();
        $guruBpList = GuruBp::latest()->get();
        $walasList = Walas::latest()->get();
        $siswaList = siswa::latest()->get();

        $users = collect();

        foreach ($adminList as $admin) {
            $users->push($this->userRow(
                $admin->id,
                'admin',
                $admin->name,
                $admin->email,
                'Administrator',
                null,
                null,
                null,
                $admin->created_at
            ));
        }

        foreach ($guruBpList as $guruBp) {
            $users->push($this->userRow(
                $guruBp->id,
                'guru_bp',
                $guruBp->nama_lengkap,
                $guruBp->email,
                'Guru BP',
                null,
                $guruBp->tingkat,
                $guruBp->no_wa,
                $guruBp->created_at
            ));
        }

        foreach ($walasList as $wali) {
            $users->push($this->userRow(
                $wali->id,
                'wali_kelas',
                $wali->nama_lengkap,
                $wali->email,
                'Wali Kelas',
                $wali->kelas_yang_diwalikelasi,
                null,
                null,
                $wali->created_at
            ));
        }

        foreach ($siswaList as $student) {
            $users->push($this->userRow(
                $student->id,
                'siswa',
                $student->nama_lengkap,
                $student->email,
                'Siswa',
                $student->{'Asal Kelas'},
                null,
                null,
                $student->created_at
            ));
        }

        $users = $users->sortByDesc(fn (array $user) => $user['created_at']?->getTimestamp() ?? 0)->values();

        $statistik = [
            'total_users' => $users->count(),
            'admin' => $adminList->count(),
            'guru_bp' => $guruBpList->count(),
            'walas' => $walasList->count(),
            'siswa' => $siswaList->count(),
        ];

        if ($userSearch !== '') {
            $users = $users->filter(fn (array $user): bool => stripos(
                implode(' ', array_filter([
                    $user['name'],
                    $user['email'],
                    $user['role'],
                    $user['class'],
                    $user['tingkat'],
                ])),
                $userSearch
            ) !== false)->values();
        }

        $bookings = BookMandiri::with(['siswa', 'jadwal'])
            ->get()
            ->map(fn (BookMandiri $booking): array => [
                'student_name' => $booking->siswa?->nama_lengkap ?? 'Siswa tidak ditemukan',
                'class' => $booking->siswa?->{'Asal Kelas'} ?? '-',
                'source' => 'Pengajuan siswa',
                'category' => match ($booking->kategori) {
                    'individu' => 'Individu',
                    'kelompok' => 'Kelompok',
                    'karir' => 'Karier',
                    default => 'Tidak ditentukan',
                },
                'date' => $booking->jadwal?->jadwal_konseling,
                'reason' => $booking->alasan,
                'status' => match ($booking->status) {
                    'pending' => 'Menunggu',
                    'approved' => 'Diterima',
                    'rejected' => 'Ditolak',
                    default => 'Tidak diketahui',
                },
                'created_at' => $booking->created_at,
            ]);
        $referrals = RujukanWalas::with(['daftarSiswaWalas', 'jadwal'])
            ->get()
            ->map(fn (RujukanWalas $referral): array => [
                'student_name' => $referral->daftarSiswaWalas?->nama_siswa ?? 'Siswa tidak ditemukan',
                'class' => $referral->daftarSiswaWalas?->kelas ?? '-',
                'source' => 'Rujukan wali kelas',
                'category' => 'Rujukan wali kelas',
                'date' => $referral->jadwal?->jadwal_konseling,
                'reason' => $referral->alasan,
                'status' => match ($referral->status) {
                    'pending' => 'Menunggu',
                    'approved' => 'Diterima',
                    'rejected' => 'Ditolak',
                    default => 'Tidak diketahui',
                },
                'created_at' => $referral->created_at,
            ]);
        $submissions = $bookings
            ->concat($referrals)
            ->when($bookingSearch !== '', function (Collection $submissions) use ($bookingSearch): Collection {
                $search = strtolower($bookingSearch);

                return $submissions->filter(fn (array $submission): bool => str_contains(
                    strtolower(implode(' ', array_filter([
                        $submission['student_name'],
                        $submission['class'],
                        $submission['source'],
                        $submission['category'],
                        $submission['reason'],
                        $submission['status'],
                    ]))),
                    $search
                ))->values();
            })
            ->sortByDesc(fn (array $submission): int => $submission['created_at']?->getTimestamp() ?? 0)
            ->values();
        $page = max((int) request()->integer('page', 1), 1);
        $bookings = new LengthAwarePaginator(
            $submissions->forPage($page, 10)->values(),
            $submissions->count(),
            10,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );

        return view('content.admin.dashboard', compact(
            'statistik',
            'users',
            'bookings',
            'guruBpList',
            'userSearch',
            'bookingSearch'
        ));
    }

    public function report(Request $request): View
    {
        [$reportPeriod, $reportDate] = $this->validatedReportFilters($request);
        $completedSessionsQuery = $this->completedSessionsQuery($reportPeriod, $reportDate);

        $teacherSummaries = (clone $completedSessionsQuery)
            ->select('id_guru_bp')
            ->selectRaw('COUNT(*) as total_sesi')
            ->with('guruBp:id,nama_lengkap,tingkat')
            ->groupBy('id_guru_bp')
            ->orderByDesc('total_sesi')
            ->get();
        $totalCompletedSessions = (clone $completedSessionsQuery)->count();
        $completedSessions = $completedSessionsQuery
            ->latest('selesai_pada')
            ->paginate(15)
            ->withQueryString();

        return view('content.admin.rekap_konseling', compact(
            'reportPeriod',
            'reportDate',
            'teacherSummaries',
            'totalCompletedSessions',
            'completedSessions'
        ));
    }

    public function exportReport(Request $request): StreamedResponse
    {
        [$reportPeriod, $reportDate] = $this->validatedReportFilters($request);

        return $this->streamReportCsv(
            $this->completedSessionsQuery($reportPeriod, $reportDate),
            'rekap-konseling-'.$reportPeriod.'-'.$reportDate.'.csv'
        );
    }

    public function exportReportPdf(Request $request): View
    {
        [$reportPeriod, $reportDate] = $this->validatedReportFilters($request);
        $completedSessions = $this->completedSessionsQuery($reportPeriod, $reportDate)
            ->latest('selesai_pada')
            ->get();

        return view('content.admin.rekap_konseling_print', [
            'completedSessions' => $completedSessions,
            'reportPeriod' => $reportPeriod,
            'reportDate' => $reportDate,
            'reportTitle' => 'Rekap Sesi Konseling Guru BP',
        ]);
    }

    public function exportSingleReportCsv(int $id): StreamedResponse
    {
        $session = $this->completedSessionsQuery('all', now()->toDateString())
            ->findOrFail($id);

        return $this->streamReportCsv(
            $this->completedSessionsQuery('all', now()->toDateString())->whereKey($id),
            'rekap-konseling-sesi-'.$session->id.'.csv'
        );
    }

    public function exportSingleReportPdf(int $id): View
    {
        $session = $this->completedSessionsQuery('all', now()->toDateString())
            ->findOrFail($id);

        return view('content.admin.rekap_konseling_print', [
            'completedSessions' => collect([$session]),
            'reportPeriod' => 'all',
            'reportDate' => now()->toDateString(),
            'reportTitle' => 'Rincian Sesi Konseling #'.$session->id,
        ]);
    }

    private function streamReportCsv(Builder $query, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($query): void {
            $output = fopen('php://output', 'wb');
            if ($output === false) {
                throw new \RuntimeException('Tidak dapat membuka aliran untuk ekspor rekap konseling.');
            }

            if (fwrite($output, "\xEF\xBB\xBF") === false) {
                throw new \RuntimeException('Gagal menulis penanda UTF-8 pada ekspor rekap konseling.');
            }

            $this->writeCsvRow($output, [
                'Waktu selesai',
                'Guru BP',
                'Tingkat Guru BP',
                'Nama siswa',
                'Kelas',
                'Sumber',
                'Waktu konseling',
                'Alasan pengajuan',
                'No. HP siswa',
                'No. HP orang tua',
                'Catatan konseling',
                'Tingkat masalah',
                'Tindak lanjut',
            ]);

            $query->chunkById(200, function (Collection $sessions) use ($output): void {
                foreach ($sessions as $session) {
                    $this->writeCsvRow($output, $this->reportCsvRow($session));
                }
            }, 'id');

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function reportCsvRow(JadwalKonseling $session): array
    {
        $student = $session->booking?->siswa;
        $rosterStudent = $session->rujukanWalas?->daftarSiswaWalas;
        $referral = $session->rujukanWalas;
        $note = $session->catatanKonseling;

        return [
            $session->selesai_pada
                ? Carbon::parse($session->selesai_pada)->format('Y-m-d H:i:s')
                : '',
            $session->guruBp?->nama_lengkap ?? '',
            $session->guruBp?->tingkat ?? '',
            $student?->nama_lengkap ?? $rosterStudent?->nama_siswa ?? '',
            $student?->{'Asal Kelas'} ?? $rosterStudent?->kelas ?? '',
            $session->booking ? 'Pengajuan siswa' : 'Rujukan wali kelas',
            $session->jadwal_konseling
                ? Carbon::parse($session->jadwal_konseling)->format('Y-m-d H:i:s')
                : '',
            $session->booking?->alasan ?? $referral?->alasan ?? '',
            $referral?->no_hp_siswa ?? $rosterStudent?->no_hp_siswa ?? $student?->no_wa ?? '',
            $referral?->no_hp_orang_tua ?? $rosterStudent?->no_hp_orang_tua ?? '',
            $note?->catatan ?? '',
            $note?->tingkat_masalah ?? '',
            $note?->tindak_lanjut ?? '',
        ];
    }

    private function writeCsvRow(mixed $handle, array $row): void
    {
        $safeRow = array_map(
            fn (mixed $value): string => self::spreadsheetSafeValue($value),
            $row
        );

        if (fputcsv($handle, $safeRow, ',', '"', '') === false) {
            throw new \RuntimeException('Gagal menulis baris ekspor rekap konseling.');
        }
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'lowercase',
                Rule::unique(RoleAccount::resolveTable('admin'), 'email'),
                function (string $attribute, string $value, \Closure $fail): void {
                    foreach (['guru_bp', 'wali_kelas', 'siswa'] as $role) {
                        if (DB::table(RoleAccount::resolveTable($role))->where('email', $value)->exists()) {
                            $fail('Alamat surel sudah digunakan oleh akun lain.');

                            return;
                        }
                    }
                },
            ],
            'password' => ['required', 'string', 'min:8', 'max:255'],
            'role' => ['required', Rule::in(array_keys(RoleAccount::ROLE_TABLES))],
            'kelas' => [
                Rule::requiredIf(in_array($request->input('role'), ['wali_kelas', 'siswa'], true)),
                'nullable',
                'string',
                'max:100',
            ],
            'tingkat' => [
                Rule::requiredIf($request->input('role') === 'guru_bp'),
                'nullable',
                Rule::in(['10', '11', '12']),
            ],
            'no_wa' => [
                Rule::requiredIf($request->input('role') === 'guru_bp'),
                'nullable',
                'string',
                'max:50',
                'regex:/^[0-9+(). -]+$/',
                'regex:/\d/',
            ],
        ]);

        DB::transaction(function () use ($validated): void {
            $password = Hash::make($validated['password']);

            match ($validated['role']) {
                'admin' => User::create([
                    'name' => $validated['nama_lengkap'],
                    'email' => $validated['email'],
                    'password' => $password,
                    'role' => 'admin',
                ]),
                'guru_bp' => GuruBp::create([
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'email' => $validated['email'],
                    'password' => $password,
                    'tingkat' => $validated['tingkat'],
                    'no_wa' => $validated['no_wa'],
                ]),
                'wali_kelas' => Walas::create([
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'email' => $validated['email'],
                    'password' => $password,
                    'kelas_yang_diwalikelasi' => $validated['kelas'],
                ]),
                'siswa' => siswa::create([
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'email' => $validated['email'],
                    'password' => $password,
                    'Asal Kelas' => $validated['kelas'],
                ]),
            };
        });

        return back()->with('success', 'Akun '.$this->roleLabel($validated['role']).' berhasil ditambahkan.');
    }

    public function updateGuruBp(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'tingkat' => ['required', Rule::in(['10', '11', '12'])],
            'no_wa' => ['required', 'string', 'max:50', 'regex:/^[0-9+(). -]+$/', 'regex:/\d/'],
        ]);

        GuruBp::findOrFail($id)->update($validated);

        return back()->with('success', 'Tingkat dan nomor WhatsApp Guru BP berhasil diperbarui.');
    }

    public function updateUser(Request $request, string $role, int $id): RedirectResponse
    {
        abort_unless(array_key_exists($role, RoleAccount::ROLE_TABLES), 404);

        $account = $this->findAccount($role, $id);
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'lowercase',
                Rule::unique(RoleAccount::resolveTable($role), 'email')->ignore($account->getKey()),
                function (string $attribute, string $value, \Closure $fail) use ($role): void {
                    foreach (array_keys(RoleAccount::ROLE_TABLES) as $otherRole) {
                        if ($otherRole !== $role
                            && DB::table(RoleAccount::resolveTable($otherRole))->where('email', $value)->exists()) {
                            $fail('Alamat surel sudah digunakan oleh akun lain.');

                            return;
                        }
                    }
                },
            ],
            'password' => ['nullable', 'string', 'min:8', 'max:255'],
            'kelas' => [
                Rule::requiredIf(in_array($role, ['wali_kelas', 'siswa'], true)),
                'nullable',
                'string',
                'max:100',
            ],
            'tingkat' => [
                Rule::requiredIf($role === 'guru_bp'),
                'nullable',
                Rule::in(['10', '11', '12']),
            ],
            'no_wa' => [
                Rule::requiredIf($role === 'guru_bp'),
                'nullable',
                'string',
                'max:50',
                'regex:/^[0-9+(). -]+$/',
                'regex:/\d/',
            ],
        ]);

        $attributes = match ($role) {
            'admin' => [
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
            ],
            'guru_bp' => [
                'nama_lengkap' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'tingkat' => $validated['tingkat'],
                'no_wa' => $validated['no_wa'],
            ],
            'wali_kelas' => [
                'nama_lengkap' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'kelas_yang_diwalikelasi' => $validated['kelas'],
            ],
            'siswa' => [
                'nama_lengkap' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'Asal Kelas' => $validated['kelas'],
            ],
        };

        if (! empty($validated['password'])) {
            $attributes['password'] = Hash::make($validated['password']);
        }

        $account->forceFill($attributes)->save();

        return back()->with('success', 'Akun '.$this->roleLabel($role).' berhasil diperbarui.');
    }

    public function destroyUser(string $role, int $id): RedirectResponse
    {
        abort_unless(array_key_exists($role, RoleAccount::ROLE_TABLES), 404);

        DB::transaction(function () use ($role, $id): void {
            $account = $this->findAccount($role, $id, true);
            if ($role === 'admin' && $id === (int) auth()->user()->getKey()) {
                throw ValidationException::withMessages([
                    'account' => 'Akun admin yang sedang digunakan tidak dapat dihapus.',
                ]);
            }

            $hasHistory = match ($role) {
                'guru_bp' => JadwalKonseling::where('id_guru_bp', $id)->exists()
                    || CatatanKonseling::where('id_guru_bp', $id)->exists(),
                'wali_kelas' => DaftarSiswaWalas::where('id_walas', $id)->exists()
                    || RujukanWalas::where('id_walas', $id)->exists(),
                'siswa' => BookMandiri::where('id_siswa', $id)->exists()
                    || CatatanKonseling::where('id_siswa', $id)->exists(),
                default => false,
            };

            if ($hasHistory) {
                throw ValidationException::withMessages([
                    'account' => 'Akun tidak dapat dihapus karena sudah memiliki data atau riwayat terkait.',
                ]);
            }

            $account->delete();
        });

        return back()->with('success', 'Akun '.$this->roleLabel($role).' berhasil dihapus.');
    }

    /**
     * @return array{id: int, role_key: string, name: string, email: string, role: string, class: ?string, tingkat: ?string, no_wa: ?string, created_at: mixed}
     */
    private function userRow(
        int $id,
        string $roleKey,
        string $name,
        string $email,
        string $role,
        ?string $class,
        ?string $tingkat,
        ?string $whatsapp,
        mixed $createdAt
    ): array {
        return [
            'id' => $id,
            'role_key' => $roleKey,
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'class' => $class,
            'tingkat' => $tingkat,
            'no_wa' => $whatsapp,
            'created_at' => $createdAt,
        ];
    }

    private function findAccount(string $role, int $id, bool $forUpdate = false): Model
    {
        $query = match ($role) {
            'admin' => User::where('role', 'admin'),
            'guru_bp' => GuruBp::query(),
            'wali_kelas' => Walas::query(),
            'siswa' => siswa::query(),
        };
        if ($forUpdate) {
            $query->lockForUpdate();
        }

        return $query->findOrFail($id);
    }

    private function roleLabel(string $role): string
    {
        return match ($role) {
            'admin' => 'Administrator',
            'guru_bp' => 'Guru BP',
            'wali_kelas' => 'Wali Kelas',
            'siswa' => 'Siswa',
        };
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function validatedReportFilters(Request $request): array
    {
        $validated = $request->validate([
            'report_period' => ['nullable', Rule::in(['all', 'week', 'month', 'year'])],
            'report_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        return [
            $validated['report_period'] ?? 'all',
            $validated['report_date'] ?? now()->toDateString(),
        ];
    }

    private function completedSessionsQuery(string $reportPeriod, string $reportDate): Builder
    {
        $periodBounds = $this->periodBounds($reportPeriod, $reportDate);
        $query = JadwalKonseling::with([
            'guruBp',
            'booking.siswa',
            'rujukanWalas.daftarSiswaWalas',
            'catatanKonseling',
        ])
            ->whereNotNull('selesai_pada')
            ->whereNotNull('id_guru_bp');

        if ($periodBounds['start'] !== null && $periodBounds['end'] !== null) {
            $query->whereBetween('selesai_pada', [
                $periodBounds['start'],
                $periodBounds['end'],
            ]);
        }

        return $query;
    }

    private static function spreadsheetSafeValue(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return preg_match('/^[\s]*[=+\-@]/u', $value) === 1 ? "'".$value : $value;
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
}
