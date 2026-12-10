<div id="cek-status-top">

    <!-- PAGE HEADER -->
    <div class="fasilitas-page-header">
        <span class="fasilitas-page-subtitle">Layanan Pelacakan Status</span>
        <h2 class="fasilitas-page-title">Cek Status Booking Fasilitas</h2>
    </div>

    <!-- SEARCH FORM CARD (Hidden when search results are found) -->
    @if (!($searchExecuted && $foundPemesanId && $foundPemesan))
        <div class="booking-form-card mb-4">
            <form wire:submit.prevent="cariStatus">
                <!-- HONEYPOT HIDDEN FIELD FOR BOT PROTECTION -->
                <div style="display:none !important; opacity:0; position:absolute; left:-9999px;" aria-hidden="true">
                    <input type="text" wire:model="fax_hp" tabindex="-1" autocomplete="off" placeholder="Leave empty">
                </div>

                <h3 class="form-section-title">
                    Verifikasi Pemesanan Anda
                </h3>
                <p class="form-section-desc">
                    Masukkan <strong>Nomor Booking</strong> resmi dan salah satu data verifikasi &mdash;
                    <strong>Nomor WhatsApp</strong> atau <strong>Email</strong>
                    yang Anda daftarkan saat pemesanan.
                </p>

                <div class="form-grid-2col">
                    <div class="form-item-group">
                        <label class="form-item-label">Nomor Booking Resmi <span class="text-red">*</span></label>
                        <input type="text" class="form-item-input @error('nomor_booking') is-invalid @enderror"
                            placeholder="Contoh: BK-20260801-0001" wire:model="nomor_booking"
                            style="text-transform: uppercase;">
                        @error('nomor_booking')
                            <span class="form-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-item-group">
                        <label class="form-item-label">Nomor WA / Email <span class="text-red">*</span></label>
                        <input type="text" class="form-item-input @error('verifikasi') is-invalid @enderror"
                            placeholder="Masukkan salah satu sebagai verifikasi" wire:model="verifikasi">
                        @error('verifikasi')
                            <span class="form-error-msg">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 mt-4">
                    <button type="submit" class="btn-pesan-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove>Cari Status Booking</span>
                        <span wire:loading>Memeriksa Data...</span>
                    </button>
                    @if ($searchExecuted)
                        <button type="button" class="btn-pesan-secondary" wire:click="resetCari">
                            Cari Lagi
                        </button>
                    @endif
                </div>
            </form>
        </div>
    @endif

    {{-- NOT FOUND --}}
    @if ($searchExecuted && $errorMessage)
        <div class="status-not-found-alert mb-4">
            <h5 class="fw-bold mb-1" style="color: #b91c1c;">Data Pemesanan Tidak Ditemukan</h5>
            <p class="mb-0 text-muted" style="font-size: 0.88rem;">{{ $errorMessage }}</p>
        </div>
    @endif

    {{-- RESULT INLINE (SIMPLE CLEAN WORDPRESS STYLE) --}}
    @if ($searchExecuted && $foundPemesanId && $foundPemesan)
        @php
            $statusLower = strtolower($foundPemesan->status);
            $stBadgeClass = 'badge-status-pending';
            $stTitle = 'Menunggu Verifikasi';

            if (in_array($statusLower, ['disetujui', 'diterima', 'approved', 'selesai'])) {
                $stBadgeClass = 'badge-status-approved';
                $stTitle = 'Disetujui';
            } elseif (in_array($statusLower, ['dibatalkan', 'ditolak', 'rejected', 'canceled', 'cancelled'])) {
                $stBadgeClass = 'badge-status-rejected';
                $stTitle = 'Dibatalkan';
            }
        @endphp

        <div class="booking-form-card mb-5">
            <!-- STATUS HEADER BAR -->
            <div class="status-result-header">
                <div class="d-flex align-items-center flex-wrap gap-3 pb-3 border-bottom">
                    <span class="text-muted" style="font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Nomor Booking</span>
                    <strong class="status-booking-code">{{ $foundPemesan->nomor_booking }}</strong>
                    <span class="{{ $stBadgeClass }} ms-2">
                        Status: {{ $stTitle }}
                    </span>
                </div>
                <div class="mt-3 text-muted" style="font-size: 0.88rem;">
                    Tanggal Pengajuan: <strong>{{ \Carbon\Carbon::parse($foundPemesan->created_at)->format('d/m/Y H:i') }} WITA</strong>
                </div>
            </div>

            <!-- CATATAN ADMIN (IF ANY) -->
            @if ($foundPemesan->catatan)
                <div class="status-admin-note">
                    <strong class="d-block mb-1" style="font-size: 0.82rem; text-transform: uppercase; color: #334155;">Catatan Admin:</strong>
                    <p class="mb-0" style="font-size: 0.92rem; color: #1e293b; line-height: 1.6;">{{ $foundPemesan->catatan }}</p>
                </div>
            @endif

            <!-- DATA PEMOHON TABLE -->
            <h4 class="form-subsection-title">Rincian Data Pemohon</h4>
            <div class="receipt-summary-card">
                <table class="receipt-table w-100">
                    <tr>
                        <td>Nama Pemohon</td>
                        <td>: <strong>{{ $foundPemesan->nama_pemohon }}</strong></td>
                    </tr>
                    <tr>
                        <td>Instansi / Organisasi</td>
                        <td>: {{ $foundPemesan->instansi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td>Jadwal Pemakaian</td>
                        <td>: <strong>{{ \Carbon\Carbon::parse($foundPemesan->tanggal_mulai)->format('d/m/Y') }} s.d
                                {{ \Carbon\Carbon::parse($foundPemesan->tanggal_selesai)->format('d/m/Y') }}</strong></td>
                    </tr>
                    <tr>
                        <td>Jam Kegiatan</td>
                        <td>: {{ $foundPemesan->jam_mulai ?: '08:00' }} s.d {{ $foundPemesan->jam_selesai ?: '16:00' }} WITA</td>
                    </tr>
                    <tr>
                        <td>Keperluan / Tujuan</td>
                        <td>: {{ $foundPemesan->keperluan }}</td>
                    </tr>
                </table>
            </div>

            <!-- FASILITAS TABLE -->
            <h4 class="form-subsection-title">Fasilitas yang Dipesan</h4>
            <div class="summary-table-wrap">
                <table class="summary-item-table">
                    <thead>
                        <tr>
                            <th style="text-align: left !important;">Nama Fasilitas</th>
                            <th style="text-align: center !important;">Jumlah Unit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($foundPemesan->details as $dt)
                            <tr>
                                <td style="text-align: left !important;"><strong>{{ $dt->fasilitas ? $dt->fasilitas->nama : 'Fasilitas' }}</strong></td>
                                <td style="text-align: center !important;">{{ $dt->jumlah }} Unit</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" style="text-align: center !important;" class="text-muted py-3">
                                    Tidak ada detail fasilitas
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="form-action-footer">
                <button type="button" class="btn-pesan-secondary" wire:click="resetCari"
                    onclick="setTimeout(()=>document.getElementById('cek-status-top').scrollIntoView({behavior:'smooth',block:'start'}),150)">
                    Kembali
                </button>
            </div>
        </div>

    @endif

</div>

