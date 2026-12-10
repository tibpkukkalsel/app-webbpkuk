<x-guest-layout>
    @php
        $identitas = $identitas ?? collect();
        $logoPemprov =
            $identitas->firstWhere('nama', 'Logo Provinsi') ??
            ($identitas->firstWhere('nama', 'Logo Pemprov') ??
            ($identitas->firstWhere('nama', 'Logo Website Primary') ?? $identitas->firstWhere('nama', 'Logo Website')));
        $logoPemprovUrl =
            $logoPemprov && $logoPemprov->keterangan
                ? asset('storage/header/' . $logoPemprov->keterangan)
                : asset('admins/images/logos/favicon.png');
    @endphp

    <div class="login-page-shell">
        <!-- Soft organic mint/aqua background shapes behind the card (matching reference) -->
        <div class="bg-decor-blob-top" aria-hidden="true"></div>
        <div class="bg-decor-blob-bottom" aria-hidden="true"></div>

        <main class="login-main-container">
            <div class="login-split-card">

                <!-- Top Brand Bar Inside Card -->
                <div class="login-card-topbar">
                    <a href="{{ url('/') }}" class="login-brand-link" title="Kembali ke Website">
                        <img src="{{ $logoPemprovUrl }}" alt="Logo Balatkop-UK Prov. Kalsel" class="login-brand-logo">
                        <div class="login-brand-text">
                            <span class="brand-name">Balatkop-UK</span>
                            <span class="brand-region">Prov. Kalsel</span>
                        </div>
                    </a>
                </div>

                <!-- 2-Column Split Grid: Left Illustration + Right Form -->
                <div class="login-split-grid">

                    <!-- Left Column: Flat Vector Illustration (Karakter Baju Dinas ASN) -->
                    <div class="login-illustration-col" aria-hidden="true">
                        <svg viewBox="0 0 520 390" fill="none" xmlns="http://www.w3.org/2000/svg"
                            class="login-illustration-svg">
                            <defs>
                                <linearGradient id="purpleBgGrad" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#F5F3FF" />
                                    <stop offset="100%" stop-color="#EDE9FE" />
                                </linearGradient>
                                <linearGradient id="purpleDeskLight" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#DDD6FE" />
                                    <stop offset="100%" stop-color="#C4B5FD" />
                                </linearGradient>
                                <linearGradient id="purpleDeskGrad" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#6D28D9" />
                                    <stop offset="55%" stop-color="#8B5CF6" />
                                    <stop offset="100%" stop-color="#A855F7" />
                                </linearGradient>
                                <linearGradient id="purpleLeafGrad" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#4F46E5" />
                                    <stop offset="50%" stop-color="#7C3AED" />
                                    <stop offset="100%" stop-color="#C026D3" />
                                </linearGradient>
                                <linearGradient id="purpleLaptopGrad" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#4F46E5" />
                                    <stop offset="100%" stop-color="#7C3AED" />
                                </linearGradient>
                            </defs>

                            <!-- Soft Ambient Background Oval -->
                            <ellipse cx="265" cy="210" rx="205" ry="135" fill="url(#purpleBgGrad)" />
                            <ellipse cx="220" cy="245" rx="145" ry="95" fill="#EDE9FE"
                                opacity="0.7" />

                            <!-- Subtle Dotted Geometric Accents -->
                            <g stroke="#A78BFA" stroke-width="2" stroke-dasharray="2 4" opacity="0.85"
                                class="svg-accent-spin">
                                <circle cx="152" cy="115" r="10" />
                                <circle cx="385" cy="96" r="10" />
                                <circle cx="445" cy="215" r="11" />
                            </g>

                            <!-- Ground Line -->
                            <line x1="36" y1="322" x2="484" y2="322" stroke="#334155"
                                stroke-width="2.2" stroke-linecap="round" />
                            <line x1="16" y1="322" x2="26" y2="322" stroke="#94A3B8"
                                stroke-width="2.2" stroke-linecap="round" />
                            <line x1="494" y1="322" x2="504" y2="322" stroke="#94A3B8"
                                stroke-width="2.2" stroke-linecap="round" />

                            <!-- Small Desk Potted Plant (Back Right of Desk) -->
                            <path d="M326 168 L320 144 M326 168 L328 140 M326 168 L334 148" stroke="#5B21B6"
                                stroke-width="1.8" stroke-linecap="round" />
                            <circle cx="318" cy="143" r="5" fill="#8B5CF6" />
                            <circle cx="328" cy="138" r="5.5" fill="#7C3AED" />
                            <circle cx="336" cy="148" r="4.5" fill="#A855F7" />
                            <path d="M316 166 H336 L333 184 H319 Z" fill="#FB7185" />
                            <rect x="314" y="164" width="24" height="4" rx="1.5" fill="#F43F5E" />

                            <!-- Petugas ASN (Baju Dinas Khaki + Hijab) di Meja Pelayanan -->
                            <g class="svg-char-float">
                                <!-- Hijab Dinas Rapi (Coklat Muda Khaki Gelap / Navy) -->
                                <path d="M233 124 C232 103, 272 103, 271 124 L276 154 C266 160, 238 160, 229 154 Z"
                                    fill="#B5936B" />
                                <!-- Wajah -->
                                <circle cx="252" cy="127" r="13.5" fill="#FDBA74" />
                                <!-- Lipatan Hijab Atas -->
                                <path d="M238 122 C243 111, 262 111, 266 122 C259 117, 245 117, 238 122 Z"
                                    fill="#A17F58" />
                                <!-- Senyum -->
                                <path d="M249 132 Q252 135 255 132" stroke="#9A3412" stroke-width="1.5"
                                    stroke-linecap="round" fill="none" />

                                <!-- Baju Dinas PDH Khaki -->
                                <path d="M229 154 C230 148, 274 148, 276 155 L282 186 H223 Z" fill="#D8C098" />
                                <!-- Lipatan Hijab Menutup Dada Tengah -->
                                <path d="M238 140 C244 152, 260 152, 266 140 L262 158 C255 162, 249 162, 242 158 Z"
                                    fill="#B5936B" />
                                <!-- Lengan Baju Dinas Khaki -->
                                <path d="M274 156 L284 182 L274 185 L266 164 Z" fill="#C9AF84" />
                                <path d="M231 156 L222 183 L231 185 L238 164 Z" fill="#C9AF84" />
                                <!-- Lidah Bahu (Epaulet) -->
                                <rect x="229" y="150" width="9" height="3.5" rx="1.5" fill="#B5936B" />
                                <rect x="266" y="150" width="9" height="3.5" rx="1.5" fill="#B5936B" />
                                <!-- Saku Dada & Papan Nama Hitam + Pin Korpri -->
                                <rect x="234" y="169" width="12" height="10" rx="1.5" fill="#C9AF84" />
                                <rect x="259" y="169" width="12" height="10" rx="1.5" fill="#C9AF84" />
                                <rect x="234" y="164" width="11" height="3.2" rx="1" fill="#0F172A" />
                                <circle cx="264" cy="164.5" r="2.3" fill="#FBBF24" />
                                <circle cx="269" cy="164.5" r="2" fill="#7C3AED" />
                            </g>

                            <!-- Laptop on Desk -->
                            <path d="M180 183 H226 L221 163 H174 Z" fill="url(#purpleLaptopGrad)" />
                            <rect x="180" y="182" width="52" height="3.5" rx="1.5" fill="#5B21B6" />

                            <!-- Reception Counter Desk -->
                            <rect x="132" y="185" width="222" height="137" fill="url(#purpleDeskLight)" />
                            <!-- Diagonal Vibrant Purple Gradient Lower Section on Desk -->
                            <polygon points="132,272 354,225 354,322 132,322" fill="url(#purpleDeskGrad)" />
                            <!-- Desk Top Edge -->
                            <rect x="128" y="183" width="230" height="5" rx="2" fill="#EDE9FE" />
                            <!-- Decorative Diagonal Light Lines on Desk -->
                            <line x1="252" y1="274" x2="296" y2="264" stroke="#F5F3FF"
                                stroke-width="2" stroke-linecap="round" />
                            <line x1="262" y1="283" x2="292" y2="276" stroke="#F5F3FF"
                                stroke-width="2" stroke-linecap="round" />

                            <!-- Pegawai ASN Pria (Kiri - Baju Dinas PDH Khaki + Tas Kerja) -->
                            <g class="svg-char-float-delay">
                                <!-- Tas Kerja Dinas Hitam/Navy -->
                                <rect x="74" y="218" width="42" height="30" rx="4" fill="#1E293B" />
                                <path d="M88 218 V212 C88 210, 102 210, 102 212 V218" stroke="#0F172A"
                                    stroke-width="2.2" fill="none" />
                                <rect x="91" y="229" width="8" height="4" rx="1" fill="#FBBF24" />
                                <!-- Celana PDH Khaki Gelap / Seragam Dinas -->
                                <path d="M104 222 L97 316 H107 L116 238 L124 316 H134 L129 222 Z" fill="#BFA47A" />
                                <!-- Sepatu Pantofel Hitam -->
                                <path d="M97 316 H109 C109 320, 105 322, 95 322 L92 319 Z" fill="#0F172A" />
                                <path d="M124 316 H136 C139 320, 136 322, 124 322 Z" fill="#0F172A" />
                                <!-- Baju Dinas PDH Khaki -->
                                <path d="M100 156 C100 150, 126 150, 132 158 L134 222 H101 Z" fill="#D8C098" />
                                <!-- Sabuk Dinas Hitam + Kepala Emas -->
                                <rect x="101" y="217" width="33" height="5" fill="#0F172A" />
                                <rect x="118" y="217" width="6" height="5" rx="0.8" fill="#FBBF24" />
                                <!-- Kerah & Kancing Tengah PDH -->
                                <polygon points="111,152 117,160 123,152" fill="#F8FAFC" opacity="0.4" />
                                <line x1="118" y1="158" x2="118" y2="216" stroke="#B5986D"
                                    stroke-width="1.4" />
                                <!-- Lidah Bahu (Epaulet) -->
                                <rect x="101" y="152" width="8" height="3.2" rx="1.2" fill="#B5986D" />
                                <rect x="123" y="152" width="8" height="3.2" rx="1.2" fill="#B5986D" />
                                <!-- Saku Dada, Papan Nama Hitam, & Pin Korpri -->
                                <rect x="105" y="172" width="10" height="10" rx="1.2" fill="#C9AF84" />
                                <rect x="121" y="172" width="10" height="10" rx="1.2" fill="#C9AF84" />
                                <rect x="105" y="167" width="10" height="2.8" rx="0.8" fill="#0F172A" />
                                <circle cx="126" cy="168" r="2.2" fill="#7C3AED" />
                                <!-- Lengan Baju Dinas Kiri Memegang Tas -->
                                <path d="M101 162 L90 212 L98 214 L108 174 Z" fill="#C9AF84" />
                                <circle cx="94" cy="214" r="4.5" fill="#FDBA74" />
                                <!-- Lengan Baju Dinas Kanan Ke Meja -->
                                <path d="M128 158 L158 182 L152 189 L121 170 Z" fill="#D8C098" />
                                <ellipse cx="159" cy="184" rx="5.5" ry="3.5"
                                    fill="#FDBA74" />
                                <!-- Kepala, Rambut Rapi & Peci Dinas Hitam -->
                                <rect x="112" y="141" width="9" height="12" rx="4" fill="#FDBA74" />
                                <circle cx="118" cy="129" r="13" fill="#FDBA74" />
                                <path d="M105 125 C106 115, 130 115, 131 125 C124 120, 111 120, 105 125 Z"
                                    fill="#1E1B4B" />
                                <!-- Peci Hitam Nasional -->
                                <path d="M106 119 C108 109, 128 109, 130 119 L131 123 H105 Z" fill="#0F172A" />
                            </g>

                            <!-- Large Stylized Purple Gradient Leaf Plant (Right) -->
                            <!-- Leaf Shape -->
                            <path
                                d="M398 292 C376 286, 366 258, 376 234 C382 220, 380 198, 390 184 C400 170, 418 176, 424 196 C432 220, 426 244, 428 262 C430 280, 416 294, 398 292 Z"
                                fill="url(#purpleLeafGrad)" />
                            <!-- Plant Stem & Veins -->
                            <path d="M402 294 V205" stroke="#4C1D95" stroke-width="2" stroke-linecap="round" />
                            <path d="M402 256 L388 242 M402 234 L415 220" stroke="#4C1D95" stroke-width="1.8"
                                stroke-linecap="round" />
                            <!-- Amber Pot -->
                            <path d="M384 292 H420 L414 322 H390 Z" fill="#F59E0B" />
                            <rect x="381" y="289" width="42" height="5" rx="2" fill="#D97706" />
                        </svg>
                    </div>

                    <!-- Right Column: Login Form -->
                    <div class="login-form-col">
                        <div class="login-form-header">
                            <h1 class="login-heading">Selamat Datang :)</h1>
                            <p class="login-subheading">
                                Silakan masuk menggunakan alamat email dan kata sandi akun admin Balai Pelatihan
                                Koperasi dan Usaha Kecil Provinsi Kalimantan Selatan.
                            </p>
                        </div>

                        <!-- Session Status -->
                        <x-auth-session-status class="login-status-banner" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}" id="adminLoginForm">
                            @csrf

                            <!-- Unified Stacked Input Container (Matching Reference Style) -->
                            <div class="stacked-inputs-card">
                                <!-- Email Row -->
                                <div class="stacked-field-row" id="emailFieldRow">
                                    <div class="stacked-field-icon">
                                        <i class="fa-regular fa-envelope"></i>
                                    </div>
                                    <div class="stacked-field-body">
                                        <label for="email" class="stacked-field-label">Alamat Email</label>
                                        <input id="email" type="email" name="email"
                                            value="{{ old('email') }}" required autofocus autocomplete="username"
                                            placeholder="nama@kalselprov.go.id" class="stacked-field-input">
                                    </div>
                                    <div class="stacked-field-status" id="emailValidBadge" aria-hidden="true">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </div>
                                </div>

                                <!-- Password Row -->
                                <div class="stacked-field-row" id="passwordFieldRow">
                                    <div class="stacked-field-icon">
                                        <i class="fa-solid fa-lock"></i>
                                    </div>
                                    <div class="stacked-field-body">
                                        <label for="password" class="stacked-field-label">Kata Sandi</label>
                                        <input id="password" type="password" name="password" required
                                            autocomplete="current-password" placeholder="••••••••••••"
                                            class="stacked-field-input">
                                    </div>
                                    <button type="button" id="togglePasswordBtn" tabindex="-1"
                                        class="stacked-password-toggle" title="Tampilkan / Sembunyikan Kata Sandi">
                                        <i class="fa-regular fa-eye" id="togglePasswordIcon"></i>
                                    </button>
                                </div>
                            </div>

                            @if ($errors->has('email'))
                                <div class="login-error-msg">{{ $errors->first('email') }}</div>
                            @endif
                            @if ($errors->has('password'))
                                <div class="login-error-msg">{{ $errors->first('password') }}</div>
                            @endif

                            <!-- Compact 6-Digit CAPTCHA Security Box -->
                            <div class="login-captcha-wrap">
                                <div class="captcha-top-row">
                                    <img id="captcha-img-element"
                                        src="{{ route('captcha.image') }}?v={{ time() }}" alt="Kode CAPTCHA"
                                        class="captcha-preview-img">
                                    <button type="button" onclick="refreshCaptchaImage()"
                                        title="Muat ulang kode CAPTCHA" class="captcha-refresh-btn">
                                        <i class="fa-solid fa-rotate"></i>
                                    </button>
                                </div>

                                <input type="hidden" name="captcha" id="captcha-hidden-val">

                                <div class="captcha-boxes-container" id="captcha-boxes-container"
                                    aria-label="Masukkan 6 digit kode keamanan">
                                    @for ($i = 0; $i < 6; $i++)
                                        <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1"
                                            data-index="{{ $i }}" placeholder="•" class="captcha-pin-box"
                                            autocomplete="off">
                                    @endfor
                                </div>

                                @if ($errors->has('captcha'))
                                    <div class="login-error-msg text-center">{{ $errors->first('captcha') }}</div>
                                @endif
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="login-options-row">
                                <label class="remember-toggle-label">
                                    <input type="checkbox" name="remember" class="remember-native-input"
                                        {{ old('remember') ? 'checked' : '' }}>
                                    <span class="remember-circle-check" aria-hidden="true">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                    <span>Ingat Saya</span>
                                </label>

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="forgot-password-link">
                                        Lupa Kata Sandi?
                                    </a>
                                @endif
                            </div>

                            <!-- Pill Buttons Side-by-Side (Matching Reference) -->
                            <div class="login-actions-row">
                                <button type="submit" class="btn-login-pill-primary">
                                    Masuk Sekarang
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

            <footer class="login-footer-copyright">
                &copy; {{ date('Y') }} <strong>Balatkop-UK Prov. Kalsel</strong>. All Rights Reserved.
            </footer>
        </main>
    </div>
</x-guest-layout>
