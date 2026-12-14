<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Buat Sesi Konseling - Konseling BP</title>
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
                            class="flex items-center px-3 py-2.5 text-neutral-300 rounded-lg hover:bg-[#1C1C1F] hover:text-white group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-house" viewBox="0 0 16 16">
                                <path
                                    d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z" />
                            </svg>
                            <span class="ms-3">Beranda</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('buat_konseling') }}"
                            class="flex items-center px-3 py-2.5 text-[#111111] bg-[#FFD600] font-semibold rounded-lg group">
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

            <!-- Bagian Profil & Logout di bawah Sidebar -->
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

    <!-- Main Content Area -->
    <main class="p-6 sm:ml-64">
        <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#111111] text-white px-8 py-6 border-b border-[#232326] text-center">
                <h1 class="text-2xl font-bold text-white">Form Pengajuan Sesi Konseling</h1>
                <p class="text-sm text-neutral-400 mt-1">Ajukan konseling. Guru BP akan mengonfirmasi pengajuan dan
                    menentukan jadwal.</p>
            </div>

            <div class="p-8">
                @if (session('success'))
                    <div
                        class="mb-4 rounded-xl bg-amber-50 border border-[#FFD600] p-4 text-sm font-medium text-[#111111]">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('store_konseling') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="nama" class="block mb-1.5 text-sm font-medium text-[#111111]">Nama Lengkap
                            Siswa</label>
                        <input type="text" id="nama" value="{{ $siswa->nama_lengkap }}" readonly
                            class="w-full px-4 py-2.5 bg-[#F4F5F7] border border-gray-300 rounded-lg text-sm text-gray-700 focus:outline-none"
                            required>
                    </div>

                    <div>
                        <label for="kelas" class="block mb-1.5 text-sm font-medium text-[#111111]">Asal
                            Kelas</label>
                        <input type="text" id="kelas" value="{{ $siswa->{'Asal Kelas'} }}" readonly
                            class="w-full px-4 py-2.5 bg-[#F4F5F7] border border-gray-300 rounded-lg text-sm text-gray-700 focus:outline-none"
                            required>
                    </div>

                    <div>
                        <label for="no_wa" class="block mb-1.5 text-sm font-medium text-[#111111]">Nomor WhatsApp
                            aktif</label>
                        <input type="tel" id="no_wa" name="no_wa"
                            value="{{ old('no_wa', $siswa->no_wa) }}" placeholder="Contoh: 081234567890"
                            autocomplete="tel" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#FFD600] focus:border-[#111111]">
                        <x-input-error :messages="$errors->get('no_wa')" class="mt-2" />
                    </div>

                    <div>
                        <label for="kategori" class="block mb-1.5 text-sm font-medium text-[#111111]">Kategori Layanan
                            Guru BP</label>
                        <select id="kategori" name="kategori"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#FFD600] focus:border-[#111111]"
                            required>
                            <option value="">Pilih Kategori Layanan</option>
                            <option value="individu" @selected(old('kategori') === 'individu')>Konseling Individu</option>
                            <option value="kelompok" @selected(old('kategori') === 'kelompok')>Bimbingan Kelompok</option>
                            <option value="karir" @selected(old('kategori') === 'karir')>                            Konsultasi Karier / Studi</option>
                        </select>
                        <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                    </div>

                    <div>
                        <label for="alasan" class="block mb-1.5 text-sm font-medium text-[#111111]">Alasan / Topik
                            Konseling</label>
                        <textarea id="alasan" name="alasan" rows="4"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#FFD600] focus:border-[#111111]"
                            placeholder="Tuliskan secara singkat hal yang ingin dikonsultasikan..." required>{{ old('alasan') }}</textarea>
                        <x-input-error :messages="$errors->get('alasan')" class="mt-2" />
                    </div>

                    <div>
                        <label for="jadwal_diajukan" class="block mb-1.5 text-sm font-medium text-[#111111]">Tanggal
                            dan waktu yang diinginkan</label>
                        <input type="datetime-local" id="jadwal_diajukan" name="jadwal_diajukan"
                            value="{{ old('jadwal_diajukan') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#FFD600] focus:border-[#111111]">
                        <p class="mt-1 text-xs text-gray-500">Jadwal ini masih usulan dan baru berlaku setelah
                            dikonfirmasi Guru BP tingkat {{ $tingkat ?? 'kelas Anda' }}. Guru BP dapat mengubah tanggal
                            jika berhalangan.</p>
                        <x-input-error :messages="$errors->get('jadwal_diajukan')" class="mt-2" />
                    </div>

                    @if (!$guruBpReady)
                        <p
                            class="rounded-xl bg-amber-50 border border-[#FFD600] p-3 text-sm font-medium text-[#111111]">
                            Belum ada Guru BP tingkat kelas Anda dengan nomor WhatsApp aktif. Silakan hubungi
                            administrator sebelum mengajukan konseling.
                        </p>
                    @else
                        <p class="text-xs text-gray-500">
                            Pengajuan ini akan terlihat oleh Guru BP tingkat {{ $tingkat }}. Guru BP yang pertama
                            menyetujui akan bertanggung jawab atas sesi.
                        </p>
                    @endif

                    <div class="pt-4">
                        <button type="submit" @disabled(!$guruBpReady)
                            class="w-full bg-[#111111] hover:bg-[#222222] disabled:opacity-50 text-[#FFD600] font-bold py-2.5 rounded-lg text-sm transition-colors shadow-sm">
                            Ajukan Sesi dan Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>

</html>
