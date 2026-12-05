<div>
    @if($lastSavedAt)
        <div class="alert customize-alert alert-dismissible alert-light-success bg-success-subtle text-success fade show remove-close-icon" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <div class="d-flex align-items-center me-3 me-md-0">
                <i class="ti ti-alert-circle fs-5 me-2 text-success"></i>
                ✓ Draft tersimpan otomatis pukul {{ $lastSavedAt }}
            </div>
        </div>
    @endif

    <form @if(!$isReadOnly) wire:submit.prevent="simpan" @endif>
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Judul Video :</label>
                            <input type="text" class="form-control" wire:model="judul" @if($isReadOnly) disabled @else oninput="jadwalAutoSave()" @endif placeholder="Masukkan judul video...">
                            @error('judul')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">URL Video (YouTube atau Instagram Reel/Post) :</label>
                            <input type="text" class="form-control" wire:model.live.debounce.500ms="url_youtube" @if($isReadOnly) disabled @else oninput="jadwalAutoSave()" @endif placeholder="Contoh: https://www.youtube.com/watch?v=... atau https://www.instagram.com/reel/...">
                            @error('url_youtube')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori :</label>
                            <select class="form-select" wire:model="id_kategori" @if($isReadOnly) disabled @else onchange="jadwalAutoSave()" @endif>
                                <option value="">- Pilih Kategori -</option>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->id_kategori }}">
                                        {{ $k->kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_kategori')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Ringkasan / Catatan (Opsional) :</label>
                            <textarea rows="5" class="form-control" wire:model="ringkasan" @if($isReadOnly) disabled @else oninput="jadwalAutoSave()" @endif placeholder="Masukkan ringkasan video..."></textarea>
                            @error('ringkasan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Preview Video & Thumbnail</h5>
                    </div>
                    <div class="card-body">
                        @if($youtube_id)
                            @if($sumber === 'instagram')
                                <div class="mb-2">
                                    <label class="form-label fw-semibold text-danger"><i class="ti ti-brand-instagram me-1"></i> Embed Preview Instagram:</label>
                                    <div class="ratio ratio-4x3 rounded overflow-hidden border">
                                        <iframe src="https://www.instagram.com/p/{{ $youtube_id }}/embed" title="Instagram video player" allowfullscreen></iframe>
                                    </div>
                                </div>
                            @else
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-danger"><i class="ti ti-brand-youtube me-1"></i> Thumbnail YouTube:</label>
                                    <img src="https://img.youtube.com/vi/{{ $youtube_id }}/hqdefault.jpg" class="img-fluid rounded border mb-2" style="height:200px; width:100%; object-fit:cover;">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label fw-semibold">Embed Preview:</label>
                                    <div class="ratio ratio-16x9 rounded overflow-hidden border">
                                        <iframe src="https://www.youtube.com/embed/{{ $youtube_id }}" title="YouTube video player" allowfullscreen></iframe>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="text-center p-4 border rounded bg-light">
                                <i class="ti ti-video fs-9 text-muted mb-2"></i>
                                <p class="text-muted mb-0">Tempel URL YouTube atau Instagram Reel/Post untuk melihat preview player video.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Publikasi</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select wire:model="status" class="form-select" @if($isReadOnly) disabled @endif>
                                <option value="0">Draft</option>
                                <option value="1">Kirim</option>
                                @if (auth()->user()->hasRole('Superadmin') || (string) $status === '2')
                                    <option value="2">Publish</option>
                                @endif
                            </select>
                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        @if (!auth()->user()->hasRole('Superadmin') && (string) $status === '2')
                            <div class="alert alert-warning py-2 px-3 fs-2 mb-3">
                                Video berstatus <strong>Publish</strong>. Jika Anda mengedit dan menyimpan perubahan, status akan otomatis kembali ke <strong>Draft</strong> untuk dikirim ulang.
                            </div>
                        @endif

                        <div class="d-grid gap-2">
                            @if(!$isReadOnly)
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-device-floppy me-1"></i> Simpan
                                </button>
                            @else
                                <a href="{{ route('video.view') }}" class="btn btn-secondary">
                                    <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar
                                </a>
                            @endif
                            @if($videoId && (string) $status === '1')
                                <a href="{{ route('video.cetak-persetujuan', $videoId) }}" target="_blank" class="btn btn-outline-secondary">
                                    <i class="ti ti-printer me-1"></i> Cetak Lembar Persetujuan
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
