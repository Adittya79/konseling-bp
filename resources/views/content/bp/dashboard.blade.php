<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Beranda Guru BP - Konseling BP</title>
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

    <!-- Sidebar Guru BP/BK -->
    <aside id="logo-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-full transition-transform -translate-x-full sm:translate-x-0 flex flex-col justify-between bg-[#0B0B0C] text-white border-e border-[#232326]"
        aria-label="Bilah navigasi samping">
        <div class="h-full px-3 py-4 overflow-y-auto flex flex-col justify-between">
            <div>
                <a href="{{ route('dashboard_bk') }}" class="flex items-center ps-2.5 mb-6">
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
                        <a href="{{ route('dashboard_bk') }}"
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
                        <a href="{{ route('inbox') }}"
                            class="flex items-center px-3 py-2.5 text-neutral-300 rounded-lg hover:bg-[#1C1C1F] hover:text-white group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-envelope" viewBox="0 0 16 16">
                                <path
                                    d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
                            </svg>
                            <span class="flex-1 ms-3 whitespace-nowrap">Kotak Masuk</span>
                            <span
                                class="inline-flex items-center justify-center px-2 py-0.5 ms-2 text-xs font-bold text-white bg-[#FF4D2D] rounded-full">{{ $inboxCount }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rekap_konseling') }}"
                            class="flex items-center px-3 py-2.5 text-neutral-300 rounded-lg hover:bg-[#1C1C1F] hover:text-white group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-journal-text" viewBox="0 0 16 16">
                                <path
                                    d="M5 10.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
                                <path
                                    d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2" />
                                <path
                                    d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z" />
                            </svg>
                            <span class="flex-1 ms-3 whitespace-nowrap">Rekap Konseling</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Bagian Profil & Logout di bawah Sidebar -->
            <div class="pt-4 border-t border-[#232326] space-y-3">
                <!-- Profil Guru BK -->
                <div class="flex items-center gap-3 px-2">
                    <div class="overflow-hidden">
                        <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name ?? '' }}</div>
                        <div class="text-[10px] text-neutral-400 truncate">Guru BP</div>
                    </div>
                </div>

                <!-- Tombol Logout -->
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
        <!-- Header Atas -->
        <div
            class="flex justify-between items-center bg-[#111111] text-white p-5 rounded-2xl border border-[#232326] shadow-sm mb-6">
            <div>
                <h1 class="text-xl font-bold text-white">Beranda Bimbingan & Penyuluhan (BP)</h1>
                <p class="text-xs text-neutral-400 mt-0.5">Kelola data sesi konseling dan rekam jejak siswa dengan
                    mudah.</p>
            </div>

            <!-- Profil Guru BK (Header) -->
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-semibold text-white">{{ auth()->user()->name ?? 'Guru BP' }}</div>
                    <div class="text-xs text-[#FFD600]">Guru BP Tingkat {{ $guruBp->tingkat ?? 'belum diatur' }}</div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl bg-amber-50 border border-[#FFD600] p-4 text-sm font-medium text-[#111111]">
                {{ session('success') }}
            </div>
        @endif

        <!-- Bagian Ringkasan -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
            <!-- Card 1: Total Konseling -->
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
                    <p class="text-xs font-medium text-gray-500">Total Sesi Konseling</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['total_konseling'] }} Sesi</h4>
                </div>
            </div>

            <!-- Card 2: Siswa Terkonseling -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 text-white bg-[#2563EB] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Siswa Terkonseling</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['siswa_terkonseling'] }} Siswa</h4>
                </div>
            </div>

            <!-- Card 3: Rujukan Masuk / Panggilan Ortu -->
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
                    <p class="text-xs font-medium text-gray-500">Pengajuan Masuk</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['pengajuan_masuk'] }} Pengajuan</h4>
                </div>
            </div>

            <!-- Card 4: Jadwal Hari Ini -->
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
                    <p class="text-xs font-medium text-gray-500">Jadwal Hari Ini</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['jadwal_hari_ini'] }} Sesi</h4>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm bg-white">
            <div
                class="flex flex-col gap-3 border-b border-gray-200 bg-white px-6 py-4 md:flex-row md:items-center md:justify-between">
                <h2 class="font-bold text-[#111111]">Daftar Siswa Konseling Terakhir</h2>
                <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                    <form method="GET" action="{{ route('dashboard_bk') }}"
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
                                placeholder="Cari siswa, kelas, catatan..." aria-label="Cari catatan konseling"
                                class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] pl-10 pr-3.5 py-2 text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                        </div>
                        <button type="submit"
                            class="rounded-xl bg-[#111111] px-4 py-2 text-sm font-bold text-[#FFD600] hover:bg-[#222222] transition shrink-0">
                            Cari
                        </button>
                        @if (!empty($search))
                            <a href="{{ route('dashboard_bk') }}"
                                class="rounded-xl border border-gray-300 bg-white px-3.5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 transition shrink-0">
                                Hapus Pencarian
                            </a>
                        @endif
                    </form>
                    <a href="{{ route('rekap_konseling') }}"
                        class="rounded-xl bg-[#FFD600] px-4 py-2 text-sm font-bold text-[#111111] shadow-sm transition hover:bg-amber-400 shrink-0">
                        + Tambah Sesi
                    </a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm text-gray-600">
                    <thead
                        class="bg-[#F4F5F7] border-b border-gray-200 text-[#111111] uppercase text-xs tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-semibold">Siswa & Kelas</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Tingkat Masalah</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Catatan</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Tindak Lanjut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($siswakonseling as $catatan)
                            <tr class="hover:bg-amber-50/40 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            <div class="font-semibold text-[#111111]">
                                                {{ $catatan->siswa?->nama_lengkap ?? ($catatan->daftarSiswaWalas?->nama_siswa ?? 'Siswa tidak ditemukan') }}
                                            </div>
                                            <div class="text-xs text-gray-400">
                                                {{ $catatan->siswa?->{'Asal Kelas'} ?? ($catatan->daftarSiswaWalas?->kelas ?? '-') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-[#111111]">
                                        {{ ucfirst($catatan->tingkat_masalah) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $catatan->catatan }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $catatan->tindak_lanjut ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada catatan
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
