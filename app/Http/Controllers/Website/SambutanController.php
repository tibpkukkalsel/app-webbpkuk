<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Sambutan;
use App\Models\Tentang;
use App\Models\Identitas;

class SambutanController extends Controller
{
    public function view()
    {
        $sambutanList = Sambutan::where('is_active', true)->orderBy('urutan')->get();
        $tentang = Tentang::orderBy('id_tentang')->get();
        $identitas = Identitas::all();

        return view('websites.profile.sambutan.view', compact('sambutanList', 'tentang', 'identitas'));
    }
}

