<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Buat Catatan Konseling - Konseling BP</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F5F7] text-[#111111]">
    <!-- Tombol Mobile Sidebar -->
    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
        type="button"
        class="ms-3 mt-3 inline-flex rounded-lg bg-[#111111] p-2 text-sm font-medium text-white hover:bg-[#222222] focus:outline-none focus:ring-4 focus:ring-amber-300 sm:hidden">
        <span class="sr-only">Buka sidebar</span>
        <svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
            viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h10" />
        </svg>
    </button>

    <!-- Sidebar Guru BP/BK -->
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
                            class="group flex items-center rounded-lg px-3 py-2.5 text-neutral-300 transition hover:bg-[#1C1C1F] hover:text-white">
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
                            class="group flex items-center rounded-lg px-3 py-2.5 text-neutral-300 transition hover:bg-[#1C1C1F] hover:text-white">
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
                            class="group flex items-center rounded-lg bg-[#FFD600] px-3 py-2.5 font-semibold text-[#111111]">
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
                        <div class="truncate text-xs font-semibold text-white">
                            {{ $guruBp->nama_lengkap ?? (auth()->user()->name ?? '') }}
                        </div>
                        <div class="truncate text-[10px] text-neutral-400">Guru BP</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="group flex w-full items-center rounded-lg px-3 py-2 text-[#FF6B35] transition hover:bg-[#1C1C1F]">
                        <svg class="h-5 w-5 shrink-0 text-[#FF6B35] transition duration-75 group-hover:text-[#FF4D2D]"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2" />
                        </svg>
                        <span class="ms-3 whitespace-nowrap text-xs font-medium">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Content Area -->
    <div class="space-y-5 p-6 sm:ml-64">
        <!-- Header Atas -->
        <div
            class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#232326] bg-[#111111] p-5 text-white shadow-sm">
            <div>
                <h1 class="text-xl font-bold text-white">Buat Catatan Konseling</h1>
                <p class="mt-1 text-xs text-neutral-400">Dokumentasikan hasil sesi konseling siswa. Identitas Guru BP
                    dan waktu pencatatan terisi otomatis.</p>
            </div>

            <!-- Profil Guru BK (Header) -->
            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <div class="text-sm font-semibold text-white">
                        {{ $guruBp->nama_lengkap ?? (auth()->user()->name ?? 'Guru BP') }}
                    </div>
                    <div class="text-xs text-[#FFD600]">Guru BP Tingkat {{ $guruBp->tingkat ?? 'belum diatur' }}</div>
                </div>
            </div>
        </div>

        <!-- Bar Aksi Tombol Kembali -->
        <div class="flex items-center justify-between">
            <a href="{{ route('rekap_konseling') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-bold text-[#111111] shadow-sm transition hover:border-[#FFD600] hover:bg-amber-50">
                <svg class="h-4 w-4 text-[#111111]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Kembali ke Rekap Konseling</span>
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-[#FFD600] bg-amber-50 p-4 text-sm font-medium text-[#111111]"
                role="status">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Card Full Width -->
        <section class="w-full overflow-hidden rounded-2xl border border-gray-300 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-4 border-b border-gray-200 bg-[#F9FAFB] px-6 py-4">
                <div>
                    <h2 class="text-base font-bold text-[#111111]">Form Dokumentasi Konseling</h2>
                    <p class="mt-0.5 text-xs text-gray-500">Lengkapi data siswa, tingkat masalah, serta ringkasan sesi
                        atau rencana tindak lanjut.</p>
                </div>
                <span
                    class="hidden items-center rounded-full border border-[#FFD600] bg-amber-100 px-3 py-1 text-xs font-semibold text-[#111111] sm:inline-flex">
                    Tingkat {{ $guruBp->tingkat ?? '-' }}
                </span>
            </div>

            <form method="POST" action="{{ route('store_catatan_konseling') }}" class="space-y-6 p-6">
                @csrf

                <!-- Baris 1: Siswa & Tingkat Masalah -->
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
                    <!-- Kolom Siswa -->
                    <div class="lg:col-span-8">
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="target_siswa" class="text-sm font-semibold text-[#111111]">
                                Siswa <span class="text-[#FF4D2D]">*</span>
                            </label>
                            <span id="student-count-info" class="text-xs font-medium text-gray-500">
                                {{ $studentOptions->count() }} siswa tersedia
                            </span>
                        </div>

                        <div class="space-y-3 rounded-xl border border-gray-300 bg-[#F9FAFB] p-4">
                            <!-- Baris Cari Siswa -->
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    <span
                                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                                        </svg>
                                    </span>
                                    <input id="student-search" type="search"
                                        placeholder="Cari nama, kelas, atau asal data..."
                                        aria-label="Cari siswa di daftar catatan"
                                        class="w-full rounded-xl border border-gray-300 bg-white py-2 pl-9 pr-3 text-sm text-[#111111] placeholder-gray-400 transition hover:border-gray-400 focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600]">
                                </div>
                                <button id="filter-students" type="button"
                                    class="shrink-0 rounded-xl border border-[#111111] bg-[#111111] px-3.5 py-2 text-xs font-bold text-[#FFD600] transition hover:bg-[#222222]">
                                    Cari
                                </button>
                                <button id="reset-student-search" type="button"
                                    class="hidden shrink-0 rounded-xl border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:border-gray-400 hover:bg-gray-100">
                                    Reset
                                </button>
                            </div>

                            <!-- Dropdown Pilih Siswa -->
                            <div>
                                <label for="target_siswa"
                                    class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-gray-500">
                                    Pilih Siswa
                                </label>
                                <select id="target_siswa" name="target_siswa" required
                                    class="w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm font-medium text-[#111111] transition hover:border-gray-400 focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600]">
                                    <option value="">-- Pilih siswa dari daftar --</option>
                                    @foreach ($studentOptions as $student)
                                        <option value="{{ $student['value'] }}"
                                            @selected($selectedStudent === $student['value'])>
                                            {{ $student['name'] }} — {{ $student['class'] }} ({{ $student['source'] }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <x-input-error :messages="$errors->get('target_siswa')" class="mt-1.5" />
                        @if ($studentOptions->isEmpty())
                            <p class="mt-1.5 text-xs font-medium text-amber-800">
                                Belum ada siswa yang dapat dipilih untuk tingkat tanggung jawab Anda.
                            </p>
                        @endif
                    </div>

                    <!-- Kolom Tingkat Masalah -->
                    <div class="lg:col-span-4">
                        <label for="tingkat_masalah" class="mb-1.5 block text-sm font-semibold text-[#111111]">
                            Tingkat Masalah <span class="text-[#FF4D2D]">*</span>
                        </label>
                        <div class="rounded-xl border border-gray-300 bg-[#F9FAFB] p-4">
                            <label for="tingkat_masalah"
                                class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-gray-500">
                                Kategori Urgensi
                            </label>
                            <select id="tingkat_masalah" name="tingkat_masalah" required
                                class="w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm font-medium text-[#111111] transition hover:border-gray-400 focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600]">
                                <option value="">-- Pilih tingkat masalah --</option>
                                @foreach (['rendah', 'sedang', 'tinggi'] as $tingkat)
                                    <option value="{{ $tingkat }}" @selected(old('tingkat_masalah') === $tingkat)>
                                        {{ ucfirst($tingkat) }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-xs text-gray-500">
                                Tentukan tingkat urgensi penanganan kasus siswa.
                            </p>
                        </div>
                        <x-input-error :messages="$errors->get('tingkat_masalah')" class="mt-1.5" />
                    </div>
                </div>

                <!-- Baris 2: Tautan Sesi Konseling (Opsional) -->
                <div class="rounded-xl border border-gray-300 bg-[#F9FAFB] p-4">
                    <label for="id_jadwal_konseling" class="mb-1.5 block text-sm font-semibold text-[#111111]">
                        Sesi Konseling <span class="text-xs font-normal text-gray-500">(opsional)</span>
                    </label>
                    <select id="id_jadwal_konseling" name="id_jadwal_konseling"
                        class="w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-[#111111] transition hover:border-gray-400 focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600]">
                        <option value="">Catatan mandiri tanpa hubungan ke sesi</option>
                        @foreach ($completedSessions as $session)
                            <option value="{{ $session['id'] }}" @selected((string) $selectedSession === (string) $session['id'])>
                                {{ $session['name'] }} - {{ $session['class'] }} |
                                {{ \Illuminate\Support\Carbon::parse($session['scheduled_at'])->format('d-m-Y H:i') }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('id_jadwal_konseling')" class="mt-1.5" />
                    <p class="mt-2 text-xs text-gray-500">
                        Hanya sesi yang sudah ditandai selesai oleh Guru BP yang muncul di sini. Biarkan kosong untuk
                        membuat catatan mandiri tanpa hubungan ke jadwal.
                    </p>
                </div>

                <!-- Blok Input Catatan & Tindak Lanjut -->
                <div class="space-y-4 rounded-2xl border border-gray-300 bg-[#F9FAFB] p-4 sm:p-5">
                    <!-- Catatan Konseling (Wajib) -->
                    <div>
                        <div class="mb-2 flex flex-wrap items-baseline justify-between gap-2">
                            <label for="catatan" class="text-sm font-bold text-[#111111]">
                                Catatan Konseling <span class="text-[#FF4D2D]">*</span>
                            </label>
                            <span class="text-xs text-gray-500">Ringkasan inti permasalahan, diskusi, dan hasil
                                sesi</span>
                        </div>
                        <textarea id="catatan" name="catatan" rows="6" required
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm leading-relaxed text-[#111111] placeholder-gray-400 transition hover:border-gray-400 focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600]"
                            placeholder="Tuliskan dokumentasi hasil sesi konseling secara jelas dan ringkas...">{{ old('catatan') }}</textarea>
                        <div class="mt-1.5 flex items-center justify-between gap-2">
                            <x-input-error :messages="$errors->get('catatan')" />
                            <span id="catatan-counter" class="ms-auto text-[11px] text-gray-500">0 karakter</span>
                        </div>
                    </div>

                    <!-- Tindak Lanjut (Opsional) -->
                    <div class="border-t border-gray-200 pt-4">
                        <div class="mb-2 flex flex-wrap items-baseline justify-between gap-2">
                            <label for="tindak_lanjut" class="text-sm font-semibold text-[#111111]">
                                Tindak Lanjut <span class="text-xs font-normal text-gray-500">(opsional)</span>
                            </label>
                            <span class="text-xs text-gray-500">Langkah lanjutan, pemantauan, atau jadwal pertemuan
                                berikutnya</span>
                        </div>
                        <textarea id="tindak_lanjut" name="tindak_lanjut" rows="3"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm leading-relaxed text-[#111111] placeholder-gray-400 transition hover:border-gray-400 focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600]"
                            placeholder="Contoh: Pemantauan kehadiran selama 2 minggu atau koordinasi dengan wali kelas...">{{ old('tindak_lanjut') }}</textarea>
                        <x-input-error :messages="$errors->get('tindak_lanjut')" class="mt-1.5" />
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-200 pt-5">
                    <a href="{{ route('rekap_konseling') }}"
                        class="rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:border-gray-400 hover:bg-[#F4F5F7]">
                        Batal
                    </a>
                    <button type="submit" @disabled($studentOptions->isEmpty())
                        class="rounded-xl border border-[#111111] bg-[#111111] px-5 py-2.5 text-sm font-bold text-[#FFD600] shadow-sm transition hover:bg-[#222222] disabled:cursor-not-allowed disabled:opacity-50">
                        Simpan Catatan
                    </button>
                </div>
            </form>
        </section>
    </div>

    <script>
        const studentSearch = document.getElementById('student-search');
        const filterStudents = document.getElementById('filter-students');
        const resetStudentSearch = document.getElementById('reset-student-search');
        const studentSelect = document.getElementById('target_siswa');
        const studentCountInfo = document.getElementById('student-count-info');

        function filterStudentOptions() {
            const query = studentSearch.value.trim().toLocaleLowerCase();
            let visibleCount = 0;

            Array.from(studentSelect.options).forEach((option, index) => {
                if (index === 0) return;

                const isMatch = query === '' || option.textContent.toLocaleLowerCase().includes(query);
                option.hidden = !isMatch;
                if (isMatch) visibleCount++;
            });

            const selectedOption = studentSelect.options[studentSelect.selectedIndex];
            if (selectedOption && selectedOption.hidden) {
                studentSelect.value = '';
            }

            resetStudentSearch.classList.toggle('hidden', query === '');
            studentCountInfo.textContent = query === ''
                ? `${visibleCount} siswa tersedia`
                : `${visibleCount} hasil ditemukan`;
        }

        filterStudents.addEventListener('click', filterStudentOptions);
        studentSearch.addEventListener('input', filterStudentOptions);
        studentSearch.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                filterStudentOptions();
            }
        });

        resetStudentSearch.addEventListener('click', () => {
            studentSearch.value = '';
            filterStudentOptions();
            studentSearch.focus();
        });

        const catatanInput = document.getElementById('catatan');
        const catatanCounter = document.getElementById('catatan-counter');

        function updateCatatanCounter() {
            catatanCounter.textContent = `${catatanInput.value.length} karakter`;
        }

        updateCatatanCounter();
        catatanInput.addEventListener('input', updateCatatanCounter);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>

</html>
