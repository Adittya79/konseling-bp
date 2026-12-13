<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rekap Konseling - Guru BP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F5F7] text-[#111111]">
    <!-- Sidebar -->
    <aside id="logo-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-full transition-transform -translate-x-full sm:translate-x-0 flex flex-col justify-between bg-[#0B0B0C] text-white border-e border-[#232326]"
        aria-label="Sidebar">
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
                            class="flex items-center px-3 py-2.5 rounded-lg group {{ request()->routeIs('dashboard_bk') ? 'text-[#111111] bg-[#FFD600] font-semibold' : 'text-neutral-300 hover:bg-[#1C1C1F] hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-house" viewBox="0 0 16 16">
                                <path
                                    d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z" />
                            </svg>
                            <span class="ms-3">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('inbox') }}"
                            class="flex items-center px-3 py-2.5 rounded-lg group {{ request()->routeIs('inbox') ? 'text-[#111111] bg-[#FFD600] font-semibold' : 'text-neutral-300 hover:bg-[#1C1C1F] hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-envelope" viewBox="0 0 16 16">
                                <path
                                    d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
                            </svg>
                            <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                            <span
                                class="inline-flex items-center justify-center px-2 py-0.5 ms-2 text-xs font-bold text-white bg-[#FF4D2D] rounded-full">{{ $inboxCount }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rekap_konseling') }}"
                            class="flex items-center px-3 py-2.5 rounded-lg group {{ request()->routeIs('rekap_konseling') ? 'text-[#111111] bg-[#FFD600] font-semibold' : 'text-neutral-300 hover:bg-[#1C1C1F] hover:text-white' }}">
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
                        <div class="text-[10px] text-neutral-400 truncate">Guru BK</div>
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
                        <span class="ms-3 font-medium text-xs whitespace-nowrap">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="p-6 sm:ml-64 space-y-5">
        <!-- Header Halaman -->
        <div
            class="bg-[#111111] text-white p-5 rounded-2xl border border-[#232326] shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Rekap Hasil Konseling</h1>
                <p class="text-sm text-neutral-400 mt-0.5">Daftar arsip catatan sesi bimbingan dan konseling siswa.</p>
            </div>
            <a href="{{ route('catatan_konseling') }}"
                class="shrink-0 px-4 py-2.5 text-sm font-bold text-[#111111] bg-[#FFD600] hover:bg-amber-400 rounded-xl shadow-sm transition">
                + Tambah Catatan Baru
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-xl bg-amber-50 border border-[#FFD600] p-4 text-sm font-medium text-[#111111]">
                {{ session('success') }}
            </div>
        @endif

        <!-- Panel Pencarian & Filter -->
        <section aria-label="Pencarian dan filter rekap konseling"
            class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-5 shadow-sm">
            <form method="GET" action="{{ route('rekap_konseling') }}"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                <!-- Search Input -->
                <div class="sm:col-span-2 lg:col-span-5">
                    <label for="search" class="block text-xs font-semibold text-[#111111] mb-1.5">
                        Cari Data Konseling
                    </label>
                    <div class="relative">
                        <span
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                            </svg>
                        </span>
                        <input id="search" type="search" name="search" value="{{ $search }}"
                            placeholder="Cari nama siswa, kelas, atau catatan..." aria-label="Cari catatan konseling"
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-gray-300 bg-[#F9FAFB] text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    </div>
                </div>

                <!-- Filter Periode -->
                <div class="lg:col-span-2">
                    <label for="period" class="block text-xs font-semibold text-[#111111] mb-1.5">
                        Periode
                    </label>
                    <select id="period" name="period"
                        class="w-full px-3 py-2.5 rounded-xl border border-gray-300 bg-[#F9FAFB] text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                        <option value="all" @selected($period === 'all')>Semua periode</option>
                        <option value="week" @selected($period === 'week')>Mingguan</option>
                        <option value="month" @selected($period === 'month')>Bulanan</option>
                        <option value="year" @selected($period === 'year')>Tahunan</option>
                    </select>
                </div>

                <!-- Tanggal Acuan -->
                <div class="lg:col-span-2">
                    <label for="date" class="block text-xs font-semibold text-[#111111] mb-1.5">
                        Tanggal Acuan
                    </label>
                    <input id="date" type="date" name="date" value="{{ $periodDate }}"
                        class="w-full px-3 py-2.5 rounded-xl border border-gray-300 bg-[#F9FAFB] text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                </div>

                <!-- Tombol Aksi Filter -->
                <div class="sm:col-span-2 lg:col-span-3 flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-[#111111] hover:bg-[#232326] px-4 py-2.5 text-sm font-bold text-[#FFD600] shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span>Terapkan</span>
                    </button>

                    @if (!empty($search) || ($period ?? 'all') !== 'all' || !empty($periodDate))
                        <a href="{{ route('rekap_konseling') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white hover:bg-gray-100 px-3.5 py-2.5 text-sm font-semibold text-gray-700 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-gray-200 pt-4">
                <a href="{{ route('rekap_konseling.export.csv', ['search' => $search, 'period' => $period, 'date' => $periodDate]) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-green-800">
                    Ekspor CSV
                </a>
                <a href="{{ route('rekap_konseling.export.pdf', ['search' => $search, 'period' => $period, 'date' => $periodDate]) }}"
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-red-800">
                    Cetak / Simpan PDF
                </a>
                <span class="text-xs text-gray-500">
                    CSV dapat dibuka di Excel. Untuk PDF, pilih “Save as PDF” pada dialog cetak.
                </span>
            </div>
        </section>

        <!-- Tabel Rekap Konseling -->
        <div class="overflow-hidden rounded-2xl border border-gray-200 shadow-sm bg-white">
            <div class="px-6 py-4 border-b border-gray-200 bg-white flex justify-between items-center">
                <h2 class="font-bold text-[#111111]">Arsip Riwayat Konseling Siswa</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm text-gray-600">
                    <thead
                        class="bg-[#F4F5F7] border-b border-gray-200 text-[#111111] uppercase text-xs tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-semibold">Siswa & Kelas</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Tingkat Masalah</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Catatan & Tindak Lanjut</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Tanggal</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Ekspor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($rekaplist as $rekap)
                            <tr class="hover:bg-amber-50/40 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            <div class="font-semibold text-[#111111]">
                                                {{ $rekap->siswa?->nama_lengkap ?? ($rekap->daftarSiswaWalas?->nama_siswa ?? 'Siswa tidak ditemukan') }}
                                            </div>
                                            <div class="text-xs text-gray-400">
                                                {{ $rekap->siswa?->{'Asal Kelas'} ?? ($rekap->daftarSiswaWalas?->kelas ?? '-') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-[#111111] border border-[#FFD600]">
                                        {{ ucfirst($rekap->tingkat_masalah) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-[#111111]">{{ $rekap->catatan }}</span>
                                    <div class="text-xs text-gray-400">
                                        {{ $rekap->tindak_lanjut ?: 'Belum ada tindak lanjut' }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    {{ $rekap->jadwal?->selesai_pada
                                        ? \Illuminate\Support\Carbon::parse($rekap->jadwal->selesai_pada)->format('d-m-Y')
                                        : ($rekap->jadwal?->jadwal_konseling
                                            ? \Illuminate\Support\Carbon::parse($rekap->jadwal->jadwal_konseling)->format('d-m-Y')
                                            : $rekap->created_at?->format('d-m-Y') ?? '-') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col items-start gap-2">
                                        <a href="{{ route('rekap_konseling.export.single.csv', $rekap->id) }}"
                                            class="font-semibold text-green-700 hover:underline">
                                            CSV catatan ini
                                        </a>
                                        <a href="{{ route('rekap_konseling.export.single.pdf', $rekap->id) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            class="font-semibold text-red-700 hover:underline">
                                            PDF catatan ini
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Tidak ada data rekap
                                    konseling.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4">
                {{ $rekaplist->links() }}
            </div>
        </div>
    </main>
</body>

</html>
