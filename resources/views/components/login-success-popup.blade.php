@if (session('login_success'))
    <style>
        @keyframes loginSuccessToastIn {
            from {
                opacity: 0;
                transform: translate(-50%, -10px);
            }

            to {
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }

        @keyframes loginSuccessToastOut {
            to {
                opacity: 0;
                transform: translate(-50%, -8px);
            }
        }

        #login-success-toast {
            animation: loginSuccessToastIn 300ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        #login-success-toast.is-closing {
            animation: loginSuccessToastOut 200ms ease-in both;
        }

        @media (prefers-reduced-motion: reduce) {
            #login-success-toast,
            #login-success-toast.is-closing {
                animation-duration: 1ms !important;
            }
        }
    </style>

    <div id="login-success-toast"
        class="fixed top-4 z-[100] flex w-[calc(100%-2rem)] max-w-sm -translate-x-1/2 items-center gap-3 rounded-2xl border border-green-200 bg-white px-4 py-3 shadow-lg"
        style="left: calc(50%)"
        role="status" aria-live="polite">
        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-green-100">
            <svg class="h-5 w-5 text-green-600" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-sm font-semibold text-gray-900">Login berhasil</p>
            <p class="truncate text-xs text-gray-500">{{ session('login_success') }}</p>
        </div>
    </div>

    <script>
        (() => {
            const toast = document.getElementById('login-success-toast');

            if (!toast) {
                return;
            }

            window.setTimeout(() => {
                toast.classList.add('is-closing');
                window.setTimeout(() => toast.remove(), 200);
            }, 1800);
        })();
    </script>
@endif
