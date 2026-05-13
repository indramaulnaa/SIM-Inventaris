@extends('layouts.app') 

@section('header', 'Tambah Data Barang Baru')

@section('content')
<div class="container mx-auto max-w-3xl">
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <div class="bg-green-700 px-6 py-4">
            <h3 class="text-white font-bold">Formulir Input ATK</h3>
        </div>

        <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Barang</label>
                <input type="file" name="gambar" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 transition">
                <p class="text-xs text-gray-400 mt-1">*Format: JPG, PNG (Maks. 2MB)</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 text-green-700">Nama Barang</label>
                    <input type="text" name="nama_barang" placeholder="Contoh: Kertas HVS A4" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Satuan Barang</label>
                    <select name="satuan" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none">
                        <option value="" disabled selected>Pilih Satuan...</option>
                        <option value="Rim">Rim</option>
                        <option value="Pack">Pack</option>
                        <option value="Box">Box</option>
                        <option value="Buah">Buah (Pcs)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Stok Awal</label>
                    <input type="number" name="stok" value="0" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 text-red-600">Stok Minimum (Alert)</label>
                    <input type="number" name="stok_minimum" placeholder="Contoh: 5" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none transition">
                    <p class="text-xs text-gray-400 mt-1">Sistem akan memberi peringatan jika stok di bawah angka ini.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 text-blue-700">Harga Satuan</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 font-bold">Rp</span>
                        <input type="number" name="harga" placeholder="0" required min="0"
                            class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Sumber/Keterangan Harga</label>
                    <input type="text" name="keterangan_harga" placeholder="Contoh: E-Katalog 2026"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Barang (Opsional)</label>
                <textarea name="deskripsi" rows="3" placeholder="Keterangan merk atau spesifikasi..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition"></textarea>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                <a href="{{ route('barang.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600 transition">
                    Batal
                </a>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-8 rounded-lg shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                    Simpan Data Barang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection