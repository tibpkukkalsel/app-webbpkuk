<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsersController extends Controller
{
    public function view(){

        $users = User::with(['roles', 'pegawai'])->get();
        $roles = Role::all();
        $pegawai = Pegawai::orderBy('nama', 'asc')->get();

        return view('admin.pengguna.view', compact('users', 'roles', 'pegawai'));

    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8',
            'role'       => 'required|exists:roles,name',
            'id_pegawai' => 'nullable|exists:pegawai,id_pegawai',
        ]);

        try {

            DB::beginTransaction();

            $user = User::create([
                'name'       => $request->name,
                'email'      => $request->email,
                'password'   => Hash::make($request->password),
                'id_pegawai' => $request->id_pegawai ?: null,
            ]);

            $user->assignRole($request->role);

            DB::commit();

            return back()->with('success', 'Data berhasil disimpan.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('warning', 'Data gagal disimpan.');
        }
    }

    public function edit(Request $request){

        $id = $request->id;
        $id = Crypt::decrypt($id);

        $users = User::where('id', $id)->first();
        $roles = Role::all();
        $pegawai = Pegawai::orderBy('nama', 'asc')->get();

        return view('admin.pengguna.edit', compact('users', 'roles', 'pegawai'));

    }

    public function update(Request $request){

        $id         = $request->id;
        $id         = Crypt::decrypt($id);
        $nama       = $request->nama;
        $email      = $request->email;
        $password   = $request->password;
        $id_pegawai = $request->id_pegawai ?: null;

        $data = [
            'name'       => $nama,
            'email'      => $email,
            'id_pegawai' => $id_pegawai,
        ];

        if ($password != null){
            $data['password'] = Hash::make($password);
        }

        $user = User::where('id', $id)->first();
        $oldRole = $user->getRoleNames()->first();
        $update = $user->update($data);

        if ($request->has('role') && $request->role != '') {
            $user->syncRoles($request->role);
            if ($oldRole !== $request->role) {
                \App\Models\AdminActivityLog::record(
                    module: 'Pengguna',
                    action: 'Edit',
                    description: "Mengubah role pengguna {$user->name} ({$user->email}) dari '{$oldRole}' menjadi '{$request->role}'.",
                    subject: $user,
                    subjectLabel: "{$user->name} ({$user->email})",
                    oldValues: ['role' => $oldRole],
                    newValues: ['role' => $request->role]
                );
            }
        }

        if ($update) {
            return Redirect::back()->with(['success' => 'Data Berhasil Diubah']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Diubah']);
        }
        
    }

    public function delete(Request $request)
    {
        $id = Crypt::decrypt($request->id);

        $user = User::find($id);
        $delete = $user ? $user->delete() : false;

        if ($delete) {
            return Redirect::back()->with(['success' => 'Data Berhasil Dihapus']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Dihapus']);
        }
    }
}
