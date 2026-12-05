<?php

namespace App\Livewire\Admin\Foto;

use App\Livewire\Admin\Concerns\ManagesFotoForm;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use ManagesFotoForm;
    use WithFileUploads;

    public function render()
    {
        $kategori = $this->kategoriOptions();
        return view('livewire.admin.foto.partials.form', compact('kategori'));
    }
}
