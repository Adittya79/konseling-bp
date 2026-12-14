<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Konseling BP') }} - Daftar Akun Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body
    class="min-h-screen bg-gradient-to-br from-[#0B0B0C] via-[#18181B] to-[#262419] flex items-center justify-center p-4 text-[#111111]">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-[#232326]/15 overflow-hidden">
        <!-- Aksen garis atas kuning khas dashboard -->
        <div class="h-1.5 w-full bg-[#FFD600]"></div>

        <div class="p-8 sm:p-9">
            <!-- Logo & Judul -->
            <div class="flex flex-col items-center text-center mb-6">
                <div class="bg-[#FFD600] text-[#111111] p-3 rounded-2xl shadow-sm mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-[#111111]">Buat akun siswa</h1>
                <p class="text-xs text-gray-500 mt-1 max-w-xs">
                    Halaman ini khusus untuk pendaftaran akun siswa. Setelah mendaftar, gunakan alamat surel dan kata sandi yang sama untuk masuk.
                </p>
            </div>

            <form class="space-y-3.5" method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="sr-only">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                        class="w-full px-4 py-3 bg-[#F9FAFB] border border-gray-200 rounded-xl text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-[#FFD600] focus:border-[#111111] outline-none transition-all"
                        placeholder="Nama lengkap siswa" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="sr-only">Alamat surel</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="w-full px-4 py-3 bg-[#F9FAFB] border border-gray-200 rounded-xl text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-[#FFD600] focus:border-[#111111] outline-none transition-all"
                        placeholder="Alamat surel" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Kelas -->
                <div>
                    <label for="kelas" class="sr-only">Kelas</label>
                    <input id="kelas" type="text" name="kelas" value="{{ old('kelas') }}"
                        class="w-full px-4 py-3 bg-[#F9FAFB] border border-gray-200 rounded-xl text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-[#FFD600] focus:border-[#111111] outline-none transition-all"
                        placeholder="Kelas (contoh: XI RPL 1)" required autocomplete="organization-title" />
                    <x-input-error :messages="$errors->get('kelas')" class="mt-1" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="sr-only">Kata sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password"
                            class="w-full pl-4 pr-11 py-3 bg-[#F9FAFB] border border-gray-200 rounded-xl text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-[#FFD600] focus:border-[#111111] outline-none transition-all"
                            placeholder="Kata sandi" required autocomplete="new-password" />
                        <button type="button" onclick="togglePasswordVisibility('password', 'eye-reg-1')"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-[#111111] focus:outline-none"
                            aria-label="Tampilkan atau sembunyikan kata sandi">
                            <svg id="eye-reg-1" class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div>
                    <label for="password_confirmation" class="sr-only">Konfirmasi kata sandi</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            class="w-full pl-4 pr-11 py-3 bg-[#F9FAFB] border border-gray-200 rounded-xl text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-[#FFD600] focus:border-[#111111] outline-none transition-all"
                            placeholder="Konfirmasi kata sandi" required autocomplete="new-password" />
                        <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'eye-reg-2')"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-[#111111] focus:outline-none"
                            aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">
                            <svg id="eye-reg-2" class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <!-- Tombol Submit Utama -->
                <button type="submit"
                    class="w-full mt-2 bg-[#FFD600] hover:bg-amber-400 text-[#111111] font-bold py-3 rounded-xl text-sm shadow-sm transition-all">
                    Daftar sebagai Siswa
                </button>
            </form>

            <!-- Link ke Login -->
            <div class="mt-6 pt-5 border-t border-gray-100 text-center text-xs text-gray-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#111111] hover:underline ms-0.5">
                    Masuk
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            if (icon) {
                icon.classList.toggle('text-[#111111]', isPassword);
            }
        }
    </script>
</body>

</html>
