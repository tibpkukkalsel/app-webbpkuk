<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Display the admin user's profile edit page.
     */
    public function editAdmin(Request $request): View
    {
        $user = $request->user()->load('pegawai');
        return view('admin.profil.index', compact('user'));
    }

    /**
     * Update the admin user's profile information and photo.
     */
    public function updateAdmin(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'foto'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique'   => 'Alamat email ini sudah digunakan pengguna lain.',
            'foto.image'     => 'File harus berupa gambar.',
            'foto.mimes'     => 'Format gambar harus JPG, PNG, atau WEBP.',
            'foto.max'       => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();

            // Store in storage/app/public/user
            $file->storeAs('user', $filename, 'public');

            // Remove old user photo if exists
            if ($user->foto && file_exists(public_path('storage/user/' . $user->foto))) {
                @unlink(public_path('storage/user/' . $user->foto));
            }

            $user->foto = $filename;

            // If user is linked to Pegawai, sync photo to Pegawai record
            if ($user->pegawai) {
                // Also store copy in storage/app/public/pegawai for consistency
                $file->storeAs('pegawai', $filename, 'public');

                if ($user->pegawai->foto && file_exists(public_path('storage/pegawai/' . $user->pegawai->foto))) {
                    @unlink(public_path('storage/pegawai/' . $user->pegawai->foto));
                }

                $user->pegawai->foto = $filename;
                $user->pegawai->save();
            }
        }

        $user->save();

        return redirect()->back()->with('swal_success', 'Informasi profil dan foto berhasil diperbarui.');
    }

    /**
     * Update the admin user's password.
     */
    public function updatePasswordAdmin(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required'         => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.required'                 => 'Password baru wajib diisi.',
            'password.min'                      => 'Password baru minimal 8 karakter.',
            'password.confirmed'                => 'Konfirmasi password baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return redirect()->back()->with('swal_success', 'Password berhasil diubah.');
    }

    /**
     * Instantly update the admin user's profile photo via AJAX.
     */
    public function updateFotoAdmin(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.required' => 'Wajib memilih foto.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format gambar harus JPG, PNG, atau WEBP.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();

            // Store in storage/app/public/user
            $file->storeAs('user', $filename, 'public');

            // Remove old user photo if exists
            if ($user->foto && file_exists(public_path('storage/user/' . $user->foto))) {
                @unlink(public_path('storage/user/' . $user->foto));
            }

            $user->foto = $filename;

            // If user is linked to Pegawai, sync photo to Pegawai record
            if ($user->pegawai) {
                $file->storeAs('pegawai', $filename, 'public');

                if ($user->pegawai->foto && file_exists(public_path('storage/pegawai/' . $user->pegawai->foto))) {
                    @unlink(public_path('storage/pegawai/' . $user->pegawai->foto));
                }

                $user->pegawai->foto = $filename;
                $user->pegawai->save();
                $newUrl = asset('storage/pegawai/' . $filename);
            } else {
                $newUrl = asset('storage/user/' . $filename);
            }

            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil disimpan!',
                'new_url' => $newUrl . '?v=' . time(),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengunggah foto.',
        ], 400);
    }
}
