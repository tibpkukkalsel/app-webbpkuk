<?php

namespace App\Services;

use App\Models\Foto;
use App\Models\FotoItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FotoService
{
    public const MAX_FILE_SIZE_KB = 2048; // 2 MB
    public const MAX_DIMENSION_PX = 6000;
    public const MAX_ITEMS_PER_GALLERY = 16;
    public const STORAGE_DIR = 'galeri-foto';

    public const ALLOWED_MIME_MAP = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Generate a unique URL slug for a photo gallery album.
     */
    public function buatSlug(string $judul, ?int $idFoto = null): string
    {
        $slug = Str::slug($judul);
        if ($slug === '') {
            $slug = 'galeri-foto';
        }

        $originalSlug = $slug;
        $i = 1;

        while (
            Foto::where('slug', $slug)
                ->when($idFoto, fn ($q) => $q->where('id_foto', '!=', $idFoto))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $i;
            $i++;
        }

        return $slug;
    }

    /**
     * Fetch paginated photo albums scoped cleanly by role.
     */
    public function getPaginatedData(string $search = '', int $perPage = 10)
    {
        return Foto::with(['kategori', 'user', 'items'])
            ->withCount('items')
            ->when(!Auth::user()?->hasRole('Superadmin'), function ($q) {
                $q->where('id_user', Auth::id());
            })
            ->where('judul', 'like', '%' . $search . '%')
            ->orderByDesc('id_foto')
            ->paginate($perPage);
    }

    /**
     * Create or update a photo gallery album record.
     */
    public function saveAlbum(?int $idFoto, array $data): Foto
    {
        if (!empty($data['judul'])) {
            $data['slug'] = $this->buatSlug((string) $data['judul'], $idFoto);
        }

        if ($idFoto) {
            $foto = Foto::findOrFail($idFoto);
            $foto->update($data);
            return $foto;
        }

        $data['status'] = $data['status'] ?? 0;
        $data['view_count'] = 0;
        $data['id_user'] = Auth::id();

        return Foto::create($data);
    }

    /**
     * Validate, sanitize/re-encode, and store an uploaded photo item securely.
     */
    public function simpanItemFoto(Foto $foto, UploadedFile $file, ?string $keterangan = null, int $urutan = 0): FotoItem
    {
        if ($foto->items()->count() >= self::MAX_ITEMS_PER_GALLERY) {
            throw new \RuntimeException('Maksimal ' . self::MAX_ITEMS_PER_GALLERY . ' item foto dalam satu galeri.');
        }

        $stored = $this->processSafeUploadedImage($file, 'foto');
        $cleanKeterangan = blank($keterangan) ? null : trim(strip_tags((string) $keterangan));

        return FotoItem::create([
            'id_foto' => $foto->id_foto,
            'gambar' => $stored['filename'],
            'keterangan' => $cleanKeterangan,
            'urutan' => max(0, $urutan),
            'ukuran_file' => $stored['size'],
            'mime_type' => $stored['mime'],
        ]);
    }

    /**
     * Validate, sanitize/re-encode, and store the album thumbnail securely.
     */
    public function simpanThumbnail(Foto $foto, UploadedFile $file): string
    {
        $stored = $this->processSafeUploadedImage($file, 'thumb');
        $foto->update(['thumbnail' => $stored['filename']]);

        return $stored['filename'];
    }

    /**
     * Remove a previously stored physical file in the gallery folder.
     */
    public function hapusFileFisik(?string $filename): void
    {
        $this->deletePhysicalFile($filename);
    }

    /**
     * Validate, sanitize/re-encode, and store a safe image buffer on disk.
     *
     * @return array{filename: string, size: int, mime: string}
     */
    protected function processSafeUploadedImage(UploadedFile $file, string $prefix = 'foto'): array
    {
        if (!$file->isValid()) {
            throw new \RuntimeException('File foto gagal diunggah atau rusak.');
        }

        $realPath = $file->getRealPath();
        if (!$realPath || !is_file($realPath)) {
            throw new \RuntimeException('File sementara tidak ditemukan.');
        }

        $size = (int) $file->getSize();
        if ($size <= 0 || $size > self::MAX_FILE_SIZE_KB * 1024) {
            throw new \RuntimeException('Ukuran foto maksimal ' . (self::MAX_FILE_SIZE_KB / 1024) . ' MB.');
        }

        $detectedMime = $this->detectRealMimeType($realPath);
        if (!array_key_exists($detectedMime, self::ALLOWED_MIME_MAP)) {
            throw new \RuntimeException('Jenis file tidak diizinkan. Hanya menerima foto JPG, JPEG, PNG, atau WEBP.');
        }

        $this->assertSafeImageBinary($realPath, $detectedMime);

        $cleanBytes = $this->reencodeSafeImage($realPath, $detectedMime);
        $safeExt = self::ALLOWED_MIME_MAP[$detectedMime];
        $filename = $prefix . '_' . Str::uuid()->toString() . '.' . $safeExt;
        $storagePath = self::STORAGE_DIR . '/' . $filename;

        Storage::disk('public')->put($storagePath, $cleanBytes);

        return [
            'filename' => $filename,
            'size' => strlen($cleanBytes),
            'mime' => $detectedMime,
        ];
    }

    /**
     * Update caption and order of an existing photo item.
     */
    public function updateItemMetadata(FotoItem $item, ?string $keterangan, int $urutan = 0): void
    {
        $cleanKeterangan = blank($keterangan) ? null : trim(strip_tags((string) $keterangan));

        $item->update([
            'keterangan' => $cleanKeterangan,
            'urutan' => max(0, $urutan),
        ]);
    }

    /**
     * Delete a single photo item and its physical file.
     */
    public function hapusItem(int $idFotoItem): void
    {
        $item = FotoItem::find($idFotoItem);
        if (!$item) {
            return;
        }

        $this->deletePhysicalFile($item->gambar);
        $item->delete();
    }

    /**
     * Delete a photo gallery album along with all item files and thumbnail.
     */
    public function hapusAlbum(int $idFoto): void
    {
        $foto = Foto::with('items')->find($idFoto);
        if (!$foto) {
            return;
        }

        $this->deletePhysicalFile($foto->thumbnail);

        foreach ($foto->items as $item) {
            $this->deletePhysicalFile($item->gambar);
        }

        $foto->delete();
    }

    protected function detectRealMimeType(string $realPath): string
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = @finfo_file($finfo, $realPath);
                if (!is_string($mime) || $mime === '') {
                    $sample = @file_get_contents($realPath, false, null, 0, 65536);
                    if (is_string($sample)) {
                        $mime = @finfo_buffer($finfo, $sample);
                    }
                }
                finfo_close($finfo);
                if (is_string($mime) && $mime !== '') {
                    return strtolower(trim($mime));
                }
            }
        }

        return strtolower((string) @mime_content_type($realPath));
    }

    protected function assertSafeImageBinary(string $realPath, string $detectedMime): void
    {
        $info = @getimagesize($realPath);
        if (!$info || empty($info[0]) || empty($info[1])) {
            throw new \RuntimeException('File bukan gambar valid.');
        }

        [$width, $height, $imageType] = $info;
        if ($width > self::MAX_DIMENSION_PX || $height > self::MAX_DIMENSION_PX) {
            throw new \RuntimeException('Dimensi foto terlalu besar (maksimal ' . self::MAX_DIMENSION_PX . 'x' . self::MAX_DIMENSION_PX . ' piksel).');
        }

        $expectedTypes = [
            'image/jpeg' => IMAGETYPE_JPEG,
            'image/png' => IMAGETYPE_PNG,
            'image/webp' => IMAGETYPE_WEBP,
        ];

        if (($expectedTypes[$detectedMime] ?? null) !== $imageType) {
            throw new \RuntimeException('Header file gambar tidak sesuai dengan format foto.');
        }

        $head = @file_get_contents($realPath, false, null, 0, 4096);
        if (is_string($head) && preg_match('/<\?php|<\?=|<script\b|<svg\b|<!doctype\s+html|<html\b/i', $head)) {
            throw new \RuntimeException('File ditolak karena terindikasi mengandung skrip berbahaya.');
        }
    }

    protected function reencodeSafeImage(string $realPath, string $detectedMime): string
    {
        if (!extension_loaded('gd')) {
            $raw = @file_get_contents($realPath);
            if ($raw === false) {
                throw new \RuntimeException('Gagal membaca file gambar.');
            }
            return $raw;
        }

        $resource = match ($detectedMime) {
            'image/jpeg' => @imagecreatefromjpeg($realPath),
            'image/png' => @imagecreatefrompng($realPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($realPath) : false,
            default => false,
        };

        if (!$resource) {
            throw new \RuntimeException('Gambar rusak atau gagal diproses.');
        }

        try {
            if (in_array($detectedMime, ['image/png', 'image/webp'], true)) {
                imagealphablending($resource, false);
                imagesavealpha($resource, true);
            }

            ob_start();
            $ok = match ($detectedMime) {
                'image/jpeg' => imagejpeg($resource, null, 88),
                'image/png' => imagepng($resource, null, 6),
                'image/webp' => function_exists('imagewebp') ? imagewebp($resource, null, 88) : false,
                default => false,
            };
            $bytes = ob_get_clean();

            if (!$ok || !is_string($bytes) || $bytes === '') {
                throw new \RuntimeException('Gagal menyimpan ulang gambar dengan aman.');
            }

            return $bytes;
        } finally {
            imagedestroy($resource);
        }
    }

    protected function deletePhysicalFile(?string $filename): void
    {
        if (blank($filename)) {
            return;
        }

        $safeName = basename($filename);
        $path = self::STORAGE_DIR . '/' . $safeName;
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
