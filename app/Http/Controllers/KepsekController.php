<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;

class KepsekController extends Controller
{
    public function index()
    {
        $aspirasi = Aspirasi::latest()->get();

        return view('kepsek.dashboard', compact('aspirasi'));
    }
}
