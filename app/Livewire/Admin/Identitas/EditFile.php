<?php

namespace App\Livewire\Admin\Identitas;

use App\Models\Identitas;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class EditFile extends Component
{
    use WithFileUploads;

    public $id_identitas;
    public $nama;
    public $gambar;
    public $gambarLama;

    protected $listeners=[
        'editFile'
    ];

    public function editFile($id_identitas)
    {
        $data=Identitas::findOrFail($id_identitas);

        $this->id_identitas=$data->id_identitas;
        $this->nama=$data->nama;
        $this->gambarLama=$data->keterangan;
        $this->gambar=null;
    }

    public function simpan()
    {
        $this->validate([
            'gambar'=>'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if($this->gambarLama){
            Storage::disk('public')->delete('header/'.$this->gambarLama);
        }

        $namaFile=time().'.'.$this->gambar->getClientOriginalExtension();

        $this->gambar->storeAs('header',$namaFile,'public');

        if (stripos((string) $this->nama, 'Shortcut') !== false) {
            $namaFile = $this->normalizeSquareFavicon($namaFile);
        }

        Identitas::where('id_identitas',$this->id_identitas)->update([
            'keterangan'=>$namaFile
        ]);

        $this->dispatch('identitas-refresh');
        $this->dispatch('close-edit-file');
        $this->dispatch('swal',icon:'success',title:'Berhasil',text:'Gambar berhasil diperbarui.');
    }

    /**
     * Pad Logo Shortcut into a 1:1 transparent square PNG so browsers do not squash it in tabs.
     */
    private function normalizeSquareFavicon(string $filename): string
    {
        if (!function_exists('imagecreatetruecolor')) {
            return $filename;
        }

        $relativePath = 'header/' . $filename;
        $fullPath = Storage::disk('public')->path($relativePath);

        if (!is_file($fullPath)) {
            return $filename;
        }

        $raw = @file_get_contents($fullPath);
        $src = $raw ? @imagecreatefromstring($raw) : false;
        if (!$src) {
            return $filename;
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        if ($srcW <= 0 || $srcH <= 0) {
            return $filename;
        }

        $size = 256;
        $scale = min($size / $srcW, $size / $srcH);
        $newW = max(1, (int) round($srcW * $scale));
        $newH = max(1, (int) round($srcH * $scale));
        $dstX = (int) floor(($size - $newW) / 2);
        $dstY = (int) floor(($size - $newH) / 2);

        $dst = imagecreatetruecolor($size, $size);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefilledrectangle($dst, 0, 0, $size, $size, $transparent);
        imagealphablending($dst, true);

        imagecopyresampled($dst, $src, $dstX, $dstY, 0, 0, $newW, $newH, $srcW, $srcH);

        $pngFilename = pathinfo($filename, PATHINFO_FILENAME) . '.png';
        $pngFullPath = Storage::disk('public')->path('header/' . $pngFilename);

        imagepng($dst, $pngFullPath, 6);

        if ($pngFilename !== $filename) {
            Storage::disk('public')->delete($relativePath);
        }

        return $pngFilename;
    }

    public function render()
    {
        return view('livewire.admin.identitas.edit-file');
    }
}