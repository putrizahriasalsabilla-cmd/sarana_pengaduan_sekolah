<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Feedback;

class AspirasiController extends Controller
{
    /**
     * 📌 LIST ASPIRASI MENUNGGU (ADMIN)
     */
    public function index()
    {
        $aspirasi = Aspirasi::with(['inputAspirasi.siswa', 'kategori'])
                    ->where('status', 'menunggu')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('admin.aspirasi.listaspirasi', compact('aspirasi'));
    }

    /**
     * ✅ APPROVE ASPIRASI (menunggu → proses)
     */
    public function approve($id)
    {
        $aspirasi = Aspirasi::findOrFail($id);

        $aspirasi->update([
            'status'  => 'proses',
            'id_user' => auth()->id()
        ]);

        return redirect()
            ->route('admin.aspirasi.feedback')
            ->with('success', 'Aspirasi sedang diproses.');
    }

    /**
     * 💬 LIST ASPIRASI DIPROSES (HALAMAN FEEDBACK)
     */
    public function feedback()
    {
        $aspirasi = Aspirasi::with(['inputAspirasi.siswa', 'kategori', 'feedback'])
                    ->where('status', 'proses')
                    ->orderBy('updated_at', 'desc')
                    ->get();

        return view('admin.aspirasi.feedback', compact('aspirasi'));
    }

    public function storeFeedback(Request $request, $id)
    {
        $request->validate([
            'isi'    => 'required|string',
            'status' => 'required|in:proses,selesai',
        ]);

        $aspirasi = Aspirasi::findOrFail($id);

        // Simpan feedback
        Feedback::create([
            'id_aspirasi' => $aspirasi->id,
            'isi'         => $request->isi,
        ]);

        // Update status sesuai pilihan dari form
        $aspirasi->update([
            'status'  => $request->status,
            'id_user' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.aspirasi.feedback')
            ->with('success', 'Feedback berhasil dikirim.');
    }

    /**
     * 📜 RIWAYAT ASPIRASI (status selesai)
     */
    public function riwayat()
    {
        $aspirasi = Aspirasi::with(['inputAspirasi.siswa', 'kategori', 'feedback'])
                    ->where('status', 'selesai')
                    ->orderBy('updated_at', 'desc')
                    ->get();

        return view('admin.aspirasi.riwayat', compact('aspirasi'));
    }
}
