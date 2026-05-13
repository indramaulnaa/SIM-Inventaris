@extends('layouts.app')

@section('header', 'Laporan Ketersediaan Stok')

@section('content')
<div class="container mx-auto">
    
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Rekapitulasi Stok ATK</h2>
            <p class="text-gray-500 text-sm mt-1">Data terkini ketersediaan Alat Tulis Kantor di Gudang Dinas Kesehatan.</p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-3">
            <a href="{{ route('laporan-stok.export') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition flex items-center transform hover:scale-105">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Cetak ke Excel
            </a>
            <button onclick="window.print()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded-lg shadow-sm transition border border-gray-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            </button>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-gray-800 text-white">
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider">No</th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider">Kode / ID</th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider">Nama Barang</th>
                        <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider">Satuan</th>
                        <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider">Batas Min.</th>
                        <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider">Stok Akhir</th>
                        <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $index => $item)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="px-5 py-4 text-sm text-gray-700">{{ $index + 1 }}</td>
                        <td class="px-5 py-4 text-sm text-gray-500 font-mono">ATK-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-5 py-4 text-sm font-bold text-gray-800">{{ $item->nama_barang }}</td>
                        <td class="px-5 py-4 text-sm text-gray-600 text-center">{{ $item->satuan }}</td>
                        <td class="px-5 py-4 text-sm text-gray-600 text-center">{{ $item->stok_minimum }}</td>
                        <td class="px-5 py-4 text-sm text-center font-bold text-lg {{ $item->stok <= $item->stok_minimum ? 'text-red-600' : 'text-green-600' }}">
                            {{ $item->stok }}
                        </td>
                        <td class="px-5 py-4 text-sm text-center">
                            @if($item->stok <= 0)
                                <span class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs font-bold">Habis</span>
                            @elseif($item->stok <= $item->stok_minimum)
                                <span class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs font-bold">Kritis</span>
                            @else
                                <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs font-bold">Aman</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-gray-400 font-medium">Belum ada data barang di sistem.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 text-xs text-gray-500 flex justify-between">
            <span>Total Item: <span class="font-bold">{{ $barangs->count() }} Jenis Barang</span></span>
            <span>Data diambil pada: {{ date('d M Y, H:i') }}</span>
        </div>
    </div>
</div>

<style>
    @media print {
        aside, header, .flex-space-x-3 { display: none !important; }
        body, main { background-color: white !important; margin: 0; padding: 0; }
        .container { max-width: 100% !important; width: 100% !important; }
        .shadow-sm, .shadow-md { box-shadow: none !important; }
        .border { border: 1px solid #000 !important; }
    }
</style>
@endsection