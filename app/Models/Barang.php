<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi data
    protected $fillable = ['nama_barang', 'satuan', 'stok', 'stok_minimum', 'gambar', 'deskripsi', 'harga', 'keterangan_harga'];

    // Relasi: Satu barang punya banyak transaksi masuk
    public function transaksiMasuk()
    {
        return $this->hasMany(TransaksiMasuk::class);
    }

    // Relasi: Satu barang punya banyak transaksi keluar
    public function transaksiKeluar()
    {
        return $this->hasMany(TransaksiKeluar::class);
    }

    public function kategori() 
    {
        return $this->belongsTo(Kategori::class);
    }
}