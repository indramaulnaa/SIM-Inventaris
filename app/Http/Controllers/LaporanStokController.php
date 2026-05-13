<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Exports\BarangExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class LaporanStokController extends Controller
{
    // Menampilkan halaman Laporan Stok
    public function index()
    {
        // Mengambil semua data barang, diurutkan berdasarkan nama
        $barangs = Barang::orderBy('nama_barang', 'asc')->get();
        return view('laporan-stok.index', compact('barangs'));
    }

    // Fungsi untuk mengunduh Excel
    public function export()
    {
        return Excel::download(new BarangExport, 'Laporan_Stok_ATK_' . date('d-m-Y') . '.xlsx');
    }
}