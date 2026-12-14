<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Beranda Wali Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F5F7] text-[#111111]">
    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
        type="button"
        class="text-white bg-[#111111] hover:bg-[#222222] focus:ring-4 focus:ring-amber-300 font-medium rounded-lg ms-3 mt-3 text-sm p-2 focus:outline-none inline-flex sm:hidden">
        <span class="sr-only">Buka bilah navigasi</span>
        <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
            viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h10" />
        </svg>
    </button>

    <!-- Sidebar Wali Kelas -->
    <aside id="logo-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-full transition-transform -translate-x-full sm:translate-x-0 flex flex-col justify-between bg-[#0B0B0C] text-white border-e border-[#232326]"
        aria-label="Bilah navigasi samping">
        <div class="h-full px-3 py-4 overflow-y-auto flex flex-col justify-between">
            <div>
                <a href="{{ route('walas.dashboard_walas') }}" class="flex items-center ps-2.5 mb-6">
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
                        <a href="{{ route('walas.dashboard_walas') }}"
                            class="flex items-center px-3 py-2.5 text-[#111111] bg-[#FFD600] font-semibold rounded-lg group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-house" viewBox="0 0 16 16">
                                <path
                                    d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z" />
                            </svg>
                            <span class="ms-3">Beranda</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('walas.daftar_siswa') }}"
                            class="flex items-center px-3 py-2.5 text-neutral-300 rounded-lg hover:bg-[#1C1C1F] hover:text-white group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-file-earmark-person" viewBox="0 0 16 16">
                                <path d="M11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                                <path
                                    d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2v9.255S12 12 8 12s-5 1.755-5 1.755V2a1 1 0 0 1 1-1h5.5z" />
                            </svg>
                            <span class="flex-1 ms-3 whitespace-nowrap">Daftar Siswa</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('walas.buat_rujukan') }}"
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
                            <span class="flex-1 ms-3 whitespace-nowrap">Buat Rujukan</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Bagian Profil & Logout Walas -->
            <div class="pt-4 border-t border-[#232326] space-y-3">
                <div class="flex items-center gap-3 px-2">
                    <div class="overflow-hidden">
                        <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] text-neutral-400 truncate">Wali Kelas {{ $kelas }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center px-3 py-2 text-[#FF6B35] rounded-lg hover:bg-[#1C1C1F] group">
                        <svg class="shrink-0 w-5 h-5 text-[#FF6B35] transition duration-75 group-hover:text-[#FF4D2D]"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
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
        @if (session('success'))
            <div class="mb-4 rounded-xl bg-amber-50 border border-[#FFD600] p-4 text-sm font-medium text-[#111111]">
                {{ session('success') }}
            </div>
        @endif
        <!--Header Atas -->
        <div
            class="flex justify-between items-center bg-[#111111] text-white p-5 rounded-2xl border border-[#232326] shadow-sm mb-6">
            <div>
                <h1 class="text-xl font-bold text-white">Beranda Wali Kelas ({{ $kelas }})</h1>
                <p class="text-xs text-neutral-400 mt-0.5">Pantau rekam jejak konseling dan buat rujukan siswa
                    perwalian Anda.</p>
            </div>

            <!-- Profil Walas (Header) -->
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-[#FFD600]">Wali Kelas {{ $kelas }}</div>
                </div>
            </div>
        </div>

        <!-- Cards Section -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
            <!-- Card 1: Total Siswa Perwalian -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 text-[#111111] bg-[#FFD600] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Siswa Perwalian</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['siswa_perwalian'] }} Siswa</h4>
                </div>
            </div>

            <!-- Card 2: Siswa Dalam Pemantauan / Rujukan -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 text-white bg-[#2563EB] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Rujukan ke Guru BP</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['sedang_dirujuk'] }} Rujukan</h4>
                </div>
            </div>

            <!-- Card 3: Panggilan Ortu Kelas -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 text-white bg-[#FF4D2D] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Pengajuan Diterima Guru BP</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['booking_diterima'] }} Pengajuan</h4>
                </div>
            </div>

            <!-- Card 4: Catatan Konseling -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 bg-[#111111] text-[#FFD600] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Catatan Konseling</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['catatan_konseling'] }} Catatan</h4>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm bg-white">
            <!-- Header Tabel -->
            <div
                class="flex flex-col gap-3 border-b border-gray-200 bg-white px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-bold text-[#111111]">Daftar Rujukan & Konseling Siswa Perwalian</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Pantau status rujukan dan jadwal konseling siswa kelas Anda.
                    </p>
                </div>
                <a href="{{ route('walas.buat_rujukan') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-[#FFD600] px-4 py-2.5 text-xs font-bold text-[#111111] shadow-sm transition hover:bg-amber-400">
                    + Buat Rujukan Baru
                </a>
            </div>

            <!-- Bar Search Terpisah & Lebih Jelas -->
            <div class="border-b border-gray-200 bg-[#F9FAFB] px-6 py-4">
                <form method="GET" action="{{ route('walas.dashboard_walas') }}"
                    class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <label for="search-rujukan" class="sr-only">Cari rujukan siswa</label>
                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z" />
                            </svg>
                        </div>
                        <input id="search-rujukan" type="search" name="search" value="{{ $search }}"
                            placeholder="Cari nama siswa, kelas, atau alasan rujukan..."
                            class="w-full rounded-xl border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-sm text-[#111111] placeholder-gray-400 shadow-xs focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600]">
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-[#111111] px-5 py-2.5 text-sm font-bold text-[#FFD600] shadow-xs hover:bg-[#222222] transition">
                            Cari Data
                        </button>
                        @if (!empty($search))
                            <a href="{{ route('walas.dashboard_walas') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">
                                Hapus Pencarian
                            </a>
                        @endif
                    </div>
                </form>
                @if (!empty($search))
                    <p class="mt-2 text-xs text-gray-600">
                        Menampilkan hasil pencarian untuk: <span class="font-bold text-[#111111]">"{{ $search }}"</span>
                    </p>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm text-gray-600">
                    <thead
                        class="bg-[#F4F5F7] border-b border-gray-200 text-[#111111] uppercase text-xs tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Nama Siswa & Kelas</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Usulan / Jadwal Konseling</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Alasan</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Sumber & Status</th>
                            <th scope="col" class="px-6 py-3.5 text-center font-semibold">Rincian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($daftarRujukan as $rujukan)
                                                <tr class="align-middle hover:bg-amber-50/40 transition">
                                                    <td class="px-6 py-4">
                                                        <div class="font-semibold text-[#111111]">
                                                            {{ $rujukan->daftarSiswaWalas?->nama_siswa ?? 'Siswa tidak ditemukan' }}
                                                        </div>
                                                        <div class="text-xs text-gray-400">
                                                            {{ $rujukan->daftarSiswaWalas?->kelas ?? $rujukan->kelas_walas_pengirim ?? '-' }}
                                                        </div>
                                                    </td>
                                                    <td class="px-6 py-4 text-gray-700">
                                                        @if ($rujukan->jadwal?->jadwal_konseling)
                                                            <span class="block text-xs font-semibold text-blue-700">
                                                                Jadwal:
                                                                {{ \Illuminate\Support\Carbon::parse($rujukan->jadwal->jadwal_konseling)->locale('id')->translatedFormat('d M Y H:i') }}
                                                            </span>
                                                        @elseif ($rujukan->jadwal?->jadwal_diajukan)
                                                            <span class="text-amber-700 font-medium">Usulan:
                                                                {{ \Illuminate\Support\Carbon::parse($rujukan->jadwal->jadwal_diajukan)->locale('id')->translatedFormat('d M Y H:i') }}</span>
                                                        @else
                                                            <span class="text-gray-500">Belum dijadwalkan</span>
                                                        @endif
                                                    </td>
                                                    <td class="max-w-xs px-6 py-4 text-gray-700">
                                                        {{ \Illuminate\Support\Str::limit($rujukan->alasan, 80) }}
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <span
                                                            class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-[#111111] border border-[#FFD600]">
                                                            Rujukan wali kelas
                                                        </span>
                                                        <div class="mt-1 text-xs text-gray-500">
                                                            {{ $rujukan->jadwal?->selesai_pada !== null
                            ? 'Sesi selesai'
                            : match ($rujukan->status) {
                                'approved' => 'Jadwal disetujui',
                                'pending' => 'Menunggu',
                                'rejected' => 'Ditolak',
                                default => 'Tidak diketahui',
                            } }}
                                                        </div>
                                                        @if ($rujukan->status !== 'rejected' && $rujukan->guru_bp_whatsapp->isNotEmpty())
                                                            <div class="mt-2 space-y-1">
                                                                @foreach ($rujukan->guru_bp_whatsapp as $guru)
                                                                    <a href="{{ $guru['url'] }}" target="_blank" rel="noopener noreferrer"
                                                                        class="block text-xs font-semibold text-green-700 hover:underline">
                                                                        Hubungi {{ $guru['nama'] }} melalui WhatsApp
                                                                    </a>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <button type="button" data-open-modal="modal-detail-rujukan-{{ $rujukan->id }}"
                                                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-[#111111] hover:bg-gray-100 transition">
                                                            <svg class="h-3.5 w-3.5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                            </svg>
                                                            Lihat Rincian
                                                        </button>
                                                    </td>
                                                </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    {{ !empty($search) ? 'Tidak ditemukan rujukan yang sesuai dengan pencarian.' : 'Belum ada rujukan.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Jendela Rincian Rujukan -->
    @foreach ($daftarRujukan as $rujukan)
        <div id="modal-detail-rujukan-{{ $rujukan->id }}"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-[1px]"
            role="dialog" aria-modal="true" aria-labelledby="modal-detail-title-{{ $rujukan->id }}">
            <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-gray-200 bg-[#111111] px-6 py-4 text-white">
                    <div>
                        <h3 id="modal-detail-title-{{ $rujukan->id }}" class="text-base font-bold">Rincian Rujukan Konseling</h3>
                        <p class="text-xs text-neutral-400">
                            {{ $rujukan->daftarSiswaWalas?->nama_siswa ?? 'Siswa tidak ditemukan' }}
                            ({{ $rujukan->daftarSiswaWalas?->kelas ?? $rujukan->kelas_walas_pengirim ?? '-' }})
                        </p>
                    </div>
                    <button type="button" data-close-modal="modal-detail-rujukan-{{ $rujukan->id }}"
                        class="rounded-lg p-1.5 text-neutral-400 hover:bg-[#1C1C1F] hover:text-white transition"
                        aria-label="Tutup rincian">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-4 p-6 text-sm text-gray-700">
                    <div class="rounded-xl border border-gray-200 bg-[#F9FAFB] p-4">
                        <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">Alasan Lengkap</div>
                        <p class="mt-1 leading-relaxed text-[#111111]">{{ $rujukan->alasan }}</p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 text-xs">
                        <div class="rounded-xl border border-gray-200 p-3">
                            <span class="block text-gray-500">No. HP Siswa</span>
                            <span class="mt-0.5 block font-semibold text-[#111111]">
                                {{ $rujukan->no_hp_siswa ?? $rujukan->daftarSiswaWalas?->no_hp_siswa ?? '-' }}
                            </span>
                        </div>
                        <div class="rounded-xl border border-gray-200 p-3">
                            <span class="block text-gray-500">No. HP Orang Tua</span>
                            <span class="mt-0.5 block font-semibold text-[#111111]">
                                {{ $rujukan->no_hp_orang_tua ?? $rujukan->daftarSiswaWalas?->no_hp_orang_tua ?? '-' }}
                            </span>
                        </div>
                        <div class="rounded-xl border border-gray-200 p-3">
                            <span class="block text-gray-500">NIS</span>
                            <span class="mt-0.5 block font-semibold text-[#111111]">
                                {{ $rujukan->daftarSiswaWalas?->nis ?: '-' }}
                            </span>
                        </div>
                        <div class="rounded-xl border border-gray-200 p-3">
                            <span class="block text-gray-500">Guru BP Penanggung Jawab</span>
                            <span class="mt-0.5 block font-semibold text-[#111111]">
                                {{ $rujukan->jadwal?->guruBp?->nama_lengkap ?? 'Belum ditangani' }}
                            </span>
                        </div>
                    </div>

                    <div class="text-xs text-gray-500">
                        Pengirim: <span class="font-semibold text-[#111111]">{{ $rujukan->nama_walas_pengirim }} ({{ $rujukan->kelas_walas_pengirim }})</span>
                    </div>

                    <div class="flex items-center justify-end border-t border-gray-200 pt-4">
                        <button type="button" data-close-modal="modal-detail-rujukan-{{ $rujukan->id }}"
                            class="rounded-xl bg-[#111111] px-4 py-2 text-xs font-bold text-white hover:bg-[#222222] transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @include('components.login-success-popup')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-open-modal]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const modal = document.getElementById(btn.getAttribute('data-open-modal'));
                    if (modal) {
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                    }
                });
            });

            document.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const modal = document.getElementById(btn.getAttribute('data-close-modal'));
                    if (modal) {
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                    }
                });
            });

            document.querySelectorAll('[role="dialog"]').forEach((modal) => {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                    }
                });
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>

</html>
