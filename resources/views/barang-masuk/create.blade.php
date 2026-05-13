@extends('layouts.app')

@section('header', 'Input Barang Masuk')

@section('content')
<div class="container mx-auto max-w-4xl">
    <div class="flex flex-col md:flex-row gap-6">
        
        <div class="flex-1 bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
            <div class="bg-blue-700 px-6 py-4">
                <h3 class="text-white font-bold italic">Formulir Tambah Stok ATK</h3>
            </div>
            
            <form action="{{ route('barang-masuk.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Barang (ATK)</label>
                    <select id="barang_select" name="barang_id" required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                        <option value="" data-gambar="" data-stok="0" disabled selected>-- Pilih Barang --</option>
                        @foreach($barangs as $item)
                            <option value="{{ $item->id }}" 
                                    data-gambar="{{ $item->gambar ? asset('storage/barang/'.$item->gambar) : '' }}"
                                    data-stok="{{ $item->stok }}">
                                {{ $item->nama_barang }} ({{ $item->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Masuk</label>
                        <input type="number" name="jumlah_masuk" placeholder="0" required min="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" value="{{ date('Y-m-d') }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan / Sumber</label>
                    <input type="text" name="keterangan" placeholder="Contoh: Pengadaan Bulanan"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('barang.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600 transition">Batal</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-8 rounded-lg shadow-md transition transform hover:-translate-y-0.5">
                        Simpan Stok
                    </button>
                </div>
            </form>
        </div>

        <div class="w-full md:w-72">
            <div class="bg-white p-6 shadow-lg rounded-xl border border-gray-100 text-center">
                <h4 class="text-sm font-bold text-gray-500 uppercase mb-4 text-left">Detail Visual</h4>
                <div id="image_container" class="w-full h-48 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden mb-4">
                    <img id="preview_gambar" src="" class="hidden w-full h-full object-cover">
                    <div id="placeholder_icon" class="text-gray-300 text-center">
                        <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <p class="text-[10px] mt-2">Pilih barang untuk<br>melihat foto</p>
                    </div>
                </div>
                <div class="text-left">
                    <p class="text-xs text-gray-400">Stok Saat Ini:</p>
                    <p id="preview_stok" class="text-2xl font-bold text-gray-700">0</p>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    // Logika JavaScript untuk mendeteksi perubahan dropdown
    document.getElementById('barang_select').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const imageUrl = selectedOption.getAttribute('data-gambar');
        const currentStok = selectedOption.getAttribute('data-stok');
        
        const imgElement = document.getElementById('preview_gambar');
        const placeholder = document.getElementById('placeholder_icon');
        const stokElement = document.getElementById('preview_stok');

        // Update teks stok
        stokElement.innerText = currentStok;

        // Update gambar jika ada
        if (imageUrl) {
            imgElement.src = imageUrl;
            imgElement.classList.remove('hidden');
            placeholder.classList.add('hidden');
        } else {
            imgElement.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    });
</script>
@endsection