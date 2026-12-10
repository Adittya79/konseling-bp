<?php

namespace App\Http\Controllers;

use App\Models\BookMandiri;
use App\Models\GuruBp;
use App\Models\JadwalKonseling;
use App\Models\RoleAccount;
use App\Models\siswa;
use App\Models\User;
use App\Models\Walas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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
            $users->push($this->userRow($admin->name, $admin->email, 'Admin', null, $admin->created_at));
        }

        foreach ($guruBpList as $guruBp) {
            $users->push($this->userRow($guruBp->nama_lengkap, $guruBp->email, 'Guru BP', null, $guruBp->created_at));
        }

        foreach ($walasList as $wali) {
            $users->push($this->userRow(
                $wali->nama_lengkap,
                $wali->email,
                'Wali Kelas',
                $wali->kelas_yang_diwalikelasi,
                $wali->created_at
            ));
        }

        foreach ($siswaList as $student) {
            $users->push($this->userRow(
                $student->nama_lengkap,
                $student->email,
                'Siswa',
                $student->{'Asal Kelas'},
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
                implode(' ', array_filter([$user['name'], $user['email'], $user['role'], $user['class']])),
                $userSearch
            ) !== false)->values();
        }

        $bookingsQuery = BookMandiri::with(['siswa', 'jadwal']);
        if ($bookingSearch !== '') {
            $like = '%'.$bookingSearch.'%';
            $bookingsQuery->where(function (Builder $query) use ($like): void {
                $query->where('kategori', 'like', $like)
                    ->orWhere('alasan', 'like', $like)
                    ->orWhere('status', 'like', $like)
                    ->orWhereHas('siswa', function (Builder $studentQuery) use ($like): void {
                        $studentQuery->where('nama_lengkap', 'like', $like)
                            ->orWhere('Asal Kelas', 'like', $like);
                    });
            });
        }
        $bookings = $bookingsQuery->latest()->paginate(10)->withQueryString();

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
        $validated = $request->validate([
            'report_period' => ['nullable', Rule::in(['all', 'week', 'month', 'year'])],
            'report_date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $reportPeriod = $validated['report_period'] ?? 'all';
        $reportDate = $validated['report_date'] ?? now()->toDateString();
        $periodBounds = $this->periodBounds($reportPeriod, $reportDate);
        $completedSessionsQuery = JadwalKonseling::with([
            'guruBp',
            'booking.siswa',
            'rujukanWalas.daftarSiswaWalas',
            'catatanKonseling',
        ])
            ->whereNotNull('selesai_pada')
            ->whereNotNull('id_guru_bp');
        if ($periodBounds['start'] !== null && $periodBounds['end'] !== null) {
            $completedSessionsQuery->whereBetween('selesai_pada', [
                $periodBounds['start'],
                $periodBounds['end'],
            ]);
        }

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
                            $fail('Email sudah digunakan oleh akun lain.');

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

        return back()->with('success', 'Akun '.$validated['role'].' berhasil ditambahkan.');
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

    /**
     * @return array{name: string, email: string, role: string, class: ?string, created_at: mixed}
     */
    private function userRow(string $name, string $email, string $role, ?string $class, mixed $createdAt): array
    {
        return [
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'class' => $class,
            'created_at' => $createdAt,
        ];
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
