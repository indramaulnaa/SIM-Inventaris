@extends('layouts.app')

@section('header', 'Master Data Barang')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mx-auto max-w-7xl relative z-0">
    
    @if(session('success'))
    <div data-aos="fade-down" class="bg-emerald-50 dark:bg-emerald-500/10 border-l-4 border-emerald-500 text-emerald-700 dark:text-emerald-400 p-4 mb-6 shadow-sm rounded-r-xl flex items-center transition-colors duration-300">
        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <div>
            <p class="font-bold text-sm">Berhasil!</p>
            <p class="text-sm">{{ session('success') }}</p>
        </div>
    </div>
    @endif
    
    @if(session('error') || $errors->any())
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const isDark = document.documentElement.classList.contains('dark');
            let errorMsg = '{{ session("error") }}';
            @if($errors->any())
                errorMsg = 'Periksa kembali data Anda. Pastikan gambar tidak lebih dari 2MB dan format sesuai.';
            @endif

            Swal.fire({
                icon: 'error',
                title: 'Penyimpanan Gagal!',
                text: errorMsg,
                background: isDark ? '#1e293b' : '#ffffff',
                color: isDark ? '#f8fafc' : '#1e293b',
                customClass: { popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-slate-100'), title: 'font-black text-2xl' }
            });
        });
    </script>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div data-aos="fade-right" class="bg-white dark:bg-slate-800 px-6 py-4 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-5 hover:shadow-lg dark:hover:shadow-blue-900/20 transition-all duration-300 group cursor-default">
            <div class="p-3.5 bg-gradient-to-br from-blue-500 to-cyan-400 text-white rounded-xl shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[11px] text-slate-400 dark:text-slate-500 uppercase font-black tracking-widest mb-0.5 transition-colors duration-300">Total Nilai Aset Gudang</p>
                <p class="text-2xl font-black text-slate-800 dark:text-white leading-none group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-300">Rp {{ number_format($total_nilai_aset ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>
        
        <div data-aos="fade-left">
            <button onclick="openModalTambah()" class="relative inline-flex group items-center px-6 py-3 font-bold text-white transition-all duration-300 bg-gradient-to-r from-blue-600 to-blue-500 rounded-xl hover:from-blue-700 hover:to-blue-600 shadow-lg shadow-blue-500/30 hover:shadow-xl hover:-translate-y-1">
                <span class="relative flex items-center gap-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Barang
                </span>
            </button>
        </div>
    </div>

    <div data-aos="fade-up" data-aos-delay="100" class="bg-white dark:bg-slate-800 shadow-sm hover:shadow-md transition-all duration-300 rounded-3xl overflow-hidden border border-slate-100 dark:border-slate-700">
        
        <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50 flex flex-col xl:flex-row justify-between items-center gap-4 transition-colors duration-300">
            <form action="{{ route('barang.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 items-center w-full xl:w-auto">
                <div class="relative w-full md:w-72 group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 dark:text-slate-500 group-focus-within:text-blue-500 dark:group-focus-within:text-blue-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang..." class="w-full pl-11 pr-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm font-medium text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-all duration-300">
                </div>

                <label class="flex items-center space-x-2 w-full md:w-auto bg-white dark:bg-slate-900 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-rose-50 dark:hover:bg-rose-500/10 cursor-pointer group transition-all duration-300">
                    <input type="checkbox" name="kritis" value="true" {{ request('kritis') == 'true' ? 'checked' : '' }} class="w-4 h-4 text-rose-500 border-slate-300 dark:border-slate-600 rounded focus:ring-rose-500 dark:bg-slate-800">
                    <span class="text-sm font-bold text-slate-600 dark:text-slate-300 group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors"><span class="text-rose-500 mr-1">⚠️</span> Menipis</span>
                </label>

                <label class="flex items-center space-x-2 w-full md:w-auto bg-white dark:bg-slate-900 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 cursor-pointer group transition-all duration-300">
                    <input type="checkbox" name="aman" value="true" {{ request('aman') == 'true' ? 'checked' : '' }} class="w-4 h-4 text-emerald-500 border-slate-300 dark:border-slate-600 rounded focus:ring-emerald-500 dark:bg-slate-800">
                    <span class="text-sm font-bold text-slate-600 dark:text-slate-300 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors"><span class="text-emerald-500 mr-1">✅</span> Aman</span>
                </label>

                <div class="flex gap-2 w-full md:w-auto">
                    <button type="submit" class="w-full md:w-auto bg-slate-800 dark:bg-slate-700 hover:bg-slate-900 dark:hover:bg-slate-600 text-white font-bold py-2.5 px-6 rounded-xl transition-all shadow-sm text-sm">Filter</button>
                    @if(request('search') || request('kritis') || request('aman'))
                        <a href="{{ route('barang.index') }}" class="w-full md:w-auto bg-slate-100 dark:bg-slate-900 hover:bg-slate-200 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold py-2.5 px-4 rounded-xl text-center flex items-center justify-center text-sm border border-slate-200 dark:border-slate-700 transition-colors duration-300">Reset</a>
                    @endif
                </div>
            </form>

            <a href="{{ route('barang.export') }}" class="w-full xl:w-auto bg-white dark:bg-slate-900 hover:bg-cyan-50 dark:hover:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400 font-bold py-2.5 px-6 rounded-xl transition-all duration-300 shadow-sm flex items-center justify-center gap-2 border border-cyan-200 dark:border-cyan-800 text-sm group">
                <svg class="w-5 h-5 text-cyan-500 dark:text-cyan-400 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export CSV
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700 transition-colors duration-300">
                        <th class="px-6 py-5 text-left text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Gambar</th>
                        <th class="px-6 py-5 text-left text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Nama Barang</th>
                        <th class="px-6 py-5 text-right text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Harga Satuan</th>
                        <th class="px-6 py-5 text-center text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Stok Tersedia</th>
                        <th class="px-6 py-5 text-right text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Total Nilai</th>
                        <th class="px-6 py-5 text-center text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50 bg-white dark:bg-slate-800 transition-colors duration-300">
                    @forelse($barangs as $item)
                    <tr class="hover:bg-blue-50/30 dark:hover:bg-blue-900/10 transition-colors duration-200 group">
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->gambar)
                                <div class="w-14 h-14 rounded-xl overflow-hidden border-2 border-white dark:border-slate-700 shadow-sm group-hover:shadow-md transition-all duration-300">
                                    <img src="{{ asset('storage/barang/' . $item->gambar) }}" class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="w-14 h-14 bg-slate-100 dark:bg-slate-900 flex items-center justify-center rounded-xl text-[10px] text-slate-400 dark:text-slate-600 font-bold border-2 border-white dark:border-slate-700 shadow-sm transition-colors duration-300">NO IMG</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-slate-800 dark:text-slate-200 font-bold text-sm mb-0.5 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">{{ $item->nama_barang }}</p>
                            <p class="text-slate-400 dark:text-slate-500 text-[11px] font-bold uppercase tracking-wider">Satuan: {{ $item->satuan }}</p>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-slate-500 dark:text-slate-400 font-medium text-sm">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                        </td>
                        
                        <td class="px-6 py-4 text-center">
                            @if($item->stok <= $item->stok_minimum)
                                <div class="inline-flex flex-col items-center justify-center px-4 py-2 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-100 dark:border-rose-500/20 shadow-sm animate-pulse min-w-[100px] transition-colors duration-300">
                                    <span class="font-black text-rose-700 dark:text-rose-400 text-sm">Stok : {{ $item->stok }}</span>
                                    <span class="text-[11px] font-bold text-rose-500 dark:text-rose-500/80 mt-1">Min : {{ $item->stok_minimum }}</span>
                                </div>
                                <div class="text-[10px] text-rose-500 dark:text-rose-400 font-bold mt-1.5 uppercase tracking-wide">Segera Restock!</div>
                            @else
                                <div class="inline-flex flex-col items-center justify-center px-4 py-2 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 min-w-[100px] transition-colors duration-300">
                                    <span class="font-bold text-emerald-700 dark:text-emerald-400 text-sm">Stok : {{ $item->stok }}</span>
                                    <span class="text-[11px] font-medium text-emerald-600 dark:text-emerald-500 mt-1">Min : {{ $item->stok_minimum }}</span>
                                </div>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4 text-right">
                            <span class="text-slate-800 dark:text-slate-200 font-black text-sm">Rp {{ number_format($item->stok * $item->harga, 0, ',', '.') }}</span>
                        </td>
                        
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center space-x-2 opacity-70 group-hover:opacity-100 transition-opacity duration-300">
                                
                                <button type="button" onclick="openModalEdit({{ $item->id }})" class="p-2 bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 hover:bg-blue-600 dark:hover:bg-blue-500 hover:text-white dark:hover:text-white rounded-lg transition-colors duration-300 shadow-sm" title="Edit Data">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                
                                <form id="form-delete-{{ $item->id }}" action="{{ route('barang.destroy', $item->id) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                                <button type="button" onclick="confirmDelete('{{ $item->id }}', '{{ addslashes($item->nama_barang) }}')" class="p-2 bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 hover:bg-rose-600 dark:hover:bg-rose-500 hover:text-white dark:hover:text-white rounded-lg transition-colors duration-300 shadow-sm" title="Hapus Data">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                                
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center text-slate-400 dark:text-slate-500">Data Kosong.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modalTambahBarang" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300">
    <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm" onclick="closeModal('modalTambahBarang', 'modalContentTambah')"></div>
    <div class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-2xl w-full max-w-3xl transform scale-95 transition-transform duration-300 flex flex-col max-h-full overflow-hidden border border-slate-100 dark:border-slate-700" id="modalContentTambah">
        
        <div class="px-8 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/50 flex justify-between items-center z-10 transition-colors duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-400 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-800 dark:text-white tracking-tight">Tambah Data Barang</h3>
                </div>
            </div>
            <button type="button" onclick="closeModal('modalTambahBarang', 'modalContentTambah')" class="text-slate-400 dark:text-slate-500 hover:text-rose-500 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 p-2.5 rounded-xl transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return validateBarangForm(this, event)" class="overflow-y-auto p-8 scroll-smooth">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Foto Barang (Opsional)</label>
                    <input type="file" name="gambar" accept=".jpg,.jpeg,.png" class="block w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 dark:file:bg-blue-500/20 file:text-blue-700 dark:file:text-blue-400 hover:file:bg-blue-100 dark:hover:file:bg-blue-500/30 border border-slate-200 dark:border-slate-700 rounded-xl p-2 bg-slate-50 dark:bg-slate-900 cursor-pointer transition-colors duration-300">
                    <p class="text-[11px] text-slate-400 dark:text-slate-500 font-medium mt-1.5">*Format: JPG, PNG (Maks. 2MB)</p>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Nama Barang <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_barang" required placeholder="Contoh: Kertas HVS A4" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-colors duration-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Satuan Barang <span class="text-rose-500">*</span></label>
                    <select name="satuan" required class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm text-slate-800 dark:text-slate-200 cursor-pointer appearance-none transition-colors duration-300">
                        <option value="" disabled selected class="dark:bg-slate-800">Pilih Satuan...</option>
                        <option value="Rim" class="dark:bg-slate-800">Rim</option>
                        <option value="Pack" class="dark:bg-slate-800">Pack</option>
                        <option value="Buah" class="dark:bg-slate-800">Buah</option>
                        <option value="Unit" class="dark:bg-slate-800">Unit</option>
                        <option value="Pcs" class="dark:bg-slate-800">Pcs</option>
                        <option value="Set" class="dark:bg-slate-800">Set</option>
                        <option value="Dus" class="dark:bg-slate-800">Dus</option>
                        <option value="Lusin" class="dark:bg-slate-800">Lusin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Stok Awal <span class="text-rose-500">*</span></label>
                    <input type="number" name="stok" required min="0" value="0" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 outline-none text-sm text-slate-800 dark:text-slate-200 transition-colors duration-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-rose-600 dark:text-rose-400 mb-2 ml-1">Stok Minimum <span class="text-rose-500">*</span></label>
                    <input type="number" name="stok_minimum" required min="1" placeholder="Contoh: 5" class="w-full px-4 py-3 bg-rose-50/50 dark:bg-rose-500/5 border border-rose-200 dark:border-rose-500/30 rounded-xl focus:border-rose-500 outline-none text-sm text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-colors duration-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Harga Satuan (Rp) <span class="text-rose-500">*</span></label>
                    <input type="text" name="harga" required placeholder="Contoh: 20000" oninput="formatRupiah(this)" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 outline-none text-sm text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-colors duration-300">
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-3 border-t border-slate-100 dark:border-slate-700 pt-6 transition-colors duration-300">
                <button type="button" onclick="closeModal('modalTambahBarang', 'modalContentTambah')" class="px-6 py-3 font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl text-sm transition-colors duration-300">Batal</button>
                <button type="submit" class="px-8 py-3 font-bold text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-xl shadow-lg shadow-blue-500/30 hover:-translate-y-0.5 transition-all text-sm">Simpan Data Barang</button>
            </div>
        </form>
    </div>
</div>

@foreach($barangs as $item)
<div id="modalEditBarang{{ $item->id }}" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300">
    <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm" onclick="closeModal('modalEditBarang{{ $item->id }}', 'modalContentEdit{{ $item->id }}')"></div>
    <div class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-2xl w-full max-w-3xl transform scale-95 transition-transform duration-300 flex flex-col max-h-full overflow-hidden border border-slate-100 dark:border-slate-700" id="modalContentEdit{{ $item->id }}">
        
        <div class="px-8 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/50 flex justify-between items-center z-10 transition-colors duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-800 dark:text-white tracking-tight">Edit Data: {{ $item->nama_barang }}</h3>
                </div>
            </div>
            <button type="button" onclick="closeModal('modalEditBarang{{ $item->id }}', 'modalContentEdit{{ $item->id }}')" class="text-slate-400 dark:text-slate-500 hover:text-rose-500 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 p-2.5 rounded-xl transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form action="{{ route('barang.update', $item->id) }}" method="POST" enctype="multipart/form-data" onsubmit="return validateBarangForm(this, event)" class="overflow-y-auto p-8 scroll-smooth">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Ubah Foto Barang</label>
                    @if($item->gambar)
                        <div class="flex items-center gap-4 mb-3">
                            <img src="{{ asset('storage/barang/' . $item->gambar) }}" class="w-16 h-16 rounded-lg object-cover border border-slate-200 dark:border-slate-600">
                            <span class="text-xs font-bold text-slate-400 dark:text-slate-500">Foto Saat Ini</span>
                        </div>
                    @endif
                    <input type="file" name="gambar" accept=".jpg,.jpeg,.png" class="block w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 dark:file:bg-indigo-500/20 file:text-indigo-700 dark:file:text-indigo-400 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-500/30 border border-slate-200 dark:border-slate-700 rounded-xl p-2 bg-slate-50 dark:bg-slate-900 cursor-pointer transition-colors duration-300">
                    <p class="text-[11px] text-slate-400 dark:text-slate-500 font-medium mt-1.5">*Format: JPG, PNG (Maks. 2MB)</p>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Nama Barang</label>
                    <input type="text" name="nama_barang" required value="{{ $item->nama_barang }}" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 outline-none text-sm text-slate-800 dark:text-slate-200 transition-colors duration-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Satuan Barang</label>
                    <select name="satuan" required class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 outline-none text-sm text-slate-800 dark:text-slate-200 transition-colors duration-300">
                        <option value="Rim" class="dark:bg-slate-800" {{ $item->satuan == 'Rim' ? 'selected' : '' }}>Rim</option>
                        <option value="Pack" class="dark:bg-slate-800" {{ $item->satuan == 'Pack' ? 'selected' : '' }}>Pack</option>
                        <option value="Buah" class="dark:bg-slate-800" {{ $item->satuan == 'Buah' ? 'selected' : '' }}>Buah</option>
                        <option value="Unit" class="dark:bg-slate-800" {{ $item->satuan == 'Unit' ? 'selected' : '' }}>Unit</option>
                        <option value="Pcs" class="dark:bg-slate-800" {{ $item->satuan == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                        <option value="Set" class="dark:bg-slate-800" {{ $item->satuan == 'Set' ? 'selected' : '' }}>Set</option>
                        <option value="Dus" class="dark:bg-slate-800" {{ $item->satuan == 'Dus' ? 'selected' : '' }}>Dus</option>
                        <option value="Lusin" class="dark:bg-slate-800" {{ $item->satuan == 'Lusin' ? 'selected' : '' }}>Lusin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-rose-600 dark:text-rose-400 mb-2 ml-1">Stok Minimum</label>
                    <input type="number" name="stok_minimum" required min="1" value="{{ $item->stok_minimum }}" class="w-full px-4 py-3 bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 rounded-xl focus:border-rose-500 outline-none text-sm text-slate-800 dark:text-slate-200 transition-colors duration-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Harga Satuan (Rp) <span class="text-rose-500">*</span></label>
                    <input type="text" name="harga" required value="{{ number_format($item->harga, 0, '', '.') }}" oninput="formatRupiah(this)" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 outline-none text-sm text-slate-800 dark:text-slate-200 transition-colors duration-300">
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-3 border-t border-slate-100 dark:border-slate-700 pt-6 transition-colors duration-300">
                <button type="button" onclick="closeModal('modalEditBarang{{ $item->id }}', 'modalContentEdit{{ $item->id }}')" class="px-6 py-3 font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl text-sm transition-colors duration-300">Batal</button>
                <button type="submit" class="px-8 py-3 font-bold text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 rounded-xl shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition-all text-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<script>
    // FUNGSI AJAIB UNTUK FORMAT RUPIAH OTOMATIS
    function formatRupiah(angka) {
        let rawValue = angka.value.replace(/[^0-9]/g, '');
        let formattedValue = rawValue.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        angka.value = formattedValue;
    }

    // FUNGSI GABUNGAN: CEK UKURAN FILE & BERSIHKAN RUPIAH
    function validateBarangForm(form, event) {
        const isDark = document.documentElement.classList.contains('dark');
        const fileInput = form.querySelector('input[type="file"]');

        // 1. Cek Ukuran File Jika Ada Gambar yang diupload
        if (fileInput && fileInput.files.length > 0) {
            const fileSize = fileInput.files[0].size; // dalam bytes
            const maxSize = 2 * 1024 * 1024; // 2 MB

            if (fileSize > maxSize) {
                event.preventDefault(); // Hentikan proses simpan
                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran Foto Terlalu Besar!',
                    text: 'Maksimal ukuran foto barang adalah 2 MB. Silakan perkecil ukuran foto Anda.',
                    confirmButtonColor: '#f43f5e',
                    background: isDark ? '#1e293b' : '#ffffff',
                    color: isDark ? '#f8fafc' : '#1e293b',
                    customClass: { 
                        popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-slate-100'), 
                        confirmButton: 'font-bold rounded-xl px-6 py-3 bg-rose-500' 
                    }
                });
                return false;
            }
        }

        // 2. Jika ukuran aman, kita bersihkan titik pada format rupiah
        const inputHarga = form.querySelector('input[name="harga"]');
        if (inputHarga) {
            inputHarga.value = inputHarga.value.replace(/\./g, '');
        }

        // Lanjutkan kirim data ke server
        return true; 
    }

    // FUNGSI UNTUK MEMBUKA MODAL TAMBAH
    function openModalTambah() {
        const modal = document.getElementById('modalTambahBarang');
        const content = document.getElementById('modalContentTambah');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }, 10);
    }

    // FUNGSI UNTUK MEMBUKA MODAL EDIT
    function openModalEdit(id) {
        const modal = document.getElementById('modalEditBarang' + id);
        const content = document.getElementById('modalContentEdit' + id);
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }, 10);
    }

    // FUNGSI UNTUK MENUTUP SEMUA MODAL
    function closeModal(modalId, contentId) {
        const modal = document.getElementById(modalId);
        const content = document.getElementById(contentId);
        modal.classList.add('opacity-0');
        content.classList.remove('scale-100');
        content.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    // FUNGSI SWEETALERT UNTUK HAPUS DATA DENGAN DUKUNGAN DARK MODE
    function confirmDelete(id, namaBarang) {
        const isDark = document.documentElement.classList.contains('dark');
        
        Swal.fire({
            title: 'Hapus Data?',
            html: `Anda yakin ingin menghapus <b>${namaBarang}</b> secara permanen?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f43f5e', 
            cancelButtonColor: isDark ? '#475569' : '#94a3b8',  
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: isDark ? '#1e293b' : '#ffffff',
            color: isDark ? '#f8fafc' : '#1e293b',
            customClass: {
                popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-slate-100'),
                title: 'font-black text-2xl',
                htmlContainer: 'font-medium ' + (isDark ? 'text-slate-400' : 'text-slate-500'),
                confirmButton: 'font-bold rounded-xl px-6 py-3 shadow-lg shadow-rose-500/30 transition-transform hover:-translate-y-1',
                cancelButton: 'font-bold rounded-xl px-6 py-3'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-delete-' + id).submit();
            }
        });
    }
</script>
@endsection