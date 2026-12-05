<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\Foto;
use App\Models\Identitas;
use App\Models\Pegawai;
use App\Models\Post;
use App\Models\Video;
use Illuminate\Database\Eloquent\Model;

class PostCetakController extends Controller
{
    public function cetakPersetujuan($id)
    {
        $post = Post::with(['kategori', 'user.pegawai', 'hashtags', 'galeri'])->findOrFail($id);

        $module = match (strtolower((string) $post->jenis)) {
            'berita' => 'Berita',
            'artikel' => 'Artikel',
            'tips', 'info', 'info dan tips' => 'Info & Tips',
            default => 'Informasi',
        };

        $this->logPrint($module, $post, (string) $post->judul);

        return $this->renderApprovalSheet('post', compact('post'));
    }

    public function cetakPersetujuanFoto($id)
    {
        $foto = Foto::with(['kategori', 'user.pegawai', 'items'])->findOrFail($id);

        $this->logPrint('Foto', $foto, (string) $foto->judul);

        return $this->renderApprovalSheet('foto', compact('foto'));
    }

    public function cetakPersetujuanVideo($id)
    {
        $video = Video::with(['kategori', 'user.pegawai'])->findOrFail($id);

        $this->logPrint('Video', $video, (string) $video->judul);

        return $this->renderApprovalSheet('video', compact('video'));
    }

    protected function renderApprovalSheet(string $docType, array $data)
    {
        $identitas = Identitas::all();
        $kepalaBalai = Pegawai::with('jabatan')
            ->whereHas('jabatan', function ($q) {
                $q->where('jabatan', 'like', '%Kepala Balai%')
                    ->orWhere('jabatan', 'like', '%Kepala%');
            })
            ->where('status', 1)
            ->first();

        return view('admin.post.cetak-persetujuan', array_merge($data, [
            'docType' => $docType,
            'identitas' => $identitas,
            'kepalaBalai' => $kepalaBalai,
        ]));
    }

    protected function logPrint(string $module, Model $subject, string $judul): void
    {
        AdminActivityLog::record(
            module: $module,
            action: 'Cetak',
            description: "Mencetak lembar persetujuan untuk \"{$judul}\".",
            subject: $subject,
            subjectLabel: $judul
        );
    }
}
