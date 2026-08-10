<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- CUSTOM 6-DIGIT IMAGE CAPTCHA SECTION -->
        <div class="mt-6 border-t border-slate-200/80 pt-4 text-center">
            <!-- Notice Message -->
            <p class="text-xs text-slate-500 font-medium px-2 mb-3 leading-relaxed">
                Untuk memastikan keamanan akun Anda, kami menggunakan CAPTCHA sebagai langkah perlindungan tambahan
            </p>

            <!-- Image & Refresh Container -->
            <div class="relative inline-flex items-center justify-center group mb-4">
                <img id="captcha-img-element"
                     src="{{ route('captcha.image') }}?v={{ time() }}"
                     alt="Kode CAPTCHA"
                     class="h-20 rounded-xl border border-slate-200/90 shadow-sm bg-white object-contain transition-all duration-200 group-hover:border-indigo-300 select-none">
                
                <button type="button"
                        onclick="refreshCaptchaImage()"
                        title="Acak / Muat ulang CAPTCHA baru"
                        class="ml-2 p-2 text-slate-400 hover:text-indigo-600 bg-slate-100 hover:bg-indigo-50 rounded-full transition-all focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </button>
            </div>

            <!-- Hidden input that holds the full 6-digit captcha value -->
            <input type="hidden" name="captcha" id="captcha-hidden-val">

            <!-- 6-Box PIN Inputs (Centered & Compact) -->
            <div class="flex items-center justify-center gap-1.5 sm:gap-2 max-w-full mx-auto" id="captcha-boxes-container">
                @for ($i = 0; $i < 6; $i++)
                    <input type="text"
                           inputmode="numeric"
                           pattern="[0-9]*"
                           maxlength="1"
                           data-index="{{ $i }}"
                           placeholder="o"
                           class="captcha-pin-box w-8 sm:w-10 h-10 sm:h-12 p-0 text-center text-base sm:text-lg font-bold text-slate-800 bg-slate-50/90 border border-slate-300 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all placeholder:text-slate-300 placeholder:font-normal leading-none"
                           autocomplete="off">
                @endfor
            </div>

            <x-input-error :messages="$errors->get('captcha')" class="mt-2 text-center text-sm font-medium" />
        </div>

        <div class="flex items-center justify-end mt-6">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                Masuk
            </x-primary-button>
        </div>
    </form>

    <!-- JavaScript for CAPTCHA Auto-Focus & Refresh -->
    <script>
        function refreshCaptchaImage() {
            const img = document.getElementById('captcha-img-element');
            if (img) {
                img.src = "{{ route('captcha.image') }}?v=" + new Date().getTime();
            }
            // Clear boxes
            document.querySelectorAll('.captcha-pin-box').forEach(box => box.value = '');
            updateHiddenCaptchaValue();
            const firstBox = document.querySelector('.captcha-pin-box[data-index="0"]');
            if (firstBox) firstBox.focus();
        }

        function updateHiddenCaptchaValue() {
            const boxes = document.querySelectorAll('.captcha-pin-box');
            let val = '';
            boxes.forEach(box => val += box.value.trim());
            document.getElementById('captcha-hidden-val').value = val;
        }

        document.addEventListener('DOMContentLoaded', function () {
            const boxes = document.querySelectorAll('.captcha-pin-box');

            boxes.forEach((box, index) => {
                // Keydown for Navigation / Backspace
                box.addEventListener('keydown', function (e) {
                    if (e.key === 'Backspace') {
                        if (box.value === '' && index > 0) {
                            boxes[index - 1].focus();
                            boxes[index - 1].value = '';
                        } else {
                            box.value = '';
                        }
                        updateHiddenCaptchaValue();
                        e.preventDefault();
                    }
                });

                // Input event for Auto-Advance
                box.addEventListener('input', function (e) {
                    const val = box.value.replace(/[^0-9]/g, '');
                    box.value = val.slice(0, 1);

                    if (box.value !== '' && index < boxes.length - 1) {
                        boxes[index + 1].focus();
                    }
                    updateHiddenCaptchaValue();
                });

                // Paste support for 6-digit code
                box.addEventListener('paste', function (e) {
                    e.preventDefault();
                    const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
                    if (pasted.length > 0) {
                        for (let i = 0; i < boxes.length; i++) {
                            if (pasted[i]) {
                                boxes[i].value = pasted[i];
                            }
                        }
                        const nextFocus = Math.min(pasted.length, boxes.length - 1);
                        boxes[nextFocus].focus();
                        updateHiddenCaptchaValue();
                    }
                });
            });
        });
    </script>
</x-guest-layout>
