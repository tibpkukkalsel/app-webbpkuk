<?php

namespace App\Livewire\Admin\Concerns;

use App\Models\Foto;
use App\Models\FotoItem;
use App\Models\Kategori;
use App\Services\FotoService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

trait ManagesFotoForm
{
    protected FotoService $fotoService;

    public ?int $fotoId = null;
    public string $judul = '';
    public string $id_kategori = '';
    public string $status = '0';
    public bool $isReadOnly = false;

    public $thumbnail = null;
    public ?string $existingThumbnail = null;

    public $newPhotos = [];
    public array $newKeterangan = [];
    public array $newUrutan = [];
    public array $existingItems = [];

    public $modalPhoto = null;
    public string $modalKeterangan = '';
    public int $modalUrutan = 1;
    public ?int $modalEditExistingId = null;
    public ?int $modalEditQueueIndex = null;
    public ?string $modalPreviewUrl = null;

    public function boot(FotoService $fotoService): void
    {
        $this->fotoService = $fotoService;
    }

    protected function fotoRules(): array
    {
        return [
            'judul' => 'required|string|min:3|max:255',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'status' => 'required|in:0,1,2',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . FotoService::MAX_FILE_SIZE_KB,
            'newPhotos.*' => 'image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . FotoService::MAX_FILE_SIZE_KB,
            'newKeterangan.*' => 'nullable|string|max:500',
            'newUrutan.*' => 'nullable|integer|min:0|max:9999',
        ];
    }

    protected function fotoMessages(): array
    {
        return [
            'judul.required' => 'Judul wajib diisi.',
            'judul.min' => 'Judul minimal 3 karakter.',
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists' => 'Kategori tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status hanya boleh Draft, Kirim, atau Publish.',
            'thumbnail.image' => 'Thumbnail harus berupa gambar yang valid.',
            'thumbnail.mimes' => 'Format thumbnail hanya boleh JPG, JPEG, PNG, atau WEBP.',
            'thumbnail.mimetypes' => 'Tipe MIME thumbnail harus JPG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal ' . (FotoService::MAX_FILE_SIZE_KB / 1024) . ' MB.',
            'modalPhoto.required' => 'Foto wajib dipilih.',
            'modalPhoto.image' => 'File yang dipilih harus berupa gambar yang valid.',
            'modalPhoto.mimes' => 'Format foto hanya boleh JPG, JPEG, PNG, atau WEBP.',
            'modalPhoto.mimetypes' => 'Tipe MIME file harus JPG, PNG, atau WEBP.',
            'modalPhoto.max' => 'Ukuran setiap foto maksimal ' . (FotoService::MAX_FILE_SIZE_KB / 1024) . ' MB.',
            'newPhotos.*.image' => 'File yang dipilih harus berupa gambar yang valid.',
            'newPhotos.*.mimes' => 'Format foto hanya boleh JPG, JPEG, PNG, atau WEBP.',
            'newPhotos.*.mimetypes' => 'Tipe MIME file harus JPG, PNG, atau WEBP.',
            'newPhotos.*.max' => 'Ukuran setiap foto maksimal ' . (FotoService::MAX_FILE_SIZE_KB / 1024) . ' MB.',
        ];
    }

    public function updatedThumbnail(): void
    {
        if ($this->isReadOnly || !$this->thumbnail) {
            return;
        }

        try {
            $this->validate([
                'thumbnail' => 'image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . FotoService::MAX_FILE_SIZE_KB,
            ], $this->fotoMessages());
        } catch (ValidationException $e) {
            $this->thumbnail = null;
            throw $e;
        }
    }

    public function updatedModalPhoto(): void
    {
        if ($this->isReadOnly || !$this->modalPhoto) {
            return;
        }

        try {
            $this->validate([
                'modalPhoto' => 'image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . FotoService::MAX_FILE_SIZE_KB,
            ], $this->fotoMessages());
        } catch (ValidationException $e) {
            $this->modalPhoto = null;
            throw $e;
        }
    }

    public function openAddItemModal(): void
    {
        if ($this->isReadOnly) {
            return;
        }

        if ((count($this->existingItems) + count($this->newPhotos)) >= FotoService::MAX_ITEMS_PER_GALLERY) {
            $this->dispatch('swal',
                icon: 'warning',
                title: 'Batas Maksimal',
                text: 'Maksimal ' . FotoService::MAX_ITEMS_PER_GALLERY . ' item foto dalam satu galeri.'
            );
            return;
        }

        $this->resetModalItem();
        $this->modalUrutan = count($this->existingItems) + count($this->newPhotos) + 1;
        $this->dispatch('open-foto-item-modal');
    }

    public function openEditQueuedItemModal(int $index): void
    {
        if ($this->isReadOnly || !isset($this->newPhotos[$index])) {
            return;
        }

        $this->resetModalItem();
        $this->modalEditQueueIndex = $index;
        $this->modalKeterangan = (string) ($this->newKeterangan[$index] ?? '');
        $this->modalUrutan = (int) ($this->newUrutan[$index] ?? ($index + 1));
        $this->modalPreviewUrl = $this->newPhotos[$index]->temporaryUrl();
        $this->dispatch('open-foto-item-modal');
    }

    public function openEditExistingItemModal(int $idFotoItem): void
    {
        if ($this->isReadOnly) {
            return;
        }

        foreach ($this->existingItems as $row) {
            if ((int) ($row['id_foto_item'] ?? 0) === $idFotoItem) {
                $this->resetModalItem();
                $this->modalEditExistingId = $idFotoItem;
                $this->modalKeterangan = (string) ($row['keterangan'] ?? '');
                $this->modalUrutan = (int) ($row['urutan'] ?? 0);
                $this->modalPreviewUrl = $row['gambar_url'] ?? null;
                $this->dispatch('open-foto-item-modal');
                return;
            }
        }
    }

    public function resetModalItem(): void
    {
        $this->modalPhoto = null;
        $this->modalKeterangan = '';
        $this->modalUrutan = 1;
        $this->modalEditExistingId = null;
        $this->modalEditQueueIndex = null;
        $this->modalPreviewUrl = null;
        $this->resetErrorBag(['modalPhoto', 'modalKeterangan', 'modalUrutan']);
    }

    /**
     * Validate and add/update a single photo item from the modal dialog.
     */
    public function saveModalItem(): void
    {
        if ($this->isReadOnly) {
            return;
        }

        if ($this->modalEditExistingId !== null && $this->fotoId) {
            $this->validate([
                'modalKeterangan' => 'nullable|string|max:500',
                'modalUrutan' => 'nullable|integer|min:0|max:9999',
            ], $this->fotoMessages());

            $item = FotoItem::where('id_foto', $this->fotoId)->find($this->modalEditExistingId);
            if ($item) {
                $this->fotoService->updateItemMetadata($item, $this->modalKeterangan, (int) $this->modalUrutan);
                $foto = Foto::with('items')->find($this->fotoId);
                if ($foto) {
                    $this->syncExistingItems($foto);
                }
            }

            $this->resetModalItem();
            $this->dispatch('close-foto-item-modal');
            return;
        }

        if ($this->modalEditQueueIndex !== null && isset($this->newPhotos[$this->modalEditQueueIndex])) {
            $this->validate([
                'modalKeterangan' => 'nullable|string|max:500',
                'modalUrutan' => 'nullable|integer|min:0|max:9999',
            ], $this->fotoMessages());

            $idx = $this->modalEditQueueIndex;
            $this->newKeterangan[$idx] = $this->modalKeterangan;
            $this->newUrutan[$idx] = (int) $this->modalUrutan;

            $this->resetModalItem();
            $this->dispatch('close-foto-item-modal');
            return;
        }

        $this->validate([
            'modalPhoto' => 'required|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . FotoService::MAX_FILE_SIZE_KB,
            'modalKeterangan' => 'nullable|string|max:500',
            'modalUrutan' => 'nullable|integer|min:0|max:9999',
        ], $this->fotoMessages());

        if ((count($this->existingItems) + count($this->newPhotos)) >= FotoService::MAX_ITEMS_PER_GALLERY) {
            $this->addError('modalPhoto', 'Maksimal ' . FotoService::MAX_ITEMS_PER_GALLERY . ' item foto dalam satu galeri.');
            return;
        }

        if ($this->fotoId) {
            try {
                $foto = Foto::findOrFail($this->fotoId);
                $this->fotoService->simpanItemFoto($foto, $this->modalPhoto, $this->modalKeterangan, (int) $this->modalUrutan);
                $this->syncExistingItems($foto->fresh('items'));
            } catch (\Throwable $e) {
                $this->addError('modalPhoto', $e->getMessage());
                return;
            }
        } else {
            $this->newPhotos[] = $this->modalPhoto;
            $this->newKeterangan[] = $this->modalKeterangan;
            $this->newUrutan[] = (int) $this->modalUrutan;
        }

        $this->resetErrorBag('items');
        $this->resetModalItem();
        $this->dispatch('close-foto-item-modal');
    }

    public function removeQueuedPhoto(int $index): void
    {
        if ($this->isReadOnly) {
            return;
        }

        unset($this->newPhotos[$index], $this->newKeterangan[$index], $this->newUrutan[$index]);
        $this->newPhotos = array_values($this->newPhotos);
        $this->newKeterangan = array_values($this->newKeterangan);
        $this->newUrutan = array_values($this->newUrutan);
    }

    public function deleteExistingItem(int $idFotoItem): void
    {
        if ($this->isReadOnly || !$this->fotoId) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Anda tidak berhak menghapus foto ini.');
            return;
        }

        $item = FotoItem::where('id_foto', $this->fotoId)->find($idFotoItem);
        if (!$item) {
            return;
        }

        $this->fotoService->hapusItem($item->id_foto_item);

        $foto = Foto::with('items')->find($this->fotoId);
        if ($foto) {
            $this->syncExistingItems($foto);
        }

        $this->dispatch('swal', icon: 'success', title: 'Berhasil', text: 'Item foto berhasil dihapus.');
    }

    protected function syncExistingItems(Foto $foto): void
    {
        $foto->loadMissing('items');
        $this->existingItems = $foto->items->map(function (FotoItem $item) {
            return [
                'id_foto_item' => $item->id_foto_item,
                'gambar' => $item->gambar,
                'gambar_url' => $item->gambar_url,
                'keterangan' => (string) ($item->keterangan ?? ''),
                'urutan' => (int) $item->urutan,
                'ukuran_file' => (int) ($item->ukuran_file ?? 0),
                'mime_type' => (string) ($item->mime_type ?? ''),
            ];
        })->values()->all();
    }

    public function simpan(): void
    {
        if ($this->isReadOnly) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Anda tidak berhak mengubah data foto milik pengguna lain.');
            return;
        }

        $this->validate($this->fotoRules(), $this->fotoMessages());

        if (!$this->fotoId && empty($this->newPhotos)) {
            $this->addError('items', 'Tambahkan minimal 1 item foto.');
            return;
        }

        if ((count($this->existingItems) + count($this->newPhotos)) > FotoService::MAX_ITEMS_PER_GALLERY) {
            $this->addError('items', 'Maksimal ' . FotoService::MAX_ITEMS_PER_GALLERY . ' item foto dalam satu galeri.');
            return;
        }

        $isSuperadmin = (bool) auth()->user()?->hasRole('Superadmin');
        $wasPublished = $this->fotoId && (int) Foto::where('id_foto', $this->fotoId)->value('status') === 2;

        $targetStatus = (int) $this->status;
        if (!$isSuperadmin && ($wasPublished || $targetStatus === 2)) {
            $targetStatus = 0;
            $this->status = '0';
        }

        $storedFiles = [];
        $oldThumbnailToDelete = null;

        try {
            DB::beginTransaction();

            $foto = $this->fotoService->saveAlbum($this->fotoId, [
                'judul' => trim($this->judul),
                'id_kategori' => $this->id_kategori,
                'status' => $targetStatus,
            ]);

            if ($this->thumbnail) {
                if (!empty($foto->thumbnail)) {
                    $oldThumbnailToDelete = $foto->thumbnail;
                }
                $newThumbFilename = $this->fotoService->simpanThumbnail($foto, $this->thumbnail);
                $storedFiles[] = FotoService::STORAGE_DIR . '/' . basename($newThumbFilename);
            }

            $nextOrder = ((int) FotoItem::where('id_foto', $foto->id_foto)->max('urutan')) + 1;
            foreach ($this->newPhotos as $idx => $uploadedFile) {
                $savedItem = $this->fotoService->simpanItemFoto(
                    $foto,
                    $uploadedFile,
                    $this->newKeterangan[$idx] ?? null,
                    (int) ($this->newUrutan[$idx] ?? ($nextOrder + $idx))
                );
                $storedFiles[] = FotoService::STORAGE_DIR . '/' . basename($savedItem->gambar);
            }

            DB::commit();

            if ($oldThumbnailToDelete) {
                $this->fotoService->hapusFileFisik($oldThumbnailToDelete);
            }

            $freshFoto = $foto->fresh('items');
            $this->fotoId = $freshFoto->id_foto;
            $this->status = (string) $freshFoto->status;
            $this->thumbnail = null;
            $this->existingThumbnail = $freshFoto->thumbnail ?: null;
            $this->newPhotos = [];
            $this->newKeterangan = [];
            $this->newUrutan = [];
            $this->syncExistingItems($freshFoto);

            $this->dispatch('swal',
                icon: 'success',
                title: 'Berhasil',
                text: ($wasPublished && !$isSuperadmin)
                    ? 'Perubahan berhasil disimpan. Status foto dikembalikan ke Draft.'
                    : 'Data berhasil disimpan.'
            );
        } catch (\Throwable $e) {
            DB::rollBack();

            foreach ($storedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            $this->dispatch('swal',
                icon: 'error',
                title: 'Gagal Menyimpan',
                text: $e->getMessage()
            );
        }
    }

    protected function kategoriOptions()
    {
        return Kategori::orderBy('kategori')->get();
    }
}
