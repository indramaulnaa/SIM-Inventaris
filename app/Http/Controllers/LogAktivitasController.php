<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        // Mulai query dan ambil relasi user
        $query = LogAktivitas::with('user')->latest();

        // 1. Fitur Pencarian Teks Terpadu (SUDAH DIPERBAIKI)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                // Hanya mencari di kolom aksi, keterangan, dan nama user yang memang ada di database
                $q->where('aksi', 'like', '%' . $search . '%')
                  ->orWhere('keterangan', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($qUser) use ($search) {
                      $qUser->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // 2. Fitur Filter Modul Dropdown (Barang Masuk / Barang Keluar)
        if ($request->filled('modul')) {
            $query->where('modul', $request->modul);
        }

        // 3. Fitur Filter Rentang Tanggal
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('created_at', [
                $request->tanggal_mulai . ' 00:00:00', 
                $request->tanggal_akhir . ' 23:59:59'
            ]);
        } elseif ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        } elseif ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        // Gunakan paginate(10) agar tabel rapi dan tidak kepanjangan ke bawah
        $logs = $query->paginate(10)->withQueryString();

        // Sesuaikan dengan nama folder view Anda (log-aktivitas.index)
        return view('log-aktivitas.index', compact('logs'));
    }
}