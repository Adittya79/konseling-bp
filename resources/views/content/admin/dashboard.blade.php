<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Beranda Administrator Konseling BP</title>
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

    <!-- Sidebar Admin -->
    <aside id="logo-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-full transition-transform -translate-x-full sm:translate-x-0 flex flex-col justify-between bg-[#0B0B0C] text-white border-e border-[#232326]"
        aria-label="Bilah navigasi samping">
        <div class="h-full px-3 py-4 overflow-y-auto flex flex-col justify-between">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center ps-2.5 mb-6">
                    <div class="bg-[#FFD600] text-[#111111] p-1.5 rounded-lg me-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <span class="self-center text-lg font-bold tracking-wide whitespace-nowrap text-white">Panel
                        Administrator</span>
                </a>
                <ul class="space-y-2 font-medium">
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                            class="flex items-center px-3 py-2.5 rounded-lg group {{ request()->routeIs('admin.dashboard') ? 'text-[#111111] bg-[#FFD600] font-semibold' : 'text-neutral-300 hover:bg-[#1C1C1F] hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-house" viewBox="0 0 16 16">
                                <path
                                    d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z" />
                            </svg>
                            <span class="ms-3">Beranda</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.rekap_konseling') }}"
                            class="flex items-center px-3 py-2.5 rounded-lg group text-neutral-300 hover:bg-[#1C1C1F] hover:text-white">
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

            <!-- Bagian Profil & Logout Admin -->
            <div class="pt-4 border-t border-[#232326] space-y-3">
                <div class="flex items-center gap-3 px-2">
                    <div class="overflow-hidden">
                        <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name ?? 'Administrator' }}
                        </div>
                        <div class="text-[10px] text-neutral-400 truncate">Konseling BP</div>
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
        <!-- Header Atas -->
        <div
            class="flex justify-between items-center bg-[#111111] text-white p-5 rounded-2xl border border-[#232326] shadow-sm mb-6">
            <div>
                <h1 class="text-xl font-bold text-white">Beranda Administrator</h1>
                <p class="text-xs text-neutral-400 mt-0.5">Pantau seluruh akun pengguna</p>
            </div>

            <!-- Profil Admin (Header) -->
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-semibold text-white">{{ auth()->user()->name ?? 'Administrator' }}</div>
                    <div class="text-xs text-[#FFD600]">Konseling BP</div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl bg-amber-50 border border-[#FFD600] p-4 text-sm font-medium text-[#111111]">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->has('account'))
            <div class="mb-4 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800">
                <x-input-error :messages="$errors->get('account')" />
            </div>
        @endif

        <details class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
            @if ($errors->any() && !old('_account_edit') && !$errors->has('account')) open @endif>
            <summary class="cursor-pointer font-bold text-[#111111]">Tambah akun pengguna</summary>
            <form method="POST" action="{{ route('admin.users.store') }}" class="mt-4 grid gap-4 md:grid-cols-2">
                @csrf
                <div>
                    <label for="nama_lengkap" class="mb-1 block text-sm font-medium text-[#111111]">Nama lengkap</label>
                    <input id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
                </div>
                <div>
                    <label for="role" class="mb-1 block text-sm font-medium text-[#111111]">Peran</label>
                    <select id="role" name="role" required
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                        <option value="">Pilih peran</option>
                        @foreach (['admin' => 'Administrator', 'guru_bp' => 'Guru BP', 'wali_kelas' => 'Wali Kelas', 'siswa' => 'Siswa'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>
                <div>
                    <label for="email" class="mb-1 block text-sm font-medium text-[#111111]">Alamat surel untuk masuk</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm font-medium text-[#111111]">Kata sandi awal</label>
                    <input id="password" name="password" type="password" minlength="8" required
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <div id="class-field" class="hidden">
                    <label id="class-label" for="kelas"
                        class="mb-1 block text-sm font-medium text-[#111111]">Kelas</label>
                    <input id="kelas" name="kelas" value="{{ old('kelas') }}"
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    <x-input-error :messages="$errors->get('kelas')" class="mt-2" />
                </div>
                <div id="grade-field" class="hidden">
                    <label for="tingkat" class="mb-1 block text-sm font-medium text-[#111111]">Tingkat Guru
                        BP</label>
                    <select id="tingkat" name="tingkat"
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                        <option value="">Pilih tingkat</option>
                        @foreach (['10', '11', '12'] as $tingkat)
                            <option value="{{ $tingkat }}" @selected(old('tingkat') === $tingkat)>Tingkat
                                {{ $tingkat }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('tingkat')" class="mt-2" />
                </div>
                <div id="bp-phone-field" class="hidden">
                    <label for="no_wa" class="mb-1 block text-sm font-medium text-[#111111]">WhatsApp Guru
                        BP</label>
                    <input id="no_wa" name="no_wa" type="tel" value="{{ old('no_wa') }}"
                        placeholder="Contoh: 081234567890"
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    <x-input-error :messages="$errors->get('no_wa')" class="mt-2" />
                </div>
                <div class="flex items-end">
                    <button type="submit"
                        class="rounded-xl bg-[#111111] hover:bg-[#222222] px-4 py-2.5 text-sm font-bold text-[#FFD600] transition shadow-sm">
                        Simpan akun
                    </button>
                </div>
            </form>
        </details>

        <section class="mb-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 bg-white px-6 py-4">
                <h2 class="font-bold text-[#111111]">Pengaturan tingkat dan WhatsApp Guru BP</h2>
                <p class="mt-1 text-xs text-gray-500">Pengajuan akan muncul kepada semua Guru BP pada tingkat yang
                    sesuai. Guru BP pertama yang menyetujui menjadi penanggung jawab.</p>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse ($guruBpList as $guru)
                    <form method="POST" action="{{ route('admin.guru_bp.update', $guru->id) }}"
                        class="grid gap-3 p-4 md:grid-cols-[1fr_180px_1fr_auto] md:items-end hover:bg-amber-50/40 transition">
                        @csrf
                        @method('PATCH')
                        <div>
                            <div class="font-semibold text-[#111111]">{{ $guru->nama_lengkap }}</div>
                            <div class="text-xs text-gray-500">{{ $guru->email }}</div>
                        </div>
                        <div>
                            <label for="tingkat-{{ $guru->id }}"
                                class="mb-1 block text-xs font-medium text-[#111111]">Tingkat</label>
                            <select id="tingkat-{{ $guru->id }}" name="tingkat" required
                                class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                                @if (!$guru->tingkat)
                                    <option value="" selected disabled>Pilih tingkat</option>
                                @endif
                                @foreach (['10', '11', '12'] as $tingkat)
                                    <option value="{{ $tingkat }}" @selected((string) $guru->tingkat === $tingkat)>Tingkat
                                        {{ $tingkat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="wa-{{ $guru->id }}"
                                class="mb-1 block text-xs font-medium text-[#111111]">WhatsApp</label>
                            <input id="wa-{{ $guru->id }}" name="no_wa" type="tel"
                                value="{{ $guru->no_wa }}" placeholder="081234567890" required
                                class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2 text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                        </div>
                        <button type="submit"
                            class="rounded-xl bg-[#FFD600] hover:bg-amber-400 px-4 py-2 text-sm font-bold text-[#111111] transition shadow-sm">
                            Simpan
                        </button>
                    </form>
                @empty
                    <p class="p-4 text-sm text-gray-500">Belum ada akun Guru BP.</p>
                @endforelse
            </div>
        </section>

        <!-- Cards Section -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5 mb-6">
            <!-- Kartu 1: Total Pengguna -->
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
                    <p class="text-xs font-medium text-gray-500">Total Pengguna</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['total_users'] ?? 0 }} Pengguna</h4>
                </div>
            </div>

            <!-- Card 2: Guru BP -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 text-white bg-[#2563EB] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Guru BP</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['guru_bp'] }} Guru</h4>
                </div>
            </div>

            <!-- Card 3: Wali Kelas -->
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
                    <p class="text-xs font-medium text-gray-500">Wali Kelas</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['walas'] }} Wali Kelas</h4>
                </div>
            </div>

            <!-- Card 4: Siswa / Siswi -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 bg-[#111111] text-[#FFD600] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Siswa / Siswi</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['siswa'] }} Siswa/i</h4>
                </div>
            </div>

            <!-- Card 5: Admin -->
            <div class="flex items-center p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="p-3 mr-3 text-[#111111] bg-amber-100 border border-[#FFD600] rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Administrator</p>
                    <h4 class="text-lg font-bold text-[#111111]">{{ $statistik['admin'] }} Administrator</h4>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm bg-white">
            <div
                class="flex flex-col gap-3 border-b border-gray-200 bg-white px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="font-bold text-[#111111]">Daftar Akun Pengguna</h2>
                <form method="GET" action="{{ route('admin.dashboard') }}"
                    class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full sm:w-auto">
                    <input type="hidden" name="booking_search" value="{{ $bookingSearch }}">
                    <div class="relative flex-1 sm:w-72">
                        <span
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                            </svg>
                        </span>
                        <input type="search" name="user_search" value="{{ $userSearch }}"
                            placeholder="Cari nama, alamat surel, peran, kelas, tingkat..." aria-label="Cari akun pengguna"
                            class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] pl-10 pr-3.5 py-2 text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    </div>
                    <button type="submit"
                        class="rounded-xl bg-[#111111] px-4 py-2 text-sm font-bold text-[#FFD600] hover:bg-[#222222] transition shrink-0">
                        Cari
                    </button>
                    @if (!empty($userSearch))
                        <a href="{{ route('admin.dashboard', ['booking_search' => $bookingSearch]) }}"
                            class="rounded-xl border border-gray-300 bg-white px-3.5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 transition shrink-0">
                            Hapus Pencarian
                        </a>
                    @endif
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm text-gray-600">
                    <thead
                        class="bg-[#F4F5F7] border-b border-gray-200 text-[#111111] uppercase text-xs tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Nama Pengguna</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Peran</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Alamat Surel</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Kelas</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Tingkat</th>
                            <th scope="col" class="px-6 py-3.5 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($users ?? [] as $user)
                            @php
                                $modalAccountId = "modal-edit-account-{$user['role_key']}-{$user['id']}";
                            @endphp
                            <tr class="align-middle hover:bg-amber-50/40 transition">
                                <td class="px-6 py-4 font-semibold text-[#111111]">{{ $user['name'] }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-[#111111] border border-[#FFD600]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#111111]"></span>
                                        {{ $user['role'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $user['email'] }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $user['class'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-gray-700">
                                    {{ $user['role_key'] === 'guru_bp' && $user['tingkat'] ? 'Tingkat '.$user['tingkat'] : '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" data-open-modal="{{ $modalAccountId }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100 transition">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Ubah
                                        </button>

                                        <form method="POST"
                                            action="{{ route('admin.users.destroy', ['role' => $user['role_key'], 'id' => $user['id']]) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus akun {{ $user['name'] }}? Data yang masih memiliki riwayat tidak dapat dihapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 transition">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <section class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div
                class="flex flex-col gap-3 border-b border-gray-200 bg-white px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="font-bold text-[#111111]">Pengajuan Konseling Siswa</h2>
                <form method="GET" action="{{ route('admin.dashboard') }}"
                    class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full sm:w-auto">
                    <input type="hidden" name="user_search" value="{{ $userSearch }}">
                    <div class="relative flex-1 sm:w-72">
                        <span
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                            </svg>
                        </span>
                        <input type="search" name="booking_search" value="{{ $bookingSearch }}"
                            placeholder="Cari nama, kelas, atau alasan..." aria-label="Cari pengajuan konseling"
                            class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] pl-10 pr-3.5 py-2 text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    </div>
                    <button type="submit"
                        class="rounded-xl bg-[#111111] px-4 py-2 text-sm font-bold text-[#FFD600] hover:bg-[#222222] transition shrink-0">
                        Cari
                    </button>
                    @if (!empty($bookingSearch))
                        <a href="{{ route('admin.dashboard', ['user_search' => $userSearch]) }}"
                            class="rounded-xl border border-gray-300 bg-white px-3.5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 transition shrink-0">
                            Hapus Pencarian
                        </a>
                    @endif
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm text-gray-600">
                    <thead
                        class="bg-[#F4F5F7] border-b border-gray-200 text-[#111111] uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Nama Siswa</th>
                            <th class="px-6 py-3 font-semibold">Kelas</th>
                            <th class="px-6 py-3 font-semibold">Kategori</th>
                            <th class="px-6 py-3 font-semibold">Tanggal</th>
                            <th class="px-6 py-3 font-semibold">Alasan</th>
                            <th class="px-6 py-3 font-semibold">Keadaan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($bookings as $booking)
                            <tr class="hover:bg-amber-50/40 transition">
                                <td class="px-6 py-4 font-semibold text-[#111111]">
                                    {{ $booking->siswa?->nama_lengkap ?? 'Siswa tidak ditemukan' }}
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $booking->siswa?->{'Asal Kelas'} ?? '-' }}</td>
                                <td class="px-6 py-4 text-gray-700">
                                    {{ match ($booking->kategori) {
                                        'individu' => 'Individu',
                                        'kelompok' => 'Kelompok',
                                        'karir' => 'Karier',
                                        default => 'Tidak ditentukan',
                                    } }}</td>
                                <td class="px-6 py-4 text-gray-700">
                                    {{ $booking->jadwal?->jadwal_konseling ? \Illuminate\Support\Carbon::parse($booking->jadwal->jadwal_konseling)->format('d-m-Y H:i') : 'Belum dijadwalkan' }}
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $booking->alasan }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-[#111111]">
                                        {{ match ($booking->status) {
                                            'pending' => 'Menunggu',
                                            'approved' => 'Diterima',
                                            'rejected' => 'Ditolak',
                                            default => 'Tidak diketahui',
                                        } }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada pengajuan
                                    konseling.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4">{{ $bookings->links() }}</div>
        </section>
    </div>

    <!-- Modal Pop-up Edit Akun Pengguna di Tengah -->
    @foreach ($users ?? [] as $user)
        @php
            $accountEditWasSubmitted =
                (string) old('account_id') === (string) $user['id']
                && old('account_role') === $user['role_key'];
            $modalAccountId = "modal-edit-account-{$user['role_key']}-{$user['id']}";
        @endphp
        <div id="{{ $modalAccountId }}"
            class="fixed inset-0 z-50 {{ $accountEditWasSubmitted ? 'flex' : 'hidden' }} items-center justify-center bg-black/50 p-4 backdrop-blur-[1px]"
            role="dialog" aria-modal="true" aria-labelledby="modal-title-{{ $user['role_key'] }}-{{ $user['id'] }}">
            <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-gray-200 bg-[#111111] px-6 py-4 text-white">
                    <div>
                        <h3 id="modal-title-{{ $user['role_key'] }}-{{ $user['id'] }}" class="text-base font-bold">
                            Ubah Akun ({{ $user['role'] }})
                        </h3>
                        <p class="text-xs text-neutral-400">Perbarui informasi akun {{ $user['name'] }}.</p>
                    </div>
                    <button type="button" data-close-modal="{{ $modalAccountId }}"
                        class="rounded-lg p-1.5 text-neutral-400 hover:bg-[#1C1C1F] hover:text-white transition"
                        aria-label="Tutup modal edit akun">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form method="POST"
                    action="{{ route('admin.users.update', ['role' => $user['role_key'], 'id' => $user['id']]) }}"
                    class="space-y-4 p-6">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_account_edit" value="1">
                    <input type="hidden" name="account_id" value="{{ $user['id'] }}">
                    <input type="hidden" name="account_role" value="{{ $user['role_key'] }}">

                    @if ($accountEditWasSubmitted)
                        <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700">
                            <x-input-error :messages="$errors->all()" />
                        </div>
                    @endif

                    <div>
                        <label for="account-name-{{ $user['role_key'] }}-{{ $user['id'] }}"
                            class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-700">Nama Lengkap</label>
                        <input id="account-name-{{ $user['role_key'] }}-{{ $user['id'] }}" name="nama_lengkap"
                            value="{{ $accountEditWasSubmitted ? old('nama_lengkap') : $user['name'] }}" required
                            class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    </div>

                    <div>
                        <label for="account-email-{{ $user['role_key'] }}-{{ $user['id'] }}"
                            class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-700">Alamat surel untuk masuk</label>
                        <input id="account-email-{{ $user['role_key'] }}-{{ $user['id'] }}" name="email" type="email"
                            value="{{ $accountEditWasSubmitted ? old('email') : $user['email'] }}" required
                            class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    </div>

                    @if (in_array($user['role_key'], ['wali_kelas', 'siswa'], true))
                        <div>
                            <label for="account-class-{{ $user['role_key'] }}-{{ $user['id'] }}"
                                class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-700">
                                {{ $user['role_key'] === 'wali_kelas' ? 'Kelas yang diwalikelasi' : 'Kelas siswa' }}
                            </label>
                            <input id="account-class-{{ $user['role_key'] }}-{{ $user['id'] }}" name="kelas"
                                value="{{ $accountEditWasSubmitted ? old('kelas') : $user['class'] }}" required
                                class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                        </div>
                    @endif

                    @if ($user['role_key'] === 'guru_bp')
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="account-grade-{{ $user['id'] }}"
                                    class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-700">Tingkat Guru BP</label>
                                <select id="account-grade-{{ $user['id'] }}" name="tingkat" required
                                    class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                                    <option value="">Pilih tingkat</option>
                                    @foreach (['10', '11', '12'] as $tingkat)
                                        <option value="{{ $tingkat }}" @selected((string) ($accountEditWasSubmitted ? old('tingkat') : $user['tingkat']) === $tingkat)>
                                            Tingkat {{ $tingkat }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="account-wa-{{ $user['id'] }}"
                                    class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-700">WhatsApp Guru BP</label>
                                <input id="account-wa-{{ $user['id'] }}" name="no_wa" type="tel"
                                    value="{{ $accountEditWasSubmitted ? old('no_wa') : $user['no_wa'] }}" required
                                    class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                            </div>
                        </div>
                    @endif

                    <div>
                        <label for="account-password-{{ $user['role_key'] }}-{{ $user['id'] }}"
                            class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-700">Kata sandi baru (opsional)</label>
                        <input id="account-password-{{ $user['role_key'] }}-{{ $user['id'] }}" name="password"
                            type="password" minlength="8" autocomplete="new-password"
                            placeholder="Kosongkan jika tidak ingin mengubah"
                            class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-gray-200 pt-4">
                        <button type="button" data-close-modal="{{ $modalAccountId }}"
                            class="rounded-xl border border-gray-300 bg-white px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-100 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-[#FFD600] px-4 py-2 text-xs font-bold text-[#111111] hover:bg-amber-400 transition shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    @include('components.login-success-popup')

    <script>
        const roleSelect = document.getElementById('role');
        const classField = document.getElementById('class-field');
        const classInput = document.getElementById('kelas');
        const classLabel = document.getElementById('class-label');
        const gradeField = document.getElementById('grade-field');
        const gradeInput = document.getElementById('tingkat');
        const bpPhoneField = document.getElementById('bp-phone-field');
        const bpPhoneInput = document.getElementById('no_wa');

        function updateClassField() {
            const needsClass = ['wali_kelas', 'siswa'].includes(roleSelect.value);
            const isGuruBp = roleSelect.value === 'guru_bp';
            classField.classList.toggle('hidden', !needsClass);
            classInput.required = needsClass;
            classLabel.textContent = roleSelect.value === 'wali_kelas' ? 'Kelas yang diwalikelasi' : 'Kelas siswa';
            gradeField.classList.toggle('hidden', !isGuruBp);
            gradeInput.required = isGuruBp;
            bpPhoneField.classList.toggle('hidden', !isGuruBp);
            bpPhoneInput.required = isGuruBp;
        }

        roleSelect.addEventListener('change', updateClassField);
        updateClassField();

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
