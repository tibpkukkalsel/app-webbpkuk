<?php

namespace App\Livewire\Admin\Foto;

use App\Models\Foto;
use App\Services\FotoService;
use Livewire\Component;

class Delete extends Component
{
    protected FotoService $fotoService;

    protected $listeners = [
        'hapusFoto',
    ];

    public function boot(FotoService $fotoService): void
    {
        $this->fotoService = $fotoService;
    }

    public function hapusFoto($id_foto): void
    {
        $foto = Foto::find($id_foto);
        if (!$foto) {
            return;
        }

        if ($foto->id_user != auth()->id() && !auth()->user()?->hasRole('Superadmin')) {
            $this->dispatch('swal',
                icon: 'error',
                title: 'Akses Ditolak',
                text: 'Anda tidak berhak menghapus galeri foto milik pengguna lain.'
            );
            return;
        }

        $this->fotoService->hapusAlbum((int) $id_foto);

        $this->dispatch('foto-refresh');
        $this->dispatch('swal',
            icon: 'success',
            title: 'Berhasil',
            text: 'Data galeri foto berhasil dihapus.'
        );
    }

    public function render()
    {
        return view('livewire.admin.foto.delete');
    }
}
