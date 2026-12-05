<div>
    <form @if(!$isReadOnly) wire:submit="simpan" @endif>
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Judul :</label>
                            <input type="text" class="form-control" wire:model="judul" @disabled($isReadOnly)>
                            @error('judul')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select class="form-select" wire:model="id_kategori" @disabled($isReadOnly)>
                                <option value="">- Pilih Kategori -</option>
                                @foreach ($kategori as $k)
                                    <option value="{{ $k->id_kategori }}">
                                        {{ $k->kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_kategori')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Item Foto</h5>
                        @if (!$isReadOnly && (count($newPhotos) + count($existingItems)) < \App\Services\FotoService::MAX_ITEMS_PER_GALLERY)
                            <button type="button" class="btn btn-secondary" wire:click="openAddItemModal">
                                + Tambah
                            </button>
                        @endif
                    </div>
                    <div class="card-body">
                        @error('items')
                            <div class="mb-3">
                                <small class="text-danger">{{ $message }}</small>
                            </div>
                        @enderror

                        <div class="row">
                            @foreach ($newPhotos as $idx => $photo)
                                <div class="col-lg-3 col-md-6 mb-3" wire:key="queued-foto-{{ $idx }}">
                                    <div class="card overflow-hidden h-100 mb-0 border">
                                        <div class="position-relative">
                                            <img src="{{ $photo->temporaryUrl() }}"
                                                class="img-fluid w-100"
                                                style="height:180px;object-fit:cover;">
                                            @if (!$isReadOnly)
                                                <button type="button"
                                                    wire:click="openEditQueuedItemModal({{ $idx }})"
                                                    class="btn btn-primary btn-sm position-absolute top-0 start-0 m-2"
                                                    title="Edit">
                                                    <i class="ti ti-pencil"></i>
                                                </button>
                                                <button type="button"
                                                    wire:click="removeQueuedPhoto({{ $idx }})"
                                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2"
                                                    title="Hapus">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                        @if (!empty($newKeterangan[$idx]))
                                            <div class="p-2 border-top small text-dark">
                                                {{ $newKeterangan[$idx] }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            @foreach ($existingItems as $item)
                                <div class="col-lg-3 col-md-6 mb-3" wire:key="saved-foto-{{ $item['id_foto_item'] }}">
                                    <div class="card overflow-hidden h-100 mb-0 border">
                                        <div class="position-relative">
                                            <a href="{{ $item['gambar_url'] }}" target="_blank">
                                                <img src="{{ $item['gambar_url'] }}"
                                                    class="img-fluid w-100"
                                                    style="height:180px;object-fit:cover;cursor:pointer;">
                                            </a>
                                            @if (!$isReadOnly)
                                                <button type="button"
                                                    wire:click="openEditExistingItemModal({{ $item['id_foto_item'] }})"
                                                    class="btn btn-primary btn-sm position-absolute top-0 start-0 m-2"
                                                    title="Edit">
                                                    <i class="ti ti-pencil"></i>
                                                </button>
                                                <button type="button"
                                                    wire:click="deleteExistingItem({{ $item['id_foto_item'] }})"
                                                    wire:confirm="Hapus item foto ini?"
                                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2"
                                                    title="Hapus">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                        @if (!empty($item['keterangan']))
                                            <div class="p-2 border-top small text-dark">
                                                {{ $item['keterangan'] }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            @if (count($newPhotos) === 0 && count($existingItems) === 0)
                                <div class="col-12 text-center text-muted py-3">
                                    Belum ada item foto.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Thumbnail</h5>
                    </div>
                    <div class="card-body">
                        @if ($thumbnail)
                            <img src="{{ $thumbnail->temporaryUrl() }}" class="img-fluid rounded border mb-3"
                                style="height:220px;width:100%;object-fit:cover;">
                        @elseif ($existingThumbnail)
                            <img src="{{ asset('storage/galeri-foto/' . $existingThumbnail) }}"
                                class="img-fluid rounded border mb-3" style="height:220px;width:100%;object-fit:cover;">
                        @else
                            <img src="{{ asset('admins/images/no-image.png') }}" class="img-fluid rounded border mb-3"
                                style="height:220px;width:100%;object-fit:cover;">
                        @endif
                        @if (!$isReadOnly)
                            <input type="file" class="form-control" wire:model="thumbnail"
                                accept="image/png,image/jpeg,image/webp">
                            @error('thumbnail')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <div wire:loading wire:target="thumbnail">
                                <small class="text-primary">Uploading...</small>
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
                            <label class="form-label">Status</label>
                            <select wire:model="status" class="form-select" @disabled($isReadOnly)>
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
                                Data berstatus <strong>Publish</strong>. Jika Anda mengedit dan menyimpan perubahan, status akan otomatis kembali ke <strong>Draft</strong> untuk dikirim ulang.
                            </div>
                        @endif
                        <div class="d-grid gap-2">
                            @if (!$isReadOnly)
                                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="simpan,thumbnail">
                                    <i class="ti ti-device-floppy me-1"></i> Simpan
                                </button>
                            @else
                                <a href="{{ route('foto.view') }}" class="btn btn-secondary">
                                    <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar
                                </a>
                            @endif
                            @if ($fotoId && (string) $status === '1')
                                <a href="{{ route('foto.cetak-persetujuan', $fotoId) }}" target="_blank" class="btn btn-outline-secondary">
                                    <i class="ti ti-printer me-1"></i> Cetak Lembar Persetujuan
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    {{-- Modal Tambah / Edit Item Foto --}}
    <div class="modal fade" id="modalFotoItem" tabindex="-1" aria-labelledby="modalFotoItemLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalFotoItemLabel">
                        {{ ($modalEditExistingId !== null || $modalEditQueueIndex !== null) ? 'Edit Item Foto' : 'Tambah Item Foto' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup" wire:click="resetModalItem"></button>
                </div>
                <div class="modal-body">
                    @if ($modalEditExistingId === null && $modalEditQueueIndex === null)
                        <div class="mb-3">
                            @if ($modalPhoto)
                                <img src="{{ $modalPhoto->temporaryUrl() }}" class="img-fluid rounded border mb-3"
                                    style="height:220px;width:100%;object-fit:cover;">
                            @else
                                <img src="{{ asset('admins/images/no-image.png') }}" class="img-fluid rounded border mb-3"
                                    style="height:220px;width:100%;object-fit:cover;">
                            @endif
                            <label class="form-label fw-semibold">Foto</label>
                            <input type="file" class="form-control" wire:model="modalPhoto" accept="image/png,image/jpeg,image/webp">
                            @error('modalPhoto')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <div wire:loading wire:target="modalPhoto">
                                <small class="text-primary">Uploading...</small>
                            </div>
                        </div>
                    @elseif ($modalPreviewUrl)
                        <div class="mb-3">
                            <img src="{{ $modalPreviewUrl }}" class="img-fluid rounded border"
                                style="height:220px;width:100%;object-fit:cover;">
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Urutan</label>
                        <input type="number" min="0" class="form-control" wire:model="modalUrutan">
                        @error('modalUrutan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea rows="4" class="form-control" wire:model="modalKeterangan"></textarea>
                        @error('modalKeterangan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" wire:click="resetModalItem">Batal</button>
                    <button type="button" class="btn btn-primary" wire:click="saveModalItem" wire:loading.attr="disabled" wire:target="saveModalItem,modalPhoto">
                        <i class="ti ti-device-floppy me-1"></i> Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@pushonce('myscript')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('open-foto-item-modal', () => {
            const el = document.getElementById('modalFotoItem');
            if (el) {
                bootstrap.Modal.getOrCreateInstance(el).show();
            }
        });

        Livewire.on('close-foto-item-modal', () => {
            const el = document.getElementById('modalFotoItem');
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
