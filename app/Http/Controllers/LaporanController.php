<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Halaman laporan semua aspirasi
     */
    public function index()
    {
        $aspirasi = Aspirasi::with([
            'inputAspirasi.siswa',
            'kategori',
            'feedback'
        ])->orderBy('created_at', 'desc')->get();

        return view('admin.laporan', compact('aspirasi'));
    }

    /**
     * DOWNLOAD PDF LANGSUNG (TANPA VIEW / TANPA TAMPILAN) - SATU ASPIRASI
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

        if ($item->feedback->count()) {
            foreach ($item->feedback as $fb) {
                $html .= '<p>- '.$fb->isi.' ('.($fb->user->name ?? 'Admin').')</p>';
            }
        } else {
            $html .= '<p>Belum ada feedback</p>';
        }

        $pdf = Pdf::loadHTML($html)->setPaper('A4', 'portrait');

        // 🔥 LANGSUNG DOWNLOAD
        return $pdf->download('laporan-aspirasi-'.$item->id.'.pdf');
    }

    /**
     * DOWNLOAD PDF SEMUA ASPIRASI
     */
    public function exportAllPdf()
    {
        $aspirasi = Aspirasi::with([
            'inputAspirasi.siswa',
            'kategori',
            'feedback.user'
        ])->orderBy('created_at', 'desc')->get();

        $html = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                h1 { text-align: center; color: #2c3e50; margin-bottom: 30px; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                th { background-color: #2c3e50; color: white; padding: 10px; text-align: left; }
                td { padding: 10px; border-bottom: 1px solid #ddd; vertical-align: top; }
                tr:hover { background-color: #f5f5f5; }
                .status-menunggu { color: #856404; background-color: #fff3cd; padding: 3px 8px; border-radius: 4px; }
                .status-proses { color: #004085; background-color: #cce5ff; padding: 3px 8px; border-radius: 4px; }
                .status-selesai { color: #155724; background-color: #d4edda; padding: 3px 8px; border-radius: 4px; }
                .footer { margin-top: 30px; text-align: right; font-size: 12px; color: #6c757d; }
            </style>
        </head>
        <body>
            <h1>LAPORAN SEMUA ASPIRASI SISWA</h1>
            <p style="text-align: right;">Tanggal: '.date('d/m/Y H:i').'</p>
            <p style="text-align: right;">Total Aspirasi: '.$aspirasi->count().'</p>
            <hr>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Aspirasi</th>
                        <th>Status</th>
                        <th>Feedback</th>
                    </tr>
                </thead>
                <tbody>
        ';

        foreach ($aspirasi as $index => $item) {
            $feedbackText = '';
            if ($item->feedback->count()) {
                foreach ($item->feedback as $fb) {
                    $feedbackText .= '- '.$fb->isi.' ('.($fb->user->name ?? 'Admin').')<br>';
                }
            } else {
                $feedbackText = 'Belum ada feedback';
            }

            $statusClass = '';
            if ($item->status == 'menunggu') $statusClass = 'status-menunggu';
            elseif ($item->status == 'proses') $statusClass = 'status-proses';
            elseif ($item->status == 'selesai') $statusClass = 'status-selesai';

            $html .= '
                    <tr>
                        <td>'.($index + 1).'</td>
                        <td>'.($item->inputAspirasi->nisn ?? '-').'</td>
                        <td>'.($item->inputAspirasi->siswa->nama ?? '-').'</td>
                        <td>'.($item->kategori->nama_kategori ?? '-').'</td>
                        <td>'.nl2br($item->aspirasi).'</td>
                        <td><span class="'.$statusClass.'">'.strtoupper($item->status).'</span></td>
                        <td>'.$feedbackText.'</td>
                    </tr>
            ';
        }

        $html .= '
                </tbody>
            </table>
            
            <div class="footer">
                <p>Dicetak pada: '.date('d/m/Y H:i:s').'</p>
                <p>© '.date('Y').' Sistem Aspirasi Siswa</p>
            </div>
        </body>
        </html>
        ';

        $pdf = Pdf::loadHTML($html)->setPaper('A4', 'landscape');

        // LANGSUNG DOWNLOAD
        return $pdf->download('laporan-semua-aspirasi-'.date('Y-m-d').'.pdf');
    }
}