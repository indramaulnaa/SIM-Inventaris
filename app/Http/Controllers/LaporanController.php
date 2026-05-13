<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;

// Panggil semua class Export yang baru kita buat
use App\Exports\BarangExport; 
use App\Exports\TransaksiMasukExport; 
use App\Exports\TransaksiKeluarExport; 

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Menampilkan Halaman dengan Live Preview
    public function index(Request $request)
    {
        $jenis_laporan = $request->input('jenis_laporan', 'stok');
        $tgl_mulai = $request->input('tgl_mulai');
        $tgl_selesai = $request->input('tgl_selesai');

        $dataPreview = [];

        if ($jenis_laporan == 'stok') {
            $dataPreview = Barang::orderBy('nama_barang', 'asc')->get();
        } elseif ($jenis_laporan == 'masuk') {
            $query = TransaksiMasuk::with('barang')->latest();
            if ($tgl_mulai && $tgl_selesai) {
                $query->whereBetween('tanggal_masuk', [$tgl_mulai, $tgl_selesai]);
            }
            $dataPreview = $query->get();
        } elseif ($jenis_laporan == 'keluar') {
            $query = TransaksiKeluar::with('barang')->latest();
            if ($tgl_mulai && $tgl_selesai) {
                $query->whereBetween('tanggal_keluar', [$tgl_mulai, $tgl_selesai]);
            }
            $dataPreview = $query->get();
        }

        return view('laporan.index', compact('dataPreview', 'jenis_laporan', 'tgl_mulai', 'tgl_selesai'));
    }

    // Fungsi Untuk Mengunduh File Excel Asli
    public function export(Request $request)
    {
        $request->validate([
            'jenis_laporan' => 'required',
        ]);

        $jenis = $request->jenis_laporan;
        $mulai = $request->tgl_mulai;
        $selesai = $request->tgl_selesai;

        // Panggil Export sesuai dengan pilihan jenis laporan
        if ($jenis == 'stok') {
            return Excel::download(new BarangExport, 'Laporan_Stok_ATK_' . date('d-m-Y') . '.xlsx');
        } elseif ($jenis == 'masuk') {
            return Excel::download(new TransaksiMasukExport($mulai, $selesai), 'Laporan_Barang_Masuk_' . date('d-m-Y') . '.xlsx');
        } elseif ($jenis == 'keluar') {
            return Excel::download(new TransaksiKeluarExport($mulai, $selesai), 'Laporan_Barang_Keluar_' . date('d-m-Y') . '.xlsx');
        }

        return back()->with('error', 'Jenis laporan tidak valid.');
    }
}