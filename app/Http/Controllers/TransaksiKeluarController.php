<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiKeluar;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = TransaksiKeluar::with('barang');

        // 1. Fitur Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('barang', function($qBarang) use ($search) {
                    $qBarang->where('nama_barang', 'like', '%' . $search . '%');
                })->orWhere('penerima', 'like', '%' . $search . '%')
                  ->orWhere('keterangan', 'like', '%' . $search . '%');
            });
        }

        // 2. Fitur Filter Rentang Tanggal
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_keluar', [$request->tanggal_mulai, $request->tanggal_akhir]);
        } elseif ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_keluar', '>=', $request->tanggal_mulai);
        } elseif ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_keluar', '<=', $request->tanggal_akhir);
        }

        $transaksi_keluar = $query->latest()->get();
        $barangs = Barang::orderBy('nama_barang', 'asc')->get();

        return view('barang-keluar.index', compact('transaksi_keluar', 'barangs'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input dari Form
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah_keluar' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        // 2. Cari Data Barang yang dipilih
        $barang = Barang::findOrFail($request->barang_id);

        // 3. Keamanan Ganda: Pastikan stok benar-benar cukup sebelum disimpan
        if ($request->jumlah_keluar > $barang->stok) {
            return back()->with('error', 'Gagal! Jumlah keluar melebihi stok yang ada di gudang.');
        }

        DB::beginTransaction();
        try {
            // 4. SIMPAN KE TABEL TRANSAKSI KELUAR
            TransaksiKeluar::create([
                'barang_id' => $request->barang_id,
                'jumlah_keluar' => $request->jumlah_keluar,
                'tanggal_keluar' => $request->tanggal_keluar,
                'penerima' => $request->tujuan, 
                'keterangan' => $request->keterangan,
            ]);

            // 5. KURANGI STOK DI TABEL BARANG 
            $barang->decrement('stok', $request->jumlah_keluar);

            // 6. CATAT DI LOG AKTIVITAS
            if(class_exists('\App\Models\LogAktivitas')) {
                LogAktivitas::create([
                    'user_id' => auth()->id(),
                    'modul' => 'Barang Keluar',
                    'aksi' => 'Mengeluarkan ' . $request->jumlah_keluar . ' ' . $barang->satuan . ' ' . $barang->nama_barang . ' ke ' . $request->tujuan,
                    'keterangan' => $request->keterangan ?? 'Tidak ada keterangan tambahan'
                ]);
            }

            DB::commit();

            return redirect()->route('barang-keluar.index')->with('success', 'Distribusi barang berhasil dicatat dan stok telah dikurangi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan pada sistem: ' . $e->getMessage());
        }
    }

    // FUNGSI CETAK: DIUBAH MENJADI AUTO DOWNLOAD MS WORD (.DOC)
    public function cetak($id)
    {
        $transaksi = TransaksiKeluar::with('barang')->findOrFail($id);
        
        // 1. Render konten view Blade menjadi string HTML murni
        $htmlOutput = view('barang-keluar.cetak', compact('transaksi'))->render();
        
        // 2. Buat nama file dinamis agar rapi (Contoh: Tanda_Terima_umpeg_08-05-2026.doc)
        $namaPenerimaClean = str_replace([' ', '/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $transaksi->penerima);
        $fileName = "Tanda_Terima_" . $namaPenerimaClean . "_" . date('d-m-Y', strtotime($transaksi->tanggal_keluar)) . ".doc";
        
        // 3. Kembalikan response berupa file Word dengan menyisipkan Header HTTP khusus
        return response($htmlOutput)
            ->header('Content-Type', 'application/vnd.ms-word')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->header('Cache-Control', 'private, max-age=0, must-revalidate');
    }
}