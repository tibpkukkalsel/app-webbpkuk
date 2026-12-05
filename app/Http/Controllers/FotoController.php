<?php

namespace App\Http\Controllers;

class FotoController extends Controller
{
    public function view()
    {
        return view('admin.foto.view');
    }

    public function create()
    {
        return view('admin.foto.create');
    }

    public function edit($id)
    {
        return view('admin.foto.edit', [
            'id' => $id,
        ]);
    }
}
