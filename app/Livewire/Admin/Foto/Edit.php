<?php

namespace App\Livewire\Admin\Foto;

use App\Livewire\Admin\Concerns\ManagesFotoForm;
use App\Models\Foto;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use ManagesFotoForm;
    use WithFileUploads;

    public function mount($id): void
    {
        $foto = Foto::with('items')->findOrFail($id);

        $this->isReadOnly = ($foto->id_user != auth()->id() && !auth()->user()->hasRole('Superadmin'));

        $this->fotoId = (int) $foto->id_foto;
        $this->judul = (string) $foto->judul;
        $this->existingThumbnail = $foto->thumbnail ?: null;
        $this->id_kategori = (string) $foto->id_kategori;
        $this->status = (string) $foto->status;

        $this->syncExistingItems($foto);
    }

    public function render()
    {
        $kategori = $this->kategoriOptions();
        return view('livewire.admin.foto.partials.form', compact('kategori'));
    }
}
