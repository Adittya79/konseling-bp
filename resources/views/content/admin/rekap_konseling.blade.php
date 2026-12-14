<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rekap Konseling - Administrator</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F5F7] text-[#111111]">
    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
        type="button"
        class="ms-3 mt-3 inline-flex rounded-lg bg-[#111111] p-2 text-sm font-medium text-white focus:outline-none focus:ring-4 focus:ring-amber-300 sm:hidden">
        <span class="sr-only">Buka sidebar</span>
        <svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h10" />
        </svg>
    </button>

    <aside id="logo-sidebar"
        class="fixed left-0 top-0 z-40 flex h-full w-64 -translate-x-full flex-col justify-between border-e border-[#232326] bg-[#0B0B0C] text-white transition-transform sm:translate-x-0"
        aria-label="Bilah navigasi samping">
        <div class="flex h-full flex-col justify-between overflow-y-auto px-3 py-4">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="mb-6 flex items-center ps-2.5">
                    <div class="me-3 rounded-lg bg-[#FFD600] p-1.5 text-[#111111]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <span class="self-center whitespace-nowrap text-lg font-bold tracking-wide">Panel Administrator</span>
                </a>
                <ul class="space-y-2 font-medium">
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                            class="group flex items-center rounded-lg px-3 py-2.5 {{ request()->routeIs('admin.dashboard') ? 'bg-[#FFD600] font-semibold text-[#111111]' : 'text-neutral-300 hover:bg-[#1C1C1F] hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                viewBox="0 0 16 16" aria-hidden="true">
                                <path
                                    d="m8.707 1.5-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293z" />
                            </svg>
                            <span class="ms-3">Beranda</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.rekap_konseling') }}"
                            class="group flex items-center rounded-lg bg-[#FFD600] px-3 py-2.5 font-semibold text-[#111111]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                viewBox="0 0 16 16" aria-hidden="true">
                                <path
                                    d="M2 2.5A1.5 1.5 0 0 1 3.5 1H14v12H3.5a.5.5 0 0 0 0 1H14v1H3.5A1.5 1.5 0 0 1 2 13.5zM4 3v1h8V3zm0 3v1h8V6zm0 3v1h5V9z" />
                            </svg>
                            <span class="ms-3">Rekap Konseling</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="space-y-3 border-t border-[#232326] pt-4">
                <div class="px-2">
                    <div class="truncate text-xs font-semibold">{{ auth()->user()->name ?? 'Administrator' }}</div>
                    <div class="truncate text-[10px] text-neutral-400">Konseling BP</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="group flex w-full items-center rounded-lg px-3 py-2 text-[#FF6B35] hover:bg-[#1C1C1F]">
                        <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2" />
                        </svg>
                        <span class="ms-3 text-xs font-medium">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="p-6 sm:ml-64">
        <header
            class="mb-6 flex flex-col items-start justify-between gap-4 rounded-2xl border border-[#232326] bg-[#111111] p-5 text-white sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-bold">Rekap Sesi Konseling Guru BP</h1>
                <p class="mt-1 text-xs text-neutral-400">
                    Rekap sesi yang telah ditandai selesai oleh Guru BP.
                </p>
            </div>
            <a href="{{ route('admin.dashboard') }}"
                class="rounded-xl bg-[#FFD600] px-4 py-2 text-sm font-bold text-[#111111] transition hover:bg-amber-400">
                Kembali ke Beranda
            </a>
        </header>

        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <!-- Header Rekap + Ringkasan Jumlah -->
            <div
                class="flex flex-col gap-3 border-b border-gray-200 bg-white px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-bold text-[#111111]">Data Sesi Konseling</h2>
                    <p class="mt-0.5 text-xs text-gray-500">Saring laporan berdasarkan periode dan tanggal acuan.</p>
                </div>
                <span
                    class="inline-flex items-center self-start rounded-full border border-[#FFD600] bg-amber-100 px-3.5 py-1 text-xs font-bold text-[#111111] sm:self-auto">
                    Jumlah Sesi Selesai: {{ $totalCompletedSessions }}
                </span>
            </div>

            <!-- Panel Filter & Ekspor -->
            <div class="border-b border-gray-200 bg-[#F9FAFB] px-6 py-4">
                <form method="GET" action="{{ route('admin.rekap_konseling') }}"
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                    <div class="lg:col-span-5">
                        <label for="report_period"
                            class="mb-1.5 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wide text-[#111111]">
                            <svg class="h-3.5 w-3.5 text-gray-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L14 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 018 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                            </svg>
                            Periode Laporan
                        </label>
                        <select id="report_period" name="report_period"
                            class="w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm font-medium text-[#111111] shadow-xs focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600]">
                            <option value="all" @selected($reportPeriod === 'all')>Semua periode</option>
                            <option value="week" @selected($reportPeriod === 'week')>Mingguan (Senin - Minggu)</option>
                            <option value="month" @selected($reportPeriod === 'month')>Bulanan</option>
                            <option value="year" @selected($reportPeriod === 'year')>Tahunan</option>
                        </select>
                    </div>

                    <div class="lg:col-span-4">
                        <label for="report_date"
                            class="mb-1.5 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wide text-[#111111]">
                            <svg class="h-3.5 w-3.5 text-gray-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Tanggal Acuan
                        </label>
                        <input id="report_date" type="date" name="report_date" value="{{ $reportDate }}"
                            class="w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm font-medium text-[#111111] shadow-xs focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600]">
                    </div>

                    <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-3">
                        <button type="submit"
                            class="inline-flex flex-1 items-center justify-center rounded-xl bg-[#111111] px-4 py-2.5 text-sm font-bold text-[#FFD600] shadow-xs transition hover:bg-[#222222]">
                            Terapkan Penyaringan
                        </button>
                        @if ($reportPeriod !== 'all')
                            <a href="{{ route('admin.rekap_konseling') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                                Hapus Penyaringan
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Baris Ekspor Massal Terpisah agar Rapi -->
                <div
                    class="mt-4 flex flex-col gap-3 border-t border-gray-200 pt-3.5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wide text-gray-500">Ekspor Laporan:</span>
                        <a href="{{ route('admin.rekap_konseling.export', ['report_period' => $reportPeriod, 'report_date' => $reportDate]) }}"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-800 transition hover:bg-emerald-100">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 3v12m0 0 4-4m-4 4-4-4m-3 7h14" />
                            </svg>
                            Semua CSV
                        </a>
                        <a href="{{ route('admin.rekap_konseling.export.pdf', ['report_period' => $reportPeriod, 'report_date' => $reportDate]) }}"
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-800 transition hover:bg-rose-100">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-2 0H8v4h8v-4z" />
                            </svg>
                            Semua PDF
                        </a>
                    </div>
                    <p class="text-[11px] text-gray-500">
                        Mencakup seluruh data pada periode terpilih • Pilih “Simpan sebagai PDF” pada dialog cetak.
                    </p>
                </div>
            </div>

            <div class="p-6">
                @if ($teacherSummaries->isNotEmpty())
                    <div class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($teacherSummaries as $teacherSummary)
                            <article class="rounded-xl border border-gray-200 bg-[#F4F5F7] p-4">
                                <h3 class="font-semibold text-[#111111]">
                                    {{ $teacherSummary->guruBp?->nama_lengkap ?? 'Guru BP tidak ditemukan' }}
                                </h3>
                                <p class="mt-1 text-xs text-gray-500">
                                    Tingkat {{ $teacherSummary->guruBp?->tingkat ?? '-' }}
                                </p>
                                <p class="mt-3 text-sm font-bold text-[#111111]">
                                    {{ $teacherSummary->total_sesi }} sesi selesai
                                </p>
                            </article>
                        @endforeach
                    </div>
                @endif

                <div class="overflow-x-auto rounded-xl border border-gray-200">
                    <table class="w-full border-collapse text-left text-sm text-gray-600">
                        <thead
                            class="border-b border-gray-200 bg-[#F4F5F7] text-xs uppercase tracking-wider text-[#111111]">
                            <tr>
                                <th scope="col" class="px-4 py-3.5 font-semibold">Waktu Selesai</th>
                                <th scope="col" class="px-4 py-3.5 font-semibold">Guru BP</th>
                                <th scope="col" class="px-4 py-3.5 font-semibold">Siswa & Kelas</th>
                                <th scope="col" class="px-4 py-3.5 font-semibold">Sumber</th>
                                <th scope="col" class="px-4 py-3.5 font-semibold">Ringkasan Catatan</th>
                                <th scope="col" class="px-4 py-3.5 text-center font-semibold">Aksi & Ekspor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($completedSessions as $session)
                                @php
                                    $student = $session->booking?->siswa;
                                    $rosterStudent = $session->rujukanWalas?->daftarSiswaWalas;
                                @endphp
                                <tr class="align-middle transition hover:bg-amber-50/40">
                                    <td class="whitespace-nowrap px-4 py-3.5 font-medium text-[#111111]">
                                        {{ \Illuminate\Support\Carbon::parse($session->selesai_pada)->format('d-m-Y H:i') }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-semibold text-[#111111]">
                                            {{ $session->guruBp?->nama_lengkap ?? 'Guru BP tidak ditemukan' }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Tingkat {{ $session->guruBp?->tingkat ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-medium text-[#111111]">
                                            {{ $student?->nama_lengkap ?? $rosterStudent?->nama_siswa ?? 'Siswa tidak ditemukan' }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $student?->{'Asal Kelas'} ?? $rosterStudent?->kelas ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span
                                            class="inline-flex items-center rounded-full border border-[#FFD600] bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-[#111111]">
                                            {{ $session->booking ? 'Pengajuan siswa' : 'Rujukan wali kelas' }}
                                        </span>
                                    </td>
                                    <td class="max-w-xs px-4 py-3.5 text-gray-700">
                                        {{ \Illuminate\Support\Str::limit($session->catatanKonseling?->catatan ?? 'Catatan belum dibuat', 80) }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button" data-open-modal="modal-detail-rekap-{{ $session->id }}"
                                                class="inline-flex items-center gap-1 rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-[#111111] transition hover:bg-gray-100"
                                                title="Lihat detail sesi">
                                                <svg class="h-3.5 w-3.5 text-gray-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                Rincian
                                            </button>
                                            <a href="{{ route('admin.rekap_konseling.export.single.csv', $session->id) }}"
                                                class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 text-xs font-bold text-emerald-800 transition hover:bg-emerald-100"
                                                title="Ekspor CSV sesi ini">
                                                CSV
                                            </a>
                                            <a href="{{ route('admin.rekap_konseling.export.single.pdf', $session->id) }}"
                                                target="_blank" rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-800 transition hover:bg-rose-100"
                                                title="Cetak / Ekspor PDF sesi ini">
                                                PDF
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                        Belum ada sesi konseling selesai pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $completedSessions->links() }}</div>
            </div>
        </section>
    </main>

    <!-- Modal Pop-up Detail Rekap di Tengah -->
    @foreach ($completedSessions as $session)
        @php
            $student = $session->booking?->siswa;
            $rosterStudent = $session->rujukanWalas?->daftarSiswaWalas;
        @endphp
        <div id="modal-detail-rekap-{{ $session->id }}"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-[1px]" role="dialog"
            aria-modal="true" aria-labelledby="modal-rekap-title-{{ $session->id }}">
            <div class="w-full max-w-xl overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-gray-200 bg-[#111111] px-6 py-4 text-white">
                    <div>
                        <h3 id="modal-rekap-title-{{ $session->id }}" class="text-base font-bold">Rincian Rekap Konseling
                        </h3>
                        <p class="text-xs text-neutral-400">
                            {{ $student?->nama_lengkap ?? $rosterStudent?->nama_siswa ?? 'Siswa tidak ditemukan' }}
                            ({{ $student?->{'Asal Kelas'} ?? $rosterStudent?->kelas ?? '-' }})
                        </p>
                    </div>
                    <button type="button" data-close-modal="modal-detail-rekap-{{ $session->id }}"
                        class="rounded-lg p-1.5 text-neutral-400 transition hover:bg-[#1C1C1F] hover:text-white"
                        aria-label="Tutup modal detail rekap">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="max-h-[75vh] space-y-4 overflow-y-auto p-6 text-sm text-gray-700">
                    <div class="grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
                        <div class="rounded-xl border border-gray-200 p-3">
                            <span class="block text-gray-500">Waktu Sesi</span>
                            <span class="mt-0.5 block font-semibold text-[#111111]">
                                {{ $session->jadwal_konseling ? \Illuminate\Support\Carbon::parse($session->jadwal_konseling)->format('d-m-Y H:i') : '-' }}
                            </span>
                        </div>
                        <div class="rounded-xl border border-gray-200 p-3">
                            <span class="block text-gray-500">Waktu Selesai</span>
                            <span class="mt-0.5 block font-semibold text-[#111111]">
                                {{ \Illuminate\Support\Carbon::parse($session->selesai_pada)->format('d-m-Y H:i') }}
                            </span>
                        </div>
                        <div class="rounded-xl border border-gray-200 p-3">
                            <span class="block text-gray-500">Guru BP Penanggung Jawab</span>
                            <span class="mt-0.5 block font-semibold text-[#111111]">
                                {{ $session->guruBp?->nama_lengkap ?? 'Guru BP tidak ditemukan' }}
                                @if ($session->guruBp?->tingkat)
                                    (Tingkat {{ $session->guruBp->tingkat }})
                                @endif
                            </span>
                        </div>
                        <div class="rounded-xl border border-gray-200 p-3">
                            <span class="block text-gray-500">Sumber</span>
                            <span class="mt-0.5 block font-semibold text-[#111111]">
                                {{ $session->booking ? 'Pengajuan siswa' : 'Rujukan wali kelas' }}
                            </span>
                        </div>

                        @if ($session->rujukanWalas)
                            <div class="rounded-xl border border-gray-200 p-3">
                                <span class="block text-gray-500">No. HP Siswa</span>
                                <span class="mt-0.5 block font-semibold text-[#111111]">
                                    {{ $session->rujukanWalas->no_hp_siswa ?? $rosterStudent?->no_hp_siswa ?? '-' }}
                                </span>
                            </div>
                            <div class="rounded-xl border border-gray-200 p-3">
                                <span class="block text-gray-500">No. HP Orang Tua</span>
                                <span class="mt-0.5 block font-semibold text-[#111111]">
                                    {{ $session->rujukanWalas->no_hp_orang_tua ?? $rosterStudent?->no_hp_orang_tua ?? '-' }}
                                </span>
                            </div>
                        @elseif ($student?->no_wa)
                            <div class="rounded-xl border border-gray-200 p-3 sm:col-span-2">
                                <span class="block text-gray-500">No. HP Siswa</span>
                                <span class="mt-0.5 block font-semibold text-[#111111]">{{ $student->no_wa }}</span>
                            </div>
                        @endif

                        @if ($session->catatanKonseling?->tingkat_masalah)
                            <div class="rounded-xl border border-gray-200 p-3 sm:col-span-2">
                                <span class="block text-gray-500">Tingkat Masalah</span>
                                <span class="mt-0.5 block font-semibold text-[#111111]">
                                    {{ ucfirst($session->catatanKonseling->tingkat_masalah) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-[#F9FAFB] p-4 text-xs">
                        <div class="font-semibold uppercase tracking-wide text-gray-500">Alasan Pengajuan / Rujukan</div>
                        <p class="mt-1 whitespace-pre-line leading-relaxed text-[#111111]">
                            {{ $session->booking?->alasan ?? $session->rujukanWalas?->alasan ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-[#F9FAFB] p-4 text-xs">
                        <div class="font-semibold uppercase tracking-wide text-gray-500">Catatan Konseling</div>
                        <p class="mt-1 whitespace-pre-line leading-relaxed text-[#111111]">
                            {{ $session->catatanKonseling?->catatan ?? 'Catatan belum dibuat.' }}
                        </p>
                    </div>

                    @if ($session->catatanKonseling?->tindak_lanjut)
                        <div class="rounded-xl border border-gray-200 bg-[#F9FAFB] p-4 text-xs">
                            <div class="font-semibold uppercase tracking-wide text-gray-500">Tindak Lanjut</div>
                            <p class="mt-1 whitespace-pre-line leading-relaxed text-[#111111]">
                                {{ $session->catatanKonseling->tindak_lanjut }}
                            </p>
                        </div>
                    @endif

                    <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.rekap_konseling.export.single.csv', $session->id) }}"
                                class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-800 transition hover:bg-emerald-100">
                                Ekspor CSV
                            </a>
                            <a href="{{ route('admin.rekap_konseling.export.single.pdf', $session->id) }}" target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-800 transition hover:bg-rose-100">
                                Cetak PDF
                            </a>
                        </div>
                        <button type="button" data-close-modal="modal-detail-rekap-{{ $session->id }}"
                            class="rounded-xl bg-[#111111] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#222222]">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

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
