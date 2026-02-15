<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    protected $table = 'aspirasi';

    protected $fillable = [
        'id_inputaspirasi',
        'id_kategori',
        'aspirasi',
        'status',
        'tgl_aspirasi',
        'id_user',
    ];

    protected $dates = ['tgl_aspirasi'];

   public function inputAspirasi()
{
    return $this->belongsTo(
        InputAspirasi::class,
        'id_inputaspirasi',
        'id'
    );
}

public function kategori()
{
    return $this->belongsTo(
        Kategori::class,
        'id_kategori',
        'id'
    );
}
    // Relasi ke user (admin)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function feedback()
{
    return $this->hasMany(Feedback::class, 'id_aspirasi');
}


}
