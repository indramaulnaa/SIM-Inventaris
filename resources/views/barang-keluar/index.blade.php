@extends('layouts.app')

@section('header', 'Riwayat Barang Keluar')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mx-auto max-w-7xl relative z-0">

    @if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const isDark = document.documentElement.classList.contains('dark');
            Swal.fire({
                icon: 'success',
                title: 'Distribusi Berhasil!',
                text: '{{ session("success") }}',
                showConfirmButton: false,
                timer: 2000,
                background: isDark ? '#1e293b' : '#ffffff',
                color: isDark ? '#f8fafc' : '#1e293b',
                customClass: { popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-slate-100'), title: 'font-black text-2xl' }
            });
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const isDark = document.documentElement.classList.contains('dark');
            Swal.fire({
                icon: 'error',
                title: 'Transaksi Gagal!',
                text: '{{ session("error") }}',
                background: isDark ? '#1e293b' : '#ffffff',
                color: isDark ? '#f8fafc' : '#1e293b',
                customClass: { popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-slate-100'), title: 'font-black text-2xl' }
            });
        });
    </script>
    @endif

    @if($errors->any())
    <div data-aos="fade-down" class="bg-rose-50 dark:bg-rose-500/10 border-l-4 border-rose-500 text-rose-700 dark:text-rose-400 p-4 mb-6 shadow-sm rounded-r-xl flex items-start transition-colors duration-300">
        <svg class="w-6 h-6 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <div>
            <p class="font-bold text-sm mb-1">Penyimpanan Gagal! Periksa kembali data Anda:</p>
            <ul class="list-disc list-inside text-sm font-medium">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div data-aos="fade-right" class="bg-white dark:bg-slate-800 px-6 py-4 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-5 hover:shadow-lg dark:hover:shadow-amber-900/20 transition-all duration-300 group cursor-default">
            <div class="p-3.5 bg-gradient-to-br from-amber-400 to-amber-600 text-white rounded-xl shadow-lg shadow-amber-500/30 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
            </div>
            <div>
                <h2 class="text-xl font-black text-slate-800 dark:text-white tracking-tight transition-colors duration-300">Data Distribusi Barang</h2>
                <p class="text-[12px] text-slate-400 dark:text-slate-500 font-medium mt-0.5 transition-colors duration-300">Riwayat pengeluaran aset ke unit/bidang.</p>
            </div>
        </div>
        
        <div data-aos="fade-left">
            <button onclick="openModalKeluar()" class="relative inline-flex group items-center px-6 py-3 font-bold text-white transition-all duration-300 bg-gradient-to-r from-blue-600 to-blue-500 rounded-xl hover:from-blue-700 hover:to-blue-600 shadow-lg shadow-blue-500/30 hover:shadow-xl hover:-translate-y-1">
                <span class="relative flex items-center gap-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Catat Barang Keluar
                </span>
            </button>
        </div>
    </div>

    <div data-aos="fade-up" data-aos-delay="100" class="bg-white dark:bg-slate-800 shadow-sm hover:shadow-md transition-all duration-300 rounded-3xl overflow-hidden border border-slate-100 dark:border-slate-700">
        
        <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50 flex flex-col xl:flex-row justify-between items-center gap-4 transition-colors duration-300">
            <form action="{{ route('barang-keluar.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 items-center w-full">
                
                <div class="relative w-full md:w-80 group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 dark:text-slate-500 group-focus-within:text-blue-500 dark:group-focus-within:text-blue-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang atau unit tujuan..." class="w-full pl-11 pr-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm font-medium text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-all duration-300">
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-1.5 focus-within:border-blue-500 dark:focus-within:border-blue-500 focus-within:ring-4 focus-within:ring-blue-500/10 transition-all duration-300">
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="py-1 px-2 outline-none text-sm text-slate-600 dark:text-slate-300 font-medium bg-transparent cursor-pointer dark:[color-scheme:dark] transition-colors">
                    <span class="text-slate-300 dark:text-slate-600 font-bold text-sm transition-colors">s/d</span>
                    <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="py-1 px-2 outline-none text-sm text-slate-600 dark:text-slate-300 font-medium bg-transparent cursor-pointer dark:[color-scheme:dark] transition-colors">
                </div>

                <div class="flex gap-2 w-full md:w-auto ml-auto">
                    <button type="submit" class="w-full md:w-auto bg-slate-800 dark:bg-slate-700 hover:bg-slate-900 dark:hover:bg-slate-600 text-white font-bold py-2.5 px-6 rounded-xl transition-all shadow-sm text-sm">Filter</button>
                    @if(request('search') || request('tanggal_mulai') || request('tanggal_akhir'))
                        <a href="{{ route('barang-keluar.index') }}" class="w-full md:w-auto bg-slate-100 dark:bg-slate-900 hover:bg-slate-200 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold py-2.5 px-4 rounded-xl text-center flex items-center justify-center text-sm border border-slate-200 dark:border-slate-700 transition-colors duration-300">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700 transition-colors duration-300">
                        <th class="px-6 py-5 text-center text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">No</th>
                        <th class="px-6 py-5 text-left text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Tanggal</th>
                        <th class="px-6 py-5 text-left text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Nama Barang</th>
                        <th class="px-6 py-5 text-left text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Unit Penerima</th>
                        <th class="px-6 py-5 text-center text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Jumlah Keluar</th>
                        <th class="px-6 py-5 text-right text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Total Nilai</th>
                        <th class="px-6 py-5 text-center text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50 bg-white dark:bg-slate-800 transition-colors duration-300">
                    @forelse($transaksi_keluar as $index => $item)
                    <tr class="hover:bg-blue-50/30 dark:hover:bg-blue-900/10 transition-colors duration-200 group">
                        <td class="px-6 py-4 text-center">
                            <span class="text-slate-400 dark:text-slate-500 font-bold text-sm">{{ $index + 1 }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-slate-700 dark:text-slate-300 font-bold text-sm">{{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d/m/Y') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-slate-800 dark:text-slate-200 font-bold text-sm mb-0.5 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">{{ $item->barang->nama_barang ?? 'Barang Dihapus' }}</p>
                            <p class="text-slate-400 dark:text-slate-500 text-[10px] font-bold uppercase tracking-wider">Satuan: {{ $item->barang->satuan ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-slate-700 dark:text-slate-300 font-bold text-sm transition-colors">{{ $item->tujuan ?? $item->penerima ?? '-' }}</p>
                            <p class="text-slate-400 dark:text-slate-500 text-xs italic transition-colors">{{ $item->keterangan ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg font-black text-xs bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-500/20 shadow-sm transition-colors duration-300">
                                <span class="mr-1 text-amber-400 dark:text-amber-500">-</span> {{ $item->jumlah_keluar }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-slate-600 dark:text-slate-400 font-black text-sm transition-colors">Rp {{ number_format($item->jumlah_keluar * ($item->barang->harga ?? 0), 0, ',', '.') }}</span>
                        </td>
                        
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('barang-keluar.cetak', $item->id) }}" target="_blank" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-600 dark:hover:bg-indigo-500 hover:text-white dark:hover:text-white font-bold text-xs rounded-xl transition-all duration-300 shadow-sm group/btn border border-indigo-100 dark:border-indigo-500/20 hover:border-indigo-600 dark:hover:border-indigo-500" title="Cetak Berita Acara">
                                <svg class="w-4 h-4 mr-1.5 group-hover/btn:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                Cetak Tanda Terima
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-400 dark:text-slate-500 transition-colors">
                                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mb-4 border border-slate-100 dark:border-slate-700 transition-colors">
                                    <svg class="w-10 h-10 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                </div>
                                <p class="font-bold text-lg text-slate-600 dark:text-slate-300 mb-1 transition-colors">Belum Ada Distribusi</p>
                                <p class="text-sm font-medium text-slate-400 dark:text-slate-500 max-w-sm mx-auto transition-colors">Riwayat barang keluar masih kosong atau tidak ada yang sesuai dengan filter pencarian.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modalTambahKeluar" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300">
    <div class="fixed inset-0 bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm" onclick="closeModalKeluar()"></div>
    
    <div class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-2xl w-full max-w-2xl transform scale-95 transition-transform duration-300 flex flex-col max-h-full overflow-hidden border border-slate-100 dark:border-slate-700" id="modalContentKeluar">
        
        <div class="px-8 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/50 flex justify-between items-center z-10 transition-colors duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-400 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-800 dark:text-white tracking-tight transition-colors">Catat Distribusi Barang</h3>
                    <p class="text-[12px] text-slate-500 dark:text-slate-400 font-medium mt-0.5 transition-colors">Stok gudang akan otomatis dikurangi.</p>
                </div>
            </div>
            <button type="button" onclick="closeModalKeluar()" class="text-slate-400 dark:text-slate-500 hover:text-rose-500 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 p-2.5 rounded-xl transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form action="{{ route('barang-keluar.store') }}" method="POST" onsubmit="return validateFormKeluar(event)" class="overflow-y-auto p-8 scroll-smooth">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                
                <div class="md:col-span-2 relative" id="searchBarangWrapper">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Pilih Barang <span class="text-rose-500">*</span></label>
                    
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 pointer-events-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" id="inputCariBarang" autocomplete="off" onclick="toggleDropdown()" onkeyup="filterBarang()" placeholder="Ketik untuk mencari nama barang..." class="w-full pl-11 pr-10 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm font-medium text-slate-800 dark:text-slate-200 shadow-sm cursor-text transition-all duration-300">
                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 cursor-pointer" onclick="toggleDropdown()">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </div>

                    <input type="hidden" name="barang_id" id="valBarangId">
                    <input type="hidden" id="maxStokSedia">

                    <div id="dropdownList" class="hidden absolute z-50 w-full mt-2 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-xl shadow-2xl max-h-56 overflow-y-auto custom-scrollbar transition-colors duration-300">
                        @foreach($barangs as $brg)
                            <div class="dropdown-item px-4 py-3 cursor-pointer hover:bg-blue-50 dark:hover:bg-blue-900/20 border-b border-slate-50 dark:border-slate-700/50 transition-colors duration-200 flex items-center gap-4 {{ $brg->stok <= 0 ? 'opacity-50 cursor-not-allowed bg-slate-50 dark:bg-slate-800/80' : '' }}"
                                 data-search="{{ strtolower($brg->nama_barang) }}"
                                 onclick="{{ $brg->stok > 0 ? "selectBarang('{$brg->id}', '" . addslashes($brg->nama_barang) . "', '{$brg->harga}', '" . ($brg->gambar ? asset('storage/barang/' . $brg->gambar) : '') . "', '{$brg->stok}', '{$brg->satuan}')" : "stokHabisAlert()" }}">
                                
                                <div class="w-10 h-10 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 overflow-hidden shrink-0 flex items-center justify-center shadow-sm transition-colors duration-300">
                                    @if($brg->gambar)
                                        <img src="{{ asset('storage/barang/' . $brg->gambar) }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-[8px] font-bold text-slate-400 dark:text-slate-600">NO IMG</span>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 dark:text-slate-200 text-sm leading-tight transition-colors">{{ $brg->nama_barang }}</p>
                                    @if($brg->stok <= 0)
                                        <p class="text-[11px] font-bold text-rose-500 mt-1">Stok Habis!</p>
                                    @else
                                        <p class="text-[11px] font-medium text-slate-400 dark:text-slate-500 mt-1 transition-colors">Stok Tersedia: <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $brg->stok }} {{ $brg->satuan }}</span></p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        <div id="noResultMessage" class="hidden px-4 py-8 text-sm text-slate-500 dark:text-slate-400 font-medium text-center italic transition-colors">
                            Barang tidak ditemukan.
                        </div>
                    </div>

                    <div id="previewDetail" class="hidden mt-4 p-4 rounded-2xl bg-blue-50/50 dark:bg-blue-500/10 border border-blue-100 dark:border-blue-500/20 flex items-center gap-4 transition-all duration-300">
                        <div id="previewGambarWrapper" class="w-16 h-16 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 overflow-hidden flex items-center justify-center shadow-sm transition-colors duration-300"></div>
                        <div>
                            <p class="text-[10px] font-black text-blue-500 dark:text-blue-400 uppercase tracking-widest mb-0.5 transition-colors">Barang Terpilih</p>
                            <p id="previewHarga" class="text-sm font-black text-slate-800 dark:text-white transition-colors">Rp 0</p>
                            <p id="previewStok" class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mt-1 transition-colors">Sisa Stok: <span class="text-blue-600 dark:text-blue-400">0</span></p>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Tujuan / Unit Penerima <span class="text-rose-500">*</span></label>
                    <input type="text" name="tujuan" required placeholder="Contoh: Bidang Kesmas, Puskesmas X, dsb." class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-colors duration-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Jumlah Keluar <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-amber-500 dark:text-amber-400 font-black">-</span>
                        <input type="number" id="inputJumlahKeluar" name="jumlah_keluar" required min="1" placeholder="Maks: -" class="w-full pl-10 pr-4 py-3 bg-amber-50/30 dark:bg-amber-500/10 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-amber-500 dark:focus:border-amber-400 focus:ring-4 focus:ring-amber-500/10 outline-none text-sm text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-colors duration-300">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Tanggal Keluar <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal_keluar" required value="{{ date('Y-m-d') }}" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm text-slate-800 dark:text-slate-200 cursor-pointer dark:[color-scheme:dark] transition-colors duration-300">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Keterangan Tambahan (Opsional)</label>
                    <input type="text" name="keterangan" placeholder="Keperluan penggunaan barang..." class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-colors duration-300">
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-3 border-t border-slate-100 dark:border-slate-700 pt-6 transition-colors duration-300">
                <button type="button" onclick="closeModalKeluar()" class="px-6 py-3 font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl text-sm transition-colors duration-300">Batal</button>
                <button type="submit" class="px-8 py-3 font-bold text-white bg-blue-600 dark:bg-blue-500 hover:bg-blue-700 dark:hover:bg-blue-600 rounded-xl shadow-lg shadow-blue-500/30 hover:-translate-y-0.5 transition-all text-sm">Simpan Distribusi</button>
            </div>
        </form>
    </div>
</div>

<script>
    // ==========================================
    // LOGIKA CUSTOM SEARCHABLE DROPDOWN
    // ==========================================
    function toggleDropdown() {
        document.getElementById('dropdownList').classList.toggle('hidden');
    }

    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('searchBarangWrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            document.getElementById('dropdownList').classList.add('hidden');
        }
    });

    function filterBarang() {
        const input = document.getElementById('inputCariBarang').value.toLowerCase();
        const items = document.querySelectorAll('.dropdown-item');
        let hasResult = false;

        items.forEach(item => {
            const searchText = item.getAttribute('data-search');
            if (searchText.includes(input)) {
                item.style.display = 'flex';
                hasResult = true;
            } else {
                item.style.display = 'none';
            }
        });

        document.getElementById('noResultMessage').style.display = hasResult ? 'none' : 'block';
    }

    function selectBarang(id, nama, harga, gambar, stok, satuan) {
        document.getElementById('valBarangId').value = id;
        document.getElementById('inputCariBarang').value = nama;
        document.getElementById('dropdownList').classList.add('hidden');

        const inputJumlah = document.getElementById('inputJumlahKeluar');
        inputJumlah.max = stok;
        inputJumlah.placeholder = 'Maks: ' + stok;
        document.getElementById('maxStokSedia').value = stok;

        const formatRupiah = new Intl.NumberFormat('id-ID').format(harga);
        document.getElementById('previewHarga').innerText = 'Harga Satuan: Rp ' + formatRupiah;
        
        document.getElementById('previewStok').innerHTML = `Stok Tersedia: <span class="text-blue-600 dark:text-blue-400 font-black">${stok} ${satuan}</span>`;

        const wrapperGambar = document.getElementById('previewGambarWrapper');
        if (gambar) {
            wrapperGambar.innerHTML = `<img src="${gambar}" class="w-full h-full object-cover">`;
        } else {
            wrapperGambar.innerHTML = `<span class="text-[10px] font-bold text-slate-300 dark:text-slate-600">NO IMG</span>`;
        }
        
        document.getElementById('previewDetail').classList.remove('hidden');
    }

    function stokHabisAlert() {
        const isDark = document.documentElement.classList.contains('dark');
        Swal.fire({
            icon: 'error',
            title: 'Stok Kosong!',
            text: 'Barang ini tidak dapat didistribusikan karena stoknya habis.',
            confirmButtonColor: '#3b82f6',
            background: isDark ? '#1e293b' : '#ffffff',
            color: isDark ? '#f8fafc' : '#1e293b',
            customClass: { 
                popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-slate-100'), 
                confirmButton: 'font-bold rounded-xl px-6 py-3' 
            }
        });
    }

    function validateFormKeluar(e) {
        const idTerpilih = document.getElementById('valBarangId').value;
        const jmlKeluar = parseInt(document.getElementById('inputJumlahKeluar').value);
        const maxStok = parseInt(document.getElementById('maxStokSedia').value);
        const isDark = document.documentElement.classList.contains('dark');

        if (!idTerpilih) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Tunggu Sebentar!',
                text: 'Anda harus memilih barang dari daftar pencarian terlebih dahulu.',
                confirmButtonColor: '#3b82f6',
                background: isDark ? '#1e293b' : '#ffffff',
                color: isDark ? '#f8fafc' : '#1e293b',
                customClass: { popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-slate-100'), confirmButton: 'font-bold rounded-xl px-6 py-3' }
            });
            return false;
        }

        if (jmlKeluar > maxStok) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Stok Tidak Mencukupi!',
                text: `Anda menginput ${jmlKeluar}, sedangkan sisa stok hanya ${maxStok}.`,
                confirmButtonColor: '#f43f5e',
                background: isDark ? '#1e293b' : '#ffffff',
                color: isDark ? '#f8fafc' : '#1e293b',
                customClass: { popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-slate-100'), confirmButton: 'font-bold rounded-xl px-6 py-3 bg-rose-500' }
            });
            return false;
        }
        return true;
    }

    // ==========================================
    // LOGIKA MODAL POPUP
    // ==========================================
    function openModalKeluar() {
        const modal = document.getElementById('modalTambahKeluar');
        const content = document.getElementById('modalContentKeluar');
        
        document.getElementById('valBarangId').value = '';
        document.getElementById('inputCariBarang').value = '';
        document.getElementById('dropdownList').classList.add('hidden');
        document.getElementById('previewDetail').classList.add('hidden');
        document.getElementById('inputJumlahKeluar').placeholder = 'Maks: -';
        
        document.querySelectorAll('.dropdown-item').forEach(item => item.style.display = 'flex');

        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }, 10);
    }

    function closeModalKeluar() {
        const modal = document.getElementById('modalTambahKeluar');
        const content = document.getElementById('modalContentKeluar');
        modal.classList.add('opacity-0');
        content.classList.remove('scale-100');
        content.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    
    /* Scrollbar Dropdown untuk Dark Mode */
    .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #475569; }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #64748b; }
</style>
@endsection