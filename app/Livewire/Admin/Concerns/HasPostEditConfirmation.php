<?php

namespace App\Livewire\Admin\Concerns;

use App\Models\Post;

trait HasPostEditConfirmation
{
    public ?int $confirmEditPostId = null;
    public string $confirmEditJudul = '';
    public int $confirmEditStatus = 0;
    public bool $confirmEditAgreed = false;

    abstract protected function editRouteName(): string;

    protected function targetModelClass(): string
    {
        return Post::class;
    }

    /**
     * Prepare edit confirmation modal for non-Superadmin authors when editing a non-Draft item.
     */
    public function prepareEdit(int $id): void
    {
        $modelClass = $this->targetModelClass();
        $record = $modelClass::findOrFail($id);

        if ($record->id_user != auth()->id() && !auth()->user()?->hasRole('Superadmin')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Anda tidak berhak mengedit data milik pengguna lain.');
            return;
        }

        if (auth()->user()?->hasRole('Superadmin') || (int) $record->status === 0) {
            $this->redirectRoute($this->editRouteName(), $record->getKey());
            return;
        }

        $this->confirmEditPostId = (int) $record->getKey();
        $this->confirmEditJudul = (string) $record->judul;
        $this->confirmEditStatus = (int) $record->status;
        $this->confirmEditAgreed = false;
        $this->resetErrorBag('confirmEditAgreed');

        $this->dispatch('open-post-edit-confirm-modal');
    }

    /**
     * Reset edit confirmation modal state.
     */
    public function cancelConfirmEdit(): void
    {
        $this->confirmEditPostId = null;
        $this->confirmEditJudul = '';
        $this->confirmEditStatus = 0;
        $this->confirmEditAgreed = false;
        $this->resetErrorBag('confirmEditAgreed');
    }

    /**
     * Revert approved/submitted item back to Draft after author consent and redirect to edit page.
     */
    public function confirmEditToDraft(): void
    {
        if (!$this->confirmEditPostId) {
            return;
        }

        if (!$this->confirmEditAgreed) {
            $this->addError('confirmEditAgreed', 'Silakan centang pernyataan persetujuan terlebih dahulu.');
            return;
        }

        $modelClass = $this->targetModelClass();
        $record = $modelClass::findOrFail($this->confirmEditPostId);

        if ($record->id_user != auth()->id() && !auth()->user()?->hasRole('Superadmin')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Anda tidak berhak mengedit data milik pengguna lain.');
            $this->cancelConfirmEdit();
            $this->dispatch('close-post-edit-confirm-modal');
            return;
        }

        $record->update(['status' => 0]);
        $redirectId = $record->getKey();

        $this->cancelConfirmEdit();
        $this->dispatch('close-post-edit-confirm-modal');
        $this->redirectRoute($this->editRouteName(), $redirectId);
    }
}
