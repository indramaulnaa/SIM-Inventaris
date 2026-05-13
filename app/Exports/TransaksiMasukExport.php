<?php

namespace App\Exports;

use App\Models\TransaksiMasuk;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class TransaksiMasukExport implements FromQuery, WithHeadings, WithMapping
{
    protected $tgl_mulai;
    protected $tgl_selesai;

    // Menerima filter tanggal dari Controller
    public function __construct($tgl_mulai, $tgl_selesai)
    {
        $this->tgl_mulai = $tgl_mulai;
        $this->tgl_selesai = $tgl_selesai;
    }

    public function query()
    {
        $query = TransaksiMasuk::query()->with('barang')->latest();
        if ($this->tgl_mulai && $this->tgl_selesai) {
            $query->whereBetween('tanggal_masuk', [$this->tgl_mulai, $this->tgl_selesai]);
        }
        return $query;
    }

    public function headings(): array
    {
        return ['NO', 'TANGGAL MASUK', 'NAMA BARANG', 'JML MASUK', 'KETERANGAN / SUMBER'];
    }

    public function map($transaksi): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            Carbon::parse($transaksi->tanggal_masuk)->format('d/m/Y'),
            $transaksi->barang ? $transaksi->barang->nama_barang : 'Barang Dihapus',
            $transaksi->jumlah_masuk,
            $transaksi->keterangan ?? '-',
        ];
    }
}