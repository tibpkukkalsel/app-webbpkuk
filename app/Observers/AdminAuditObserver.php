<?php

namespace App\Observers;

use App\Models\AdminActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AdminAuditObserver
{
    /**
     * Atribut teknis/noise yang diabaikan dari diff audit.
     */
    private const IGNORED_ATTRIBUTES = [
        'created_at',
        'updated_at',
        'remember_token',
        'last_login',
        'last_ip',
        'view_count',
        'email_verified_at',
    ];

    private const SENSITIVE_ATTRIBUTES = [
        'password',
        'remember_token',
    ];

    public function created(Model $model): void
    {
        if (!$this->shouldAudit($model)) {
            return;
        }

        [$module, $label] = $this->resolveModuleAndLabel($model);
        $action = 'Tambah';
        $description = "Menambahkan data {$module}" . ($label ? ": \"{$label}\"" : '.');

        if ($model instanceof \App\Models\KontakBalasan) {
            $action = 'Balas Email';
            $kontak = $model->kontak;
            $label = $kontak ? "{$kontak->nama} ({$kontak->email})" : ($model->subjek_balasan ?? 'Balasan Helpdesk');
            $description = "Membalas pesan helpdesk kepada {$label} dengan subjek \"{$model->subjek_balasan}\".";
        } elseif ($model instanceof \App\Models\FasilitasPemesan) {
            $description = "Membuat data permohonan sewa fasilitas {$label} (Status: {$model->status}).";
        } elseif ($model instanceof \App\Models\Post || $model instanceof \App\Models\Foto || $model instanceof \App\Models\Video) {
            $statusText = match ((int) $model->status) {
                2 => 'Publish',
                1 => 'Kirim',
                default => 'Draft',
            };
            $description = "Membuat {$module} baru \"{$label}\" dengan status {$statusText}.";
        } elseif ($model instanceof \App\Models\ProdukUmkm) {
            $statusText = ((int) $model->status === 1) ? 'Aktif' : 'Nonaktif';
            $description = "Menambahkan Produk UMKM \"{$label}\" dengan status {$statusText}.";
        }

        $newValues = $this->sanitizeAttributes($model->getAttributes());

        AdminActivityLog::record(
            module: $module,
            action: $action,
            description: $description,
            subject: $model,
            subjectLabel: $label,
            oldValues: null,
            newValues: $newValues
        );
    }

    public function updated(Model $model): void
    {
        if (!$this->shouldAudit($model)) {
            return;
        }

        $dirty = $model->getChanges();
        $meaningfulKeys = array_diff(array_keys($dirty), self::IGNORED_ATTRIBUTES);

        if (empty($meaningfulKeys)) {
            return;
        }

        $oldValues = [];
        $newValues = [];
        foreach ($meaningfulKeys as $key) {
            $oldValues[$key] = $this->sanitizeValue($key, $model->getOriginal($key));
            $newValues[$key] = $this->sanitizeValue($key, $dirty[$key]);
        }

        [$module, $label] = $this->resolveModuleAndLabel($model);
        [$action, $description] = $this->resolveUpdateActionAndDescription($model, $module, $label, $oldValues, $newValues);

        AdminActivityLog::record(
            module: $module,
            action: $action,
            description: $description,
            subject: $model,
            subjectLabel: $label,
            oldValues: $oldValues,
            newValues: $newValues
        );
    }

    public function deleted(Model $model): void
    {
        if (!$this->shouldAudit($model)) {
            return;
        }

        [$module, $label] = $this->resolveModuleAndLabel($model);
        $oldValues = $this->sanitizeAttributes($model->getOriginal());

        AdminActivityLog::record(
            module: $module,
            action: 'Hapus',
            description: "Menghapus data {$module}" . ($label ? ": \"{$label}\"" : '.'),
            subject: $model,
            subjectLabel: $label,
            oldValues: $oldValues,
            newValues: null
        );
    }

    private function shouldAudit(Model $model): bool
    {
        if ($model instanceof AdminActivityLog || $model instanceof \App\Models\UserLogin) {
            return false;
        }

        // Hanya catat aktivitas yang dilakukan oleh admin/user yang sedang login
        return Auth::check();
    }

    private function resolveUpdateActionAndDescription(
        Model $model,
        string $module,
        ?string $label,
        array $oldValues,
        array $newValues
    ): array {
        // Khusus Post, Foto, dan Video
        if ($model instanceof \App\Models\Post || $model instanceof \App\Models\Foto || $model instanceof \App\Models\Video) {
            if (array_key_exists('status', $newValues) && count($newValues) === 1) {
                return match ((int) $newValues['status']) {
                    2 => ['Publish', "Mempublikasikan {$module} \"{$label}\"."],
                    1 => ['Kirim', "Mengirim {$module} \"{$label}\" untuk persetujuan."],
                    default => ['Draft', "Mengubah {$module} \"{$label}\" kembali menjadi Draft."],
                };
            }
            return ['Edit', "Mengedit {$module} \"{$label}\"."];
        }

        // Khusus Sewa Fasilitas (ACC / Batal / Edit)
        if ($model instanceof \App\Models\FasilitasPemesan) {
            if (array_key_exists('status', $newValues)) {
                $newStatus = strtolower((string) $newValues['status']);
                $oldStatus = strtolower((string) ($oldValues['status'] ?? '-'));
                if ($newStatus === 'disetujui') {
                    return ['ACC / Setujui', "Menyetujui (ACC) permohonan sewa fasilitas {$label} (dari '{$oldStatus}' menjadi 'disetujui')."];
                }
                if ($newStatus === 'dibatalkan' || $newStatus === 'ditolak') {
                    return ['Batalkan', "Membatalkan/menolak permohonan sewa fasilitas {$label} (dari '{$oldStatus}' menjadi '{$newStatus}')."];
                }
                return ['Edit', "Memperbarui status permohonan sewa fasilitas {$label} menjadi '{$newStatus}'."];
            }
            return ['Edit', "Mengedit data pemesanan sewa fasilitas {$label}."];
        }

        // Khusus Kontak Helpdesk
        if ($model instanceof \App\Models\Kontak) {
            if (array_key_exists('status', $newValues) && count($newValues) === 1) {
                return ['Edit', "Mengubah status pesan helpdesk {$label} menjadi '{$newValues['status']}'."];
            }
            return ['Edit', "Memperbarui data pesan helpdesk {$label}."];
        }

        // Khusus Produk UMKM (Aktifkan / Nonaktifkan / Edit)
        if ($model instanceof \App\Models\ProdukUmkm) {
            if (array_key_exists('status', $newValues) && count($newValues) === 1) {
                if ((int) $newValues['status'] === 1) {
                    return ['Aktifkan', "Mengaktifkan tampilan Produk UMKM \"{$label}\"."];
                }
                return ['Nonaktifkan', "Menonaktifkan tampilan Produk UMKM \"{$label}\"."];
            }
        }

        $changedList = implode(', ', array_keys($newValues));
        return ['Edit', "Mengedit data {$module}" . ($label ? " \"{$label}\"" : '') . " (kolom: {$changedList})."];
    }

    private function resolveModuleAndLabel(Model $model): array
    {
        return match (true) {
            $model instanceof \App\Models\Post => [
                match (strtolower((string) $model->jenis)) {
                    'berita'  => 'Berita',
                    'artikel' => 'Artikel',
                    'tips', 'info', 'info dan tips' => 'Info & Tips',
                    default   => 'Informasi',
                },
                $model->judul,
            ],
            $model instanceof \App\Models\PostGaleri => ['Galeri Post', 'Foto #' . $model->id_post],
            $model instanceof \App\Models\Foto => ['Foto', $model->judul],
            $model instanceof \App\Models\FotoItem => [
                'Item Foto',
                $model->foto?->judul
                    ? ($model->foto->judul . ' (Item #' . $model->id_foto_item . ')')
                    : ('Foto #' . $model->id_foto),
            ],
            $model instanceof \App\Models\Agenda => ['Agenda', $model->nama],
            $model instanceof \App\Models\Video => ['Video', $model->judul],
            $model instanceof \App\Models\FasilitasPemesan => [
                'Sewa Fasilitas',
                trim(($model->nomor_booking ?? '') . ' - ' . ($model->nama_pemohon ?? ''), ' -'),
            ],
            $model instanceof \App\Models\Fasilitas => ['Katalog Fasilitas', $model->nama_fasilitas],
            $model instanceof \App\Models\FasilitasTarif => ['Tarif Fasilitas', $model->nama ?? ('Tarif #' . $model->id_tarif)],
            $model instanceof \App\Models\FasilitasFoto => ['Foto Fasilitas', 'Foto #' . $model->id_foto],
            $model instanceof \App\Models\FasilitasHalaman => ['Halaman Fasilitas', $model->judul],
            $model instanceof \App\Models\Kontak => ['Helpdesk', trim(($model->nama ?? '') . ' - ' . ($model->subjek ?? ''), ' -')],
            $model instanceof \App\Models\KontakBalasan => ['Helpdesk', $model->subjek_balasan ?? 'Balasan Helpdesk'],
            $model instanceof \App\Models\User => ['Pengguna', "{$model->name} ({$model->email})"],
            $model instanceof \App\Models\Pegawai => ['Pegawai', $model->nama],
            $model instanceof \App\Models\Jabatan => ['Jabatan', $model->jabatan],
            $model instanceof \App\Models\Seksi => ['Seksi / Bidang', $model->seksi],
            $model instanceof \App\Models\Kategori => ['Kategori', $model->kategori],
            $model instanceof \App\Models\Hashtag => ['Hashtag', '#' . ltrim((string) $model->hashtag, '#')],
            $model instanceof \App\Models\HeroBanner => ['Hero Banner', $model->judul],
            $model instanceof \App\Models\Infografis => ['Infografis', $model->judul],
            $model instanceof \App\Models\LinkTerkait => ['Link Terkait', $model->nama],
            $model instanceof \App\Models\Beranda => ['Pengaturan Beranda', $model->nama],
            $model instanceof \App\Models\Layanan => ['Layanan', $model->nama],
            $model instanceof \App\Models\ProdukUmkm => [
                'Produk UMKM',
                trim(($model->nama_produk ?? $model->nama ?? 'Produk') . ($model->nama_umkm ? " ({$model->nama_umkm})" : '')),
            ],
            $model instanceof \App\Models\Sambutan => ['Profil Website', 'Sambutan'],
            $model instanceof \App\Models\Tentang => ['Profil Website', $model->nama ?? 'Tentang'],
            $model instanceof \App\Models\Visimisi => ['Profil Website', $model->nama ?? 'Visi & Misi'],
            $model instanceof \App\Models\Storganisasi => ['Profil Website', $model->nama ?? 'Struktur Organisasi'],
            $model instanceof \App\Models\Identitas => ['Identitas Website', $model->nama],
            $model instanceof \App\Models\Footer => ['Pengaturan Footer', $model->nama],
            default => [class_basename($model), (string) $model->getKey()],
        };
    }

    private function sanitizeAttributes(array $attributes): array
    {
        $clean = [];
        foreach ($attributes as $key => $val) {
            if (in_array($key, self::IGNORED_ATTRIBUTES, true)) {
                continue;
            }
            $clean[$key] = $this->sanitizeValue($key, $val);
        }
        return $clean;
    }

    private function sanitizeValue(string $key, mixed $value): mixed
    {
        if (in_array($key, self::SENSITIVE_ATTRIBUTES, true)) {
            return '********';
        }

        if (is_string($value)) {
            $plain = trim(strip_tags($value));
            if (mb_strlen($plain) > 250) {
                return mb_substr($plain, 0, 250) . '...';
            }
            return $plain;
        }

        return $value;
    }
}
