<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Feedback extends Model
{
    protected $table = 'feedback';

    protected $fillable = [
        'id_aspirasi',
        'isi'
    ];

    public function aspirasi()
    {
        return $this->belongsTo(Aspirasi::class, 'id_aspirasi');
    }

    // 🔧 FIX ERROR PDF (WAJIB ADA)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
