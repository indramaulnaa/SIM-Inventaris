<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiMasuk;
use App\Models\LogAktivitas; // Memastikan LogAktivitas bisa digunakan
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Memanggil fungsi Database Transaction

class TransaksiMasukController extends Controller
{
    // Menampilkan Halaman Utama (Tabel + Popup)
    public function index(Request $request)
    {
        $query = TransaksiMasuk::with('barang');

        // 1. Fitur Pencarian (Cari nama barang atau keterangan)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('barang', function($qBarang) use ($search) {
                    $qBarang->where('nama_barang', 'like', '%' . $search . '%');
                })->orWhere('keterangan', 'like', '%' . $search . '%');
            });
        }

        // 2. Fitur Filter Rentang Tanggal
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_masuk', [$request->tanggal_mulai, $request->tanggal_akhir]);
        } elseif ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_masuk', '>=', $request->tanggal_mulai);
        } elseif ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_masuk', '<=', $request->tanggal_akhir);
        }

        $transaksi_masuk = $query->latest()->get();
        $barangs = Barang::orderBy('nama_barang', 'asc')->get();

        return view('barang-masuk.index', compact('transaksi_masuk', 'barangs'));
    }

    // Fungsi simpan data
    public function store(Request $request)
    {
        // 1. Validasi Input (Termasuk batas ukuran file nota 2MB)
        $request->validate([
            'barang_id' => 'required|exists:barangs,id', // Tambahan exists untuk validasi berlapis
            'jumlah_masuk' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
            'foto_nota' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048', // Batas 2MB
        ]);

        $data = $request->all();

        // Membuka Database Transaction (Mencegah data setengah tersimpan jika terjadi error)
        DB::beginTransaction();
        try {
            // 2. Proses Upload Gambar Nota Jika Ada
            if ($request->hasFile('foto_nota')) {
                $file = $request->file('foto_nota');
                // Membuat nama unik dan membersihkan spasi dari nama asli file
                $nama_file = time() . "_nota_" . str_replace(' ', '_', $file->getClientOriginalName());
                // Memindahkan file ke folder public/storage/nota
                $file->move(public_path('storage/nota'), $nama_file);
                // Menyimpan nama file ke dalam array data untuk database
                $data['foto_nota'] = $nama_file;
            }

            // 3. Simpan data transaksi ke database
            TransaksiMasuk::create($data);

            // 4. Update Stok di tabel Barang
            $barang = Barang::findOrFail($request->barang_id);
            $barang->increment('stok', $request->jumlah_masuk); // Menggunakan increment (cara bersih menambah nilai)

            // 5. Catat Log Aktivitas (Memisahkan Aksi dan Keterangan)
            if(class_exists('\App\Models\LogAktivitas')) {
                LogAktivitas::create([
                    'user_id' => auth()->id(),
                    'modul'   => 'Barang Masuk',
                    'aksi'    => 'Menambahkan stok ' . $request->jumlah_masuk . ' ' . $barang->satuan . ' ' . $barang->nama_barang,
                    'keterangan' => $request->keterangan ?? 'Tidak ada keterangan tambahan'
                ]);
            }

            // Menyimpan seluruh perubahan ke database
            DB::commit();

            return redirect()->route('barang-masuk.index')->with('success', 'Barang masuk beserta nota berhasil dicatat!');

        } catch (\Exception $e) {
            // Jika ada error (file gagal pindah, dsb), batalkan semua proses
            DB::rollBack();
            // Kita lemparkan pesan errornya ke tampilan index
            return back()->withErrors(['sistem' => 'Terjadi kesalahan sistem: ' . $e->getMessage()])->withInput();
        }
    }
}