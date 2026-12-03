@extends('layouts.websites')

@section('title', 'Kontak & Helpdesk - Balatkop-uk Kalsel')

@section('content')
    <!-- DEDICATED KONTAK CSS -->
    <link rel="stylesheet" href="{{ asset('websites/css/kontak.css') }}?v={{ time() }}">

    <!-- PAGE BANNER / BREADCRUMB HEADER -->
    <div class="profile-page-banner"
        style="background-image: url('{{ asset('storage/profileweb/' . ($tentang->firstWhere('status', 'file')?->keterangan ?? '')) }}');">
        <div class="profile-banner-overlay"></div>
        <div class="profile-banner-container">
            <div class="profile-breadcrumb">
                <a href="{{ url('/') }}">BERANDA</a>
                <span class="separator">/</span>
                <span class="current">KONTAK & HELPDESK</span>
            </div>
            <h1 class="profile-banner-title">Kontak & Helpdesk</h1>
        </div>
    </div>

    <!-- MAIN SECTION WITH DEDICATED KONTAK GRID -->
    <section class="kt-page-wrapper">
        <!-- SASIRANGAN PATTERN BACKGROUND (SEPERTI PADA HALAMAN BERANDA) -->
        <div class="sasirangan-bg" aria-hidden="true"></div>

        <div class="kt-container">
            <div class="kt-card-wrapper">

                <!-- SASIRANGAN MOTIF WATERMARK INSIDE CARD -->
                <div class="kt-card-sasirangan" aria-hidden="true"></div>

                @php
                    // WhatsApp
                    $waItem = $identitas?->firstWhere('nama', 'Telepon(WA)');
                    $waNum = $waItem?->keterangan ?? '08001001001';
                    $waClean = preg_replace('/[^0-9]/', '', $waNum);
                    if (str_starts_with($waClean, '0')) {
                        $waClean = '62' . substr($waClean, 1);
                    }
                    $waLink = $waItem?->link ?: 'https://wa.me/' . $waClean;

                    // Telepon
                    $teleponItem = $identitas?->firstWhere('nama', 'Telepon');
                    $teleponNum = $teleponItem?->keterangan ?? '(0511) 4707559';
                    $teleponLink = $teleponItem?->link ?: 'tel:' . preg_replace('/[^0-9\+]/', '', $teleponNum);

                    // Email
                    $emailItem = $identitas?->firstWhere('nama', 'Email');
                    $emailAddr = $emailItem?->keterangan ?? 'bpkuk.provkalsel@gmail.com';

                    // Instagram
                    $igItem = $identitas?->firstWhere('nama', 'Instagram');
                    $igHandle = $igItem?->keterangan ?? '@balatkop.kalselprov';
                    $igLink = $igItem?->link ?: 'https://www.instagram.com/' . ltrim($igHandle, '@');

                    // Alamat & Google Maps Link
                    $alamatItem = $identitas?->firstWhere('nama', 'Alamat');
                    $alamatText = $alamatItem?->keterangan ?? 'Jl. Ahmad Yani KM. 18.200 Kec. Liang Anggang Kota Banjarbaru';
                    $mapsLink = $alamatItem?->link ?: 'https://maps.google.com/?q=' . urlencode($alamatText);
                @endphp

                <div class="kt-layout-grid">

                    <!-- LEFT COLUMN: OFFICE INFO -->
                    <div class="kt-info-column">
                        <h2 class="kt-office-title">Kantor Balatkop-UK Kalimantan Selatan</h2>

                        <!-- 2x2 CONTACT ITEMS GRID (WHATSAPP, TELEPON, EMAIL, INSTAGRAM) -->
                        <div class="kt-office-items-grid">
                            <!-- 1. WHATSAPP -->
                            <div class="kt-office-item">
                                <div class="kt-office-icon">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </div>
                                <div class="kt-office-details">
                                    <span class="kt-detail-label">WHATSAPP :</span>
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                                        class="kt-detail-value">
                                        {{ $waNum }}
                                    </a>
                                </div>
                            </div>

                            <!-- 2. TELEPON -->
                            <div class="kt-office-item">
                                <div class="kt-office-icon">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="kt-office-details">
                                    <span class="kt-detail-label">TELEPON :</span>
                                    <a href="{{ $teleponLink }}" class="kt-detail-value">
                                        {{ $teleponNum }}
                                    </a>
                                </div>
                            </div>

                            <!-- 3. EMAIL -->
                            <div class="kt-office-item">
                                <div class="kt-office-icon">
                                    <i class="fa-regular fa-envelope"></i>
                                </div>
                                <div class="kt-office-details">
                                    <span class="kt-detail-label">E-MAIL :</span>
                                    <a href="mailto:{{ $emailAddr }}" class="kt-detail-value">
                                        {{ $emailAddr }}
                                    </a>
                                </div>
                            </div>

                            <!-- 4. INSTAGRAM -->
                            <div class="kt-office-item">
                                <div class="kt-office-icon">
                                    <i class="fa-brands fa-instagram"></i>
                                </div>
                                <div class="kt-office-details">
                                    <span class="kt-detail-label">INSTAGRAM :</span>
                                    <a href="{{ $igLink }}" target="_blank" rel="noopener noreferrer"
                                        class="kt-detail-value">
                                        {{ $igHandle }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- ALAMAT BALAI (DENGAN TAUTAN GOOGLE MAPS DARI DATABASE) -->
                        <div class="kt-map-link-wrap">
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="kt-map-link-btn"
                                title="Buka Lokasi di Google Maps">
                                <span class="kt-map-circle-icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                </span>
                                <div class="kt-map-address-wrap">
                                    <span class="kt-detail-label">ALAMAT :</span>
                                    <span class="kt-map-link-text">{{ $alamatText }}</span>
                                </div>
                                <span class="kt-map-link-line">&mdash;</span>
                            </a>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: CONTACT FORM -->
                    <div class="kt-form-column">

                        @if (session('success_kontak'))
                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    Swal.fire({
                                        title: 'Pesan Berhasil Terkirim!',
                                        text: "{{ session('success_kontak') }}",
                                        icon: 'success',
                                        confirmButtonText: 'Selesai & Terima Kasih',
                                        confirmButtonColor: '#0ea5e9',
                                        allowOutsideClick: true,
                                        customClass: {
                                            popup: 'rounded-4 shadow-lg'
                                        }
                                    });
                                });
                            </script>
                        @endif

                        @if (isset($errors) && $errors->any())
                            <div class="kt-alert-danger mb-4">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <div>
                                    <strong>Pengiriman Gagal!</strong>
                                    <div>Mohon periksa kembali form pengisian Anda di bawah ini.</div>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('website.kontak.kirim') }}" method="POST" id="formKontakPublic">
                            @csrf

                            <!-- HONEYPOT HIDDEN FIELD FOR ANTI-BOT / ANTI-SPAM PROTECTION -->
                            <div style="display:none !important; opacity:0; position:absolute; left:-9999px;"
                                aria-hidden="true">
                                <input type="text" name="fax_hp" tabindex="-1" autocomplete="off"
                                    placeholder="Leave empty">
                            </div>

                            <!-- ROW 1: NAMA LENGKAP & EMAIL -->
                            <div class="kt-form-row">
                                <div class="kt-form-group">
                                    <label for="nama" class="kt-form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" id="nama"
                                        class="kt-form-input @error('nama') is-invalid @enderror" placeholder="Nama Anda"
                                        value="{{ old('nama') }}" required>
                                    @error('nama')
                                        <div class="kt-form-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kt-form-group">
                                    <label for="email" class="kt-form-label">Email</label>
                                    <input type="email" name="email" id="email"
                                        class="kt-form-input @error('email') is-invalid @enderror"
                                        placeholder="user@mail.com" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="kt-form-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- ROW 2: SUBYEK -->
                            <div class="kt-form-group">
                                <label for="subjek" class="kt-form-label">Subyek</label>
                                <input type="text" name="subjek" id="subjek"
                                    class="kt-form-input @error('subjek') is-invalid @enderror"
                                    placeholder="Subjek (Opsional)" value="{{ old('subjek') }}">
                                @error('subjek')
                                    <div class="kt-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- ROW 3: PESAN -->
                            <div class="kt-form-group">
                                <label for="pesan" class="kt-form-label">Pesan</label>
                                <textarea name="pesan" id="pesan" rows="4"
                                    class="kt-form-input kt-form-textarea @error('pesan') is-invalid @enderror" placeholder="Tulis pesan Anda disini"
                                    required>{{ old('pesan') }}</textarea>
                                @error('pesan')
                                    <div class="kt-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- SUBMIT BUTTON (FULL WIDTH AS SHOWN IN REFERENCE) -->
                            <div class="kt-form-submit-wrap">
                                <button type="submit" class="kt-btn-submit-ref" id="btnSubmitKontak">
                                    <span id="btnSubmitText">KIRIM PESAN</span>
                                    <span id="btnSubmitLoading" style="display: none;">
                                        <i class="fa-solid fa-circle-notch fa-spin"></i> MENGIRIM PESAN...
                                    </span>
                                </button>
                            </div>
                        </form>

                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- SWEETALERT2 LIBRARY & LOADING SCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formKontakPublic');
            const btn = document.getElementById('btnSubmitKontak');
            const btnText = document.getElementById('btnSubmitText');
            const btnLoading = document.getElementById('btnSubmitLoading');

            if (form && btn) {
                form.addEventListener('submit', function() {
                    // Turn button icon to spinning loading icon
                    btn.disabled = true;
                    if (btnText && btnLoading) {
                        btnText.style.display = 'none';
                        btnLoading.style.display = 'inline-flex';
                        btnLoading.style.alignItems = 'center';
                        btnLoading.style.gap = '8px';
                    }

                    // Popup SweetAlert Loading spinner overlay before server responds
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Mengirim Pesan...',
                            text: 'Mohon tunggu sebentar, pesan Anda sedang dikirimkan ke Admin Helpdesk Balatkop-UK Kalsel.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    }
                });
            }
        });
    </script>
@endsection
