<?php

namespace App\Livewire\Admin\Profile\Sambutan;

use App\Models\Sambutan;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Table extends Component
{
    use WithFileUploads;

    public $id_sambutan;
    public $kategori;
    public $judul;
    public $nama_pejabat;
    public $jabatan;
    public $nip;
    public $kutipan;
    public $isi;
    public $is_active = true;
    public $foto;
    public $fotoLama;

    public $search = '';

    protected $rules = [
        'judul' => 'required|string|max:255',
        'nama_pejabat' => 'required|string|max:255',
        'jabatan' => 'required|string|max:255',
        'nip' => 'nullable|string|max:50',
        'kutipan' => 'nullable|string|max:500',
        'isi' => 'required|string',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
    ];

    protected $messages = [
        'judul.required' => 'Judul sambutan wajib diisi.',
        'nama_pejabat.required' => 'Nama pejabat wajib diisi.',
        'jabatan.required' => 'Jabatan pejabat wajib diisi.',
        'isi.required' => 'Isi naskah sambutan wajib diisi.',
        'foto.image' => 'File harus berupa gambar.',
        'foto.mimes' => 'Format foto yang didukung: JPG, JPEG, PNG, WEBP.',
        'foto.max' => 'Ukuran foto maksimal 3MB.',
    ];

    public function edit($id)
    {
        $data = Sambutan::findOrFail($id);

        $this->id_sambutan = $data->id_sambutan;
        $this->kategori = $data->kategori;
        $this->judul = $data->judul;
        $this->nama_pejabat = $data->nama_pejabat;
        $this->jabatan = $data->jabatan;
        $this->nip = $data->nip;
        $this->kutipan = $data->kutipan;
        $this->isi = $data->isi;
        $this->is_active = (bool) $data->is_active;
        $this->fotoLama = $data->foto;
        $this->foto = null;

        $this->resetErrorBag();
        $this->dispatch('open-modal-edit');
    }

    public function simpan()
    {
        $this->validate();

        $data = Sambutan::findOrFail($this->id_sambutan);

        $fotoNama = $data->foto;

        if ($this->foto) {
            // Hapus foto lama jika ada
            if ($fotoNama && Storage::disk('public')->exists('sambutan/' . $fotoNama)) {
                Storage::disk('public')->delete('sambutan/' . $fotoNama);
            }

            $fotoNama = time() . '_' . uniqid() . '.' . $this->foto->getClientOriginalExtension();
            $this->foto->storeAs('sambutan', $fotoNama, 'public');
        }

        $data->update([
            'judul' => $this->judul,
            'nama_pejabat' => $this->nama_pejabat,
            'jabatan' => $this->jabatan,
            'nip' => $this->nip ?: null,
            'kutipan' => $this->kutipan ?: null,
            'isi' => $this->isi,
            'foto' => $fotoNama,
            'is_active' => $this->is_active,
        ]);

        $this->dispatch('close-modal-edit');
        $this->dispatch('swal', icon: 'success', title: 'Berhasil', text: 'Data sambutan pimpinan berhasil diperbarui.');
    }

    public function hapusFoto($id)
    {
        $data = Sambutan::findOrFail($id);

        if ($data->foto && Storage::disk('public')->exists('sambutan/' . $data->foto)) {
            Storage::disk('public')->delete('sambutan/' . $data->foto);
        }

        $data->update(['foto' => null]);
        $this->fotoLama = null;

        $this->dispatch('swal', icon: 'success', title: 'Berhasil', text: 'Foto resmi berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        $data = Sambutan::findOrFail($id);
        $data->update(['is_active' => !$data->is_active]);

        $statusText = $data->is_active ? 'diaktifkan' : 'dinonaktifkan';
        $this->dispatch('swal', icon: 'success', title: 'Status Diperbarui', text: "Sambutan {$data->nama_pejabat} berhasil {$statusText}.");
    }

    public function render()
    {
        $sambutanList = Sambutan::orderBy('urutan')->get();

        return view('livewire.admin.profile.sambutan.table', [
            'sambutanList' => $sambutanList
        ]);
    }
}

