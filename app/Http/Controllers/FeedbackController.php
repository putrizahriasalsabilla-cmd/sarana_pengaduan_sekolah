<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    /**
     * Halaman list aspirasi sedang diproses
     */
    public function index()
    {
        $aspirasi = Aspirasi::with([
                'inputAspirasi.siswa',
                'kategori',
                'feedback'
            ])
            ->where('status', 'proses')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.aspirasi.feedback', compact('aspirasi'));
    }

    /**
     * Simpan feedback dan update status aspirasi
     */
public function store(Request $request, $id)
{
    $request->validate([
        'isi' => 'required|string',
    ]);

    $aspirasi = Aspirasi::findOrFail($id);

    // Simpan feedback
    Feedback::create([
        'id_aspirasi' => $aspirasi->id,
        'isi'         => $request->isi,
    ]);

    // ⬅️ PINDAHKAN KE RIWAYAT
    $aspirasi->update([
        'status' => 'selesai',
    ]);

    return redirect()
        ->route('admin.aspirasi.riwayat')
        ->with('success', 'Feedback berhasil dikirim dan aspirasi selesai.');
}


}
