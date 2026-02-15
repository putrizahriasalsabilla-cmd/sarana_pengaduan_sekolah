<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori; // tambahkan ini
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $aspirasi = Aspirasi::latest()->get();
        $kategori = Kategori::all(); // tambahkan ini

        return view('landing', compact('aspirasi', 'kategori'));
    }
}
