<div id="pesan-form-top">
    <!-- PAGE HEADER -->
    <div class="fasilitas-page-header">
        <span class="fasilitas-page-subtitle">Layanan Pemesanan Online</span>
        <h2 class="fasilitas-page-title">Formulir Pemesanan Fasilitas</h2>
    </div>

    <!-- HONEYPOT HIDDEN FIELD FOR BOT PROTECTION -->
    <div style="display:none !important; opacity:0; position:absolute; left:-9999px;" aria-hidden="true">
        <input type="text" wire:model="fax_hp" tabindex="-1" autocomplete="off" placeholder="Leave empty">
    </div>

    @if ($bookingBerhasil)
        <!-- SUCCESS BOOKING RESULT SCREEN -->
        <div class="booking-success-card">
            <div class="success-icon-badge">
                <i class="fa-solid fa-check"></i>
            </div>

            <h2 class="success-title">Pengajuan Pemesanan Berhasil Dikirim</h2>
            <p class="success-desc">
                Terima kasih, <strong>{{ $createdPemesan->nama_pemohon }}</strong>. Pengajuan sewa fasilitas Anda telah
                masuk ke sistem kami dan sedang menunggu verifikasi admin.
            </p>

            <div class="text-center my-4">
                <span class="badge-status-pending">
                    Status: Menunggu Verifikasi Admin
                </span>
            </div>

            <!-- DIGITAL TICKET CARD -->
            <div class="booking-ticket-box">
                <div class="ticket-label">NOMOR BOOKING RESMI</div>
                <div class="ticket-number">{{ $createdNomorBooking }}</div>
                <p class="ticket-note">
                    Simpan atau screenshot nomor booking ini untuk pelacakan status sewa Anda.
                </p>
            </div>

            <!-- RECEIPT SUMMARY TABLE CARD -->
            <div class="receipt-summary-card">
                <div class="receipt-summary-title">
                    <span>Rincian Bukti Pengajuan</span>
                    <span class="badge bg-success bg-opacity-10 text-success fs-7 px-3 py-1 rounded-pill">Terkirim</span>
                </div>
                <table class="receipt-table w-100">
                    <tr>
                        <td>Nama Pemohon</td>
                        <td>: <strong>{{ $createdPemesan->nama_pemohon }}</strong></td>
                    </tr>
                    <tr>
                        <td>Instansi / Organisasi</td>
                        <td>: {{ $createdPemesan->instansi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td>NIK KTP</td>
                        <td>: {{ $createdPemesan->nik }}</td>
                    </tr>
                    <tr>
                        <td>Kontak (Email / No. HP)</td>
                        <td>: {{ $createdPemesan->email }} / {{ $createdPemesan->no_hp }}</td>
                    </tr>
                    <tr>
                        <td>Jadwal Pemakaian</td>
                        <td>: <strong>{{ \Carbon\Carbon::parse($createdPemesan->tanggal_mulai)->format('d/m/Y') }} s.d
                                {{ \Carbon\Carbon::parse($createdPemesan->tanggal_selesai)->format('d/m/Y') }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td>Jam Kegiatan</td>
                        <td>: {{ $createdPemesan->jam_mulai ?: '08:00' }} s.d
                            {{ $createdPemesan->jam_selesai ?: '16:00' }} WITA</td>
                    </tr>
                    <tr>
                        <td>Tujuan Pemakaian</td>
                        <td>: {{ $createdPemesan->keperluan }}</td>
                    </tr>
                </table>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">
                <a href="{{ url('/layanan/pemanfaatan-fasilitas') }}" class="btn-pesan-primary">
                    Kembali ke Katalog Fasilitas
                </a>
            </div>
        </div>
    @else
        <!-- MULTI-STEP WIZARD INDICATOR -->
        <div class="booking-wizard-steps mb-4">
            <div class="wizard-step-item {{ $currentStep == 1 ? 'active' : ($currentStep > 1 ? 'completed' : '') }}">
                <span class="step-badge">1</span>
                <span class="step-title">Identitas Pemohon</span>
            </div>

            <div class="wizard-step-divider"></div>

            <div class="wizard-step-item {{ $currentStep == 2 ? 'active' : ($currentStep > 2 ? 'completed' : '') }}">
                <span class="step-badge">2</span>
                <span class="step-title">Jadwal & Fasilitas</span>
            </div>

            <div class="wizard-step-divider"></div>

            <div class="wizard-step-item {{ $currentStep == 3 ? 'active' : '' }}">
                <span class="step-badge">3</span>
                <span class="step-title">Konfirmasi</span>
            </div>
        </div>

        <!-- FORM CONTENT -->
        <div class="booking-form-card">

            <!-- STEP 1: IDENTITAS PEMOHON -->
            @if ($currentStep == 1)
                <div class="form-step-content">
                    <h3 class="form-section-title">Data Identitas Pemohon & Instansi</h3>
                    <p class="form-section-desc">Masukkan informasi identitas diri dan instansi yang bertanggung jawab atas pemesanan fasilitas.</p>

                    <div class="form-grid-2col">
                        <!-- ROW 1 -->
                        <div class="form-item-group">
                            <label class="form-item-label">Nama Lengkap Pemohon <span class="text-red">*</span></label>
                            <input type="text" class="form-item-input @error('nama_pemohon') is-invalid @enderror"
                                placeholder="Contoh: H. Ahmad Ridwan, S.STP" wire:model="nama_pemohon">
                            @error('nama_pemohon')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-item-group">
                            <label class="form-item-label">Nomor Induk Kependudukan (NIK) <span class="text-red">*</span></label>
                            <input type="text" inputmode="numeric" maxlength="16"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                class="form-item-input @error('nik') is-invalid @enderror"
                                placeholder="16 Digit NIK KTP Anda" wire:model.live="nik">
                            @error('nik')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- ROW 2 -->
                        <div class="form-item-group">
                            <label class="form-item-label">Instansi / Organisasi / Pribadi <span class="text-red">*</span></label>
                            <input type="text" class="form-item-input @error('instansi') is-invalid @enderror"
                                placeholder="Contoh: Dinas Koperasi Kalsel / Nama Organisasi / Pribadi"
                                wire:model="instansi">
                            @error('instansi')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-item-group">
                            <label class="form-item-label">Email Aktif <span class="text-red">*</span></label>
                            <input type="email" class="form-item-input @error('email') is-invalid @enderror"
                                placeholder="pemohon@gmail.com" wire:model="email">
                            @error('email')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- ROW 3 -->
                        <div class="form-item-group">
                            <label class="form-item-label">Nomor HP / WhatsApp <span class="text-red">*</span></label>
                            <input type="text" inputmode="numeric" maxlength="15"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                class="form-item-input @error('no_hp') is-invalid @enderror"
                                placeholder="081234567890" wire:model.live="no_hp">
                            @error('no_hp')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-item-group">
                            <label class="form-item-label">Upload Foto KTP Pemohon <span class="text-red">*</span></label>
                            <input type="file" class="form-item-input @error('foto_ktp') is-invalid @enderror"
                                accept="image/png,image/jpeg,image/jpg,image/webp" wire:model="foto_ktp">
                            @error('foto_ktp')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                            <div wire:loading wire:target="foto_ktp" class="text-muted mt-1" style="font-size: 0.82rem;">
                                <span>Mengunggah foto KTP...</span>
                            </div>

                            @if ($foto_ktp)
                                <div class="ktp-preview-box mt-2">
                                    <img src="{{ $foto_ktp->temporaryUrl() }}" alt="Preview KTP" class="ktp-img-preview">
                                    <span class="ktp-preview-tag">Foto KTP Siap</span>
                                </div>
                            @endif
                        </div>

                        <!-- ROW 4 -->
                        <div class="form-item-group">
                            <label class="form-item-label">Alamat Lengkap Pemohon / Instansi <span class="text-red">*</span></label>
                            <textarea rows="2" class="form-item-input @error('alamat') is-invalid @enderror"
                                placeholder="Alamat domisili atau alamat resmi instansi..." wire:model="alamat"></textarea>
                            @error('alamat')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-item-group">
                            <label class="form-item-label">Keperluan / Tujuan Pemanfaatan <span class="text-red">*</span></label>
                            <textarea rows="2" class="form-item-input @error('keperluan') is-invalid @enderror"
                                placeholder="Jelaskan jenis kegiatan/acara yang akan dilaksanakan..." wire:model="keperluan"></textarea>
                            @error('keperluan')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-action-footer mt-4">
                        <button type="button" class="btn-pesan-primary ms-auto" wire:click="nextStep">
                            Lanjut ke Jadwal & Fasilitas
                        </button>
                    </div>
                </div>
            @endif

            <!-- STEP 2: JADWAL & MULTI-ITEM FASILITAS -->
            @if ($currentStep == 2)
                <div class="form-step-content">
                    <h3 class="form-section-title">Jadwal & Pilihan Gedung/Ruangan</h3>
                    <p class="form-section-desc">Tentukan waktu pemakaian dan pilih satu atau lebih fasilitas yang ingin dipesan.</p>

                    <!-- JADWAL WAKTU -->
                    <div class="form-grid-2col">
                        <!-- ROW 1: TANGGAL -->
                        <div class="form-item-group">
                            <label class="form-item-label">Tanggal Mulai <span class="text-red">*</span></label>
                            <input type="date" min="{{ date('Y-m-d') }}"
                                class="form-item-input @error('tanggal_mulai') is-invalid @enderror"
                                wire:model.live="tanggal_mulai">
                            @error('tanggal_mulai')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-item-group">
                            <label class="form-item-label">Tanggal Selesai <span class="text-red">*</span></label>
                            <input type="date" min="{{ $tanggal_mulai }}"
                                class="form-item-input @error('tanggal_selesai') is-invalid @enderror"
                                wire:model.live="tanggal_selesai">
                            @error('tanggal_selesai')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- ROW 2: JAM -->
                        <div class="form-item-group">
                            <label class="form-item-label">Jam Mulai <span class="text-red">*</span></label>
                            <input type="time" class="form-item-input @error('jam_mulai') is-invalid @enderror"
                                wire:model="jam_mulai">
                            @error('jam_mulai')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-item-group">
                            <label class="form-item-label">Jam Selesai <span class="text-red">*</span></label>
                            <input type="time" class="form-item-input @error('jam_selesai') is-invalid @enderror"
                                wire:model="jam_selesai">
                            @error('jam_selesai')
                                <span class="form-error-msg">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- MULTI ITEM FASILITAS SELECTION -->
                    <div class="selected-items-header-bar">
                        <h4 class="form-subsection-title mb-0">Daftar Fasilitas yang Dipesan</h4>
                        <button type="button" class="btn-add-item-custom" wire:click="tambahItem">
                            Tambah Fasilitas Lain
                        </button>
                    </div>

                    <div class="selected-items-wrapper">
                        @foreach ($selectedItems as $index => $item)
                            <div class="selected-item-card" wire:key="item-row-{{ $index }}">
                                <div class="selected-item-header">
                                    <span class="selected-item-number">Fasilitas #{{ $index + 1 }}</span>
                                    @if (count($selectedItems) > 1)
                                        <button type="button" class="btn-remove-item"
                                            wire:click="hapusItem({{ $index }})" title="Hapus Fasilitas">
                                            Hapus
                                        </button>
                                    @endif
                                </div>

                                <div class="row g-3 align-items-center">
                                    <div class="col-md-8 col-12">
                                        <div class="form-item-group mb-0">
                                            <label class="form-item-label">Pilih Gedung / Sarana <span class="text-red">*</span></label>
                                            <select class="form-item-input"
                                                wire:model.live="selectedItems.{{ $index }}.id_fasilitas">
                                                @foreach ($fasilitasAll as $fas)
                                                    <option value="{{ $fas->id_fasilitas }}">
                                                        {{ $fas->nama }} (Kapasitas: {{ $fas->kapasitas ?? '-' }} orang)
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-item-group mb-0">
                                            <label class="form-item-label text-md-center text-start d-block">Jumlah Unit</label>
                                            <input type="number" min="1"
                                                class="form-item-input text-md-center text-start"
                                                wire:model.live="selectedItems.{{ $index }}.jumlah">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="form-action-footer mt-4 pt-3">
                        <button type="button" class="btn-pesan-secondary" wire:click="prevStep">
                            Kembali
                        </button>
                        <button type="button" class="btn-pesan-primary ms-auto" wire:click="nextStep">
                            Lanjut ke Konfirmasi
                        </button>
                    </div>
                </div>
            @endif

            <!-- STEP 3: KONFIRMASI & KIRIM -->
            @if ($currentStep == 3)
                <div class="form-step-content">
                    <h3 class="form-section-title">Konfirmasi Pengajuan Pemesanan</h3>
                    <p class="form-section-desc">Mohon periksa kembali rincian pemesanan Anda sebelum mengirimkan pengajuan sewa.</p>

                    <!-- DATA PEMOHON & JADWAL TABLE CARD -->
                    <h4 class="form-subsection-title" style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-top: 10px; margin-bottom: 20px;">Rincian Data Pemohon & Jadwal</h4>
                    <div class="receipt-summary-card w-100 ms-0 me-0" style="max-width: 100%; border: 1px solid #cbd5e1; padding: 24px 28px; background: #ffffff; border-radius: 10px; margin-bottom: 48px;">
                        <table class="receipt-table w-100">
                            <tr>
                                <td style="padding: 10px 0; color: #64748b; width: 190px;">Nama Pemohon</td>
                                <td style="padding: 10px 0;">: <strong>{{ $nama_pemohon }}</strong></td>
                            </tr>
                            <tr>
                                <td style="padding: 10px 0; color: #64748b;">NIK KTP</td>
                                <td style="padding: 10px 0;">: {{ $nik }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 10px 0; color: #64748b;">Instansi / Organisasi</td>
                                <td style="padding: 10px 0;">: {{ $instansi ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 10px 0; color: #64748b;">Email / WhatsApp</td>
                                <td style="padding: 10px 0;">: {{ $email }} / {{ $no_hp }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 10px 0; color: #64748b;">Jadwal Pemakaian</td>
                                <td style="padding: 10px 0;">: <strong>{{ \Carbon\Carbon::parse($tanggal_mulai)->format('d/m/Y') }} s.d {{ \Carbon\Carbon::parse($tanggal_selesai)->format('d/m/Y') }}</strong></td>
                            </tr>
                            <tr>
                                <td style="padding: 10px 0; color: #64748b;">Jam Kegiatan</td>
                                <td style="padding: 10px 0;">: {{ $jam_mulai }} s.d {{ $jam_selesai }} WITA</td>
                            </tr>
                            <tr>
                                <td style="padding: 10px 0; color: #64748b;">Keperluan / Tujuan</td>
                                <td style="padding: 10px 0;">: {{ $keperluan }}</td>
                            </tr>
                        </table>
                    </div>

                    <!-- SUMMARY ITEM LIST TABLE -->
                    <h4 class="form-subsection-title" style="margin-top: 48px; margin-bottom: 20px; font-size: 1.05rem; font-weight: 700; color: #0f172a;">Rincian Fasilitas yang Dipesan</h4>
                    <div class="summary-table-wrap" style="margin-bottom: 48px;">
                        <table class="summary-item-table">
                            <thead>
                                <tr>
                                    <th style="text-align: left !important;">Fasilitas / Gedung</th>
                                    <th style="text-align: center !important;">Jumlah Unit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($selectedItems as $st)
                                    @php
                                        $fObj = \App\Models\Fasilitas::find($st['id_fasilitas']);
                                    @endphp
                                    <tr>
                                        <td style="text-align: left !important;">
                                            <strong>{{ $fObj ? $fObj->nama : 'Fasilitas' }}</strong>
                                        </td>
                                        <td style="text-align: center !important;">{{ $st['jumlah'] ?? 1 }} Unit</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="form-action-footer" style="margin-top: 56px; padding-top: 28px; border-top: 1px solid #e2e8f0;">
                        <button type="button" class="btn-pesan-secondary" wire:click="prevStep">
                            Kembali Edit
                        </button>
                        <button type="button" class="btn-pesan-submit ms-auto" wire:click="bukaModalKonfirmasi"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove>Kirim Pengajuan Pemesanan</span>
                            <span wire:loading>Memproses...</span>
                        </button>
                    </div>
                </div>
            @endif

        </div>
    @endif

    <!-- MODAL KONFIRMASI PENGIRIMAN -->
    @if ($showConfirmModal)
        <div class="custom-modal-overlay" wire:click.self="tutupModalKonfirmasi">
            <div class="custom-modal-card">
                <h3 class="confirm-modal-title">Kirim Pengajuan Pemesanan?</h3>

                <p class="confirm-modal-desc">
                    Apakah Anda yakin data rincian pemesanan sudah benar? Pengajuan Anda akan segera dikirimkan ke
                    sistem UPTD Balatkop-UK Prov. Kalsel untuk diverifikasi admin.
                </p>

                <div class="confirm-modal-actions">
                    <button type="button" class="btn-pesan-secondary" wire:click="tutupModalKonfirmasi">
                        Batal / Edit
                    </button>
                    <button type="button" class="btn-pesan-submit" wire:click="kirimPemesanan"
                        wire:loading.attr="disabled">
                        <span wire:loading.remove>Ya, Kirim!</span>
                        <span wire:loading>Mengirim...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('scroll-to-form', () => {
            const el = document.getElementById('pesan-form-top');
            if (el) {
                const offset = 100;
                const bodyRect = document.body.getBoundingClientRect().top;
                const elementRect = el.getBoundingClientRect().top;
                const elementPosition = elementRect - bodyRect;
                const offsetPosition = elementPosition - offset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
</script>

