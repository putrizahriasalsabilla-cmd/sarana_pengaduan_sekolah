<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Tampilkan data kategori + search
     */
    public function index(Request $request)
    {
        $keyword = $request->search;

        $kategori = Kategori::when($keyword, function ($query) use ($keyword) {
            $query->where('nama_kategori', 'LIKE', "%{$keyword}%");
        })->paginate(10);

        return view('admin.kategori', compact('kategori'));
    }

    /**
     * Simpan data kategori
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Update data kategori
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required',
        ]);

        Kategori::where('id', $id)->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil diupdate');
    }

    /**
     * Hapus data kategori
     */
    public function delete($id)
    {
        Kategori::where('id', $id)->delete();

        return redirect()->back()->with('success', 'Kategori berhasil dihapus');
    }
}
