<div class="card card-body p-4">
    @if(!$kontak)
        <div class="text-center py-5 my-4 text-muted">
            <i class="ti ti-mail-opened fs-9 text-primary mb-3 d-block"></i>
            <h5 class="fw-semibold text-dark mb-1">Detail Pesan Kontak</h5>
            <p class="fs-3 mb-0">Pilih salah satu pesan dari daftar di sebelah kiri untuk melihat isi pesan dan menulis balasan email.</p>
        </div>
    @else
        {{-- Header Pesan --}}
        <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
            <div>
                <h5 class="fw-bold mb-1 text-dark">{{ $kontak->subjek }}</h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="fs-2 text-muted"><i class="ti ti-calendar me-1"></i>{{ $kontak->created_at->timezone('Asia/Makassar')->format('d M Y, H:i') }} WITA</span>
                    @if($kontak->status === 'unread')
                        <span class="badge bg-danger">Belum Dibaca</span>
                    @elseif($kontak->status === 'read')
                        <span class="badge bg-warning text-dark">Sudah Dibaca</span>
                    @else
                        <span class="badge bg-success">Sudah Dibalas</span>
                    @endif
                </div>
            </div>
            <button wire:click="resetKontak" class="btn btn-sm btn-outline-secondary">
                <i class="ti ti-x me-1"></i>Tutup
            </button>
        </div>

        {{-- Alert Notifikasi --}}
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show text-sm py-2 px-3 mb-3" role="alert">
                <i class="ti ti-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show text-sm py-2 px-3 mb-3" role="alert">
                <i class="ti ti-alert-triangle me-1"></i>{{ session('error') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Profil Pengirim --}}
        <div class="bg-light p-3 rounded-3 mb-4">
            <div class="row g-2 fs-3">
                <div class="col-md-6">
                    <span class="text-muted d-block">Pengirim:</span>
                    <strong class="text-dark"><i class="ti ti-user me-1"></i>{{ $kontak->nama }}</strong>
                </div>
                <div class="col-md-6">
                    <span class="text-muted d-block">Email:</span>
                    <strong class="text-dark"><i class="ti ti-mail me-1"></i><a href="mailto:{{ $kontak->email }}">{{ $kontak->email }}</a></strong>
                </div>
                @if($kontak->telepon)
                    <div class="col-md-6 mt-2">
                        <span class="text-muted d-block">No. Telepon / WA:</span>
                        <strong class="text-dark"><i class="ti ti-phone me-1"></i>{{ $kontak->telepon }}</strong>
                    </div>
                @endif
                @if($kontak->ip_address)
                    <div class="col-md-6 mt-2">
                        <span class="text-muted d-block">IP Address:</span>
                        <span class="badge bg-secondary fs-1">{{ $kontak->ip_address }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Isi Pesan Pengunjung --}}
        <div class="mb-4">
            <h6 class="fw-semibold text-dark mb-2"><i class="ti ti-message-dots me-1 text-primary"></i>Isi Pesan Pengunjung:</h6>
            <div class="p-3 bg-light-primary text-dark rounded-3 border border-primary-subtle fs-3" style="white-space: pre-line;">{{ $kontak->pesan }}</div>
        </div>

        {{-- Riwayat Balasan Admin (Tabel/Thread Balasan) --}}
        @if($kontak->balasan && $kontak->balasan->count() > 0)
            <div class="mb-4">
                <h6 class="fw-semibold text-dark mb-3"><i class="ti ti-history me-1 text-success"></i>Riwayat Balasan Admin ({{ $kontak->balasan->count() }}):</h6>
                <div class="d-flex flex-column gap-3">
                    @foreach($kontak->balasan as $item)
                        @php
                            $isSent = !is_null($item->sent_at);
                            $isHighlighted = (int) $latestSavedBalasanId === (int) $item->id;
                            $gmailComposeUrl = 'https://mail.google.com/mail/?view=cm&fs=1&to=' . urlencode($kontak->email) . '&su=' . urlencode($item->subjek_balasan);
                        @endphp
                        <div class="card card-body p-3 mb-0 {{ $isSent ? 'bg-light-success border border-success-subtle' : ($isHighlighted ? 'bg-light-warning border border-2 border-warning' : 'bg-light-warning border border-warning-subtle') }}">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <div class="fs-2 text-muted">
                                    <strong class="text-dark"><i class="ti ti-user-check me-1"></i>{{ $item->user ? $item->user->name : 'Admin' }}</strong>
                                    disimpan pada {{ $item->created_at->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA
                                </div>
                                @if($isSent)
                                    <span class="badge bg-success fs-1">
                                        <i class="ti ti-check me-1"></i>Terkirim ({{ $item->sent_at->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA)
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark fs-1">
                                        <i class="ti ti-clock me-1"></i>Tersimpan &bull; Belum Dikirim
                                    </span>
                                @endif
                            </div>

                            <div class="fw-semibold text-dark fs-3 mb-1">Subjek: {{ $item->subjek_balasan }}</div>
                            <div class="text-dark fs-3 mb-3" style="white-space: pre-line;">{{ $item->pesan_balasan }}</div>

                            @can('kontak.reply')
                                <div class="border-top pt-3">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        @if(!$isSent)
                                            <button type="button"
                                                wire:click="sendSavedReply({{ $item->id }})"
                                                wire:loading.attr="disabled"
                                                wire:target="sendSavedReply({{ $item->id }})"
                                                class="btn btn-sm btn-primary">
                                                <span wire:loading.remove wire:target="sendSavedReply({{ $item->id }})">
                                                    <i class="ti ti-send me-1"></i> Kirim Langsung
                                                </span>
                                                <span wire:loading wire:target="sendSavedReply({{ $item->id }})">
                                                    <span class="spinner-border spinner-border-sm me-1" role="status"></span> Mengirim...
                                                </span>
                                            </button>
                                        @endif

                                        <button type="button"
                                            onclick="copyReplyEmailTemplate({{ $item->id }})"
                                            class="btn btn-sm btn-info">
                                            <i class="ti ti-copy me-1"></i> Salin Tampilan Web
                                        </button>

                                        <a href="{{ $gmailComposeUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="btn btn-sm btn-outline-danger">
                                            <i class="ti ti-brand-gmail me-1"></i> Buka Gmail
                                        </a>

                                        @if(!$isSent)
                                            <button type="button"
                                                wire:click="markAsSentManual({{ $item->id }})"
                                                wire:loading.attr="disabled"
                                                wire:target="markAsSentManual({{ $item->id }})"
                                                class="btn btn-sm btn-outline-success">
                                                <i class="ti ti-check me-1"></i> Tandai Terkirim Manual
                                            </button>
                                        @endif

                                        <button type="button"
                                            class="btn btn-sm btn-light border ms-auto"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#preview-email-{{ $item->id }}"
                                            aria-expanded="false">
                                            <i class="ti ti-eye me-1"></i> Pratinjau Desain
                                        </button>
                                    </div>

                                    <small class="text-muted d-block mt-2">
                                        <strong>Cara Kirim Manual (Anti-Spam):</strong> Klik <em>Salin Tampilan Web</em> &rarr; klik <em>Buka Gmail</em> &rarr; tekan <code>Ctrl+V</code> di badan email Gmail &rarr; klik Send, lalu klik <em>Tandai Terkirim Manual</em>.
                                    </small>

                                    {{-- Collapsible Preview & HTML Source for Clipboard Copy --}}
                                    <div class="collapse mt-3" id="preview-email-{{ $item->id }}">
                                        <div id="email-template-copy-{{ $item->id }}" class="border rounded bg-white p-2">
                                            @include('emails.partials.reply_kontak_card', [
                                                'kontak' => $kontak,
                                                'balasan' => $item,
                                                'logoSrc' => $logoPublicUrl,
                                                'alamatText' => $alamatText,
                                            ])
                                        </div>
                                    </div>
                                </div>
                            @endcan
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Form Simpan Balasan Email --}}
        @can('kontak.reply')
            <div class="border-top pt-4">
                <h6 class="fw-semibold text-dark mb-3"><i class="ti ti-edit me-1 text-primary"></i>Buat / Simpan Balasan Email</h6>
                <form wire:submit.prevent="saveReply">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-dark fs-2">Subjek Email Balasan</label>
                        <input type="text" wire:model="subjek_balasan" class="form-control @error('subjek_balasan') is-invalid @enderror" placeholder="Re: {{ $kontak->subjek }}">
                        @error('subjek_balasan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium text-dark fs-2">Pesan Balasan</label>
                        <textarea wire:model="pesan_balasan" rows="5" class="form-control @error('pesan_balasan') is-invalid @enderror" placeholder="Tuliskan jawaban atau informasi respon untuk pengunjung di sini..."></textarea>
                        @error('pesan_balasan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <small class="text-muted">Simpan balasan terlebih dahulu untuk memilih kirim langsung (SMTP) atau kirim manual via Gmail.</small>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="saveReply">
                            <span wire:loading.remove wire:target="saveReply">
                                <i class="ti ti-device-floppy me-1"></i> Simpan Balasan
                            </span>
                            <span wire:loading wire:target="saveReply">
                                <span class="spinner-border spinner-border-sm me-1" role="status"></span> Menyimpan...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        @endcan
    @endif
</div>

@pushonce('myscript')
<script>
    async function copyReplyEmailTemplate(balasanId) {
        const source = document.getElementById('email-template-copy-' + balasanId);
        if (!source) {
            return;
        }

        const htmlContent = source.innerHTML.trim();
        const textParser = document.createElement('div');
        textParser.innerHTML = htmlContent;
        const plainText = (textParser.textContent || '').replace(/[ \t]+\n/g, '\n').replace(/\n{3,}/g, '\n\n').trim();
        let copied = false;

        if (navigator.clipboard && window.ClipboardItem && window.isSecureContext) {
            try {
                await navigator.clipboard.write([
                    new ClipboardItem({
                        'text/html': new Blob([htmlContent], { type: 'text/html' }),
                        'text/plain': new Blob([plainText], { type: 'text/plain' }),
                    })
                ]);
                copied = true;
            } catch (err) {
                copied = false;
            }
        }

        if (!copied) {
            const temp = document.createElement('div');
            temp.setAttribute('contenteditable', 'true');
            temp.style.position = 'fixed';
            temp.style.left = '-9999px';
            temp.style.top = '0';
            temp.style.background = '#ffffff';
            temp.innerHTML = htmlContent;
            document.body.appendChild(temp);

            const range = document.createRange();
            range.selectNodeContents(temp);
            const selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(range);

            try {
                copied = document.execCommand('copy');
            } catch (err) {
                copied = false;
            }

            selection.removeAllRanges();
            document.body.removeChild(temp);
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: copied ? 'success' : 'warning',
                title: copied ? 'Tampilan Email Disalin!' : 'Gagal Menyalin Otomatis',
                text: copied
                    ? 'Buka Gmail Compose lalu tekan Ctrl+V di kolom pesan email.'
                    : 'Silakan buka Pratinjau Desain lalu salin secara manual.',
                timer: copied ? 3200 : undefined,
                showConfirmButton: !copied
            });
        }
    }
</script>
@endpushonce
