<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa {{ $kelas }} - Konseling BP</title>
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
                        <a href="{{ route('walas.daftar_siswa') }}"
                            class="flex items-center px-3 py-2.5 text-[#111111] bg-[#FFD600] font-semibold rounded-lg group">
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
                        <div class="text-xs font-semibold text-white truncate">{{ $walas->nama_lengkap }}</div>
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
    <main class="p-6 sm:ml-64 space-y-6">
        <header class="bg-[#111111] text-white p-5 rounded-2xl border border-[#232326] shadow-sm">
            <h1 class="text-2xl font-bold text-white">Daftar Siswa Kelas {{ $kelas }}</h1>
            <p class="mt-1 text-sm text-neutral-400">Data siswa yang terdaftar pada kelas perwalian Anda.</p>
        </header>

        @if (session('success'))
            <div class="rounded-xl bg-amber-50 border border-[#FFD600] p-4 text-sm font-medium text-[#111111]">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800">
                <x-input-error :messages="$errors->all()" />
            </div>
        @endif

        <details class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm" @if ($errors->hasAny(['nama_siswa', 'no_hp_siswa', 'no_hp_orang_tua', 'nis']) && !old('editing_student_id')) open @endif>
            <summary class="cursor-pointer font-bold text-[#111111]">Tambah siswa ke daftar kelas {{ $kelas }}
            </summary>
            <form method="POST" action="{{ route('walas.store_siswa') }}" class="mt-4 grid gap-4 md:grid-cols-2">
                @csrf
                <div>
                    <label for="nama_siswa" class="mb-1 block text-sm font-medium text-[#111111]">Nama
                        lengkap</label>
                    <input id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa') }}" required
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    <x-input-error :messages="$errors->get('nama_siswa')" class="mt-2" />
                </div>
                <div>
                    <label for="no_hp_siswa" class="mb-1 block text-sm font-medium text-[#111111]">No. HP Siswa</label>
                    <input id="no_hp_siswa" name="no_hp_siswa" value="{{ old('no_hp_siswa') }}" required
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    <x-input-error :messages="$errors->get('no_hp_siswa')" class="mt-2" />
                </div>
                <div>
                    <label for="no_hp_orang_tua" class="mb-1 block text-sm font-medium text-[#111111]">No. HP Orang
                        Tua</label>
                    <input id="no_hp_orang_tua" name="no_hp_orang_tua" value="{{ old('no_hp_orang_tua') }}" required
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    <x-input-error :messages="$errors->get('no_hp_orang_tua')" class="mt-2" />
                </div>
                <div>
                    <label for="nis" class="mb-1 block text-sm font-medium text-[#111111]">NIS (opsional)</label>
                    <input id="nis" name="nis" value="{{ old('nis') }}"
                        class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    <x-input-error :messages="$errors->get('nis')" class="mt-2" />
                </div>
                <div class="flex items-end">
                    <button type="submit"
                        class="rounded-xl bg-[#FFD600] px-4 py-2.5 text-sm font-bold text-[#111111] hover:bg-amber-400 transition shadow-sm">
                        Tambahkan siswa
                    </button>
                </div>
            </form>
        </details>

        <details class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm" @if ($errors->has('file')) open
        @endif>
            <summary class="cursor-pointer font-bold text-[#111111]">Masukkan daftar siswa dari berkas</summary>
            <form method="POST" action="{{ route('walas.import_siswa') }}" enctype="multipart/form-data"
                class="mt-4 space-y-4">
                @csrf
                <p class="text-sm text-gray-600">
                    Unggah berkas Excel <code>.xlsx</code>, CSV, atau PDF yang berisi teks/tabel (PDF hasil pemindaian belum
                    didukung).
                    Baris pertama harus berisi judul kolom:
                    <code>nama_siswa, kelas, no_hp_siswa, no_hp_orang_tua, nis</code>.
                    Empat kolom pertama wajib dan NIS opsional. Untuk PDF, gunakan satu siswa per baris dan pisahkan
                    kolom dengan <code>|</code> atau tab. Simpan sebagai <code>.xlsx</code> jika berkas Excel Anda
                    berformat
                    <code>.xls</code>. Kelas setiap baris harus sama dengan kelas perwalian {{ $kelas }}.
                </p>
                <div>
                    <label for="file" class="mb-1 block text-sm font-medium text-[#111111]">Berkas daftar
                        siswa</label>
                    <input id="file" name="file" type="file" accept=".xlsx,.csv,.pdf" required
                        class="block w-full rounded-xl border border-gray-300 bg-[#F9FAFB] p-2 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    <x-input-error :messages="$errors->get('file')" class="mt-2" />
                </div>
                <button type="submit"
                    class="rounded-xl bg-[#111111] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#333333] transition">
                    Masukkan Berkas
                </button>
            </form>
        </details>

        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div
                class="border-b border-gray-200 bg-white px-6 py-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="font-bold text-[#111111]">Data Siswa Aktif ({{ $daftarSiswa->total() }})</h2>

                <form method="GET" action="{{ route('walas.daftar_siswa') }}"
                    class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full sm:w-auto">
                    <div class="relative flex-1 sm:w-72">
                        <span
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                            </svg>
                        </span>
                        <input type="search" name="search" value="{{ $search ?? request('search') }}"
                            placeholder="Cari nama, NIS, kelas, no HP..."
                            aria-label="Cari nama, NIS, kelas, atau nomor HP siswa dan orang tua"
                            class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] pl-10 pr-3.5 py-2 text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition" />
                    </div>
                    <button type="submit"
                        class="rounded-xl bg-[#FFD600] px-4 py-2 text-sm font-bold text-[#111111] hover:bg-amber-400 transition shadow-sm shrink-0">
                        Cari
                    </button>
                    @if (!empty($search ?? request('search')))
                        <a href="{{ route('walas.daftar_siswa') }}"
                            class="rounded-xl border border-gray-300 bg-white px-3.5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 transition shrink-0">
                            Hapus Pencarian
                        </a>
                    @endif
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm text-gray-600">
                    <thead
                        class="bg-[#F4F5F7] border-b border-gray-200 text-xs uppercase tracking-wider text-[#111111]">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">Nama Siswa</th>
                            <th class="px-6 py-3.5 font-semibold">No. HP Siswa</th>
                            <th class="px-6 py-3.5 font-semibold">No. HP Orang Tua</th>
                            <th class="px-6 py-3.5 font-semibold">NIS</th>
                            <th class="px-6 py-3.5 font-semibold">Kelas</th>
                            <th class="px-6 py-3.5 font-semibold">Status Konseling</th>
                            <th class="px-6 py-3.5 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($daftarSiswa as $siswa)
                            <tr class="align-middle hover:bg-amber-50/40 transition">
                                <td class="px-6 py-4 font-semibold text-[#111111]">{{ $siswa->nama_siswa }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $siswa->no_hp_siswa ?: '-' }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $siswa->no_hp_orang_tua }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $siswa->nis ?: '-' }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-[#111111] border border-[#FFD600]">
                                        {{ $siswa->kelas }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $siswa->catatan_konseling_count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $siswa->catatan_konseling_count > 0 ? 'Sudah Konseling' : 'Belum Konseling' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Tombol Buka Modal Edit -->
                                        <button type="button" data-open-modal="modal-edit-siswa-{{ $siswa->id }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100 transition">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Ubah
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form method="POST" action="{{ route('walas.destroy_siswa', $siswa->id) }}"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa {{ $siswa->nama_siswa }} dari daftar kelas?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 transition">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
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
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">Belum ada siswa di
                                    kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4">{{ $daftarSiswa->links() }}</div>
        </section>
    </main>

    <!-- Modal Pop-up Edit Siswa di Tengah -->
    @foreach ($daftarSiswa as $siswa)
        @php
            $studentEditWasSubmitted = (string) old('editing_student_id') === (string) $siswa->id;
        @endphp
        <div id="modal-edit-siswa-{{ $siswa->id }}"
            class="fixed inset-0 z-50 {{ $studentEditWasSubmitted ? 'flex' : 'hidden' }} items-center justify-center bg-black/50 p-4 backdrop-blur-[1px]"
            role="dialog" aria-modal="true" aria-labelledby="modal-title-siswa-{{ $siswa->id }}">
            <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl">
                <!-- Header Modal -->
                <div class="flex items-center justify-between border-b border-gray-200 bg-[#111111] px-6 py-4 text-white">
                    <div>
                        <h3 id="modal-title-siswa-{{ $siswa->id }}" class="text-base font-bold">Ubah Data Siswa</h3>
                        <p class="text-xs text-neutral-400">Perbarui informasi kontak atau NIS siswa kelas {{ $kelas }}.</p>
                    </div>
                    <button type="button" data-close-modal="modal-edit-siswa-{{ $siswa->id }}"
                        class="rounded-lg p-1.5 text-neutral-400 hover:bg-[#1C1C1F] hover:text-white transition"
                        aria-label="Tutup modal">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Form Modal -->
                <form method="POST" action="{{ route('walas.update_siswa', $siswa->id) }}" class="space-y-4 p-6">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="editing_student_id" value="{{ $siswa->id }}">

                    @if ($studentEditWasSubmitted)
                        <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700">
                            <x-input-error :messages="$errors->all()" />
                        </div>
                    @endif

                    <div>
                        <label for="student-name-{{ $siswa->id }}"
                            class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-700">Nama Lengkap
                            Siswa</label>
                        <input id="student-name-{{ $siswa->id }}" name="nama_siswa"
                            value="{{ $studentEditWasSubmitted ? old('nama_siswa') : $siswa->nama_siswa }}" required
                            class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="student-phone-{{ $siswa->id }}"
                                class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-700">No. HP
                                Siswa</label>
                            <input id="student-phone-{{ $siswa->id }}" name="no_hp_siswa"
                                value="{{ $studentEditWasSubmitted ? old('no_hp_siswa') : $siswa->no_hp_siswa }}" required
                                class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                        </div>
                        <div>
                            <label for="parent-phone-{{ $siswa->id }}"
                                class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-700">No. HP Orang
                                Tua</label>
                            <input id="parent-phone-{{ $siswa->id }}" name="no_hp_orang_tua"
                                value="{{ $studentEditWasSubmitted ? old('no_hp_orang_tua') : $siswa->no_hp_orang_tua }}"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label for="student-nis-{{ $siswa->id }}"
                            class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-700">NIS
                            (Opsional)</label>
                        <input id="student-nis-{{ $siswa->id }}" name="nis"
                            value="{{ $studentEditWasSubmitted ? old('nis') : $siswa->nis }}"
                            class="w-full rounded-xl border border-gray-300 bg-[#F9FAFB] px-3.5 py-2.5 text-sm text-[#111111] focus:bg-white focus:border-[#111111] focus:ring-2 focus:ring-[#FFD600] outline-none transition">
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-gray-200 pt-4">
                        <button type="button" data-close-modal="modal-edit-siswa-{{ $siswa->id }}"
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
