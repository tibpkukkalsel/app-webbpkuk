<form wire:submit="update">
    <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" wire:model="nama" placeholder="Masukkan nama pegawai...">
            @error('nama')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">NIP</label>
            <input type="text" class="form-control" wire:model="nip" placeholder="Masukkan NIP pegawai...">
            @error('nip')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Jenis Pegawai</label>
            <select class="form-select" wire:model="jenis">
                <option value="1">PNS</option>
                <option value="2">PPPK Penuh Waktu</option>
                <option value="3">PPPK Paruh Waktu</option>
                <option value="4">PJLP</option>
            </select>
            @error('jenis')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Jabatan</label>
            <select class="form-select" wire:model="id_jabatan">
                <option value="">-- Pilih Jabatan --</option>
                @foreach($jabatanList as $j)
                    <option value="{{ $j->id_jabatan }}">{{ $j->jabatan }}</option>
                @endforeach
            </select>
            @error('id_jabatan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Seksi / Subbagian</label>
            <select class="form-select" wire:model="id_seksi">
                <option value="">-- Pilih Seksi --</option>
                @foreach($seksiList as $s)
                    <option value="{{ $s->id_seksi }}">{{ $s->seksi }}</option>
                @endforeach
            </select>
            @error('id_seksi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Foto Pegawai</label>

            @if ($foto)
                <div class="d-flex align-items-center justify-content-between gap-3 p-2 mb-2 border rounded bg-light">
                    <div class="d-flex align-items-center gap-2">
                        @if (method_exists($foto, 'isPreviewable') && $foto->isPreviewable())
                            <img src="{{ $foto->temporaryUrl() }}" alt="Preview Foto Baru"
                                class="rounded border" width="60" height="60" style="object-fit: cover;">
                        @endif
                        <small class="text-success fw-semibold d-block">Foto baru siap disimpan</small>
                    </div>
                    @if ($fotoLama)
                        <button type="button" wire:click="tandaiHapusFoto"
                            class="btn btn-sm bg-danger-subtle text-danger flex-shrink-0">
                            <i class="ti ti-trash me-1"></i> Hapus Foto
                        </button>
                    @endif
                </div>
            @elseif ($fotoLama && !$hapusFoto)
                <div class="d-flex align-items-center justify-content-between gap-3 p-2 mb-2 border rounded bg-light">
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ asset('storage/pegawai/' . $fotoLama) }}" alt="Foto Pegawai Saat Ini"
                            class="rounded border" width="60" height="60" style="object-fit: cover;">
                        <div>
                            <small class="text-dark fw-semibold d-block">Foto saat ini</small>
                            <small class="text-muted">Pilih file di bawah untuk mengganti</small>
                        </div>
                    </div>
                    <button type="button" wire:click="tandaiHapusFoto"
                        class="btn btn-sm bg-danger-subtle text-danger flex-shrink-0">
                        <i class="ti ti-trash me-1"></i> Hapus Foto
                    </button>
                </div>
            @elseif ($hapusFoto && $fotoLama)
                <div class="d-flex align-items-center justify-content-between gap-2 p-2 mb-2 border border-danger-subtle rounded bg-danger-subtle">
                    <small class="text-danger fw-semibold mb-0">
                        <i class="ti ti-alert-circle me-1"></i> Foto akan dihapus saat klik Simpan.
                    </small>
                    <button type="button" wire:click="batalHapusFoto"
                        class="btn btn-sm btn-light border text-dark flex-shrink-0">
                        Batalkan
                    </button>
                </div>
            @endif

            <input type="file" class="form-control" wire:model="foto" accept="image/*">
            @error('foto')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" wire:model="status">
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
            @error('status')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn bg-primary-subtle text-primary">Simpan</button>
        <button type="button" class="btn bg-danger-subtle text-danger" data-bs-dismiss="modal">Batal</button>
    </div>
</form>
