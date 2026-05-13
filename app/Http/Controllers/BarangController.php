<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BarangController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = \App\Models\Barang::query();

        // 1. Fitur Pencarian (Sudah diperbaiki, tanpa kolom keterangan)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_barang', 'like', '%' . $search . '%');
        }

        // 2. Fitur Filter Stok
        $kritis = $request->kritis == 'true';
        $aman = $request->aman == 'true';

        if ($kritis && !$aman) {
            $query->whereColumn('stok', '<=', 'stok_minimum');
        } elseif ($aman && !$kritis) {
            $query->whereColumn('stok', '>', 'stok_minimum');
        }

        $barangs = $query->orderBy('nama_barang', 'asc')->get();

        // 3. Kalkulasi Total Nilai Aset
        $total_nilai_aset = \App\Models\Barang::selectRaw('SUM(stok * harga) as total')->value('total');

        return view('barang.index', compact('barangs', 'total_nilai_aset'));
    }

    // Fungsi Baru: Export ke CSV/Excel
    public function export()
    {
        $barangs = \App\Models\Barang::orderBy('nama_barang', 'asc')->get();
        $filename = "Data_Inventaris_" . date('Y-m-d_H-i') . ".csv";
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($barangs) {
            $file = fopen('php://output', 'w');
            // Header Kolom Excel
            fputcsv($file, ['No', 'Nama Barang', 'Satuan', 'Stok Tersedia', 'Stok Minimum', 'Harga Satuan', 'Total Nilai']);
            
            $no = 1;
            foreach ($barangs as $item) {
                fputcsv($file, [
                    $no++, 
                    $item->nama_barang, 
                    $item->satuan, 
                    $item->stok, 
                    $item->stok_minimum, 
                    $item->harga, 
                    ($item->stok * $item->harga)
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('storage/barang'), $nama_file);
            $data['gambar'] = $nama_file;
        }

        Barang::create($data);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required',
            'stok_minimum' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($barang->gambar && File::exists(public_path('storage/barang/' . $barang->gambar))) {
                File::delete(public_path('storage/barang/' . $barang->gambar));
            }

            $file = $request->file('gambar');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('storage/barang'), $nama_file);
            $data['gambar'] = $nama_file;
        }

        $barang->update($data);
        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        
        // Hapus file gambar secara fisik
        if ($barang->gambar && File::exists(public_path('storage/barang/' . $barang->gambar))) {
            File::delete(public_path('storage/barang/' . $barang->gambar));
        }

        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus dari sistem.');
    }
}