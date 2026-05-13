@extends('layouts.app')

@section('header', 'Input Barang Keluar')

@section('content')
<div class="container mx-auto max-w-2xl">
    
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 shadow-sm">
            <p class="font-bold">Peringatan</p>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 border-t-4 border-yellow-500">
        <form action="{{ route('barang-keluar.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Barang (ATK)</label>
                <select class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:border-yellow-500" name="barang_id" required>
                    <option value="" disabled selected>-- Pilih Barang --</option>
                    @foreach($barangs as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_barang }} (Sisa Stok: {{ $item->stok }} {{ $item->satuan }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Jumlah Diambil</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:border-yellow-500" type="number" name="jumlah_keluar" placeholder="Contoh: 2" min="1" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Penerima / Bidang</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:border-yellow-500" type="text" name="penerima" placeholder="Contoh: Bidang Kesmas" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Pengambilan</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:border-yellow-500" type="date" name="tanggal_keluar" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('barang.index') }}" class="text-sm text-gray-500 hover:text-gray-800 font-bold">Batal</a>
                <button class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded focus:outline-none" type="submit">Catat Pengeluaran</button>
            </div>
        </form>
    </div>
</div>
@endsection