@extends('layouts.app')

@section('header', 'Dashboard Analitik')

@section('content')
<div class="container mx-auto max-w-7xl">
    
    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Kartu 1: Total Barang -->
        <div data-aos="fade-up" data-aos-delay="0" class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm p-6 border border-slate-100 dark:border-slate-700 hover:shadow-xl hover:shadow-blue-900/5 dark:hover:shadow-blue-900/20 transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 dark:bg-blue-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-center relative z-10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white flex items-center justify-center mr-4 shadow-lg shadow-blue-500/30">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider mb-1">Total Jenis Barang</p>
                    <p class="text-3xl font-black text-slate-800 dark:text-white">{{ $total_barang }}</p>
                </div>
            </div>
        </div>

        <!-- Kartu 2: Barang Masuk -->
        <div data-aos="fade-up" data-aos-delay="100" class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm p-6 border border-slate-100 dark:border-slate-700 hover:shadow-xl hover:shadow-cyan-900/5 dark:hover:shadow-cyan-900/20 transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-cyan-50 dark:bg-cyan-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-center relative z-10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-cyan-400 to-cyan-500 text-white flex items-center justify-center mr-4 shadow-lg shadow-cyan-500/30">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider mb-1">Barang Masuk</p>
                    <p class="text-3xl font-black text-slate-800 dark:text-white">{{ $total_transaksi_masuk }}</p>
                </div>
            </div>
        </div>

        <!-- Kartu 3: Barang Keluar -->
        <div data-aos="fade-up" data-aos-delay="200" class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm p-6 border border-slate-100 dark:border-slate-700 hover:shadow-xl hover:shadow-amber-900/5 dark:hover:shadow-amber-900/20 transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amber-50 dark:bg-amber-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-center relative z-10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-amber-400 to-amber-500 text-white flex items-center justify-center mr-4 shadow-lg shadow-amber-500/30">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider mb-1">Barang Keluar</p>
                    <p class="text-3xl font-black text-slate-800 dark:text-white">{{ $total_transaksi_keluar }}</p>
                </div>
            </div>
        </div>

        <!-- Kartu 4: Stok Menipis -->
        <div data-aos="fade-up" data-aos-delay="300" class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm p-6 border border-slate-100 dark:border-slate-700 hover:shadow-xl hover:shadow-rose-900/5 dark:hover:shadow-rose-900/20 transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-rose-50 dark:bg-rose-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-center relative z-10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-rose-500 to-rose-600 text-white flex items-center justify-center mr-4 shadow-lg shadow-rose-500/30 {{ $stok_menipis_count > 0 ? 'animate-pulse' : '' }}">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider mb-1">Stok Menipis</p>
                    <p class="text-3xl font-black {{ $stok_menipis_count > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-800 dark:text-white' }}">{{ $stok_menipis_count }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik dan Tabel Peringatan -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Grafik Aktivitas -->
        <div data-aos="fade-right" data-aos-delay="400" class="lg:col-span-2 bg-white dark:bg-slate-800 p-6 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 transition-colors duration-300">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-black text-slate-800 dark:text-white transition-colors duration-300">Grafik Aktivitas (12 Bulan Terakhir)</h3>
                <span class="px-3 py-1 bg-blue-50 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 text-xs font-bold rounded-full border border-blue-100 dark:border-blue-500/30 transition-colors duration-300">Tahun Ini</span>
            </div>
            <div class="relative w-full h-[300px]">
                <canvas id="inventoryChart"></canvas>
            </div>
        </div>

        <!-- Tabel Peringatan -->
        <div data-aos="fade-left" data-aos-delay="500" class="bg-white dark:bg-slate-800 p-6 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 flex flex-col h-full transition-colors duration-300">
            <h3 class="text-lg font-black text-rose-600 dark:text-rose-400 mb-6 flex items-center transition-colors duration-300">
                <span class="relative flex h-3 w-3 mr-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-600 dark:bg-rose-500"></span>
                </span>
                Peringatan Stok Limit
            </h3>
            
            <div class="overflow-y-auto flex-1 pr-2 custom-scrollbar">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 dark:bg-slate-700/50 text-[10px] uppercase text-slate-500 dark:text-slate-400 font-bold tracking-wider rounded-lg transition-colors duration-300">
                        <tr>
                            <th class="px-3 py-3 rounded-l-lg">Barang</th>
                            <th class="px-3 py-3 text-right rounded-r-lg">Sisa</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-50 dark:divide-slate-700/50 transition-colors duration-300">
                        @forelse($barang_minimum as $item)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors duration-200">
                            <td class="px-3 py-4 font-bold text-slate-700 dark:text-slate-200">{{ $item->nama_barang }}</td>
                            <td class="px-3 py-4 text-right">
                                <span class="inline-block px-2 py-1 bg-rose-100 dark:bg-rose-500/20 text-rose-700 dark:text-rose-400 font-black rounded text-xs border border-rose-200 dark:border-rose-500/30">{{ $item->stok }}</span> 
                                <span class="block text-[10px] text-slate-400 dark:text-slate-500 mt-1 font-medium">Min: {{ $item->stok_minimum }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="px-3 py-12 text-center">
                                <div class="w-16 h-16 bg-emerald-50 dark:bg-emerald-500/10 rounded-full flex items-center justify-center mx-auto mb-3 transition-colors duration-300">
                                    <svg class="w-8 h-8 text-emerald-500 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <p class="text-slate-500 dark:text-slate-400 font-bold transition-colors duration-300">Semua stok terpantau aman.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($barang_minimum->count() > 0)
            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700 text-center transition-colors duration-300">
                <a href="{{ route('barang-masuk.index') }}" class="inline-flex items-center text-blue-600 dark:text-blue-400 text-sm font-bold hover:text-blue-800 dark:hover:text-blue-300 transition-colors">
                    Tambah Stok Sekarang 
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // FUNGSI UNTUK TEMA DINAMIS CHART.JS
    const getGridColor = () => document.documentElement.classList.contains('dark') ? '#334155' : '#e2e8f0';
    const getTextColor = () => document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b';

    const ctx = document.getElementById('inventoryChart').getContext('2d');
    
    let gradientMasuk = ctx.createLinearGradient(0, 0, 0, 400);
    gradientMasuk.addColorStop(0, 'rgba(59, 130, 246, 0.2)');
    gradientMasuk.addColorStop(1, 'rgba(59, 130, 246, 0)');
    
    let gradientKeluar = ctx.createLinearGradient(0, 0, 0, 400);
    gradientKeluar.addColorStop(0, 'rgba(244, 63, 94, 0.2)');
    gradientKeluar.addColorStop(1, 'rgba(244, 63, 94, 0)');

    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

    const inventoryChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    label: 'Barang Masuk',
                    data: @json($data_masuk),
                    borderColor: '#3b82f6',
                    backgroundColor: gradientMasuk,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Barang Keluar',
                    data: @json($data_keluar),
                    borderColor: '#f43f5e',
                    backgroundColor: gradientKeluar,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#f43f5e',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        color: getTextColor(), // Set teks dinamis
                        font: { weight: 'bold' }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.9)', 
                    titleFont: { size: 13, family: "'Plus Jakarta Sans', sans-serif" },
                    bodyFont: { size: 14, weight: 'bold', family: "'Plus Jakarta Sans', sans-serif" },
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: true
                }
            },
            scales: {
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { color: getTextColor(), font: { weight: '500' } } // Set teks dinamis
                },
                y: { 
                    beginAtZero: true, 
                    grid: { borderDash: [5, 5], color: getGridColor(), drawBorder: false }, // Set garis grid dinamis
                    ticks: { color: getTextColor(), stepSize: 1, font: { weight: '500' } } // Set teks dinamis
                }
            }
        }
    });

    // SCRIPT AJAIB: Memantau perubahan class 'dark' di HTML dan langsung meng-update warna grafik!
    const observer = new MutationObserver(() => {
        inventoryChart.options.scales.x.ticks.color = getTextColor();
        inventoryChart.options.scales.y.ticks.color = getTextColor();
        inventoryChart.options.scales.y.grid.color = getGridColor();
        inventoryChart.options.plugins.legend.labels.color = getTextColor();
        inventoryChart.update();
    });
    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
</script>
@endsection