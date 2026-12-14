<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kotak Masuk - Guru BP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F5F7] text-[#111111]">
    <!-- Sidebar -->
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
                            class="flex items-center px-3 py-2.5 rounded-lg group {{ request()->routeIs('dashboard_bk') ? 'text-[#111111] bg-[#FFD600] font-semibold' : 'text-neutral-300 hover:bg-[#1C1C1F] hover:text-white' }}">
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
                            class="flex items-center px-3 py-2.5 rounded-lg group {{ request()->routeIs('inbox') ? 'text-[#111111] bg-[#FFD600] font-semibold' : 'text-neutral-300 hover:bg-[#1C1C1F] hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-envelope" viewBox="0 0 16 16">
                                <path
                                    d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
                            </svg>
                            <span class="flex-1 ms-3 whitespace-nowrap">Kotak Masuk</span>
                            <span
                                class="inline-flex items-center justify-center px-2 py-0.5 ms-2 text-xs font-bold text-white bg-[#FF4D2D] rounded-full">{{ count($inboxlist ?? []) }}</span>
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
                <!-- Profil Guru BP -->
                <div class="flex items-center gap-3 px-2">
                    <div class="overflow-hidden">
                        <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name ?? '' }}</div>
                        <div class="text-[10px] text-neutral-400 truncate">Guru BP</div>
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

    <!-- Main Content -->
    <main class="p-6 sm:ml-64 space-y-5">
        <!-- Header Halaman -->
        <div class="bg-[#111111] text-white p-5 rounded-2xl border border-[#232326] shadow-sm">
            <h1 class="text-2xl font-bold text-white">Kotak Masuk Konseling BP</h1>
            <p class="text-sm text-neutral-400 mt-0.5">Pengajuan untuk tingkat {{ $guruBp->tingkat ?? 'belum diatur' }}
                terlihat oleh seluruh Guru BP pada tingkat tersebut. Guru BP pertama yang menyetujui menjadi penanggung
                jawab. Status disetujui berarti jadwal sudah dikonfirmasi; setelah konseling tatap muka benar-benar
                dilakukan, tandai sesi selesai di sini.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                {{ session('success') }}</div>
        @endif

        <!-- Panel Pencarian Pengajuan -->
        <section aria-label="Pencarian pengajuan di kotak masuk"
            class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">
            <form method="GET" action="{{ route('inbox') }}"
                class="flex flex-wrap sm:flex-nowrap items-center gap-2 max-w-2xl">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                        </svg>
                    </span>
                            <input type="search" name="search" value="{{ $search }}"
                                placeholder="Cari nama, kelas, alasan, status..." aria-label="Cari pengajuan di kotak masuk"
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] pl-10 pr-3.5 py-2.5 text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                </div>
                <button type="submit"
                    class="shrink-0 rounded-xl bg-[#111111] px-4 py-2.5 text-sm font-bold text-[#FFD600] hover:bg-[#222222] transition">
                    Cari
                </button>
                @if (!empty($search))
                    <a href="{{ route('inbox') }}"
                        class="shrink-0 rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">
                        Hapus Pencarian
                    </a>
                @endif
            </form>
        </section>

        <!-- Tabel Kotak Masuk -->
        <div class="overflow-hidden rounded-2xl border border-gray-200 shadow-sm bg-white">
            <div class="px-6 py-4 border-b border-gray-200 bg-white flex justify-between items-center">
                <h2 class="font-bold text-[#111111]">Daftar Masuk Konseling</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm text-gray-600">
                    <thead
                        class="bg-[#F4F5F7] border-b border-gray-200 text-[#111111] uppercase text-xs tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-semibold">Siswa & Kelas</th>
                            <th scope="col" class="px-6 py-3 font-semibold">No. HP Siswa / Orang Tua</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Sumber / Keadaan</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Alasan / Topik</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Waktu</th>
                            <th scope="col" class="px-6 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($inboxlist ?? [] as $item)
                            <tr class="hover:bg-amber-50/40 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            <div class="font-semibold text-[#111111]">{{ $item['nama'] }}</div>
                                            <div class="text-xs text-gray-400">{{ $item['kelas'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($item['no_hp_siswa'] || $item['no_hp_orang_tua'])
                                        @if ($item['no_hp_siswa'])
                                            <div>
                                                <span class="text-xs text-gray-500">Siswa:</span>
                                                @if ($item['wa_siswa_url'])
                                                    <a href="{{ $item['wa_siswa_url'] }}" target="_blank" rel="noopener noreferrer"
                                                        class="font-medium text-green-700 hover:underline">
                                                        {{ $item['no_hp_siswa'] }}
                                                    </a>
                                                @else
                                                    {{ $item['no_hp_siswa'] }}
                                                @endif
                                            </div>
                                        @endif
                                        @if ($item['no_hp_orang_tua'])
                                            <div class="mt-1">
                                                <span class="text-xs text-gray-500">Orang tua:</span>
                                                @if ($item['wa_orang_tua_url'])
                                                    <a href="{{ $item['wa_orang_tua_url'] }}" target="_blank" rel="noopener noreferrer"
                                                        class="font-medium text-green-700 hover:underline">
                                                        {{ $item['no_hp_orang_tua'] }}
                                                    </a>
                                                @else
                                                    {{ $item['no_hp_orang_tua'] }}
                                                @endif
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-gray-400">Belum ada</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-[#111111] border border-[#FFD600]">
                                        {{ $item['sumber'] }}
                                    </span>
                                    <div class="mt-1 text-xs text-gray-500">{{ $item['status'] }}</div>
                                    @if ($item['penanggung_jawab'])
                                        <div class="mt-1 text-xs font-medium text-blue-700">
                                            Penanggung jawab: {{ $item['penanggung_jawab'] }}
                                        </div>
                                    @endif
                                    @if ($item['pengirim'])
                                        <div class="mt-1 text-xs text-gray-500">
                                            Pengirim: {{ $item['pengirim'] }} ({{ $item['pengirim_kelas'] }})
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $item['alasan'] }}</td>
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ $item['waktu'] ? \Illuminate\Support\Carbon::parse($item['waktu'])->locale('id')->translatedFormat('d M Y H:i') : '-' }}
                                    @if ($item['jadwal_diajukan'])
                                        <div class="mt-1 text-xs text-amber-700">
                                            Usulan:
                                            {{ \Illuminate\Support\Carbon::parse($item['jadwal_diajukan'])->locale('id')->translatedFormat('d M Y H:i') }}
                                        </div>
                                    @endif
                                    @if ($item['jadwal'])
                                        <div class="mt-1 font-semibold text-blue-700">
                                            Jadwal:
                                            {{ \Illuminate\Support\Carbon::parse($item['jadwal'])->locale('id')->translatedFormat('d M Y H:i') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if ($item['can_update'])
                                        <div class="min-w-56 space-y-2">
                                            <form method="POST"
                                                action="{{ $item['type'] === 'referral' ? route('update_status_referral', $item['id']) : route('update_status_book', $item['id']) }}">
                                                @csrf
                                                @if ($item['type'] === 'booking')
                                                    @method('PATCH')
                                                @endif
                                                <input type="hidden" name="status" value="approved">
                                                <label class="mb-1 block text-left text-xs font-medium text-gray-600"
                                                    for="jadwal-{{ $item['type'] }}-{{ $item['id'] }}">
                                                    {{ $item['is_reschedule'] ? 'Ubah jadwal konseling' : 'Konfirmasi atau ubah jadwal' }}
                                                </label>
                                                <input id="jadwal-{{ $item['type'] }}-{{ $item['id'] }}"
                                                    type="datetime-local" name="jadwal_konseling" required
                                                    min="{{ now()->format('Y-m-d\TH:i') }}"
                                                    value="{{ $item['jadwal'] ? \Illuminate\Support\Carbon::parse($item['jadwal'])->format('Y-m-d\TH:i') : ($item['jadwal_diajukan'] ? \Illuminate\Support\Carbon::parse($item['jadwal_diajukan'])->format('Y-m-d\TH:i') : '') }}"
                                                    class="mb-2 w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3 py-1.5 text-xs text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                                                <button type="submit"
                                                    class="rounded-xl bg-[#FFD600] px-3.5 py-1.5 text-xs font-bold text-[#111111] hover:bg-amber-400 transition">
                                                    {{ $item['is_reschedule'] ? 'Simpan Perubahan Jadwal' : 'Konfirmasi & Ambil Tanggung Jawab' }}
                                                </button>
                                            </form>
                                            @if ($item['can_complete'])
                                                <form method="POST"
                                                    action="{{ route('complete_counseling_session', $item['schedule_id']) }}"
                                                    class="border-t border-gray-100 pt-2 text-left">
                                                    @csrf
                                                    <p class="mb-2 text-xs text-gray-500">
                                                        Setelah sesi tatap muka benar-benar selesai, tandai statusnya di
                                                        sini.
                                                    </p>
                                                    <button type="submit"
                                                        class="rounded-xl bg-green-700 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-green-800 transition">
                                                        Tandai Sesi Selesai
                                                    </button>
                                                </form>
                                            @endif
                                            @if ($item['status_raw'] === 'pending')
                                                <form method="POST" class="text-left"
                                                    action="{{ $item['type'] === 'referral' ? route('update_status_referral', $item['id']) : route('update_status_book', $item['id']) }}">
                                                    @csrf
                                                    @if ($item['type'] === 'booking')
                                                        @method('PATCH')
                                                    @endif
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit"
                                                        class="rounded-xl bg-[#111111] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#FF4D2D] transition">
                                                        Tolak
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600">
                                            Jadwal aktif
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada pengajuan
                                    atau jadwal aktif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>

</html>
