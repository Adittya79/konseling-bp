<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Konseling BP') }} - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @if (session('logout_success'))
        <style>
            @keyframes loginPageTransitionIn {
                from {
                    opacity: 0;
                    transform: translateY(8px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .login-page-transition-in {
                animation: loginPageTransitionIn 280ms ease-out both;
            }

            @media (prefers-reduced-motion: reduce) {
                .login-page-transition-in {
                    animation-duration: 1ms;
                }
            }
        </style>
    @endif
</head>

<body
    class="min-h-screen bg-gradient-to-br from-[#0B0B0C] via-[#18181B] to-[#262419] flex items-center justify-center p-4 text-[#111111] {{ session('logout_success') ? 'login-page-transition-in' : '' }}">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-[#232326]/15 overflow-hidden">
        <!-- Aksen garis atas kuning khas dashboard -->
        <div class="h-1.5 w-full bg-[#FFD600]"></div>

        <div class="p-8 sm:p-9">
            <!-- Logo & Judul -->
            <div class="flex flex-col items-center text-center mb-7">
                <div class="bg-[#FFD600] text-[#111111] p-3 rounded-2xl shadow-sm mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-[#111111]">Welcome back</h1>
                <p class="text-xs text-gray-500 mt-1">Masuk ke portal Konseling BP untuk melanjutkan</p>
            </div>

            <x-auth-session-status
                class="mb-4 text-xs font-medium text-amber-900 bg-amber-50 border border-[#FFD600] rounded-xl p-3"
                :status="session('status')" />

            <form class="space-y-4" method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="sr-only">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="w-full px-4 py-3 bg-[#F9FAFB] border border-gray-200 rounded-xl text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-[#FFD600] focus:border-[#111111] outline-none transition-all"
                        placeholder="Email address" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password"
                            class="w-full pl-4 pr-11 py-3 bg-[#F9FAFB] border border-gray-200 rounded-xl text-sm text-[#111111] placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-[#FFD600] focus:border-[#111111] outline-none transition-all"
                            placeholder="Password" required autocomplete="current-password" />
                        <button type="button" onclick="togglePasswordVisibility('password', 'eye-login')"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-[#111111] focus:outline-none"
                            aria-label="Tampilkan atau sembunyikan password">
                            <svg id="eye-login" class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                <!-- Remember & Forgot Password -->
                <div class="flex items-center justify-between pt-0.5">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="w-4 h-4 rounded border-gray-300 text-[#111111] focus:ring-[#FFD600]" />
                        <span class="ms-2 text-xs text-gray-600">Keep me signed in</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-xs font-semibold text-[#111111] hover:underline">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <!-- Tombol Submit Utama -->
                <button type="submit"
                    class="w-full mt-2 bg-[#111111] hover:bg-[#222222] text-[#FFD600] font-bold py-3 rounded-xl text-sm shadow-sm transition-all">
                    Sign In
                </button>
            </form>

            <!-- Info & Link Register -->
            <div class="mt-6 pt-5 border-t border-gray-100 text-center text-xs text-gray-500">
                Belum punya akun siswa?
                <a href="{{ route('register') }}" class="font-bold text-[#111111] hover:underline ms-0.5">
                    Create an account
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
