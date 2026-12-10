<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rekap Konseling - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F5F7] text-[#111111]">
    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
        type="button"
        class="ms-3 mt-3 inline-flex rounded-lg bg-[#111111] p-2 text-sm font-medium text-white focus:outline-none focus:ring-4 focus:ring-amber-300 sm:hidden">
        <span class="sr-only">Buka sidebar</span>
        <svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h10" />
        </svg>
    </button>

    <aside id="logo-sidebar"
        class="fixed left-0 top-0 z-40 flex h-full w-64 -translate-x-full flex-col justify-between border-e border-[#232326] bg-[#0B0B0C] text-white transition-transform sm:translate-x-0"
        aria-label="Sidebar">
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
                    <span class="self-center whitespace-nowrap text-lg font-bold tracking-wide">Panel Admin</span>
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
                            <span class="ms-3">Dashboard</span>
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
                    <div class="truncate text-xs font-semibold">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="truncate text-[10px] text-neutral-400">Konseling BP</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="group flex w-full items-center rounded-lg px-3 py-2 text-[#FF6B35] hover:bg-[#1C1C1F]">
                        <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2" />
                        </svg>
                        <span class="ms-3 text-xs font-medium">Logout</span>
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
                class="rounded-lg bg-[#FFD600] px-4 py-2 text-sm font-bold text-[#111111] hover:bg-amber-400">
                Kembali ke Dashboard
            </a>
        </header>

        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-gray-200 px-6 py-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 class="font-bold text-[#111111]">Data Sesi Konseling</h2>
                    <p class="mt-1 text-sm text-gray-500">Total sesi selesai: {{ $totalCompletedSessions }}</p>
                </div>
                <form method="GET" action="{{ route('admin.rekap_konseling') }}"
                    class="flex flex-wrap items-end gap-2">
                    <div>
                        <label for="report_period" class="mb-1 block text-xs font-medium text-gray-600">Periode</label>
                        <select id="report_period" name="report_period"
                            class="rounded-lg border-gray-300 text-sm focus:border-[#111111] focus:ring-[#FFD600]">
                            <option value="all" @selected($reportPeriod === 'all')>Semua periode</option>
                            <option value="week" @selected($reportPeriod === 'week')>Mingguan</option>
                            <option value="month" @selected($reportPeriod === 'month')>Bulanan</option>
                            <option value="year" @selected($reportPeriod === 'year')>Tahunan</option>
                        </select>
                    </div>
                    <div>
                        <label for="report_date" class="mb-1 block text-xs font-medium text-gray-600">Tanggal acuan</label>
                        <input id="report_date" type="date" name="report_date" value="{{ $reportDate }}"
                            class="rounded-lg border-gray-300 text-sm focus:border-[#111111] focus:ring-[#FFD600]">
                    </div>
                    <button type="submit"
                        class="rounded-lg bg-[#111111] px-4 py-2 text-sm font-bold text-[#FFD600] hover:bg-[#222222]">
                        Terapkan
                    </button>
                </form>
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

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm text-gray-600">
                        <thead
                            class="border-b border-gray-200 bg-[#F4F5F7] text-xs uppercase tracking-wider text-[#111111]">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-semibold">Waktu Selesai</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Guru BP</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Siswa & Kelas</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Sumber</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Catatan Konseling</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($completedSessions as $session)
                                @php
                                    $student = $session->booking?->siswa;
                                    $rosterStudent = $session->rujukanWalas?->daftarSiswaWalas;
                                @endphp
                                <tr class="align-top hover:bg-amber-50/40">
                                    <td class="whitespace-nowrap px-4 py-3">
                                        {{ \Illuminate\Support\Carbon::parse($session->selesai_pada)->format('d-m-Y H:i') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-[#111111]">
                                            {{ $session->guruBp?->nama_lengkap ?? 'Guru BP tidak ditemukan' }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Tingkat {{ $session->guruBp?->tingkat ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-[#111111]">
                                            {{ $student?->nama_lengkap ?? $rosterStudent?->nama_siswa ?? 'Siswa tidak ditemukan' }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $student?->{'Asal Kelas'} ?? $rosterStudent?->kelas ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $session->booking ? 'Pengajuan siswa' : 'Rujukan wali kelas' }}
                                    </td>
                                    <td class="max-w-sm px-4 py-3">
                                        {{ \Illuminate\Support\Str::limit($session->catatanKonseling?->catatan ?? 'Catatan belum dibuat', 120) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada sesi konseling selesai pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $completedSessions->links() }}</div>
                <p class="mt-3 text-xs text-gray-500">
                    Mingguan dihitung Senin sampai Minggu. Tanggal acuan menentukan minggu, bulan, atau tahun yang ditampilkan.
                </p>
            </div>
        </section>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>

</html>
