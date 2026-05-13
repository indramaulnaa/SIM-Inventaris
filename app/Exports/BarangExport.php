<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BarangExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Barang::orderBy('nama_barang', 'asc')->get();
    }

    // Mengatur Judul Kolom Excel
    public function headings(): array
    {
        return ['NO', 'KODE BARANG', 'NAMA BARANG', 'SATUAN', 'HARGA SATUAN', 'STOK AKHIR', 'TOTAL NILAI (RP)'];
    }

    // Memetakan Data ke dalam Kolom
    public function map($barang): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            'ATK-' . str_pad($barang->id, 4, '0', STR_PAD_LEFT),
            $barang->nama_barang,
            $barang->satuan,
            $barang->harga,
            $barang->stok,
            $barang->stok * $barang->harga,
        ];
    }
}