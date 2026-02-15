<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Aspirasi;

class AdminController extends Controller
{
    /**
     * Halaman Dashboard Admin
     */
    public function dashboard()
    {
        // Ambil jumlah siswa
        $jumlahSiswa = Siswa::count();

        // Ambil jumlah aspirasi
        $jumlahAspirasi = Aspirasi::count();

        // Ambil semua data aspirasi (untuk ditampilkan di blade)
        $aspirasi = Aspirasi::latest()->get();

        // Kirim semua data ke view
        return view('admin.index', compact(
            'jumlahSiswa',
            'jumlahAspirasi',
            'aspirasi'
        ));
    }

    /**
     * Index (arah ke dashboard)
     */
    public function index()
    {
        return $this->dashboard();
    }
}
