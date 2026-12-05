<?php

namespace App\Livewire\Admin\Kontak;

use App\Mail\ReplyKontakMail;
use App\Models\Kontak;
use App\Models\KontakBalasan;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Detail extends Component
{
    public $kontakId = null;
    public $kontak = null;
    public $subjek_balasan = '';
    public $pesan_balasan = '';
    public $isSending = false;
    public $latestSavedBalasanId = null;

    protected $listeners = [
        'open-detail-kontak' => 'loadKontak',
        'kontak-refresh' => '$refresh',
    ];

    public function loadKontak($id)
    {
        if ((int) $this->kontakId !== (int) $id) {
            $this->latestSavedBalasanId = null;
        }

        $this->kontakId = $id;
        $this->kontak = Kontak::with(['balasan.user'])->find($id);

        if ($this->kontak) {
            if ($this->kontak->status === 'unread') {
                $this->kontak->update(['status' => 'read']);
                $this->dispatch('kontak-refresh');
            }

            $this->subjek_balasan = 'Re: ' . $this->kontak->subjek;
            $this->pesan_balasan = '';
        }
    }

    public function resetKontak()
    {
        $this->kontakId = null;
        $this->kontak = null;
        $this->subjek_balasan = '';
        $this->pesan_balasan = '';
        $this->latestSavedBalasanId = null;
    }

    /**
     * Save reply draft to database without immediately sending SMTP email,
     * allowing admin to choose between direct SMTP send or manual webmail copy.
     */
    public function saveReply()
    {
        if (!auth()->user()?->can('kontak.reply')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Anda tidak memiliki izin membalas pesan kontak.');
            return;
        }

        $this->validate([
            'subjek_balasan' => 'required|string|max:255',
            'pesan_balasan' => 'required|string|min:5',
        ], [
            'subjek_balasan.required' => 'Subjek balasan wajib diisi.',
            'pesan_balasan.required' => 'Pesan balasan tidak boleh kosong.',
            'pesan_balasan.min' => 'Pesan balasan minimal 5 karakter.',
        ]);

        if (!$this->kontak) {
            session()->flash('error', 'Pesan kontak tidak ditemukan.');
            return;
        }

        $balasan = KontakBalasan::create([
            'kontak_id' => $this->kontak->id,
            'user_id' => auth()->id(),
            'subjek_balasan' => $this->subjek_balasan,
            'pesan_balasan' => $this->pesan_balasan,
            'sent_at' => null,
        ]);

        $this->latestSavedBalasanId = $balasan->id;
        $this->loadKontak($this->kontak->id);

        session()->flash('success', 'Balasan berhasil disimpan. Silakan pilih Kirim Langsung atau Salin Tampilan Email untuk kirim manual.');
        $this->dispatch('kontak-refresh');
        $this->dispatch('swal',
            icon: 'success',
            title: 'Balasan Disimpan!',
            text: 'Pilih "Kirim Langsung" atau gunakan "Salin Tampilan Web + Buka Gmail" di kartu balasan.'
        );
    }

    /**
     * Send a saved reply directly via Laravel SMTP Mailer.
     */
    public function sendSavedReply(int $balasanId)
    {
        $balasan = $this->findAuthorizedBalasan($balasanId);
        if (!$balasan) {
            return;
        }

        try {
            $this->isSending = true;

            Mail::to($this->kontak->email)->send(new ReplyKontakMail($this->kontak, $balasan));

            $balasan->update(['sent_at' => now()]);
            $this->kontak->update(['status' => 'replied']);

            if ((int) $this->latestSavedBalasanId === (int) $balasan->id) {
                $this->latestSavedBalasanId = null;
            }

            $this->loadKontak($this->kontak->id);

            session()->flash('success', 'Balasan email berhasil dikirim ke ' . $this->kontak->email);
            $this->dispatch('kontak-refresh');
            $this->dispatch('swal',
                icon: 'success',
                title: 'Berhasil Terkirim!',
                text: 'Balasan email berhasil dikirim langsung ke ' . $this->kontak->email
            );
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan saat pengiriman email: ' . $e->getMessage());
            $this->dispatch('swal',
                icon: 'error',
                title: 'Pengiriman Gagal',
                text: 'Pengiriman SMTP gagal (' . $e->getMessage() . '). Anda dapat menggunakan opsi Salin Tampilan Web untuk kirim manual via Gmail.'
            );
        } finally {
            $this->isSending = false;
        }
    }

    /**
     * Mark a saved reply as manually sent via webmail (Gmail/Outlook).
     */
    public function markAsSentManual(int $balasanId)
    {
        $balasan = $this->findAuthorizedBalasan($balasanId);
        if (!$balasan) {
            return;
        }

        $balasan->update(['sent_at' => $balasan->sent_at ?? now()]);
        $this->kontak->update(['status' => 'replied']);

        if ((int) $this->latestSavedBalasanId === (int) $balasan->id) {
            $this->latestSavedBalasanId = null;
        }

        $this->loadKontak($this->kontak->id);

        session()->flash('success', 'Balasan ditandai sudah dikirim secara manual ke ' . $this->kontak->email);
        $this->dispatch('kontak-refresh');
        $this->dispatch('swal',
            icon: 'success',
            title: 'Terkirim Manual',
            text: 'Status balasan dan pesan telah ditandai sudah dibalas.'
        );
    }

    protected function findAuthorizedBalasan(int $balasanId): ?KontakBalasan
    {
        if (!auth()->user()?->can('kontak.reply')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Anda tidak memiliki izin membalas pesan kontak.');
            return null;
        }

        if (!$this->kontak) {
            session()->flash('error', 'Pesan kontak tidak ditemukan.');
            return null;
        }

        $balasan = KontakBalasan::where('kontak_id', $this->kontak->id)->find($balasanId);
        if (!$balasan) {
            session()->flash('error', 'Data balasan tidak ditemukan.');
            return null;
        }

        return $balasan;
    }

    public function render()
    {
        $identitas = \App\Models\Identitas::all();
        $logoPrimary = $identitas->firstWhere('nama', 'Logo Website Primary')
            ?? $identitas->firstWhere('nama', 'Logo Pemprov')
            ?? $identitas->firstWhere('nama', 'Logo Website');
        $logoPublicUrl = ($logoPrimary && file_exists(public_path('storage/header/' . $logoPrimary->keterangan)))
            ? asset('storage/header/' . $logoPrimary->keterangan)
            : null;
        $alamatText = $identitas->firstWhere('nama', 'Alamat')?->keterangan
            ?? 'Jl. Ahmad Yani KM. 18.200 Kec. Liang Anggang Kota Banjarbaru, Kalimantan Selatan';

        return view('livewire.admin.kontak.detail', compact('logoPublicUrl', 'alamatText'));
    }
}
