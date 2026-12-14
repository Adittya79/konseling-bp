<?php

namespace App\Http\Controllers;

use App\Models\BookMandiri;
use App\Models\CatatanKonseling;
use App\Models\DaftarSiswaWalas;
use App\Models\GuruBp;
use App\Models\JadwalKonseling;
use App\Models\RujukanWalas;
use App\Models\siswa;
use App\Models\Walas;
use App\Services\SchoolGradeService;
use App\Services\StudentRosterImportService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class walasController extends Controller
{
    public function index(Request $request): View
    {
        $walas = Walas::findOrFail(auth()->user()->getKey());
        $kelas = $walas->kelas_yang_diwalikelasi;
        $daftarSiswa = DaftarSiswaWalas::where('id_walas', $walas->id)
            ->where('kelas', $kelas);
        $rosterIds = DaftarSiswaWalas::where('id_walas', $walas->id)
            ->where('kelas', $kelas)
            ->select('id');
        $siswaIds = siswa::where('Asal Kelas', $kelas)->select('id');
        $daftarRujukan = RujukanWalas::with(['jadwal.guruBp', 'daftarSiswaWalas'])
            ->where('id_walas', $walas->id)
            ->latest()
            ->get();
        $guruBpByTingkat = GuruBp::whereIn('tingkat', ['10', '11', '12'])
            ->orderBy('nama_lengkap')
            ->get()
            ->groupBy('tingkat');
        $daftarRujukan->each(function (RujukanWalas $rujukan) use ($guruBpByTingkat): void {
            $student = $rujukan->daftarSiswaWalas;
            $tingkat = SchoolGradeService::fromClass($student?->kelas);
            $guruBpList = $tingkat === null ? collect() : $guruBpByTingkat->get($tingkat, collect());
            $message = 'Halo, saya wali kelas '.$rujukan->nama_walas_pengirim.' dari kelas '
                .$rujukan->kelas_walas_pengirim.'. Saya mengajukan rujukan konseling untuk '
                .($student?->nama_siswa ?? 'siswa').' (pengajuan #'.$rujukan->id.'). Jadwal usulan: '
                .($rujukan->jadwal?->jadwal_diajukan
                    ? Carbon::parse($rujukan->jadwal->jadwal_diajukan)->format('d-m-Y H:i')
                    : 'menunggu pengajuan jadwal');
            $chatTeachers = $rujukan->jadwal?->guruBp
                ? collect([$rujukan->jadwal->guruBp])
                : $guruBpList;
            $rujukan->setAttribute('guru_bp_whatsapp', $chatTeachers
                ->map(fn (GuruBp $guruBp): array => [
                    'nama' => $guruBp->nama_lengkap,
                    'url' => $guruBp->whatsappUrl($message),
                ])
                ->filter(fn (array $guruBp): bool => $guruBp['url'] !== null)
                ->values());
        });

        $statistik = [
            'siswa_perwalian' => (clone $daftarSiswa)->count(),
            'sedang_dirujuk' => $daftarRujukan->count(),
            'booking_diterima' => BookMandiri::whereIn('id_siswa', $siswaIds)
                ->where('status', 'approved')
                ->count(),
            'catatan_konseling' => CatatanKonseling::where(function ($query) use ($siswaIds, $rosterIds): void {
                $query->whereIn('id_siswa', $siswaIds)
                    ->orWhereIn('id_daftar_siswa_walas', $rosterIds);
            })->count(),
        ];
        $rosterStudents = (clone $daftarSiswa)->orderBy('nama_siswa')->get();

        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $daftarRujukan = $daftarRujukan->filter(function (RujukanWalas $referral) use ($search): bool {
                $statusLabel = $referral->jadwal?->selesai_pada !== null
                    ? 'Sesi selesai'
                    : match ($referral->status) {
                        'approved' => 'Jadwal disetujui',
                        'pending' => 'Menunggu',
                        'rejected' => 'Ditolak',
                        default => 'Tidak diketahui',
                    };
                $values = [
                    $referral->daftarSiswaWalas?->nama_siswa,
                    $referral->daftarSiswaWalas?->kelas,
                    $referral->alasan,
                    $referral->status,
                    $statusLabel,
                    $referral->nama_walas_pengirim,
                    $referral->kelas_walas_pengirim,
                    $referral->jadwal?->jadwal_diajukan,
                    $referral->jadwal?->jadwal_konseling,
                ];

                foreach ($values as $value) {
                    if ($value !== null && stripos((string) $value, $search) !== false) {
                        return true;
                    }
                }

                return false;
            })->values();
        }

        return view('content.walas.dashboard_walas', compact(
            'walas',
            'kelas',
            'statistik',
            'daftarRujukan',
            'rosterStudents',
            'search'
        ));
    }

    public function siswa(Request $request)
    {
        $walas = Walas::findOrFail(auth()->user()->getKey());
        $kelas = $walas->kelas_yang_diwalikelasi;
        $search = trim((string) $request->input('search', ''));
        $query = DaftarSiswaWalas::where('id_walas', $walas->id)
            ->where('kelas', $kelas)
            ->withCount('catatanKonseling');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_siswa', 'like', "%{$search}%")
                    ->orWhere('no_hp_siswa', 'like', "%{$search}%")
                    ->orWhere('no_hp_orang_tua', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%");
            });
        }
        $daftarSiswa = $query->orderBy('nama_siswa')
            ->paginate(15)->withQueryString();

        return view('content.walas.daftar_siswa', compact('walas', 'kelas', 'daftarSiswa', 'search'));
    }

    public function updateSiswa(Request $request, int $id)
    {
        $validatedData = $request->validate([
            'nama_siswa' => ['required', 'string', 'max:255'],
            'no_hp_siswa' => ['required', 'string', 'max:50'],
            'no_hp_orang_tua' => ['required', 'string', 'max:50'],
            'nis' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('table_kontak_walas', 'nis')->ignore($id),
            ],
        ]);

        $walas = Walas::findOrFail($request->user()->getKey());
        $student = DaftarSiswaWalas::where('id_walas', $walas->id)
            ->where('kelas', $walas->kelas_yang_diwalikelasi)
            ->findOrFail($id);
        $student->update($validatedData);

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroySiswa(Request $request, int $id)
    {
        $walas = Walas::findOrFail($request->user()->getKey());
        $student = DaftarSiswaWalas::where('id_walas', $walas->id)
            ->where('kelas', $walas->kelas_yang_diwalikelasi)
            ->findOrFail($id);

        if ($student->catatanKonseling()->exists()
            || RujukanWalas::where('id_daftar_siswa_walas', $student->id)->exists()) {
            throw ValidationException::withMessages([
                'student' => 'Data siswa tidak dapat dihapus karena sudah memiliki rujukan atau catatan konseling.',
            ]);
        }

        $student->delete();

        return back()->with('success', 'Data siswa berhasil dihapus.');
    }

    public function storeSiswa(Request $request)
    {
        $validatedData = $request->validate([
            'nama_siswa' => ['required', 'string', 'max:255'],
            'no_hp_siswa' => ['required', 'string', 'max:50'],
            'no_hp_orang_tua' => ['required', 'string', 'max:50'],
            'nis' => ['nullable', 'string', 'max:50', Rule::unique('table_kontak_walas', 'nis')],
        ]);

        $walas = Walas::findOrFail($request->user()->getKey());
        DaftarSiswaWalas::create([
            'id_walas' => $walas->id,
            'nama_siswa' => $validatedData['nama_siswa'],
            'kelas' => $walas->kelas_yang_diwalikelasi,
            'no_hp_siswa' => $validatedData['no_hp_siswa'],
            'no_hp_orang_tua' => $validatedData['no_hp_orang_tua'],
            'nis' => $validatedData['nis'] ?? null,
        ]);

        return back()->with('success', 'Data siswa berhasil ditambahkan ke daftar kelas.');
    }

    public function importSiswa(Request $request, StudentRosterImportService $importer)
    {
        $validated = $request->validate([
            'file' => [
                'required',
                'file',
                'max:10240',
                function (string $attribute, mixed $file, \Closure $fail): void {
                    if (! $file instanceof UploadedFile) {
                        return;
                    }

                    if (! in_array(strtolower($file->getClientOriginalExtension()), ['xlsx', 'csv', 'pdf'], true)) {
                        $fail('Berkas harus berformat XLSX, CSV, atau PDF.');
                    }
                },
            ],
        ]);

        $walas = Walas::findOrFail($request->user()->getKey());
        $rows = $importer->read($validated['file']);

        if ($rows === []) {
            throw ValidationException::withMessages([
                'file' => 'Berkas tidak berisi data siswa yang dapat diimpor.',
            ]);
        }

        $validRows = [];
        $errors = [];

        foreach ($rows as $row) {
            $rowNumber = $row['row_number'];
            unset($row['row_number']);

            $row['nis'] = $row['nis'] ?: null;
            $validator = Validator::make($row, [
                'nama_siswa' => ['required', 'string', 'max:255'],
                'kelas' => ['required', 'string', 'max:100'],
                'no_hp_siswa' => ['required', 'string', 'max:50'],
                'no_hp_orang_tua' => ['required', 'string', 'max:50'],
                'nis' => [
                    'nullable',
                    'string',
                    'max:50',
                    Rule::unique('table_kontak_walas', 'nis')
                        ->where(fn ($query) => $query->where('id_walas', '!=', $walas->id)),
                ],
            ]);

            if ($validator->fails()) {
                $errors[] = 'Baris '.$rowNumber.': '.implode(' ', $validator->errors()->all());

                continue;
            }

            $student = $validator->validated();
            if (strcasecmp(trim($student['kelas']), trim($walas->kelas_yang_diwalikelasi ?? '')) !== 0) {
                $errors[] = 'Baris '.$rowNumber.': kelas harus sama dengan kelas perwalian Anda.';

                continue;
            }

            $validRows[] = $student;
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['file' => $errors]);
        }

        try {
            $counts = DB::transaction(function () use ($validRows, $walas): array {
                $created = 0;
                $updated = 0;

                foreach ($validRows as $student) {
                    $values = [
                        'id_walas' => $walas->id,
                        'nama_siswa' => $student['nama_siswa'],
                        'kelas' => $walas->kelas_yang_diwalikelasi,
                        'no_hp_siswa' => $student['no_hp_siswa'],
                        'no_hp_orang_tua' => $student['no_hp_orang_tua'],
                        'nis' => $student['nis'],
                    ];

                    if ($student['nis'] !== null) {
                        $record = DaftarSiswaWalas::where('nis', $student['nis'])->first();
                        if ($record !== null && (int) $record->id_walas !== (int) $walas->id) {
                            throw ValidationException::withMessages([
                                'file' => 'NIS '.$student['nis'].' sudah digunakan oleh siswa lain.',
                            ]);
                        }

                        if ($record === null) {
                            $record = DaftarSiswaWalas::create($values);
                            $created++;
                        } else {
                            $record->update($values);
                            $updated++;
                        }

                        continue;
                    }

                    $record = DaftarSiswaWalas::updateOrCreate([
                        'id_walas' => $walas->id,
                        'nama_siswa' => $student['nama_siswa'],
                        'no_hp_orang_tua' => $student['no_hp_orang_tua'],
                    ], $values);

                    $record->wasRecentlyCreated ? $created++ : $updated++;
                }

                return compact('created', 'updated');
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'file' => 'Salah satu NIS sudah digunakan oleh siswa lain.',
            ]);
        }

        return back()->with(
            'success',
            "Impor selesai: {$counts['created']} siswa ditambahkan, {$counts['updated']} data diperbarui."
        );
    }

    public function createRujukan()
    {
        $walas = Walas::findOrFail(auth()->user()->getKey());
        $daftarSiswa = DaftarSiswaWalas::where('id_walas', $walas->id)
            ->where('kelas', $walas->kelas_yang_diwalikelasi)
            ->orderBy('nama_siswa')
            ->get();
        $tingkat = SchoolGradeService::fromClass($walas->kelas_yang_diwalikelasi);
        $guruBpList = $tingkat === null
            ? collect()
            : GuruBp::where('tingkat', $tingkat)->orderBy('nama_lengkap')->get();
        $guruBpReady = $guruBpList->contains(fn (GuruBp $guruBp): bool => $guruBp->whatsappUrl('tes') !== null);

        return view('content.walas.rujukan', compact('walas', 'daftarSiswa', 'tingkat', 'guruBpList', 'guruBpReady'));
    }

    public function storeRujukan(Request $request)
    {
        $walas = Walas::findOrFail($request->user()->getKey());
        $class = $walas->kelas_yang_diwalikelasi;
        $rosterTable = (new DaftarSiswaWalas)->getTable();
        $validatedData = $request->validate([
            'id_daftar_siswa_walas' => [
                'required',
                Rule::exists($rosterTable, 'id')->where(
                    fn ($query) => $query
                        ->where('id_walas', $walas->id)
                        ->where('kelas', $class)
                ),
            ],
            'alasan' => 'required|string',
            'jadwal_diajukan' => ['required', 'date', 'after:now'],
        ]);

        $student = DaftarSiswaWalas::where('id_walas', $walas->id)
            ->where('kelas', $class)
            ->whereKey($validatedData['id_daftar_siswa_walas'])
            ->firstOrFail();

        $tingkat = SchoolGradeService::fromClass($student->kelas);
        $guruBpExists = $tingkat !== null && GuruBp::where('tingkat', $tingkat)
            ->get()
            ->contains(fn (GuruBp $guruBp): bool => $guruBp->whatsappUrl('tes') !== null);

        if (! $guruBpExists) {
            throw ValidationException::withMessages([
                'jadwal_diajukan' => 'Belum ada Guru BP untuk tingkat siswa ini dengan nomor WhatsApp aktif. Hubungi administrator.',
            ]);
        }

        DB::transaction(function () use ($validatedData, $walas, $student, $class): void {
            $rujukan = RujukanWalas::create([
                'id_walas' => $walas->id,
                'id_daftar_siswa_walas' => $student->id,
                'no_wa' => $student->no_hp_siswa,
                'no_hp_siswa' => $student->no_hp_siswa,
                'no_hp_orang_tua' => $student->no_hp_orang_tua,
                'nama_walas_pengirim' => $walas->nama_lengkap,
                'kelas_walas_pengirim' => $class,
                'alasan' => $validatedData['alasan'],
                'status' => 'pending',
            ]);

            JadwalKonseling::create([
                'id_rujukan_walas' => $rujukan->id,
                'jadwal_diajukan' => Carbon::parse($validatedData['jadwal_diajukan']),
            ]);
        });

        return redirect()->route('walas.dashboard_walas')->with(
            'success',
            'Rujukan dan jadwal pilihan siswa berhasil diajukan ke Guru BP tingkat '.$tingkat.'.'
        );
    }

    public function updateRujukan(Request $request, int $id)
    {
        $walas = Walas::findOrFail($request->user()->getKey());
        $class = $walas->kelas_yang_diwalikelasi;
        $rosterTable = (new DaftarSiswaWalas)->getTable();
        $validatedData = $request->validate([
            'id_daftar_siswa_walas' => [
                'required',
                Rule::exists($rosterTable, 'id')->where(
                    fn ($query) => $query
                        ->where('id_walas', $walas->id)
                        ->where('kelas', $class)
                ),
            ],
            'alasan' => ['required', 'string', 'max:5000'],
            'jadwal_diajukan' => ['required', 'date', 'after:now'],
        ]);

        DB::transaction(function () use ($validatedData, $walas, $class, $id): void {
            $rujukan = $this->findEditableReferral($walas, $id);
            $student = DaftarSiswaWalas::where('id_walas', $walas->id)
                ->where('kelas', $class)
                ->findOrFail($validatedData['id_daftar_siswa_walas']);
            $rujukan->update([
                'id_daftar_siswa_walas' => $student->id,
                'no_wa' => $student->no_hp_siswa,
                'no_hp_siswa' => $student->no_hp_siswa,
                'no_hp_orang_tua' => $student->no_hp_orang_tua,
                'nama_walas_pengirim' => $walas->nama_lengkap,
                'kelas_walas_pengirim' => $class,
                'alasan' => $validatedData['alasan'],
            ]);
            $rujukan->jadwal->update([
                'jadwal_diajukan' => Carbon::parse($validatedData['jadwal_diajukan']),
            ]);
        });

        return back()->with('success', 'Rujukan berhasil diperbarui.');
    }

    public function destroyRujukan(Request $request, int $id)
    {
        $walas = Walas::findOrFail($request->user()->getKey());

        DB::transaction(function () use ($walas, $id): void {
            $rujukan = $this->findEditableReferral($walas, $id);
            $rujukan->delete();
        });

        return back()->with('success', 'Rujukan yang belum diproses berhasil dihapus.');
    }

    private function findEditableReferral(Walas $walas, int $id): RujukanWalas
    {
        $rujukan = RujukanWalas::where('id_walas', $walas->id)
            ->lockForUpdate()
            ->findOrFail($id);
        $jadwal = JadwalKonseling::where('id_rujukan_walas', $rujukan->id)
            ->lockForUpdate()
            ->first();

        if ($rujukan->status !== 'pending'
            || $jadwal === null
            || $jadwal->id_guru_bp !== null
            || $jadwal->jadwal_konseling !== null
            || $jadwal->selesai_pada !== null
            || $jadwal->catatanKonseling()->exists()) {
            throw ValidationException::withMessages([
                'referral' => 'Hanya rujukan yang belum diproses dan belum ditangani Guru BP yang dapat diubah atau dihapus.',
            ]);
        }

        $rujukan->setRelation('jadwal', $jadwal);

        return $rujukan;
    }
}
