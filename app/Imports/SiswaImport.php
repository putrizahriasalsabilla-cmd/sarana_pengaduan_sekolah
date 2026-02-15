<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SiswaImport implements ToModel, WithHeadingRow
{
    private $importedCount = 0;
    private $skippedCount = 0;
    private $createdAccountsCount = 0;
    private $createdCredentials = [];

    public function model(array $row)
    {
        // Ambil data dari Excel
        $nisn    = isset($row['nisn']) ? trim((string)$row['nisn']) : null;
        $nama    = isset($row['nama']) ? trim($row['nama']) : null;
        $kelas   = isset($row['kelas']) ? trim($row['kelas']) : null;
        $jurusan = isset($row['jurusan']) ? trim($row['jurusan']) : null;

        // Jika ada yang kosong, skip
        if (!$nisn || !$nama || !$kelas || !$jurusan) {
            $this->skippedCount++;
            return null;
        }

        // Normalisasi
        $nisn = preg_replace('/\D/', '', $nisn); // hapus karakter aneh
        $kelas = strtoupper($kelas);
        $jurusan = strtoupper($jurusan);

        // Cek duplicate
        if (Siswa::where('nisn', $nisn)->exists()) {
            $this->skippedCount++;
            return null;
        }

        // Simpan siswa
        $siswa = Siswa::create([
            'nisn'    => $nisn,
            'nama'    => $nama,
            'kelas'   => $kelas,
            'jurusan' => $jurusan,
        ]);

        $this->importedCount++;

        // Buat akun otomatis
        if (!Pengguna::where('nisn', $nisn)->exists()) {

            $username = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $nama));

            if (strlen($username) < 3) {
                $username .= rand(100,999);
            }

            $original = $username;
            $i = 1;

            while (Pengguna::where('username', $username)->exists()) {
                $username = $original . $i;
                $i++;
            }

            Pengguna::create([
                'nisn'    => $nisn,
                'username'=> $username,
                'password'=> Hash::make($nisn),
                'nama'    => $nama,
                'role'    => 'siswa',
                'status'  => 'aktif',
            ]);

            $this->createdAccountsCount++;

            $this->createdCredentials[] = [
                'nisn' => $nisn,
                'username' => $username,
                'password' => $nisn
            ];
        }

        return $siswa;
    }

    public function getImportedCount()
    {
        return $this->importedCount;
    }

    public function getSkippedCount()
    {
        return $this->skippedCount;
    }

    public function getCreatedAccountsCount()
    {
        return $this->createdAccountsCount;
    }

    public function getCreatedCredentials()
    {
        return $this->createdCredentials;
    }
}