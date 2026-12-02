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
                    <strong>NIK KTP</strong>, <strong>Nomor WhatsApp</strong>, atau <strong>Email</strong>
                    yang Anda daftarkan saat pemesanan.
                </p>

                <div class="form-grid-2col">
                    <div class="form-item-group">
                        <label class="form-item-label">Nomor Booking Resmi <span class="text-red">*</span></label>
                        <input type="text" class="form-item-input @error('nomor_booking') is-invalid @enderror"
                            placeholder="Contoh: BK-20260801-0001" wire:model="nomor_booking"
                            style="text-transform: uppercase; letter-spacing: 0.04em;">
                        @error('nomor_booking')
                            <span class="form-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-item-group">
                        <label class="form-item-label">NIK KTP / Nomor WA / Email <span class="text-red">*</span></label>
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

        <div class="booking-form-card mb-5" style="padding: 40px 36px;">
            <!-- STATUS HEADER BAR -->
            <div class="status-result-header mb-5">
                <div class="d-flex align-items-center flex-wrap gap-3 pb-3 border-bottom">
                    <span class="text-muted" style="font-size: 0.88rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">NOMOR BOOKING</span>
                    <strong style="font-size: 1.25rem; color: #0f172a; font-family: monospace; letter-spacing: 0.04em;">{{ $foundPemesan->nomor_booking }}</strong>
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
                <div class="status-admin-note" style="margin-bottom: 48px;">
                    <strong class="d-block mb-2" style="font-size: 0.85rem; text-transform: uppercase; color: #334155; letter-spacing: 0.05em;">CATATAN ADMIN:</strong>
                    <p class="mb-0" style="font-size: 0.95rem; color: #1e293b; line-height: 1.6;">{{ $foundPemesan->catatan }}</p>
                </div>
            @endif

            <!-- DATA PEMOHON TABLE -->
            <h4 class="form-subsection-title" style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-top: 36px; margin-bottom: 20px;">Rincian Data Pemohon</h4>
            <div class="receipt-summary-card w-100 ms-0 me-0" style="max-width: 100%; border: 1px solid #cbd5e1; padding: 24px 28px; background: #ffffff; border-radius: 10px; margin-bottom: 48px;">
                <table class="receipt-table w-100">
                    <tr>
                        <td style="padding: 10px 0; color: #64748b; width: 190px;">Nama Pemohon</td>
                        <td style="padding: 10px 0;">: <strong>{{ $foundPemesan->nama_pemohon }}</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; color: #64748b;">Instansi / Organisasi</td>
                        <td style="padding: 10px 0;">: {{ $foundPemesan->instansi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; color: #64748b;">Jadwal Pemakaian</td>
                        <td style="padding: 10px 0;">: <strong>{{ \Carbon\Carbon::parse($foundPemesan->tanggal_mulai)->format('d/m/Y') }} s.d
                                {{ \Carbon\Carbon::parse($foundPemesan->tanggal_selesai)->format('d/m/Y') }}</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; color: #64748b;">Jam Kegiatan</td>
                        <td style="padding: 10px 0;">: {{ $foundPemesan->jam_mulai ?: '08:00' }} s.d {{ $foundPemesan->jam_selesai ?: '16:00' }} WITA</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; color: #64748b;">Keperluan / Tujuan</td>
                        <td style="padding: 10px 0;">: {{ $foundPemesan->keperluan }}</td>
                    </tr>
                </table>
            </div>

            <!-- FASILITAS TABLE -->
            <h4 class="form-subsection-title" style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-top: 36px; margin-bottom: 20px;">Fasilitas yang Dipesan</h4>
            <div class="summary-table-wrap" style="border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; margin-bottom: 48px;">
                <table class="summary-item-table">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid #cbd5e1;">
                            <th style="text-align: left !important; padding: 14px 20px; font-weight: 700; color: #334155;">Nama Fasilitas</th>
                            <th style="text-align: center !important; padding: 14px 20px; font-weight: 700; color: #334155;">Jumlah Unit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($foundPemesan->details as $dt)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="text-align: left !important; padding: 14px 20px;"><strong>{{ $dt->fasilitas ? $dt->fasilitas->nama : 'Fasilitas' }}</strong></td>
                                <td style="text-align: center !important; padding: 14px 20px;">{{ $dt->jumlah }} Unit</td>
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
            <div class="form-action-footer" style="margin-top: 56px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
                <button type="button" class="btn-pesan-secondary" wire:click="resetCari"
                    onclick="setTimeout(()=>document.getElementById('cek-status-top').scrollIntoView({behavior:'smooth',block:'start'}),150)">
                    Kembali
                </button>
            </div>
        </div>

    @endif

</div>

