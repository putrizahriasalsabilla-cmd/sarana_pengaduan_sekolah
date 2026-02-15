<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\InputAspirasi;
use App\Models\Kategori;
use App\Models\Aspirasi;
use Illuminate\Http\Request;

class InputAspirasiController extends Controller
{
    public function index()
    {
        // Kalau belum login → redirect ke login
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Kalau login tapi bukan siswa
        if (!$user->siswa) {
            abort(403, 'Akun ini bukan akun siswa');
        }

        $siswa = $user->siswa;
        $kategori = Kategori::all();
        $aspirasi = InputAspirasi::latest()->get();

        return view('siswa.inputaspirasi', compact(
            'siswa',
            'kategori',
            'aspirasi'
        ));
    }

    /**
     * 💾 SIMPAN ASPIRASI SISWA
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'nisn' => 'required',
            'id_kategori' => 'required',
            'lokasi' => 'required',
            'keterangan' => 'required',
        ]);

        // 1️⃣ Simpan ke inputaspirasi
        $input = InputAspirasi::create([
            'nisn' => $request->nisn,
            'id_kategori' => $request->id_kategori,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
            'tgl_input' => now(),
        ]);

        // 2️⃣ Simpan ke tabel aspirasi
        Aspirasi::create([
            'id_inputaspirasi' => $input->id,
            'id_kategori' => $input->id_kategori,
            'aspirasi' => $input->keterangan,
            'tgl_aspirasi' => now(),
            'status' => 'menunggu',
        ]);

        return redirect()->back()
            ->with('success', 'Aspirasi berhasil dikirim dan sedang menunggu diproses');
    }
}