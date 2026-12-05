<div class="modal fade" id="postEditConfirmModal" tabindex="-1" aria-labelledby="postEditConfirmModalLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center gap-2" id="postEditConfirmModalLabel">
                    <i class="ti ti-alert-triangle text-warning fs-6"></i>
                    Konfirmasi Edit {{ $editPostLabel ?? 'Postingan' }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup" wire:click="cancelConfirmEdit"></button>
            </div>
            <div class="modal-body">
                @if ($confirmEditJudul !== '')
                    <div class="mb-3 p-3 rounded border bg-light">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <small class="text-muted d-block">Judul {{ $editPostLabel ?? 'Postingan' }}</small>
                                <span class="fw-semibold text-dark">{{ $confirmEditJudul }}</span>
                            </div>
                            @if ($confirmEditStatus === 2)
                                <span class="badge text-bg-success">Publish</span>
                            @elseif ($confirmEditStatus === 1)
                                <span class="badge text-bg-info">Terkirim</span>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="alert alert-warning mb-3" role="alert">
                    @if ($confirmEditStatus === 2)
                        <strong>Perhatian:</strong> {{ $editPostLabel ?? 'Postingan' }} ini saat ini berstatus <strong>Publish</strong> dan sedang tayang di situs publik. Jika Anda melanjutkan edit, statusnya akan <strong>otomatis dikembalikan ke Draft</strong> (ditarik sementara dari publikasi) dan perlu diajukan ulang (<strong>Kirim</strong>) untuk di-ACC Superadmin sebelum tayang kembali.
                    @else
                        <strong>Perhatian:</strong> {{ $editPostLabel ?? 'Postingan' }} ini saat ini berstatus <strong>Terkirim</strong> dan sedang menunggu persetujuan Superadmin. Jika Anda melanjutkan edit, statusnya akan <strong>otomatis dikembalikan ke Draft</strong> dan perlu dikirim ulang setelah perubahan selesai disimpan.
                    @endif
                </div>

                <div class="border rounded p-3 {{ $errors->has('confirmEditAgreed') ? 'border-danger' : '' }}">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" id="confirmEditAgreeCheck" wire:model.live="confirmEditAgreed">
                        <label class="form-check-label fw-semibold text-dark" for="confirmEditAgreeCheck">
                            Saya memahami dan menyetujui bahwa {{ strtolower($editPostLabel ?? 'postingan') }} ini akan otomatis berubah status menjadi Draft untuk diedit.
                        </label>
                    </div>
                </div>
                @error('confirmEditAgreed')
                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                @enderror
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal" wire:click="cancelConfirmEdit">Batal</button>
                <button type="button"
                    class="btn btn-primary"
                    wire:click="confirmEditToDraft"
                    wire:loading.attr="disabled"
                    @disabled(!$confirmEditAgreed)>
                    <span wire:loading.remove wire:target="confirmEditToDraft">Setuju &amp; Lanjut Edit</span>
                    <span wire:loading wire:target="confirmEditToDraft">Memproses...</span>
                </button>
            </div>
        </div>
    </div>
</div>

@pushonce('myscript')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('open-post-edit-confirm-modal', () => {
            const el = document.getElementById('postEditConfirmModal');
            if (el) {
                bootstrap.Modal.getOrCreateInstance(el).show();
            }
        });

        Livewire.on('close-post-edit-confirm-modal', () => {
            const el = document.getElementById('postEditConfirmModal');
            if (el) {
                const instance = bootstrap.Modal.getInstance(el);
                if (instance) {
                    instance.hide();
                }
            }
        });
    });
</script>
@endpushonce
