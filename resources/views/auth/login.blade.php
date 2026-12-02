<x-guest-layout>
    @php
        $identitas = $identitas ?? collect();
        $logoPemprov = $identitas->firstWhere('nama', 'Logo Website Primary') ?? $identitas->firstWhere('nama', 'Logo Pemprov');
        $logoPemprovUrl = $logoPemprov
            ? asset('storage/header/' . $logoPemprov->keterangan)
            : asset('admins/images/logos/pre.png');
    @endphp

    <div class="pond-login-wrapper">

        <!-- TOP VIBRANT BLUE HERO BANNER WITH CITY SKYLINE ILLUSTRATION -->
        <header class="pond-hero-banner">
            <div class="pond-city-skyline" style="background-image: url('{{ asset('admins/images/city-skyline-blue.jpg') }}');"></div>
        </header>

        <!-- FLOATING LOGIN CARD SECTION -->
        <main class="pond-card-section">
            <div class="pond-login-card">

                <!-- Card Header: Logo Pemprov Kalsel on Left of Sign In -->
                <div class="pond-card-header">
                    <div class="pond-header-flex">
                        <img src="{{ $logoPemprovUrl }}" alt="Logo Pemprov Kalsel" class="pond-card-logo-img">
                        <div class="pond-header-text">
                            <h2 class="pond-card-title">Sign In</h2>
                            <p class="pond-card-subtitle">
                                Silakan masukkan username dan password Anda untuk mengakses Control Panel.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <!-- Form Login -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email / Username Input -->
                    <div class="pond-form-group">
                        <label for="email" class="pond-form-label">
                            Username / Alamat Email <span style="color: #ef4444;">*</span>
                        </label>
                        <div class="pond-input-wrap">
                            <i class="fa-solid fa-envelope pond-input-icon"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username" placeholder="nama@kalselprov.go.id"
                                class="pond-form-input">
                        </div>
                        @if ($errors->has('email'))
                            <div class="error-msg">{{ $errors->first('email') }}</div>
                        @endif
                    </div>

                    <!-- Password Input with Eye Toggle -->
                    <div class="pond-form-group">
                        <label for="password" class="pond-form-label">
                            Password / Kata Sandi <span style="color: #ef4444;">*</span>
                        </label>
                        <div class="pond-input-wrap">
                            <i class="fa-solid fa-lock pond-input-icon"></i>
                            <input id="password" type="password" name="password" required
                                autocomplete="current-password" placeholder="••••••••••••" class="pond-form-input">

                            <button type="button" id="togglePasswordBtn" tabindex="-1" class="pond-password-toggle" title="Tampilkan/Sembunyikan Password">
                                <i class="fa-solid fa-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        @if ($errors->has('password'))
                            <div class="error-msg">{{ $errors->first('password') }}</div>
                        @endif
                    </div>

                    <!-- 6-DIGIT CAPTCHA SECURITY SECTION -->
                    <div class="pond-captcha-box">
                        <p class="pond-captcha-notice">
                            Langkah Keamanan: Masukkan 6 Digit Kode CAPTCHA di bawah ini
                        </p>

                        <div class="pond-captcha-row">
                            <img id="captcha-img-element" src="{{ route('captcha.image') }}?v={{ time() }}"
                                alt="Kode CAPTCHA" class="pond-captcha-img">

                            <button type="button" onclick="refreshCaptchaImage()"
                                title="Acak / Muat ulang CAPTCHA baru" class="pond-captcha-refresh">
                                <i class="fa-solid fa-rotate"></i>
                            </button>
                        </div>

                        <!-- Hidden input storing full 6-digit PIN code -->
                        <input type="hidden" name="captcha" id="captcha-hidden-val">

                        <!-- 6-Box PIN Inputs -->
                        <div class="captcha-boxes-container" id="captcha-boxes-container">
                            @for ($i = 0; $i < 6; $i++)
                                <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1"
                                    data-index="{{ $i }}" placeholder="•" class="captcha-pin-box"
                                    autocomplete="off">
                            @endfor
                        </div>

                        @if ($errors->has('captcha'))
                            <div class="error-msg" style="text-align: center; margin-top: 8px;">
                                {{ $errors->first('captcha') }}
                            </div>
                        @endif
                    </div>

                    <!-- Remember Me & Forgot Password Options -->
                    <div class="pond-options-row">
                        <label class="pond-checkbox-label">
                            <input type="checkbox" name="remember" class="pond-checkbox-input">
                            <span>Ingat Saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="pond-forgot-link">
                                Lupa Kata Sandi?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button (Vibrant Blue Pill) -->
                    <div>
                        <button type="submit" class="pond-btn-submit">
                            <span>Sign In</span>
                        </button>
                    </div>

                    <!-- Divider & Secondary Link -->
                    <div class="pond-divider-wrap">
                        <span>Atau</span>
                    </div>

                    <a href="{{ url('/') }}" class="pond-btn-secondary">
                        <i class="fa-solid fa-house"></i>
                        <span>Kembali ke Beranda Website</span>
                    </a>
                </form>
            </div>

            <!-- Page Footer Copyright -->
            <div class="pond-footer-note">
                &copy; {{ date('Y') }} <strong>UPTD Balatkop-UK Prov. Kalsel</strong>. All Rights Reserved.
            </div>
        </main>
    </div>
</x-guest-layout>
