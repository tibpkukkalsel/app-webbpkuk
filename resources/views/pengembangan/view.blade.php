@extends('layouts.websites')

@section('title', 'Halaman Ini Sedang Dalam Pengembangan - Balatkop-UK Prov. Kalsel')

@section('content')
    <!-- DEDICATED PENGEMBANGAN CSS -->
    <link rel="stylesheet" href="{{ asset('websites/css/pengembangan.css') }}?v={{ time() }}">

    <section class="uc-wrapper">
        <!-- Latar Belakang Wave Organik Sisi Kanan -->
        <div class="uc-bg-blob" aria-hidden="true">
            <svg viewBox="0 0 900 700" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M180,0 C90,110 20,235 45,380 C70,525 140,625 220,700 L900,700 L900,0 Z" fill="#dbe6f0" />
                <path d="M310,0 C230,120 265,260 340,375 C415,490 520,585 450,700 L900,700 L900,0 Z" fill="#e6eff7" opacity="0.7" />
                <path d="M135,510 C25,525 -20,625 40,700 L290,700 C330,610 245,495 135,510 Z" fill="#e2ecf5" opacity="0.85" />
            </svg>
        </div>

        <div class="uc-container">
            <div class="uc-grid">

                <!-- KOLOM KIRI: TAJUK, DESKRIPSI, TOMBOL -->
                <div class="uc-left">
                    <h1 class="uc-heading">
                        <span class="uc-heading-dark">Halaman Ini</span>
                        <span class="uc-heading-blue">Sedang Dalam Pengembangan</span>
                    </h1>

                    <p class="uc-description">
                        Kami sedang melakukan pengembangan fitur dan pembaruan data pada halaman ini guna menghadirkan layanan informasi publik <strong>Balatkop-UK Prov. Kalsel</strong> yang lebih cepat, akurat, dan informatif.
                    </p>

                    <div class="uc-btn-group">
                        <a href="{{ url('/') }}" class="uc-btn-primary">
                            <i class="fa-solid fa-house"></i> Kembali ke Beranda
                        </a>
                        <button type="button" onclick="history.back()" class="uc-btn-secondary">
                            <i class="fa-solid fa-arrow-left"></i> Sebelumnya
                        </button>
                    </div>
                </div>

                <!-- KOLOM KANAN: ILUSTRASI VEKTOR ANIMASI SYSTEM UPDATE -->
                <div class="uc-right">
                    <div class="uc-illustration-box">
                        <svg class="uc-svg" viewBox="0 0 640 430" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi halaman sedang dalam pengembangan">
                            <defs>
                                <linearGradient id="ucScreenGrad" x1="255" y1="120" x2="555" y2="345" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#2994ff" />
                                    <stop offset="100%" stop-color="#1773eb" />
                                </linearGradient>
                                <linearGradient id="ucCloudArrowUp" x1="592" y1="215" x2="592" y2="285" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#93b4d8" />
                                    <stop offset="100%" stop-color="#c3d5e8" stop-opacity="0.35" />
                                </linearGradient>
                                <filter id="ucCardShadow" x="-10%" y="-10%" width="125%" height="130%">
                                    <feDropShadow dx="0" dy="14" stdDeviation="14" flood-color="#0d2545" flood-opacity="0.14" />
                                </filter>
                            </defs>

                            <!-- Bayangan Tanah -->
                            <ellipse cx="365" cy="366" rx="235" ry="9" fill="#b8cbe0" opacity="0.65" />

                            <!-- Awan Sinkronisasi Mengambang (Atas) -->
                            <g class="uc-float-cloud">
                                <path d="M412 96H454C462.8 96 470 88.8 470 80C470 71.8 463.8 65 455.8 64.1C453.2 52.6 442.9 44 430.5 44C417.6 44 407 53.4 405.1 65.8C398.2 67.3 393 73.5 393 80.9C393 89.2 399.8 96 408.1 96H412Z" fill="#ffffff" filter="url(#ucCardShadow)" />
                                <!-- Panah Turun Biru -->
                                <g class="uc-arrow-down">
                                    <path d="M423 64V83M423 83L416.5 76.5M423 83L429.5 76.5" stroke="#2589f5" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" />
                                </g>
                                <!-- Panah Naik Navy -->
                                <g class="uc-arrow-up">
                                    <path d="M441 85V66M441 66L434.5 72.5M441 66L447.5 72.5" stroke="#0d2545" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" />
                                </g>
                            </g>

                            <!-- Panah Dekoratif Kanan -->
                            <g class="uc-float-side-arrow">
                                <path d="M592 225L576 244H585V268H599V244H608L592 225Z" fill="url(#ucCloudArrowUp)" />
                                <rect x="585" y="272" width="14" height="4" rx="1" fill="#b4cce3" opacity="0.6" />
                                <rect x="585" y="279" width="14" height="3" rx="1" fill="#b4cce3" opacity="0.4" />
                            </g>

                            <!-- Jam Dinding Di Belakang Kiri Atas Browser -->
                            <g transform="translate(262, 134)">
                                <!-- Telinga Biru Jam -->
                                <circle cx="-38" cy="-26" r="14" fill="#2589f5" />
                                <circle cx="4" cy="-46" r="12" fill="#2589f5" />
                                <circle cx="-51" cy="14" r="16" fill="#2589f5" />
                                <!-- Lingkaran Utama Jam -->
                                <circle cx="0" cy="0" r="46" fill="#ffffff" stroke="#0d2545" stroke-width="4" />
                                <!-- Garis Penanda Jam -->
                                <line x1="0" y1="-39" x2="0" y2="-33" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round" />
                                <line x1="39" y1="0" x2="33" y2="0" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round" />
                                <line x1="0" y1="39" x2="0" y2="33" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round" />
                                <line x1="-39" y1="0" x2="-33" y2="0" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round" />
                                <!-- Jarum Jam & Menit Berputar -->
                                <g class="uc-clock-hour">
                                    <line x1="0" y1="0" x2="21" y2="-16" stroke="#2589f5" stroke-width="3.6" stroke-linecap="round" />
                                </g>
                                <g class="uc-clock-minute">
                                    <line x1="0" y1="0" x2="-22" y2="-22" stroke="#2589f5" stroke-width="3.6" stroke-linecap="round" />
                                </g>
                                <circle cx="0" cy="0" r="4" fill="#0d2545" />
                            </g>

                            <!-- Jendela Browser Sistem Update -->
                            <g filter="url(#ucCardShadow)">
                                <!-- Kontainer Utama Browser -->
                                <rect x="262" y="138" width="298" height="224" rx="4" fill="url(#ucScreenGrad)" />
                                <!-- Header Top Bar Browser -->
                                <rect x="262" y="138" width="298" height="25" rx="4" fill="#f1f5f9" />
                                <rect x="262" y="155" width="298" height="8" fill="#f1f5f9" />
                                <!-- Ikon Navigasi Kiri -->
                                <path d="M276 150.5H270M270 150.5L272.5 148M270 150.5L272.5 153" stroke="#0d2545" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M282 150.5H288M288 150.5L285.5 148M288 150.5L285.5 153" stroke="#0d2545" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M298.5 148.2A3 3 0 1 0 300 151.5" stroke="#0d2545" stroke-width="1.6" stroke-linecap="round" />
                                <!-- Address Bar Pill -->
                                <rect x="309" y="145" width="206" height="11" rx="5.5" fill="#9fb9d9" opacity="0.7" />
                                <!-- 3 Titik Kanan -->
                                <circle cx="527" cy="150.5" r="2.8" fill="#a8bed9" />
                                <circle cx="536" cy="150.5" r="2.8" fill="#a8bed9" />
                                <circle cx="545" cy="150.5" r="2.8" fill="#a8bed9" />

                                <!-- Gigi Roda 1 (Besar Kiri - Simetris 8 Gigi di Pusat 0,0) -->
                                <g transform="translate(388, 212)">
                                    <g class="uc-gear-cw">
                                        <path d="M-6,-35 L6,-35 L8,-26 A27,27 0 0,1 14,-23 L22,-28 L30,-20 L25,-12 A27,27 0 0,1 28,-6 L37,-4 L37,4 L28,6 A27,27 0 0,1 25,12 L30,20 L22,28 L14,23 A27,27 0 0,1 8,26 L6,35 L-6,35 L-8,26 A27,27 0 0,1 -14,23 L-22,28 L-30,20 L-25,12 A27,27 0 0,1 -28,6 L-37,4 L-37,-4 L-28,-6 A27,27 0 0,1 -25,-12 L-30,-20 L-22,-28 L-14,-23 A27,27 0 0,1 -8,-26 Z" fill="#ffffff" />
                                        <circle cx="0" cy="0" r="14" fill="#1f83f2" />
                                        <circle cx="0" cy="0" r="6" fill="#ffffff" />
                                    </g>
                                </g>

                                <!-- Gigi Roda 2 (Kecil Kanan Atas - Simetris di Pusat 0,0) -->
                                <g transform="translate(437, 198)">
                                    <g class="uc-gear-ccw">
                                        <path d="M-3.5,-18 L3.5,-18 L4.5,-13.5 A14,14 0 0,1 8,-11.5 L12,-14 L16,-10 L13.5,-6 A14,14 0 0,1 15,-2.5 L19,-1.5 L19,1.5 L15,2.5 A14,14 0 0,1 13.5,6 L16,10 L12,14 L8,11.5 A14,14 0 0,1 4.5,13.5 L3.5,18 L-3.5,18 L-4.5,13.5 A14,14 0 0,1 -8,11.5 L-12,14 L-16,10 L-13.5,6 A14,14 0 0,1 -15,2.5 L-19,1.5 L-19,-1.5 L-15,-2.5 A14,14 0 0,1 -13.5,-6 L-16,-10 L-12,-14 L-8,-11.5 A14,14 0 0,1 -4.5,-13.5 Z" fill="#ffffff" />
                                        <circle cx="0" cy="0" r="7" fill="#1f83f2" />
                                    </g>
                                </g>

                                <!-- Gigi Roda 3 (Sedang Kanan Bawah - Simetris di Pusat 0,0) -->
                                <g transform="translate(441, 243)">
                                    <g class="uc-gear-cw-slow">
                                        <path d="M-4.5,-25 L4.5,-25 L6,-19 A19,19 0 0,1 10.5,-16 L15.5,-20 L21.5,-14 L17.5,-9 A19,19 0 0,1 20,-4 L26,-2.5 L26,2.5 L20,4 A19,19 0 0,1 17.5,9 L21.5,14 L15.5,20 L10.5,16 A19,19 0 0,1 6,19 L4.5,25 L-4.5,25 L-6,19 A19,19 0 0,1 -10.5,16 L-15.5,20 L-21.5,14 L-17.5,9 A19,19 0 0,1 -20,4 L-26,2.5 L-26,-2.5 L-20,-4 A19,19 0 0,1 -17.5,-9 L-21.5,-14 L-15.5,-20 L-10.5,-16 A19,19 0 0,1 -6,-19 Z" fill="#ffffff" />
                                        <circle cx="0" cy="0" r="10" fill="#1d7eed" />
                                    </g>
                                </g>

                                <!-- Teks UPDATING... & Progress Segmented -->
                                <text x="411" y="294" text-anchor="middle" fill="#ffffff" font-family="'Plus Jakarta Sans', sans-serif" font-size="14.5" font-weight="700" letter-spacing="1.2">UPDATING...</text>

                                <!-- Track Progress Bar -->
                                <rect x="331" y="303" width="160" height="10" rx="2" fill="#0d2545" opacity="0.22" />
                                <!-- Segmen Batang Progress (Terisi 85%) -->
                                <g id="ucProgressSegments"></g>

                                <text x="411" y="334" text-anchor="middle" fill="#ffffff" font-family="'Plus Jakarta Sans', sans-serif" font-size="15" font-weight="700" id="ucPercentText">85%</text>
                            </g>

                            <!-- Tanaman Pot Kiri (Daun Biru) -->
                            <g transform="translate(230, 316)">
                                <!-- Daun -->
                                <path d="M4 22 C-2 8 -14 -4 -10 -14 C-4 -10 2 6 6 22 Z" fill="#2589f5" />
                                <path d="M8 22 C4 2 0 -18 8 -26 C14 -16 14 4 11 22 Z" fill="#3a9bff" />
                                <path d="M13 22 C16 6 26 -8 24 -16 C18 -12 12 4 10 22 Z" fill="#1a74e2" />
                                <!-- Pot Dark Navy -->
                                <path d="M-4 20 H22 L19 46 C19 48.2 17.2 50 15 50 H3 C0.8 50 -1 48.2 -1 46 Z" fill="#0d2545" />
                                <rect x="-6" y="17" width="30" height="5" rx="2" fill="#163868" />
                            </g>

                            <!-- Tanaman Pot Kanan (Daun Putih/Biru Pucat) -->
                            <g transform="translate(534, 316)">
                                <!-- Daun -->
                                <path d="M4 22 C-4 6 -16 -2 -12 -12 C-6 -8 2 6 6 22 Z" fill="#ffffff" stroke="#c3d5e8" stroke-width="1" />
                                <path d="M8 22 C4 0 2 -20 9 -27 C15 -16 14 4 11 22 Z" fill="#f8fbff" stroke="#c3d5e8" stroke-width="1" />
                                <path d="M13 22 C18 6 28 -4 25 -14 C19 -10 12 4 10 22 Z" fill="#e6eff7" stroke="#c3d5e8" stroke-width="1" />
                                <!-- Pot Dark Navy -->
                                <path d="M-4 20 H22 L19 46 C19 48.2 17.2 50 15 50 H3 C0.8 50 -1 48.2 -1 46 Z" fill="#0d2545" />
                                <rect x="-6" y="17" width="30" height="5" rx="2" fill="#163868" />
                            </g>

                            <!-- Karakter Teknisi / Developer Memegang Kunci Pas Besar -->
                            <g transform="translate(274, 214)">
                                <!-- Kaki / Sepatu -->
                                <path d="M18 144 H30 L33 150 C33 151.5 31 152 28 152 H17 Z" fill="#0d2545" />
                                <path d="M27 144 H38 L42 150 C42 151.5 40 152 36 152 H26 Z" fill="#091a32" />
                                <!-- Celana Biru -->
                                <path d="M19 82 L18 145 H27 L31 102 L34 145 H40 L37 82 Z" fill="#1668d4" />
                                <!-- Kunci Pas (Wrench) Putih Besar + Lengan Bergerak -->
                                <g class="uc-wrench-work">
                                    <!-- Kepala Kunci Pas Bawah -->
                                    <path d="M-3 130 C-10 135 -8 147 1 150 C8 152 15 147 16 140 L10 142 L6 138 L9 132 Z" fill="#f1f5f9" stroke="#cbd5e1" stroke-width="1.5" />
                                    <!-- Batang Kunci Pas -->
                                    <line x1="6" y1="136" x2="72" y2="56" stroke="#ffffff" stroke-width="10" stroke-linecap="round" />
                                    <line x1="6" y1="136" x2="72" y2="56" stroke="#dbe6f0" stroke-width="3" stroke-linecap="round" opacity="0.65" />
                                    <!-- Kepala Kunci Pas Atas (C-jaw) -->
                                    <path d="M62 50 C59 38 69 27 81 30 C84 31 86 33 87 35 L77 41 L82 48 L92 43 C94 53 86 64 74 62 C68 61 64 56 62 50 Z" fill="#ffffff" stroke="#dbe6f0" stroke-width="1.5" />
                                </g>
                                <!-- Badan / Jaket Dark Navy -->
                                <path d="M15 39 C15 33 21 30 28 30 C34 30 38 35 38 42 L38 84 H18 Z" fill="#112238" />
                                <!-- Lengan Memegang Kunci -->
                                <path d="M25 43 L44 68 L39 74 L21 51 Z" fill="#1b3252" />
                                <circle cx="43" cy="72" r="4.5" fill="#f3b89c" />
                                <!-- Kepala & Rambut -->
                                <path d="M25 22 H32 V31 H25 Z" fill="#e8a789" />
                                <circle cx="29" cy="16" r="10.5" fill="#f3b89c" />
                                <path d="M18 16 C17 6 26 0 36 4 C39 6 39 11 35 12 C32 10 28 11 26 14 C25 18 22 21 19 20 Z" fill="#0d2545" />
                            </g>
                        </svg>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- DEDICATED PENGEMBANGAN JS -->
    <script src="{{ asset('websites/js/pengembangan.js') }}?v={{ time() }}"></script>
@endsection
