<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiMasuk extends Model
{
    use HasFactory;

    protected $fillable = ['barang_id', 'jumlah_masuk', 'keterangan', 'tanggal_masuk', 'foto_nota']; // Tambahkan 'foto_nota' ke fillable

    // Relasi: Transaksi ini milik satu barang
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}