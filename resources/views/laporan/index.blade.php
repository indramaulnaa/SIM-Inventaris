@extends('layouts.app')

@section('header', 'Pusat Laporan & Ekspor')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mx-auto max-w-7xl relative z-0">

    @if(session('info'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: 'info',
                title: 'Segera Hadir!',
                text: '{{ session("info") }}',
                confirmButtonColor: '#3b82f6',
            });
        });
    </script>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div data-aos="fade-right" class="bg-white dark:bg-slate-800 px-6 py-4 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-5 hover:shadow-lg dark:hover:shadow-blue-900/20 transition-all duration-300 group cursor-default">
            <div class="p-3.5 bg-gradient-to-br from-blue-600 to-cyan-500 text-white rounded-xl shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <h2 class="text-xl font-black text-slate-800 dark:text-white tracking-tight transition-colors duration-300">Generator Laporan</h2>
                <p class="text-[12px] text-slate-400 dark:text-slate-500 font-medium mt-0.5 transition-colors duration-300">Cetak dan unduh data inventaris dalam format Excel.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <div data-aos="fade-right" data-aos-delay="100" class="lg:col-span-4 sticky top-24">
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl shadow-blue-900/5 dark:shadow-none overflow-hidden border border-slate-100 dark:border-slate-700 transition-colors duration-300">
                
                <div class="bg-gradient-to-r from-slate-800 to-slate-900 dark:from-slate-900 dark:to-black px-6 py-5 transition-colors duration-300">
                    <h3 class="text-lg font-black text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        Parameter Laporan
                    </h3>
                    <p class="text-slate-400 text-xs mt-1">Tentukan filter data yang akan diunduh.</p>
                </div>

                <form action="{{ route('laporan.export') }}" method="POST" onsubmit="return validateLaporan(event)" class="p-6 space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors duration-300">Jenis Laporan <span class="text-rose-500">*</span></label>
                        <select name="jenis_laporan" id="jenisLaporan" onchange="updatePreview()" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:bg-white dark:focus:bg-slate-800 focus:border-blue-500 dark:focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm font-medium text-slate-800 dark:text-slate-200 cursor-pointer transition-all duration-300 shadow-sm">
                            <option value="stok" {{ (isset($jenis_laporan) && $jenis_laporan == 'stok') ? 'selected' : '' }} class="dark:bg-slate-800">Laporan Stok Gudang Saat Ini</option>
                            <option value="masuk" {{ (isset($jenis_laporan) && $jenis_laporan == 'masuk') ? 'selected' : '' }} class="dark:bg-slate-800">Laporan Riwayat Barang Masuk</option>
                            <option value="keluar" {{ (isset($jenis_laporan) && $jenis_laporan == 'keluar') ? 'selected' : '' }} class="dark:bg-slate-800">Laporan Riwayat Barang Keluar</option>
                        </select>
                    </div>

                    <div id="filterTanggal" class="{{ (isset($jenis_laporan) && $jenis_laporan == 'stok') ? 'opacity-50 grayscale pointer-events-none' : '' }} p-4 bg-blue-50/50 dark:bg-blue-500/10 border border-blue-100 dark:border-blue-500/20 rounded-2xl transition-all duration-300">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-3 ml-1 flex items-center gap-2 transition-colors duration-300">
                            <svg class="w-4 h-4 text-blue-500 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Periode Tanggal
                        </label>
                        <div class="space-y-3">
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-black text-slate-400 dark:text-slate-500 transition-colors duration-300">DARI</span>
                                <input type="date" id="tglMulai" name="tgl_mulai" value="{{ $tgl_mulai ?? '' }}" onchange="updatePreview()" class="w-full pl-12 pr-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg outline-none text-sm text-slate-800 dark:text-slate-200 focus:border-blue-500 dark:focus:border-blue-500 dark:[color-scheme:dark] transition-colors duration-300 cursor-pointer">
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-black text-slate-400 dark:text-slate-500 transition-colors duration-300">S/D</span>
                                <input type="date" id="tglSelesai" name="tgl_selesai" value="{{ $tgl_selesai ?? '' }}" onchange="updatePreview()" class="w-full pl-12 pr-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg outline-none text-sm text-slate-800 dark:text-slate-200 focus:border-blue-500 dark:focus:border-blue-500 dark:[color-scheme:dark] transition-colors duration-300 cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full relative inline-flex group items-center justify-center px-6 py-3.5 font-bold text-white transition-all duration-300 bg-emerald-600 dark:bg-emerald-500 rounded-xl hover:bg-emerald-700 dark:hover:bg-emerald-600 overflow-hidden shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:-translate-y-1">
                            <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                            <span class="relative flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Unduh Format Excel
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div data-aos="fade-left" data-aos-delay="200" class="lg:col-span-8">
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm hover:shadow-md border border-slate-100 dark:border-slate-700 flex flex-col h-full min-h-[500px] overflow-hidden transition-all duration-300">
                
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 flex justify-between items-center transition-colors duration-300">
                    <h3 class="text-sm font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest flex items-center gap-2 transition-colors duration-300">
                        <svg class="w-5 h-5 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        Layar Pratinjau (Preview)
                    </h3>
                    <div class="flex gap-1.5">
                        <div class="w-3 h-3 rounded-full bg-rose-400"></div>
                        <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                        <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                    </div>
                </div>

                <div id="previewArea" class="flex-1 bg-slate-100/50 dark:bg-slate-900/80 p-6 flex flex-col relative overflow-hidden transition-colors duration-300">
                    
                    <div id="loaderPreview" class="hidden flex-col items-center justify-center absolute inset-0 bg-slate-100/80 dark:bg-slate-900/80 backdrop-blur-sm z-10 transition-colors duration-300">
                        <svg class="animate-spin h-10 w-10 text-blue-600 dark:text-blue-500 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <p class="text-sm font-bold text-slate-600 dark:text-slate-300 animate-pulse transition-colors duration-300">Menyiapkan Pratinjau Dokumen...</p>
                    </div>

                    @if(!isset($jenis_laporan) || $jenis_laporan == '')
                    <div id="emptyState" class="text-center m-auto animate-fade-in">
                        <div class="w-24 h-24 bg-white dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm border border-slate-100 dark:border-slate-700 transition-colors duration-300">
                            <svg class="w-12 h-12 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h4 class="text-lg font-black text-slate-600 dark:text-slate-300 mb-1 transition-colors duration-300">Area Pratinjau Kosong</h4>
                        <p class="text-sm font-medium text-slate-400 dark:text-slate-500 transition-colors duration-300">Silakan pilih jenis laporan di sebelah kiri untuk melihat struktur datanya.</p>
                    </div>
                    @endif

                    @if(isset($jenis_laporan) && $jenis_laporan != '')
                    <div id="tablePreview" class="w-full h-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-sm overflow-hidden flex flex-col animate-fade-in transition-colors duration-300">
                        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 flex justify-between items-center transition-colors duration-300">
                            <div>
                                @if($jenis_laporan == 'stok')
                                    <h4 class="font-black text-slate-800 dark:text-white uppercase tracking-wide transition-colors duration-300">LAPORAN POSISI STOK GUDANG</h4>
                                    <p class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mt-0.5 transition-colors duration-300">Periode: Per tanggal cetak (Real-time)</p>
                                @elseif($jenis_laporan == 'masuk')
                                    <h4 class="font-black text-slate-800 dark:text-white uppercase tracking-wide transition-colors duration-300">LAPORAN RIWAYAT BARANG MASUK</h4>
                                    <p class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mt-0.5 transition-colors duration-300">Periode: {{ $tgl_mulai ? \Carbon\Carbon::parse($tgl_mulai)->format('d/m/Y') : 'Awal' }} s/d {{ $tgl_selesai ? \Carbon\Carbon::parse($tgl_selesai)->format('d/m/Y') : 'Akhir' }}</p>
                                @elseif($jenis_laporan == 'keluar')
                                    <h4 class="font-black text-slate-800 dark:text-white uppercase tracking-wide transition-colors duration-300">LAPORAN DISTRIBUSI BARANG KELUAR</h4>
                                    <p class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mt-0.5 transition-colors duration-300">Periode: {{ $tgl_mulai ? \Carbon\Carbon::parse($tgl_mulai)->format('d/m/Y') : 'Awal' }} s/d {{ $tgl_selesai ? \Carbon\Carbon::parse($tgl_selesai)->format('d/m/Y') : 'Akhir' }}</p>
                                @endif
                            </div>
                            <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 text-[10px] font-black rounded-full border border-emerald-200 dark:border-emerald-500/20 transition-colors duration-300">.XLSX PREVIEW</span>
                        </div>
                        <div class="overflow-x-auto p-4">
                            <table class="w-full text-left border-collapse border border-slate-300 dark:border-slate-600">
                                <thead class="bg-slate-100 dark:bg-slate-700">
                                    <tr>
                                        <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-center text-[11px] font-bold text-slate-600 dark:text-slate-300">NO</th>
                                        
                                        @if($jenis_laporan == 'stok')
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-left text-[11px] font-bold text-slate-600 dark:text-slate-300">KODE BARANG</th>
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-left text-[11px] font-bold text-slate-600 dark:text-slate-300">NAMA BARANG</th>
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-center text-[11px] font-bold text-slate-600 dark:text-slate-300">SATUAN</th>
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-right text-[11px] font-bold text-slate-600 dark:text-slate-300">HARGA SATUAN</th>
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-center text-[11px] font-bold text-slate-600 dark:text-slate-300">STOK AKHIR</th>
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-right text-[11px] font-bold text-slate-600 dark:text-slate-300">TOTAL NILAI (RP)</th>
                                        
                                        @elseif($jenis_laporan == 'masuk')
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-left text-[11px] font-bold text-slate-600 dark:text-slate-300">TANGGAL MASUK</th>
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-left text-[11px] font-bold text-slate-600 dark:text-slate-300">NAMA BARANG</th>
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-center text-[11px] font-bold text-slate-600 dark:text-slate-300">JML MASUK</th>
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-left text-[11px] font-bold text-slate-600 dark:text-slate-300">KETERANGAN / SUMBER</th>
                                        
                                        @elseif($jenis_laporan == 'keluar')
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-left text-[11px] font-bold text-slate-600 dark:text-slate-300">TANGGAL KELUAR</th>
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-left text-[11px] font-bold text-slate-600 dark:text-slate-300">NAMA BARANG</th>
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-center text-[11px] font-bold text-slate-600 dark:text-slate-300">JML KELUAR</th>
                                            <th class="border border-slate-300 dark:border-slate-600 px-3 py-2 text-left text-[11px] font-bold text-slate-600 dark:text-slate-300">TUJUAN / PENERIMA</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($dataPreview as $index => $row)
                                        @if($index < 10)
                                        <tr class="hover:bg-blue-50 dark:hover:bg-slate-700/50">
                                            <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-center text-[11px] text-slate-700 dark:text-slate-300">{{ $index + 1 }}</td>
                                            
                                            @if($jenis_laporan == 'stok')
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-slate-700 dark:text-slate-300">ATK-{{ str_pad($row->id, 4, '0', STR_PAD_LEFT) }}</td>
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-slate-700 dark:text-slate-300">{{ $row->nama_barang }}</td>
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-center text-slate-700 dark:text-slate-300">{{ $row->satuan }}</td>
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-right text-slate-700 dark:text-slate-300">{{ number_format($row->harga, 0, ',', '.') }}</td>
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-center text-slate-700 dark:text-slate-300">{{ $row->stok }}</td>
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-right text-slate-700 dark:text-slate-300">{{ number_format($row->stok * $row->harga, 0, ',', '.') }}</td>
                                            
                                            @elseif($jenis_laporan == 'masuk')
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-slate-700 dark:text-slate-300">{{ \Carbon\Carbon::parse($row->tanggal_masuk)->format('d/m/Y') }}</td>
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-slate-700 dark:text-slate-300">{{ $row->barang->nama_barang ?? '-' }}</td>
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-center text-slate-700 dark:text-slate-300">{{ $row->jumlah_masuk }}</td>
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-slate-700 dark:text-slate-300">{{ $row->keterangan ?? '-' }}</td>
                                            
                                            @elseif($jenis_laporan == 'keluar')
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-slate-700 dark:text-slate-300">{{ \Carbon\Carbon::parse($row->tanggal_keluar)->format('d/m/Y') }}</td>
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-slate-700 dark:text-slate-300">{{ $row->barang->nama_barang ?? '-' }}</td>
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-center text-slate-700 dark:text-slate-300">{{ $row->jumlah_keluar }}</td>
                                                <td class="border border-slate-300 dark:border-slate-600 px-3 py-1.5 text-[11px] text-slate-700 dark:text-slate-300">{{ $row->penerima ?? '-' }}</td>
                                            @endif
                                        </tr>
                                        @endif
                                    @empty
                                        <tr>
                                            <td colspan="7" class="border border-slate-300 dark:border-slate-600 px-3 py-8 text-center text-xs text-slate-400 font-medium bg-stripes-slate">Tidak ada data ditemukan untuk parameter tersebut.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            
                            @if(count($dataPreview) > 10)
                            <div class="mt-4 text-center text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                                + Menampilkan 10 baris pertama. {{ count($dataPreview) - 10 }} baris lainnya akan disertakan dalam file Excel.
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updatePreview() {
        const jenisLaporan = document.getElementById('jenisLaporan').value;
        const filterTanggal = document.getElementById('filterTanggal');
        const emptyState = document.getElementById('emptyState');
        const loader = document.getElementById('loaderPreview');
        const tablePreview = document.getElementById('tablePreview');
        const tglMulai = document.getElementById('tglMulai').value;
        const tglSelesai = document.getElementById('tglSelesai').value;

        // 1. Atur Efek Kotak Filter Tanggal
        if (jenisLaporan === 'stok') {
            filterTanggal.classList.add('opacity-50', 'grayscale', 'pointer-events-none');
        } else if (jenisLaporan) {
            filterTanggal.classList.remove('opacity-50', 'grayscale', 'pointer-events-none');
        }

        if (!jenisLaporan) return;

        // 2. Mainkan Animasi Loading sebelum halaman di-reload
        if(emptyState) emptyState.classList.add('hidden');
        if(tablePreview) tablePreview.classList.add('hidden');
        loader.classList.remove('hidden');
        loader.classList.add('flex');

        // 3. Bangun URL parameter dan Refresh halaman
        let url = new URL("{{ route('laporan.index') }}");
        url.searchParams.append('jenis_laporan', jenisLaporan);
        if (tglMulai) url.searchParams.append('tgl_mulai', tglMulai);
        if (tglSelesai) url.searchParams.append('tgl_selesai', tglSelesai);
        
        window.location.href = url.toString();
    }

    // Validasi sebelum form disubmit untuk download Excel
    function validateLaporan(e) {
        const jenisLaporan = document.getElementById('jenisLaporan').value;
        const tglMulai = document.getElementById('tglMulai').value;
        const tglSelesai = document.getElementById('tglSelesai').value;
        const isDark = document.documentElement.classList.contains('dark');

        if (!jenisLaporan) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Tunggu Dulu!',
                text: 'Anda harus memilih Jenis Laporan terlebih dahulu sebelum mengunduh.',
                confirmButtonColor: '#3b82f6',
                background: isDark ? '#1e293b' : '#ffffff',
                color: isDark ? '#f8fafc' : '#1e293b',
                customClass: { popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-slate-100'), confirmButton: 'font-bold rounded-xl px-6 py-3' }
            });
            return false;
        }

        // Konfirmasi jika riwayat dipilih tapi tanggal kosong
        if ((jenisLaporan === 'masuk' || jenisLaporan === 'keluar') && (!tglMulai || !tglSelesai)) {
            e.preventDefault();
            Swal.fire({
                icon: 'info',
                title: 'Filter Periode',
                text: 'Sangat disarankan untuk mengisi rentang tanggal Dari dan Sampai agar data Excel yang diunduh tidak terlalu besar.',
                showCancelButton: true,
                confirmButtonText: 'Tetap Unduh Semua Data',
                cancelButtonText: 'Batal, Saya akan isi tanggal',
                confirmButtonColor: '#10b981',
                cancelButtonColor: isDark ? '#475569' : '#94a3b8',
                background: isDark ? '#1e293b' : '#ffffff',
                color: isDark ? '#f8fafc' : '#1e293b',
                customClass: { popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-slate-100'), confirmButton: 'font-bold rounded-xl px-4 py-2', cancelButton: 'font-bold rounded-xl px-4 py-2' }
            }).then((result) => {
                if (result.isConfirmed) {
                    e.target.submit(); 
                }
            });
            return false;
        }

        return true;
    }
</script>

<style>
    /* CSS Kustom untuk Efek Animasi & Background Arsiran pada Tabel Preview */
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
    
    .bg-stripes-slate {
        background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(241, 245, 249, 0.5) 10px, rgba(241, 245, 249, 0.5) 20px);
    }
    
    /* Arsiran Mode Gelap */
    .dark .bg-stripes-slate {
        background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(30, 41, 59, 0.5) 10px, rgba(30, 41, 59, 0.5) 20px);
    }
</style>
@endsection