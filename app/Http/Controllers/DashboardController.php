<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ... (Data statistik atas dan tabel limit tetap sama) ...
        $total_barang = Barang::count();
        $total_transaksi_masuk = TransaksiMasuk::count();
        $total_transaksi_keluar = TransaksiKeluar::count();
        $stok_menipis_count = Barang::whereColumn('stok', '<=', 'stok_minimum')->count();

        $barang_minimum = Barang::whereColumn('stok', '<=', 'stok_minimum')
                                ->orderBy('stok', 'asc')
                                ->get();

        // 3. Data Grafik (12 Bulan Terakhir)
        $labels = [];
        $data_masuk = [];
        $data_keluar = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $labels[] = $month->translatedFormat('F'); // Nama bulan lengkap (Januari, Februari, dst)
            
            $data_masuk[] = TransaksiMasuk::whereMonth('tanggal_masuk', $month->month)
                                        ->whereYear('tanggal_masuk', $month->year)
                                        ->count();

            $data_keluar[] = TransaksiKeluar::whereMonth('tanggal_keluar', $month->month)
                                        ->whereYear('tanggal_keluar', $month->year)
                                        ->count();
        }

        return view('dashboard.index', compact(
            'total_barang', 
            'total_transaksi_masuk', 
            'total_transaksi_keluar', 
            'stok_menipis_count',
            'barang_minimum',
            'labels',
            'data_masuk',
            'data_keluar'
        ));
    }
}