@extends('layouts.app')

@section('header', 'Riwayat Aktivitas User')

@section('content')
<div class="container mx-auto max-w-7xl relative z-0">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        
        <div data-aos="fade-right" class="bg-white dark:bg-slate-800 px-6 py-4 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-5 hover:shadow-lg dark:hover:shadow-slate-900/20 transition-all duration-300 group cursor-default">
            <div class="p-3.5 bg-gradient-to-br from-slate-700 to-slate-900 text-white rounded-xl shadow-lg shadow-slate-500/30 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.485 13.515a12.004 12.004 0 00-16.97 0M22 12A10 10 0 002 12"></path></svg>
            </div>
            <div>
                <h2 class="text-xl font-black text-slate-800 dark:text-white tracking-tight transition-colors duration-300">Log Operasional Sistem</h2>
                <p class="text-[12px] text-slate-400 dark:text-slate-500 font-medium mt-0.5 transition-colors duration-300">Mencatat seluruh aktivitas penambahan dan pengeluaran stok di gudang.</p>
            </div>
        </div>
        
        <div data-aos="fade-left" class="flex items-center gap-3 bg-blue-50/80 dark:bg-blue-500/10 border border-blue-100 dark:border-blue-500/20 px-5 py-3 rounded-2xl shadow-sm transition-colors duration-300">
            <span class="relative flex h-3.5 w-3.5">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-blue-600 dark:bg-blue-500"></span>
            </span>
            <span class="text-sm font-black text-blue-700 dark:text-blue-400 tracking-wide uppercase transition-colors duration-300">Pemantauan Aktif</span>
        </div>
    </div>

    <div data-aos="fade-up" data-aos-delay="100" class="bg-white dark:bg-slate-800 shadow-sm hover:shadow-md transition-all duration-300 rounded-3xl overflow-hidden border border-slate-100 dark:border-slate-700">
        
        <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 flex flex-col transition-colors duration-300">
            <form action="{{ route('aktivitas-user.index') ?? '#' }}" method="GET" class="flex flex-col lg:flex-row gap-4 items-center w-full">
                
                <div class="relative w-full lg:w-1/3 group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 dark:text-slate-500 group-focus-within:text-blue-500 dark:group-focus-within:text-blue-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari admin / keterangan..." class="w-full pl-11 pr-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm font-medium transition-all text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500">
                </div>

                <div class="w-full lg:w-48">
                    <select name="modul" class="w-full px-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm font-medium text-slate-700 dark:text-slate-300 cursor-pointer transition-colors duration-300 shadow-sm appearance-none">
                        <option value="" class="dark:bg-slate-800">Semua Modul</option>
                        <option value="Barang Masuk" {{ request('modul') == 'Barang Masuk' ? 'selected' : '' }} class="dark:bg-slate-800">Barang Masuk</option>
                        <option value="Barang Keluar" {{ request('modul') == 'Barang Keluar' ? 'selected' : '' }} class="dark:bg-slate-800">Barang Keluar</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 w-full lg:w-auto bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-1.5 focus-within:border-blue-500 dark:focus-within:border-blue-500 focus-within:ring-4 focus-within:ring-blue-500/10 transition-all duration-300 shadow-sm">
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="py-1 px-2 outline-none text-sm text-slate-600 dark:text-slate-300 font-medium bg-transparent cursor-pointer dark:[color-scheme:dark] transition-colors">
                    <span class="text-slate-300 dark:text-slate-600 font-bold text-sm transition-colors">s/d</span>
                    <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="py-1 px-2 outline-none text-sm text-slate-600 dark:text-slate-300 font-medium bg-transparent cursor-pointer dark:[color-scheme:dark] transition-colors">
                </div>

                <div class="flex gap-2 w-full lg:w-auto ml-auto">
                    <button type="submit" class="w-full md:w-auto bg-slate-800 dark:bg-slate-700 hover:bg-slate-900 dark:hover:bg-slate-600 text-white font-bold py-2.5 px-6 rounded-xl transition-all shadow-sm shadow-slate-800/20 hover:shadow-md text-sm">Filter Log</button>
                    @if(request('search') || request('modul') || request('tanggal_mulai') || request('tanggal_akhir'))
                        <a href="{{ route('aktivitas-user.index') ?? '#' }}" class="w-full md:w-auto bg-slate-100 dark:bg-slate-900 hover:bg-slate-200 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold py-2.5 px-4 rounded-xl text-center flex items-center justify-center text-sm border border-slate-200 dark:border-slate-700 transition-colors duration-300">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto p-1">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700 transition-colors duration-300">
                        <th class="px-6 py-5 text-left text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest w-48">Waktu Kejadian</th>
                        <th class="px-6 py-5 text-left text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Admin (User)</th>
                        <th class="px-6 py-5 text-center text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Modul</th>
                        <th class="px-6 py-5 text-left text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Aktivitas</th>
                        <th class="px-6 py-5 text-left text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Keterangan Tambahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50 bg-white dark:bg-slate-800 transition-colors duration-300">
                    @forelse($logs as $item)
                    <tr class="hover:bg-blue-50/40 dark:hover:bg-blue-900/10 transition-colors duration-200 group">
                        
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex flex-col">
                                <span class="text-slate-800 dark:text-slate-200 font-black text-sm transition-colors duration-300">{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}</span>
                                <span class="text-slate-400 dark:text-slate-500 text-[11px] font-bold flex items-center mt-1 transition-colors duration-300">
                                    <svg class="w-3.5 h-3.5 mr-1 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('H:i:s') }} WIB
                                </span>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-blue-100 dark:bg-blue-900/50 border border-blue-200 dark:border-slate-700 flex items-center justify-center text-blue-600 dark:text-blue-400 font-black text-sm shrink-0 group-hover:scale-110 group-hover:bg-blue-600 dark:group-hover:bg-blue-500 group-hover:text-white transition-all duration-300 shadow-sm">
                                    {{ strtoupper(substr($item->user->name ?? 'A', 0, 1)) }}
                                </div>
                                <span class="text-blue-600 dark:text-blue-400 font-bold text-sm hover:underline cursor-default transition-colors duration-300">{{ $item->user->name ?? 'User Dihapus' }}</span>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4 text-center">
                            @php
                                $modulText = $item->modul ?? 'Sistem';
                                $modulLower = strtolower($modulText);
                                $badgeColor = 'bg-slate-50 dark:bg-slate-800/80 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-slate-700'; 
                                
                                if (str_contains($modulLower, 'masuk')) {
                                    $badgeColor = 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-100 dark:border-emerald-500/20';
                                } elseif (str_contains($modulLower, 'keluar')) {
                                    $badgeColor = 'bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-100 dark:border-amber-500/20';
                                } elseif (str_contains($modulLower, 'user') || str_contains($modulLower, 'login')) {
                                    $badgeColor = 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border-indigo-100 dark:border-indigo-500/20';
                                } elseif (str_contains($modulLower, 'barang')) {
                                    $badgeColor = 'bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-100 dark:border-blue-500/20';
                                }
                            @endphp
                            <span class="inline-flex items-center px-4 py-1.5 rounded-lg font-black text-[11px] {{ $badgeColor }} border shadow-sm transition-colors duration-300">
                                {{ $modulText }}
                            </span>
                        </td>
                        
                        <td class="px-6 py-4">
                            <p class="text-slate-800 dark:text-slate-200 text-sm font-bold leading-relaxed transition-colors duration-300">
                                {{ $item->aksi ?? $item->aktivitas ?? '-' }}
                            </p>
                        </td>

                        <td class="px-6 py-4">
                            <p class="text-slate-500 dark:text-slate-400 text-sm italic font-medium leading-relaxed group-hover:text-slate-700 dark:group-hover:text-slate-300 transition-colors duration-300">
                                {{ $item->keterangan ?? '-' }}
                            </p>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-400 dark:text-slate-500 transition-colors duration-300">
                                <div class="w-24 h-24 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mb-5 border border-slate-100 dark:border-slate-700 shadow-inner transition-colors duration-300">
                                    <svg class="w-12 h-12 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <p class="font-black text-xl text-slate-700 dark:text-slate-300 mb-2 tracking-tight transition-colors duration-300">Belum Ada Rekam Jejak</p>
                                <p class="text-sm font-medium text-slate-500 dark:text-slate-400 max-w-md mx-auto leading-relaxed transition-colors duration-300">Sistem belum mencatat aktivitas apapun atau tidak ada data yang sesuai dengan filter pencarian Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(method_exists($logs, 'links') && $logs->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/30 dark:bg-slate-900/30 transition-colors duration-300">
            {{ $logs->links() }}
        </div>
        @endif

    </div>
</div>
@endsection