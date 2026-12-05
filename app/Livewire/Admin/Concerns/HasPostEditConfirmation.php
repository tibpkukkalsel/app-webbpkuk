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

    /**
     * Prepare edit confirmation modal for non-Superadmin authors when editing a non-Draft post.
     */
    public function prepareEdit(int $id): void
    {
        $post = Post::findOrFail($id);

        if ($post->id_user != auth()->id() && !auth()->user()?->hasRole('Superadmin')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Anda tidak berhak mengedit postingan milik pengguna lain.');
            return;
        }

        if (auth()->user()?->hasRole('Superadmin') || (int) $post->status === 0) {
            $this->redirectRoute($this->editRouteName(), $post->id_post);
            return;
        }

        $this->confirmEditPostId = (int) $post->id_post;
        $this->confirmEditJudul = (string) $post->judul;
        $this->confirmEditStatus = (int) $post->status;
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
     * Revert approved/submitted post back to Draft after author consent and redirect to edit page.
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

        $post = Post::findOrFail($this->confirmEditPostId);

        if ($post->id_user != auth()->id() && !auth()->user()?->hasRole('Superadmin')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Anda tidak berhak mengedit postingan milik pengguna lain.');
            $this->cancelConfirmEdit();
            $this->dispatch('close-post-edit-confirm-modal');
            return;
        }

        $post->update(['status' => 0]);
        $redirectId = $post->id_post;

        $this->cancelConfirmEdit();
        $this->dispatch('close-post-edit-confirm-modal');
        $this->redirectRoute($this->editRouteName(), $redirectId);
    }
}
