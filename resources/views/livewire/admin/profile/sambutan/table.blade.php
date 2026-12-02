<div>
    <div class="table-responsive">
        <table class="table align-middle text-nowrap mb-0 table-hover">
            <thead class="text-dark fs-4 table-light">
                <tr>
                    <th width="60"><h6 class="fs-4 fw-semibold mb-0">No</h6></th>
                    <th width="100"><h6 class="fs-4 fw-semibold mb-0">Foto</h6></th>
                    <th><h6 class="fs-4 fw-semibold mb-0">Pejabat & Jabatan</h6></th>
                    <th><h6 class="fs-4 fw-semibold mb-0">Judul & Cuplikan</h6></th>
                    <th width="120" class="text-center"><h6 class="fs-4 fw-semibold mb-0">Status</h6></th>
                    <th width="130" class="text-center"><h6 class="fs-4 fw-semibold mb-0">Aksi</h6></th>
                </tr>
            </thead>
            <tbody>
                @forelse($sambutanList as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            @if ($item->foto && Storage::disk('public')->exists('sambutan/' . $item->foto))
                                <img src="{{ asset('storage/sambutan/' . $item->foto) }}"
                                    alt="{{ $item->nama_pejabat }}"
                                    class="rounded-3 shadow-sm object-fit-cover"
                                    style="width: 55px; height: 70px;">
                            @else
                                <div class="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center text-muted border"
                                    style="width: 55px; height: 70px;">
                                    <i class="ti ti-user fs-6"></i>
                                    <span style="font-size: 0.65rem;">Tanpa Foto</span>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="badge {{ $item->kategori === 'kepala_dinas' ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' }} mb-1 align-self-start" style="font-size: 0.72rem;">
                                    {{ $item->kategori === 'kepala_dinas' ? 'Kepala Dinas Induk' : 'Kepala Balai (UPTD)' }}
                                </span>
                                <strong class="fs-4 text-dark">{{ $item->nama_pejabat }}</strong>
                                <span class="text-muted fs-3 text-wrap" style="max-width: 280px;">{{ $item->jabatan }}</span>
                                @if ($item->nip)
                                    <small class="text-muted font-monospace">NIP. {{ $item->nip }}</small>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-column" style="max-width: 420px;">
                                <strong class="text-dark fs-3 text-wrap mb-1">{{ $item->judul }}</strong>
                                @if ($item->kutipan)
                                    <span class="text-primary fst-italic fs-2 text-wrap mb-1">“{{ Str::limit($item->kutipan, 85) }}”</span>
                                @endif
                                <span class="text-muted fs-2 text-wrap">{{ Str::limit(strip_tags($item->isi), 110) }}</span>
                            </div>
                        </td>
                        <td class="text-center">
                            <button type="button"
                                wire:click="toggleStatus({{ $item->id_sambutan }})"
                                class="btn btn-sm {{ $item->is_active ? 'btn-light-success text-success' : 'btn-light-danger text-danger' }} fw-semibold rounded-pill px-3">
                                <i class="ti {{ $item->is_active ? 'ti-check' : 'ti-eye-off' }} me-1"></i>
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <button type="button"
                                    wire:click="edit({{ $item->id_sambutan }})"
                                    class="btn btn-primary btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 34px; height: 34px;"
                                    title="Edit Naskah & Foto">
                                    <i class="ti ti-pencil fs-4"></i>
                                </button>
                                <a href="{{ route('website.profil.sambutan') }}"
                                    target="_blank"
                                    class="btn btn-light-secondary text-secondary btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 34px; height: 34px;"
                                    title="Lihat di Halaman Website">
                                    <i class="ti ti-external-link fs-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="ti ti-folder-off fs-7 mb-2 d-block"></i>
                            Belum ada data sambutan yang tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODAL EDIT SAMBUTAN -->
    <div wire:ignore.self class="modal fade" id="modalEditSambutan" tabindex="-1" aria-labelledby="modalEditSambutanLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form wire:submit.prevent="simpan" class="modal-content">
                <div class="modal-header d-flex align-items-center bg-light">
                    <h5 class="modal-title fw-bold" id="modalEditSambutanLabel">
                        <i class="ti ti-edit me-1 text-primary"></i> Edit Sambutan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" style="max-height: calc(85vh - 130px); overflow-y: auto;">
                    <div class="row g-3">
                        <!-- Posisi Pejabat -->
                        <div class="col-12">
                            <div class="bg-light-primary text-primary px-3 py-2 rounded-2 fw-semibold fs-3 d-flex align-items-center">
                                <i class="ti ti-user-check fs-5 me-2"></i>
                                <span>{{ $kategori === 'kepala_dinas' ? 'Kepala Dinas Koperasi & UKM Prov. Kalsel' : 'Kepala Balatkop-UK Prov. Kalsel' }}</span>
                            </div>
                        </div>

                        <!-- Judul Sambutan -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Judul Sambutan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror"
                                wire:model="judul" placeholder="Judul sambutan...">
                            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Nama Pejabat -->
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Nama Pejabat & Gelar <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_pejabat') is-invalid @enderror"
                                wire:model="nama_pejabat" placeholder="Nama pejabat beserta gelar...">
                            @error('nama_pejabat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- NIP -->
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">NIP</label>
                            <input type="text" class="form-control @error('nip') is-invalid @enderror"
                                wire:model="nip" placeholder="NIP pejabat (opsional)...">
                            @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Jabatan Resmi -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Nama Jabatan Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('jabatan') is-invalid @enderror"
                                wire:model="jabatan" placeholder="Nama jabatan resmi...">
                            @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Kutipan Kunci -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Kutipan Kunci</label>
                            <textarea class="form-control @error('kutipan') is-invalid @enderror" rows="2"
                                wire:model="kutipan" placeholder="Kutipan pesan utama..."></textarea>
                            @error('kutipan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Foto Pejabat -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Foto Pejabat</label>
                            <div class="d-flex align-items-start gap-3">
                                <div class="flex-shrink-0">
                                    @if ($foto)
                                        <div class="text-center">
                                            <img src="{{ $foto->temporaryUrl() }}" class="rounded-3 border shadow-sm object-fit-cover" style="width: 80px; height: 105px;">
                                            <small class="d-block text-success mt-1">Foto Baru</small>
                                        </div>
                                    @elseif ($fotoLama && Storage::disk('public')->exists('sambutan/' . $fotoLama))
                                        <div class="text-center">
                                            <img src="{{ asset('storage/sambutan/' . $fotoLama) }}" class="rounded-3 border shadow-sm object-fit-cover" style="width: 80px; height: 105px;">
                                            <button type="button" wire:click="hapusFoto({{ $id_sambutan }})"
                                                class="btn btn-outline-danger btn-xs mt-1 py-0 px-1" title="Hapus foto saat ini" style="font-size: 0.7rem;">
                                                <i class="ti ti-trash"></i> Hapus
                                            </button>
                                        </div>
                                    @else
                                        <div class="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center text-muted border" style="width: 80px; height: 105px;">
                                            <i class="ti ti-user fs-7"></i>
                                            <span style="font-size: 0.65rem;">Belum ada</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <input type="file" class="form-control @error('foto') is-invalid @enderror" wire:model="foto" accept="image/png,image/jpeg,image/webp">
                                    <div wire:loading wire:target="foto" class="text-primary mt-1 small">
                                        <i class="ti ti-loader-2 spinner-border spinner-border-sm me-1"></i> Mengunggah foto...
                                    </div>
                                    <small class="text-muted d-block mt-1">Format: JPG, PNG, WEBP (Maks. 3MB)</small>
                                    @error('foto') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Isi Naskah Sambutan -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Isi Sambutan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('isi') is-invalid @enderror" rows="8"
                                wire:model="isi" placeholder="Tuliskan isi naskah sambutan..."></textarea>
                            @error('isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Switch Status Aktif -->
                        <div class="col-12">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="checkIsActive" wire:model="is_active">
                                <label class="form-check-label fw-semibold text-dark" for="checkIsActive">
                                    Tampilkan di Website Publik
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="simpan">
                            <i class="ti ti-device-floppy me-1"></i> Simpan
                        </span>
                        <span wire:loading wire:target="simpan">
                            <i class="ti ti-loader-2 spinner-border spinner-border-sm me-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPT FOR BOOTSTRAP MODAL & SWEETALERT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let editModal = null;

            window.addEventListener('open-modal-edit', function () {
                const modalEl = document.getElementById('modalEditSambutan');
                if (modalEl) {
                    editModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    editModal.show();
                }
            });

            window.addEventListener('close-modal-edit', function () {
                const modalEl = document.getElementById('modalEditSambutan');
                if (modalEl) {
                    const inst = bootstrap.Modal.getInstance(modalEl);
                    if (inst) {
                        inst.hide();
                    }
                }
            });

            window.addEventListener('swal', function (event) {
                const detail = event.detail || {};
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: detail.icon || 'success',
                        title: detail.title || 'Informasi',
                        text: detail.text || '',
                        timer: 2500,
                        showConfirmButton: false
                    });
                } else {
                    alert(detail.text || detail.title || 'Operasi berhasil');
                }
            });
        });
    </script>
</div>

