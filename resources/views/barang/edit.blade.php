@extends('layouts.app')

@section('header', 'Edit Data Barang')

@section('content')
<div class="container mx-auto max-w-3xl">
    <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">
        <div class="bg-blue-700 px-6 py-4">
            <h3 class="text-white font-bold">Perbarui Informasi ATK</h3>
        </div>

        <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            @method('PUT')
            
            <div class="flex items-center space-x-6 bg-gray-50 p-4 rounded-xl">
                <div class="shrink-0">
                    @if($barang->gambar)
                        <img class="h-24 w-24 object-cover rounded-lg shadow-sm border-2 border-white" src="{{ asset('storage/barang/' . $barang->gambar) }}">
                    @endif
                </div>
                <label class="block">
                    <span class="text-sm font-bold text-gray-700">Ubah Foto Barang</span>
                    <input type="file" name="gambar" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Nama Barang</label>
                    <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" required class="w-full px-4 py-2 border-2 border-gray-200 rounded-xl focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Satuan</label>
                    <select name="satuan" required class="w-full px-4 py-2 border-2 border-gray-200 rounded-xl outline-none">
                        @foreach(['Rim', 'Pack', 'Box', 'Buah'] as $satuan)
                            <option value="{{ $satuan }}" {{ $barang->satuan == $satuan ? 'selected' : '' }}>{{ $satuan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Harga Satuan (Rp)</label>
                    <input type="number" name="harga" value="{{ (int)$barang->harga }}" required class="w-full px-4 py-2 border-2 border-gray-200 rounded-xl focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Stok Minimum</label>
                    <input type="number" name="stok_minimum" value="{{ $barang->stok_minimum }}" required class="w-full px-4 py-2 border-2 border-gray-200 rounded-xl focus:border-blue-500 outline-none">
                </div>
            </div>

            <div class="mt-8 pt-5 border-t flex justify-end space-x-3">
                <a href="{{ route('barang.index') }}" class="px-6 py-2 rounded-xl text-gray-500 font-bold hover:bg-gray-100 transition">Batal</a>
                <button type="submit" class="px-8 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg transition transform active:scale-95">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection