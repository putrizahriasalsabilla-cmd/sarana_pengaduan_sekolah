<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    protected $table = 'inputaspirasi';

    protected $fillable = [
        'nisn',
        'id_kategori',
        'lokasi',
        'keterangan',
        'tgl_input'
    ];

    // 🔗 relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    // 🔗 relasi ke siswa (INI YANG KURANG)
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nisn', 'nisn');
    }

    // accessor samarkan nisn
    public function getNisnTersamarkanAttribute()
    {
        return substr($this->nisn, 0, 3) . '***';
    }
}
