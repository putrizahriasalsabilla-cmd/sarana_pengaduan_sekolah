<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use App\Imports\SiswaImport;
use Maatwebsite\Excel\Facades\Excel;
Use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    /**
     * Tampilkan data siswa + search
     */
    public function index(Request $request)
    {
        $keyword = $request->search;

        $siswa = Siswa::when($keyword, function ($query) use ($keyword) {
            $query->where('nisn', 'LIKE', "%{$keyword}%")
                  ->orWhere('nama', 'LIKE', "%{$keyword}%");
        })->paginate(10);

        return view('admin.siswa', compact('siswa'));
    }

    /**
     * Simpan data siswa dan buat akun otomatis
     */
    public function store(Request $request)
    {
        $request->validate([
            'nisn'    => 'required|unique:siswa,nisn',
            'nama'    => 'required',
            'kelas'   => 'required|in:X,XI,XII',
            'jurusan' => 'required|in:RPL,FKK,BDP',
        ]);

        // Mulai transaksi
        \DB::beginTransaction();

        try {
            // 1. Simpan data siswa
            $siswa = Siswa::create([
                'nisn'    => $request->nisn,
                'nama'    => $request->nama,
                'kelas'   => $request->kelas,
                'jurusan' => $request->jurusan,
            ]);

            // 2. Cek apakah akun sudah ada
            $existingUser = User::where('nisn', $request->nisn)->first();

            if ($existingUser) {
                \DB::rollBack();
                return redirect()->back()->with('error', 'Akun dengan NISN ini sudah ada');
            }

            // 3. Buat username dari nama siswa (tanpa spasi, lowercase)
            $username = $this->generateUsername($request->nama);
            
            // 4. Password = NISN
            $password = $request->nisn;
            
            $user = User::create([
                'nisn' => $request->nisn,
                'username' => $username,
                'password' => Hash::make($password),
                'nama' => $request->nama,
                'role' => 'siswa',
                'status' => 'aktif',
            ]);

            // 5. Commit transaksi
            \DB::commit();

            // 6. Tampilkan pesan dengan credential
            return redirect()->back()->with('success', 
                'Siswa berhasil ditambahkan dan akun dibuat! ' .
                'Username: ' . $username . ' Password: ' . $password);

        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Update data siswa dan update akun jika diperlukan
     */
    public function update(Request $request, $nisn)
    {
        $request->validate([
            'nama'    => 'required',
            'kelas'   => 'required|in:X,XI,XII',
            'jurusan' => 'required|in:RPL,FKK,BDP',
        ]);

        // Mulai transaksi
        \DB::beginTransaction();

        try {
            // 1. Update data siswa
            $siswa = Siswa::findOrFail($nisn);
            $oldNama = $siswa->nama;

            $siswa->update([
                'nama'    => $request->nama,
                'kelas'   => $request->kelas,
                'jurusan' => $request->jurusan,
            ]);

            // 2. Update nama dan username di tabel pengguna jika nama berubah
            if ($oldNama !== $request->nama) {
                $user = User::where('nisn', $nisn)->first();
                if ($user) {
                    $user->update([
                        'nama' => $request->nama,
                        'username' => $this->generateUsername($request->nama)
                    ]);
                }
            }

            // 3. Commit transaksi
            \DB::commit();

            return redirect()->back()->with('success', 'Siswa berhasil diupdate');

        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Hapus data siswa dan akunnya
     */
    public function delete($nisn)
    {
        // Mulai transaksi
        \DB::beginTransaction();

        try {
            // 1. Hapus data siswa
            $siswa = Siswa::findOrFail($nisn);
            $siswa->delete();

            // 2. Hapus akun pengguna
            User::where('nisn', $nisn)->delete();

            // 3. Commit transaksi
            \DB::commit();

            return redirect()->back()->with('success', 'Siswa dan akun berhasil dihapus');

        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    /**
     * Generate username dari nama
     */
    private function generateUsername($nama)
    {
        // Hapus spasi dan karakter khusus, ubah ke lowercase
        $username = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $nama));
        
        // Jika username terlalu pendek, tambahkan angka random
        if (strlen($username) < 3) {
            $username .= rand(100, 999);
        }
        
        // Cek apakah username sudah ada
        $counter = 1;
        $originalUsername = $username;
        
        while (User::where('username', $username)->exists()) {
            $username = $originalUsername . $counter;
            $counter++;
        }
        
        return $username;
    }
}