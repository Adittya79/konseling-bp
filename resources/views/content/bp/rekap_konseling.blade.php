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
        class="fixed top-0 left-0 z-40 flex h-full w-64 -translate-x-full flex-col justify-between border-e border-[#232326] bg-[#0B0B0C] text-white transition-transform sm:translate-x-0"
        aria-label="Bilah navigasi samping">
        <div class="flex h-full flex-col justify-between overflow-y-auto px-3 py-4">
            <div>
                <a href="{{ route('dashboard_bk') }}" class="mb-6 flex items-center ps-2.5">
                    <div class="me-3 rounded-lg bg-[#FFD600] p-1.5 text-[#111111]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <span class="self-center whitespace-nowrap text-lg font-bold tracking-wide text-white">Konseling
                        BP</span>
                </a>
                <ul class="space-y-2 font-medium">
                    <li>
                        <a href="{{ route('dashboard_bk') }}"
                            class="group flex items-center rounded-lg px-3 py-2.5 {{ request()->routeIs('dashboard_bk') ? 'bg-[#FFD600] font-semibold text-[#111111]' : 'text-neutral-300 hover:bg-[#1C1C1F] hover:text-white' }}">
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
                            class="group flex items-center rounded-lg px-3 py-2.5 {{ request()->routeIs('inbox') ? 'bg-[#FFD600] font-semibold text-[#111111]' : 'text-neutral-300 hover:bg-[#1C1C1F] hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-envelope" viewBox="0 0 16 16">
                                <path
                                    d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
                            </svg>
                            <span class="ms-3 flex-1 whitespace-nowrap">Kotak Masuk</span>
                            <span
                                class="ms-2 inline-flex items-center justify-center rounded-full bg-[#FF4D2D] px-2 py-0.5 text-xs font-bold text-white">{{ $inboxCount }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rekap_konseling') }}"
                            class="group flex items-center rounded-lg px-3 py-2.5 {{ request()->routeIs('rekap_konseling') ? 'bg-[#FFD600] font-semibold text-[#111111]' : 'text-neutral-300 hover:bg-[#1C1C1F] hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-journal-text" viewBox="0 0 16 16">
                                <path
                                    d="M5 10.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
                                <path
                                    d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2" />
                                <path
                                    d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z" />
                            </svg>
                            <span class="ms-3 flex-1 whitespace-nowrap">Rekap Konseling</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Bagian Profil & Logout di bawah Sidebar -->
            <div class="space-y-3 border-t border-[#232326] pt-4">
                <div class="flex items-center gap-3 px-2">
                    <div class="overflow-hidden">
                        <div class="truncate text-xs font-semibold text-white">{{ auth()->user()->name ?? '' }}</div>
                        <div class="truncate text-[10px] text-neutral-400">Guru BP</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="group flex w-full items-center rounded-lg px-3 py-2 text-[#FF6B35] hover:bg-[#1C1C1F]">
                        <svg class="h-5 w-5 shrink-0 text-[#FF6B35] transition duration-75 group-hover:text-[#FF4D2D]"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2" />
                        </svg>
                        <span class="ms-3 whitespace-nowrap text-xs font-medium">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="space-y-5 p-6 sm:ml-64">
        <!-- Header Halaman -->
        <div
            class="flex flex-col items-start justify-between gap-4 rounded-2xl border border-[#232326] bg-[#111111] p-5 text-white shadow-sm sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-white">Rekap Hasil Konseling</h1>
                <p class="mt-0.5 text-sm text-neutral-400">Daftar arsip catatan sesi bimbingan dan konseling siswa.</p>
            </div>
            <a href="{{ route('catatan_konseling') }}"
                class="shrink-0 rounded-xl bg-[#FFD600] px-4 py-2.5 text-sm font-bold text-[#111111] shadow-sm transition hover:bg-amber-400">
                + Tambah Catatan Baru
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-[#FFD600] bg-amber-50 p-4 text-sm font-medium text-[#111111]">
                {{ session('success') }}
            </div>
        @endif

        <!-- Panel Pencarian, Filter & Ekspor -->
        <section aria-label="Pencarian dan filter rekap konseling"
            class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
            <form method="GET" action="{{ route('rekap_konseling') }}"
                class="grid grid-cols-1 items-end gap-4 sm:grid-cols-2 lg:grid-cols-12">
                <!-- Search Input -->
                <div class="sm:col-span-2 lg:col-span-5">
                    <label for="search" class="mb-1.5 block text-xs font-semibold text-[#111111]">
                        Cari Data Konseling
                    </label>
                    <div class="relative">
                        <span
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                            </svg>
                        </span>
                        <input id="search" type="search" name="search" value="{{ $search }}"
                            placeholder="Cari nama siswa, kelas, atau catatan..." aria-label="Cari catatan konseling"
                            class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] py-2.5 pl-10 pr-3.5 text-sm text-[#111111] placeholder-gray-400 outline-none transition focus:border-[#111111] focus:bg-white focus:ring-2 focus:ring-[#FFD600]">
                    </div>
                </div>

                <!-- Filter Periode -->
                <div class="lg:col-span-2">
                    <label for="period" class="mb-1.5 block text-xs font-semibold text-[#111111]">
                        Periode
                    </label>
                    <select id="period" name="period"
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3 py-2.5 text-sm text-[#111111] outline-none transition focus:border-[#111111] focus:bg-white focus:ring-2 focus:ring-[#FFD600]">
                        <option value="all" @selected($period === 'all')>Semua periode</option>
                        <option value="week" @selected($period === 'week')>Mingguan</option>
                        <option value="month" @selected($period === 'month')>Bulanan</option>
                        <option value="year" @selected($period === 'year')>Tahunan</option>
                    </select>
                </div>

                <!-- Tanggal Acuan -->
                <div class="lg:col-span-2">
                    <label for="date" class="mb-1.5 block text-xs font-semibold text-[#111111]">
                        Tanggal Acuan
                    </label>
                    <input id="date" type="date" name="date" value="{{ $periodDate }}"
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3 py-2.5 text-sm text-[#111111] outline-none transition focus:border-[#111111] focus:bg-white focus:ring-2 focus:ring-[#FFD600]">
                </div>

                <!-- Tombol Aksi Filter -->
                <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-3">
                    <button type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-[#111111] px-4 py-2.5 text-sm font-bold text-[#FFD600] shadow-sm transition hover:bg-[#232326]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span>Terapkan</span>
                    </button>

                    @if (!empty($search) || ($period ?? 'all') !== 'all' || !empty($periodDate))
                        <a href="{{ route('rekap_konseling') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                            Hapus Penyaringan
                        </a>
                    @endif
                </div>
            </form>

            <!-- Baris Ekspor Massal -->
            <div
                class="mt-4 flex flex-col gap-3 border-t border-gray-200 pt-3.5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wide text-gray-500">Ekspor Rekap:</span>
                    <a href="{{ route('rekap_konseling.export.csv', ['search' => $search, 'period' => $period, 'date' => $periodDate]) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-800 transition hover:bg-emerald-100">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v12m0 0 4-4m-4 4-4-4m-3 7h14" />
                        </svg>
                        Ekspor CSV
                    </a>
                    <a href="{{ route('rekap_konseling.export.pdf', ['search' => $search, 'period' => $period, 'date' => $periodDate]) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-800 transition hover:bg-rose-100">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-2 0H8v4h8v-4z" />
                        </svg>
                        Cetak / Simpan PDF
                    </a>
                </div>
                <p class="text-[11px] text-gray-500">
                    Berkas CSV dapat dibuka dengan Excel • Pilih “Simpan sebagai PDF” pada dialog cetak.
                </p>
            </div>
        </section>

        <!-- Tabel Rekap Konseling -->
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-200 bg-white px-6 py-4">
                <h2 class="font-bold text-[#111111]">Arsip Riwayat Konseling Siswa</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm text-gray-600">
                    <thead
                        class="border-b border-gray-200 bg-[#F4F5F7] text-xs uppercase tracking-wider text-[#111111]">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Siswa & Kelas</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Tingkat Masalah</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Alasan Pengajuan / Rujukan</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Catatan & Tindak Lanjut</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Tanggal</th>
                            <th scope="col" class="px-6 py-3.5 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($rekaplist as $rekap)
                            @php
                                $studentName = $rekap->siswa?->nama_lengkap
                                    ?? ($rekap->daftarSiswaWalas?->nama_siswa ?? 'Siswa tidak ditemukan');
                                $studentClass = $rekap->siswa?->{'Asal Kelas'}
                                    ?? ($rekap->daftarSiswaWalas?->kelas ?? '-');
                                $submissionReason = $rekap->jadwal?->booking?->alasan
                                    ?? $rekap->jadwal?->rujukanWalas?->alasan
                                    ?? '-';
                                $submissionSource = $rekap->jadwal?->booking
                                    ? 'Pengajuan siswa'
                                    : ($rekap->jadwal?->rujukanWalas ? 'Rujukan wali kelas' : 'Catatan mandiri');
                                $noteDate = $rekap->jadwal?->selesai_pada
                                    ? \Illuminate\Support\Carbon::parse($rekap->jadwal->selesai_pada)->format('d-m-Y H:i')
                                    : ($rekap->jadwal?->jadwal_konseling
                                        ? \Illuminate\Support\Carbon::parse($rekap->jadwal->jadwal_konseling)->format('d-m-Y H:i')
                                        : $rekap->created_at?->format('d-m-Y H:i') ?? '-');
                            @endphp
                            <tr class="align-middle transition hover:bg-amber-50/40">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#111111]">
                                        {{ $studentName }}
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        {{ $studentClass }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full border border-[#FFD600] bg-amber-100 px-3 py-1 text-xs font-semibold text-[#111111]">
                                        {{ ucfirst($rekap->tingkat_masalah) }}
                                    </span>
                                </td>
                                <td class="max-w-xs px-6 py-4">
                                    <span class="font-semibold text-[#111111]">{{ $submissionReason }}</span>
                                    <div class="text-xs text-gray-400">{{ $submissionSource }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-[#111111]">{{ $rekap->catatan }}</span>
                                    <div class="text-xs text-gray-400">
                                        {{ $rekap->tindak_lanjut ?: 'Belum ada tindak lanjut' }}
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                    {{ $rekap->jadwal?->selesai_pada
                                        ? \Illuminate\Support\Carbon::parse($rekap->jadwal->selesai_pada)->format('d-m-Y')
                                        : ($rekap->jadwal?->jadwal_konseling
                                            ? \Illuminate\Support\Carbon::parse($rekap->jadwal->jadwal_konseling)->format('d-m-Y')
                                            : $rekap->created_at?->format('d-m-Y') ?? '-') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button type="button"
                                            data-note-detail
                                            data-student="{{ $studentName }}"
                                            data-class="{{ $studentClass }}"
                                            data-level="{{ ucfirst($rekap->tingkat_masalah) }}"
                                            data-reason="{{ $submissionReason }}"
                                            data-source="{{ $submissionSource }}"
                                            data-note="{{ $rekap->catatan }}"
                                            data-follow-up="{{ $rekap->tindak_lanjut ?: 'Belum ada tindak lanjut' }}"
                                            data-date="{{ $noteDate }}"
                                            data-type="{{ $rekap->jadwal ? 'Catatan sesi konseling' : 'Catatan mandiri' }}"
                                            class="inline-flex items-center gap-1 rounded-lg border border-[#111111] bg-[#111111] px-2.5 py-1.5 text-xs font-bold text-[#FFD600] transition hover:bg-[#232326]"
                                            aria-haspopup="dialog">
                                            Detail
                                        </button>
                                        <a href="{{ route('rekap_konseling.export.single.csv', $rekap->id) }}"
                                            class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 text-xs font-bold text-emerald-800 transition hover:bg-emerald-100"
                                            title="Ekspor CSV catatan ini">
                                            CSV
                                        </a>
                                        <a href="{{ route('rekap_konseling.export.single.pdf', $rekap->id) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-800 transition hover:bg-rose-100"
                                            title="Cetak / Ekspor PDF catatan ini">
                                            PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-6 text-center text-gray-500">
                                    Tidak ada data rekap konseling.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4">
                {{ $rekaplist->links() }}
            </div>
        </div>

        <dialog id="note-detail-dialog"
            class="w-[calc(100%-2rem)] max-w-2xl rounded-2xl border border-gray-200 bg-white p-0 shadow-xl backdrop:bg-black/50"
            aria-labelledby="note-detail-title">
            <div class="flex items-start justify-between gap-4 border-b border-gray-200 px-6 py-4">
                <div>
                    <h2 id="note-detail-title" class="text-lg font-bold text-[#111111]">Detail Catatan Konseling</h2>
                    <p id="note-detail-type" class="mt-1 text-xs text-gray-500"></p>
                </div>
                <button type="button" data-close-note-detail
                    class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100"
                    aria-label="Tutup detail catatan">
                    Tutup
                </button>
            </div>

            <div class="space-y-5 px-6 py-5">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-[#F9FAFB] p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Siswa</dt>
                        <dd id="note-detail-student" class="mt-1 font-semibold text-[#111111]"></dd>
                    </div>
                    <div class="rounded-xl bg-[#F9FAFB] p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Kelas</dt>
                        <dd id="note-detail-class" class="mt-1 font-semibold text-[#111111]"></dd>
                    </div>
                    <div class="rounded-xl bg-[#F9FAFB] p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Tingkat Masalah</dt>
                        <dd id="note-detail-level" class="mt-1 font-semibold text-[#111111]"></dd>
                    </div>
                    <div class="rounded-xl bg-[#F9FAFB] p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Tanggal</dt>
                        <dd id="note-detail-date" class="mt-1 font-semibold text-[#111111]"></dd>
                    </div>
                </dl>

                <div>
                    <h3 class="text-sm font-bold text-[#111111]">Alasan Pengajuan / Rujukan</h3>
                    <p id="note-detail-reason"
                        class="mt-2 whitespace-pre-wrap rounded-xl border border-gray-200 bg-[#F9FAFB] p-4 text-sm leading-relaxed text-gray-700"></p>
                    <p id="note-detail-source" class="mt-1 text-xs text-gray-500"></p>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-[#111111]">Catatan Konseling</h3>
                    <p id="note-detail-note"
                        class="mt-2 whitespace-pre-wrap rounded-xl border border-gray-200 bg-[#F9FAFB] p-4 text-sm leading-relaxed text-gray-700"></p>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-[#111111]">Tindak Lanjut</h3>
                    <p id="note-detail-follow-up"
                        class="mt-2 whitespace-pre-wrap rounded-xl border border-gray-200 bg-[#F9FAFB] p-4 text-sm leading-relaxed text-gray-700"></p>
                </div>
            </div>
        </dialog>
    </main>

    <script>
        const noteDetailDialog = document.getElementById('note-detail-dialog');
        const noteDetailFields = {
            student: document.getElementById('note-detail-student'),
            class: document.getElementById('note-detail-class'),
            level: document.getElementById('note-detail-level'),
            note: document.getElementById('note-detail-note'),
            followUp: document.getElementById('note-detail-follow-up'),
            date: document.getElementById('note-detail-date'),
            type: document.getElementById('note-detail-type'),
            reason: document.getElementById('note-detail-reason'),
            source: document.getElementById('note-detail-source'),
        };

        document.querySelectorAll('[data-note-detail]').forEach((button) => {
            button.addEventListener('click', () => {
                noteDetailFields.student.textContent = button.dataset.student;
                noteDetailFields.class.textContent = button.dataset.class;
                noteDetailFields.level.textContent = button.dataset.level;
                noteDetailFields.note.textContent = button.dataset.note;
                noteDetailFields.followUp.textContent = button.dataset.followUp;
                noteDetailFields.date.textContent = button.dataset.date;
                noteDetailFields.type.textContent = button.dataset.type;
                noteDetailFields.reason.textContent = button.dataset.reason;
                noteDetailFields.source.textContent = button.dataset.source;
                noteDetailDialog.showModal();
            });
        });

        document.querySelector('[data-close-note-detail]').addEventListener('click', () => {
            noteDetailDialog.close();
        });

        noteDetailDialog.addEventListener('click', (event) => {
            if (event.target === noteDetailDialog) {
                noteDetailDialog.close();
            }
        });
    </script>
</body>

</html>
