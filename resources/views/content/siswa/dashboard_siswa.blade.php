<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Beranda Siswa - Konseling BP</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F5F7] text-[#111111]">
    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
        type="button"
        class="text-white bg-[#111111] hover:bg-[#222222] focus:ring-4 focus:ring-amber-300 font-medium rounded-lg ms-3 mt-3 text-sm p-2 focus:outline-none inline-flex sm:hidden">
        <span class="sr-only">Buka bilah navigasi</span>
        <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
            fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h10" />
        </svg>
    </button>

    <!-- Sidebar Siswa -->
    <aside id="logo-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-full transition-transform -translate-x-full sm:translate-x-0 flex flex-col justify-between bg-[#0B0B0C] text-white border-e border-[#232326]"
        aria-label="Bilah navigasi samping">
        <div class="h-full px-3 py-4 overflow-y-auto flex flex-col justify-between">
            <div>
                <a href="{{ route('dashboard_siswa') }}" class="flex items-center ps-2.5 mb-6">
                    <div class="bg-[#FFD600] text-[#111111] p-1.5 rounded-lg me-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <span class="self-center text-lg font-bold tracking-wide whitespace-nowrap text-white">Konseling
                        BP</span>
                </a>
                <ul class="space-y-2 font-medium">
                    <li>
                        <a href="{{ route('dashboard_siswa') }}"
                            class="flex items-center px-3 py-2.5 text-[#111111] bg-[#FFD600] font-semibold rounded-lg group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-house" viewBox="0 0 16 16">
                                <path
                                    d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z" />
                            </svg>
                            <span class="ms-3">Beranda Siswa</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('buat_konseling') }}"
                            class="flex items-center px-3 py-2.5 text-neutral-300 rounded-lg hover:bg-[#1C1C1F] hover:text-white group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-clipboard-plus" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M8 7a.5.5 0 0 1 .5.5V9H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V10H6a.5.5 0 0 1 0-1h1.5V7.5A.5.5 0 0 1 8 7" />
                                <path
                                    d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z" />
                                <path
                                    d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z" />
                            </svg>
                            <span class="flex-1 ms-3 whitespace-nowrap">Buat Sesi Konseling</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Bagian Profil & Logout Siswa -->
            <div class="pt-4 border-t border-[#232326] space-y-3">
                <div class="flex items-center gap-3 px-2">
                    <div class="overflow-hidden">
                        <div class="text-xs font-semibold text-white truncate">{{ $siswa->nama_lengkap }}</div>
                        <div class="text-[10px] text-neutral-400 truncate">{{ $siswa->{'Asal Kelas'} }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center px-3 py-2 text-[#FF6B35] rounded-lg hover:bg-[#1C1C1F] group">
                        <svg class="shrink-0 w-5 h-5 text-[#FF6B35] transition duration-75 group-hover:text-[#FF4D2D]"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2" />
                        </svg>
                        <span class="ms-3 font-medium text-xs whitespace-nowrap">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Content Area -->
    <div class="p-6 sm:ml-64">
        <!-- Bagian Header Atas -->
        <div
            class="flex justify-between items-center bg-[#111111] text-white p-5 rounded-2xl border border-[#232326] shadow-sm mb-6">
            <div>
                <h1 class="text-xl font-bold text-white">Beranda Siswa - Bimbingan Konseling</h1>
                <p class="text-xs text-neutral-400 mt-0.5">Selamat datang, {{ $siswa->nama_lengkap }}. Kelola pengajuan
                    sesi konseling Anda di sini.</p>
            </div>

            <!-- Profil Siswa (Header) -->
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-semibold text-white">{{ $siswa->nama_lengkap }}</div>
                    <div class="text-xs text-[#FFD600]">{{ $siswa->{'Asal Kelas'} }}</div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl bg-amber-50 border border-[#FFD600] p-4 text-sm font-medium text-[#111111]">
                {{ session('success') }}
            </div>
        @endif

        @php
            $submittedBooking = $riwayatkonseling->firstWhere('id', session('booking_submitted_id'));
        @endphp
        @if ($submittedBooking)
            <div id="pengajuan-whatsapp-modal"
                class="fixed inset-0 z-[60] flex items-center justify-center bg-black/60 p-4" role="dialog"
                aria-modal="true" aria-labelledby="pengajuan-whatsapp-title">
                <section class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
                    <button type="button" data-close-chat-modal aria-label="Tutup popup"
                        class="absolute right-4 top-4 rounded-lg p-2 text-gray-500 hover:bg-gray-100 hover:text-[#111111]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-xl font-bold text-green-700"
                        aria-hidden="true">
                        ✓
                    </div>

                    <h2 id="pengajuan-whatsapp-title" class="pr-8 text-xl font-bold text-[#111111]">
                        Pengajuan berhasil dikirim
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Untuk mempercepat konfirmasi, Anda bisa langsung menghubungi Guru BP tingkat
                        {{ $tingkat ?? 'kelas Anda' }} melalui WhatsApp.
                    </p>

                    @if ($submittedBooking->guru_bp_whatsapp->isNotEmpty())
                        <div class="mt-5 space-y-3">
                            @foreach ($submittedBooking->guru_bp_whatsapp as $guru)
                                <a href="{{ $guru['url'] }}" target="_blank" rel="noopener noreferrer"
                                    class="flex items-center justify-between gap-3 rounded-xl bg-green-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-green-800">
                                    <span>Hubungi {{ $guru['nama'] }} melalui WhatsApp</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endforeach
                        </div>
                        <p class="mt-3 text-xs text-gray-500">
                            WhatsApp akan membuka pesan pengajuan yang sudah disiapkan. Tekan tombol Kirim di WhatsApp
                            agar pesan benar-benar terkirim.
                        </p>
                    @else
                        <p class="mt-5 rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                            Nomor WhatsApp Guru BP belum tersedia. Pengajuan Anda tetap tersimpan dan menunggu
                            konfirmasi melalui aplikasi.
                        </p>
                    @endif

                    <div class="mt-6 flex justify-end">
                        <button type="button" data-close-chat-modal
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Nanti saja
                        </button>
                    </div>
                </section>
            </div>

            <script>
                (() => {
                    const modal = document.getElementById('pengajuan-whatsapp-modal');
                    const closeModal = () => modal.classList.add('hidden');

                    modal.querySelectorAll('[data-close-chat-modal]').forEach((button) => {
                        button.addEventListener('click', closeModal);
                    });
                    modal.addEventListener('click', (event) => {
                        if (event.target === modal) {
                            closeModal();
                        }
                    });
                    document.addEventListener('keydown', (event) => {
                        if (event.key === 'Escape') {
                            closeModal();
                        }
                    });
                })();
            </script>
        @endif

        <!-- Bagian Ringkasan (Disesuaikan untuk Beranda Siswa) -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
            <!-- Card 1: Total Sesi Konseling Saya -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 text-[#111111] bg-[#FFD600] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Total Sesi Saya</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['total_sesi'] ?? 0 }}</h4>
                </div>
            </div>

            <!-- Card 2: Status Pengajuan (Proses) -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 text-white bg-[#FF4D2D] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Menunggu / Proses</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['proses'] ?? 0 }} Pengajuan</h4>
                </div>
            </div>

            <!-- Card 3: Sesi Selesai -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 text-white bg-[#2563EB] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Pengajuan Diterima</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['diterima'] }}</h4>
                </div>
            </div>

            <!-- Card 4: Jadwal Konseling Berikutnya -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 bg-[#111111] text-[#FFD600] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Jadwal Berikutnya</p>
                    <h4 class="text-sm font-bold text-[#111111]">{{ $statistik['jadwal_berikutnya'] }}</h4>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm bg-white">
            <div
                class="flex flex-col gap-3 border-b border-gray-200 bg-white px-6 py-4 md:flex-row md:items-center md:justify-between">
                <h2 class="font-bold text-[#111111]">Riwayat Pengajuan Sesi Konseling Saya</h2>
                <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                    <form method="GET" action="{{ route('dashboard_siswa') }}"
                        class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full sm:w-auto">
                        <div class="relative flex-1 sm:w-64">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                                </svg>
                            </span>
                            <input type="search" name="search" value="{{ $search }}"
                                placeholder="Cari kategori, alasan, status..." aria-label="Cari riwayat konseling"
                                class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] pl-10 pr-3.5 py-2 text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                        </div>
                        <button type="submit"
                            class="rounded-xl bg-[#111111] px-4 py-2 text-sm font-bold text-[#FFD600] hover:bg-[#222222] transition shrink-0">
                            Cari
                        </button>
                        @if (!empty($search))
                            <a href="{{ route('dashboard_siswa') }}"
                                class="rounded-xl border border-gray-300 bg-white px-3.5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 transition shrink-0">
                                Hapus Pencarian
                            </a>
                        @endif
                    </form>
                    <a href="{{ route('buat_konseling') }}"
                        class="rounded-xl bg-[#FFD600] px-4 py-2 text-sm font-bold text-[#111111] shadow-sm transition hover:bg-amber-400 shrink-0">
                        + Buat Sesi Konseling
                    </a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm text-gray-600">
                    <thead
                        class="bg-[#F4F5F7] border-b border-gray-200 text-[#111111] uppercase text-xs tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-semibold">Jadwal / Tanggal Usulan</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Status Pengajuan</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Kategori Layanan</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Alasan</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Hubungi Guru BP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($riwayatkonseling as $booking)
                            @php
                                $statusClass = match (true) {
                                    $booking->jadwal?->selesai_pada !== null
                                        => 'bg-green-50 text-green-700 border-green-200',
                                    $booking->status === 'approved' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    $booking->status === 'rejected' => 'bg-red-50 text-red-600 border-red-200',
                                    default => 'bg-amber-100 text-[#111111] border-[#FFD600]',
                                };
                                $statusLabel = match (true) {
                                    $booking->status === 'approved' && $booking->jadwal?->selesai_pada !== null
                                        => 'Sesi selesai',
                                    $booking->status === 'approved' &&
                                        $booking->jadwal?->jadwal_konseling &&
                                        \Illuminate\Support\Carbon::parse($booking->jadwal->jadwal_konseling)->isPast()
                                        => 'Jadwal lewat - menunggu tindak lanjut Guru BP',
                                    $booking->status === 'approved' && $booking->jadwal?->jadwal_konseling
                                        => 'Diterima',
                                    $booking->status === 'approved' => 'Diterima - menunggu jadwal',
                                    $booking->status === 'rejected' => 'Ditolak',
                                    default => 'Menunggu',
                                };
                            @endphp
                            <tr class="hover:bg-amber-50/40 transition">
                                <td class="px-6 py-4 font-semibold text-[#111111]">
                                    @if ($booking->jadwal?->jadwal_konseling)
                                        {{ \Illuminate\Support\Carbon::parse($booking->jadwal->jadwal_konseling)->locale('id')->translatedFormat('d M Y H:i') }}
                                    @elseif ($booking->jadwal?->jadwal_diajukan)
                                        <span class="text-amber-800">Usulan:
                                            {{ \Illuminate\Support\Carbon::parse($booking->jadwal->jadwal_diajukan)->locale('id')->translatedFormat('d M Y H:i') }}</span>
                                    @else
                                        <span class="text-gray-400">Belum dijadwalkan</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    {{ match ($booking->kategori) {
                                        'individu' => 'Individu',
                                        'kelompok' => 'Kelompok',
                                        'karir' => 'Karier',
                                        default => 'Tidak ditentukan',
                                    } }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $booking->alasan }}</td>
                                <td class="px-6 py-4">
                                    @if ($booking->status !== 'rejected' && $booking->guru_bp_whatsapp->isNotEmpty())
                                        <div class="space-y-1">
                                            @foreach ($booking->guru_bp_whatsapp as $guru)
                                                <a href="{{ $guru['url'] }}" target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="block text-xs font-bold text-[#111111] hover:underline">
                                                    Hubungi {{ $guru['nama'] }} melalui WhatsApp
                                                </a>
                                            @endforeach
                                            <span class="block text-[10px] text-gray-500">Pesan belum terkirim sampai
                                                Anda
                                                menekan Kirim di WhatsApp.</span>
                                        </div>
                                    @elseif ($booking->status !== 'rejected')
                                        <span class="text-xs text-gray-500">Kontak Guru BP belum tersedia.</span>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada pengajuan
                                    konseling.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('components.login-success-popup')
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>

</html>
