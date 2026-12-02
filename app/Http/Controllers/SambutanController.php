<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SambutanController extends Controller
{
    public function view()
    {
        return view('admin.profile.sambutan.view');
    }
}

