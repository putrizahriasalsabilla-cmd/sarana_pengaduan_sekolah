<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporankepsekController extends Controller
{
    /**
     * Halaman laporan semua aspirasi (KEPSEK)
     */
    public function index()
    {
        $aspirasi = Aspirasi::with([
            'inputAspirasi.siswa',
            'kategori',
            'feedback.user'
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('kepsek.laporan', compact('aspirasi'));
    }

    /**
     * Download PDF satu aspirasi
     */
    public function exportPdf($id)
    {
        $item = Aspirasi::with([
            'inputAspirasi.siswa',
            'kategori',
            'feedback.user'
        ])->findOrFail($id);

        $html = '
        <h3 style="text-align:center;">LAPORAN ASPIRASI SISWA</h3>
        <hr>

        <p><strong>NISN:</strong> '.($item->inputAspirasi->nisn ?? '-').'</p>
        <p><strong>Nama:</strong> '.($item->inputAspirasi->siswa->nama ?? '-').'</p>
        <p><strong>Kategori:</strong> '.($item->kategori->nama_kategori ?? '-').'</p>
        <p><strong>Status:</strong> '.strtoupper($item->status).'</p>

        <hr>

        <p><strong>Isi Aspirasi:</strong></p>
        <p>'.$item->aspirasi.'</p>

        <hr>

        <p><strong>Feedback Admin:</strong></p>
        ';

        if ($item->feedback->count() > 0) {
            foreach ($item->feedback as $fb) {
                $html .= '<p>- '.$fb->isi.' ('.($fb->user->name ?? 'Admin').')</p>';
            }
        } else {
            $html .= '<p>Belum ada feedback</p>';
        }

        $pdf = Pdf::loadHTML($html)->setPaper('A4', 'portrait');

        return $pdf->download('laporan-aspirasi-'.$item->id.'.pdf');
    }

    /**
     * Download PDF semua aspirasi
     */
    public function exportAllPdf()
    {
        $aspirasi = Aspirasi::with([
            'inputAspirasi.siswa',
            'kategori',
            'feedback.user'
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        $html = '
        <h3 style="text-align:center;">LAPORAN SEMUA ASPIRASI SISWA</h3>
        <hr>
        ';

        foreach ($aspirasi as $item) {
            $html .= '
            <p><strong>NISN:</strong> '.($item->inputAspirasi->nisn ?? '-').'</p>
            <p><strong>Nama:</strong> '.($item->inputAspirasi->siswa->nama ?? '-').'</p>
            <p><strong>Kategori:</strong> '.($item->kategori->nama_kategori ?? '-').'</p>
            <p><strong>Status:</strong> '.strtoupper($item->status).'</p>

            <p><strong>Isi Aspirasi:</strong></p>
            <p>'.$item->aspirasi.'</p>

            <p><strong>Feedback:</strong></p>
            ';

            if ($item->feedback->count() > 0) {
                foreach ($item->feedback as $fb) {
                    $html .= '<p>- '.$fb->isi.' ('.($fb->user->name ?? 'Admin').')</p>';
                }
            } else {
                $html .= '<p>Belum ada feedback</p>';
            }

            $html .= '<hr>';
        }

        $pdf = Pdf::loadHTML($html)->setPaper('A4', 'portrait');

        return $pdf->download('laporan-semua-aspirasi.pdf');
    }
}
