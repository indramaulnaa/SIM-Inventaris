<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    use HasFactory;

    // Pastikan 'keterangan' ada di dalam array ini
    protected $fillable = [
        'user_id',
        'modul',
        'aksi',
        'keterangan' // <--- TAMBAHKAN BARIS INI
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}