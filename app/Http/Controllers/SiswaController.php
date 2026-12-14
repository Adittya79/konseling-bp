<?php

namespace App\Http\Controllers;

use App\Models\BookMandiri;
use App\Models\GuruBp;
use App\Models\JadwalKonseling;
use App\Models\siswa;
use App\Services\SchoolGradeService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = siswa::findOrFail(auth()->user()->getKey());
        $tingkat = SchoolGradeService::fromClass($siswa->{'Asal Kelas'});
        $guruBpList = $tingkat === null
            ? collect()
            : GuruBp::where('tingkat', $tingkat)->orderBy('nama_lengkap')->get();
        $riwayatkonseling = BookMandiri::with('jadwal.guruBp')
            ->where('id_siswa', $siswa->id)
            ->latest()
            ->get();
        $riwayatkonseling->each(function (BookMandiri $booking) use ($guruBpList, $siswa): void {
            $chatTeachers = $booking->jadwal?->guruBp
                ? collect([$booking->jadwal->guruBp])
                : $guruBpList;
            $booking->setAttribute('guru_bp_whatsapp', $chatTeachers
                ->map(function (GuruBp $guruBp) use ($booking, $siswa): array {
                    $kategori = match ($booking->kategori) {
                        'individu' => 'Konseling Individu',
                        'kelompok' => 'Bimbingan Kelompok',
                        'karir' => 'Konsultasi Karir / Studi',
                        default => 'Sesi Konseling',
                    };
                    $jadwal = $booking->jadwal?->jadwal_diajukan
                        ? Carbon::parse($booking->jadwal->jadwal_diajukan)->format('d-m-Y H:i')
                        : 'menunggu pengajuan jadwal';
                    $message = "Assalamu'alaikum Bapa/Ibu, ".$guruBp->nama_lengkap
                        .'. Saya '.$siswa->nama_lengkap.' dari kelas '.$siswa->{'Asal Kelas'}
                        .'. Saya baru saja mengajukan sesi konseling '.$kategori
                        .' terkait '.$booking->alasan
                        .' dengan usulan jadwal konseling '.$jadwal
                        .'. Saat ini pengajuan saya belum ada yang mengonfirmasi.'
                        .' Mohon bantuannya untuk dicek atau dikoordinasikan mengenai siapa Guru BP yang dapat mengambil sesi ini'
                        .' agar jadwalnya bisa segera dipastikan. Terima kasih atas waktunya.';

                    return [
                        'nama' => $guruBp->nama_lengkap,
                        'url' => $guruBp->whatsappUrl($message),
                    ];
                })
                ->filter(fn (array $guruBp): bool => $guruBp['url'] !== null)
                ->values());
        });
        $jadwalBerikutnya = $riwayatkonseling
            ->where('status', 'approved')
            ->filter(fn ($booking) => $booking->jadwal?->jadwal_konseling
                && $booking->jadwal?->selesai_pada === null
                && Carbon::parse($booking->jadwal->jadwal_konseling)->isFuture())
            ->sortBy(fn ($booking) => $booking->jadwal?->jadwal_konseling)
            ->first();

        $statistik = [
            'total_sesi' => $riwayatkonseling->count(),
            'proses' => $riwayatkonseling->where('status', 'pending')->count(),
            'diterima' => $riwayatkonseling->where('status', 'approved')->count(),
            'ditolak' => $riwayatkonseling->where('status', 'rejected')->count(),
            'jadwal_berikutnya' => $jadwalBerikutnya
                ? Carbon::parse($jadwalBerikutnya->jadwal->jadwal_konseling)->locale('id')->translatedFormat('d M Y H:i')
                : 'Belum ada jadwal',
        ];

        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $riwayatkonseling = $riwayatkonseling->filter(function (BookMandiri $booking) use ($search): bool {
                foreach ([$booking->jadwal?->jadwal_diajukan, $booking->jadwal?->jadwal_konseling] as $scheduleTime) {
                    if ($scheduleTime !== null
                        && stripos(Carbon::parse($scheduleTime)->locale('id')->translatedFormat('d M Y H:i'), $search) !== false) {
                        return true;
                    }
                }

                $statusLabel = match (true) {
                    $booking->status === 'approved' && $booking->jadwal?->selesai_pada !== null => 'Sesi selesai',
                    $booking->status === 'approved' && $booking->jadwal?->jadwal_konseling
                    && Carbon::parse($booking->jadwal->jadwal_konseling)->isPast() => 'Jadwal lewat - menunggu tindak lanjut Guru BP',
                    $booking->status === 'approved' && $booking->jadwal?->jadwal_konseling === null => 'Diterima - menunggu jadwal',
                    $booking->status === 'approved' => 'Diterima',
                    $booking->status === 'rejected' => 'Ditolak',
                    default => 'Menunggu',
                };

                foreach ([$booking->kategori, $booking->alasan, $booking->status, $statusLabel, $booking->no_wa] as $value) {
                    if ($value !== null && stripos((string) $value, $search) !== false) {
                        return true;
                    }
                }

                return false;
            })->values();
        }

        return view('content.siswa.dashboard_siswa', compact(
            'siswa',
            'tingkat',
            'statistik',
            'riwayatkonseling',
            'search'
        ));
    }

    public function create()
    {
        $siswa = siswa::findOrFail(auth()->user()->getKey());
        $tingkat = SchoolGradeService::fromClass($siswa->{'Asal Kelas'});
        $guruBpList = $tingkat === null
            ? collect()
            : GuruBp::where('tingkat', $tingkat)->orderBy('nama_lengkap')->get();
        $guruBpReady = $guruBpList->contains(fn (GuruBp $guruBp): bool => $guruBp->whatsappUrl('tes') !== null);

        return view('content.siswa.buat_konseling', compact('siswa', 'tingkat', 'guruBpList', 'guruBpReady'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kategori' => 'required|in:individu,kelompok,karir',
            'no_wa' => ['required', 'string', 'max:50', 'regex:/^[0-9+(). -]+$/', 'regex:/\d/'],
            'alasan' => 'required|string',
            'jadwal_diajukan' => ['required', 'date', 'after:now'],
        ]);

        $siswa = siswa::findOrFail($request->user()->getKey());
        $tingkat = SchoolGradeService::fromClass($siswa->{'Asal Kelas'});
        $guruBpExists = $tingkat !== null && GuruBp::where('tingkat', $tingkat)
            ->get()
            ->contains(fn (GuruBp $guruBp): bool => $guruBp->whatsappUrl('tes') !== null);

        if (! $guruBpExists) {
            throw ValidationException::withMessages([
                'jadwal_diajukan' => 'Belum ada Guru BP tingkat kelas Anda dengan nomor WhatsApp yang aktif. Hubungi administrator.',
            ]);
        }

        $bookingId = DB::transaction(function () use ($validatedData, $siswa): int {
            $siswa->no_wa = $validatedData['no_wa'];
            $siswa->save();

            $booking = BookMandiri::create([
                'id_siswa' => $siswa->id,
                'kategori' => $validatedData['kategori'],
                'no_wa' => $validatedData['no_wa'],
                'alasan' => $validatedData['alasan'],
                'status' => 'pending',
            ]);

            JadwalKonseling::create([
                'id_book_mandiri' => $booking->id,
                'jadwal_diajukan' => Carbon::parse($validatedData['jadwal_diajukan']),
            ]);

            return (int) $booking->id;
        });

        return redirect()->route('dashboard_siswa')->with(
            'success',
            'Pengajuan sesi konseling dan jadwal pilihan Anda sudah dikirim ke Guru BP tingkat '.$tingkat.'.'
        )->with('booking_submitted_id', $bookingId);
    }
}
