@extends('layouts.app')

@section('header', 'Manajemen Pengguna')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mx-auto max-w-7xl relative z-0">

    @if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const isDark = document.documentElement.classList.contains('dark');
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                showConfirmButton: false,
                timer: 2000,
                background: isDark ? '#1e293b' : '#ffffff',
                color: isDark ? '#f8fafc' : '#1e293b',
                customClass: { 
                    popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-slate-100'), 
                    title: 'font-black text-2xl' 
                }
            });
        });
    </script>
    @endif

    @if($errors->any())
    <div data-aos="fade-down" class="bg-rose-50 dark:bg-rose-500/10 border-l-4 border-rose-500 text-rose-700 dark:text-rose-400 p-4 mb-6 shadow-sm rounded-r-xl flex items-start transition-colors duration-300">
        <svg class="w-6 h-6 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <div>
            <p class="font-bold text-sm mb-1">Terjadi Kesalahan!</p>
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        
        <div data-aos="fade-right" class="bg-white dark:bg-slate-800 px-6 py-4 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-5 hover:shadow-lg dark:hover:shadow-indigo-900/20 transition-all duration-300 group cursor-default">
            <div class="p-3.5 bg-gradient-to-br from-indigo-500 to-purple-500 text-white rounded-xl shadow-lg shadow-indigo-500/30 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <div>
                <h2 class="text-xl font-black text-slate-800 dark:text-white tracking-tight transition-colors duration-300">Data Administrator</h2>
                <p class="text-[12px] text-slate-400 dark:text-slate-500 font-medium mt-0.5 transition-colors duration-300">Total <span class="font-bold text-indigo-500 dark:text-indigo-400">{{ $users->count() ?? 0 }}</span> pengguna terdaftar.</p>
            </div>
        </div>
        
        @if(auth()->id() == 1)
        <div data-aos="fade-left">
            <button onclick="openModalTambah()" class="relative inline-flex group items-center px-6 py-3 font-bold text-white transition-all duration-300 bg-gradient-to-r from-blue-600 to-blue-500 rounded-xl hover:from-blue-700 hover:to-blue-600 shadow-lg shadow-blue-500/30 hover:shadow-xl hover:-translate-y-1">
                <span class="relative flex items-center gap-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    Tambah Pengguna
                </span>
            </button>
        </div>
        @endif
    </div>

    <div data-aos="fade-up" data-aos-delay="100" class="bg-white dark:bg-slate-800 shadow-sm hover:shadow-md transition-all duration-300 rounded-3xl overflow-hidden border border-slate-100 dark:border-slate-700 p-2">
        <div class="overflow-x-auto rounded-2xl border border-slate-50 dark:border-slate-700/50 transition-colors duration-300">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-700 transition-colors duration-300">
                        <th class="px-6 py-5 text-left text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest rounded-tl-xl">Pengguna</th>
                        <th class="px-6 py-5 text-left text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Alamat Email</th>
                        <th class="px-6 py-5 text-center text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Hak Akses</th>
                        <th class="px-6 py-5 text-center text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest rounded-tr-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50 bg-white dark:bg-slate-800 transition-colors duration-300">
                    @forelse($users as $item)
                    <tr class="hover:bg-blue-50/30 dark:hover:bg-blue-900/20 transition-colors duration-200 group">
                        
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-100 to-cyan-100 dark:from-blue-900/50 dark:to-cyan-900/50 border-2 border-white dark:border-slate-700 shadow-sm flex items-center justify-center text-blue-600 dark:text-blue-400 font-black text-lg group-hover:scale-110 transition-all duration-300">
                                    {{ strtoupper(substr($item->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-slate-800 dark:text-slate-200 font-bold text-sm mb-0.5 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">{{ $item->name }}</p>
                                    @if(auth()->id() == $item->id)
                                        <span class="inline-block text-[10px] font-black text-emerald-500 dark:text-emerald-400 uppercase tracking-wider bg-emerald-50 dark:bg-emerald-500/10 px-2 py-0.5 rounded-md border border-emerald-100 dark:border-emerald-500/20 transition-colors duration-300">Anda Sendiri</span>
                                    @else
                                        <p class="text-slate-400 dark:text-slate-500 text-xs font-medium transition-colors">Terdaftar: {{ $item->created_at->format('d M Y') }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4">
                            <a href="mailto:{{ $item->email }}" class="text-slate-500 dark:text-slate-400 font-medium text-sm hover:text-blue-600 dark:hover:text-blue-400 transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                {{ $item->email }}
                            </a>
                        </td>
                        
                        <td class="px-6 py-4 text-center">
                            @if($item->id == 1)
                                <span class="inline-flex items-center px-3 py-1 rounded-full font-bold text-[11px] bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-100 dark:border-rose-500/20 shadow-sm uppercase tracking-wider transition-colors duration-300">
                                    Super Admin
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full font-bold text-[11px] bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20 shadow-sm uppercase tracking-wider transition-colors duration-300">
                                    Administrator
                                </span>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center space-x-2 opacity-70 group-hover:opacity-100 transition-opacity duration-300">
                                
                                @if(auth()->id() == 1 || auth()->id() == $item->id)
                                <button type="button" onclick="openModalEdit({{ $item->id }})" class="p-2.5 bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 hover:bg-blue-600 dark:hover:bg-blue-500 hover:text-white dark:hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Edit Pengguna">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                @endif
                                
                                @if(auth()->id() == 1)
                                    @if(auth()->id() != $item->id)
                                    <form id="form-delete-{{ $item->id }}" action="{{ route('manajemen-user.destroy', $item->id) }}" method="POST" class="hidden">
                                        @csrf @method('DELETE')
                                    </form>
                                    <button type="button" onclick="confirmDelete('{{ $item->id }}', '{{ addslashes($item->name) }}')" class="p-2.5 bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 hover:bg-rose-600 dark:hover:bg-rose-500 hover:text-white dark:hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Hapus Pengguna">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                    @else
                                    <button type="button" disabled class="p-2.5 bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-600 rounded-xl cursor-not-allowed transition-colors duration-300" title="Tidak dapat menghapus akun sendiri">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    </button>
                                    @endif
                                @endif
                                
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-400 dark:text-slate-500 transition-colors">
                                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mb-4 border border-slate-100 dark:border-slate-700 transition-colors">
                                    <svg class="w-10 h-10 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <p class="font-bold text-lg text-slate-600 dark:text-slate-300 mb-1 transition-colors">Belum Ada Pengguna Lain</p>
                                <p class="text-sm font-medium text-slate-400 dark:text-slate-500 transition-colors">Silakan tambahkan administrator baru untuk sistem ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(auth()->id() == 1)
<div id="modalTambah" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300">
    <div class="fixed inset-0 bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm" onclick="closeModal('modalTambah', 'modalContentTambah')"></div>
    
    <div class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-2xl w-full max-w-xl transform scale-95 transition-all duration-300 flex flex-col max-h-full overflow-hidden border border-slate-100 dark:border-slate-700" id="modalContentTambah">
        
        <div class="px-8 py-6 border-b border-slate-100 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/50 flex justify-between items-center z-10 transition-colors duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-400 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-800 dark:text-white tracking-tight transition-colors">Tambah Pengguna Baru</h3>
                    <p class="text-[12px] text-slate-500 dark:text-slate-400 font-medium mt-0.5 transition-colors">Berikan akses administrator ke sistem.</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('modalTambah', 'modalContentTambah')" class="text-slate-400 dark:text-slate-500 hover:text-rose-500 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 p-2.5 rounded-xl transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form action="{{ route('manajemen-user.store') }}" method="POST" class="overflow-y-auto p-8 scroll-smooth">
            @csrf
            <div class="space-y-6">
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required placeholder="Masukkan nama..." class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm font-medium text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-all duration-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Alamat Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" required placeholder="admin@dinkes.go.id" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm font-medium text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-all duration-300">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Kata Sandi <span class="text-rose-500">*</span></label>
                        <input type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-all duration-300">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Konfirmasi Sandi <span class="text-rose-500">*</span></label>
                        <input type="password" name="password_confirmation" required placeholder="Ulangi sandi" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none text-sm text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-all duration-300">
                    </div>
                </div>

            </div>

            <div class="mt-8 flex justify-end gap-3 border-t border-slate-100 dark:border-slate-700 pt-6 transition-colors duration-300">
                <button type="button" onclick="closeModal('modalTambah', 'modalContentTambah')" class="px-6 py-3 font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl text-sm transition-colors duration-300">Batal</button>
                <button type="submit" class="px-8 py-3 font-bold text-white bg-blue-600 dark:bg-blue-500 hover:bg-blue-700 dark:hover:bg-blue-600 rounded-xl shadow-lg shadow-blue-500/30 hover:-translate-y-0.5 transition-all text-sm">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>
@endif

@foreach($users as $item)
    @if(auth()->id() == 1 || auth()->id() == $item->id)
    <div id="modalEdit{{ $item->id }}" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300">
        <div class="fixed inset-0 bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm" onclick="closeModal('modalEdit{{ $item->id }}', 'modalContentEdit{{ $item->id }}')"></div>
        
        <div class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-2xl w-full max-w-xl transform scale-95 transition-all duration-300 flex flex-col max-h-full overflow-hidden border border-slate-100 dark:border-slate-700" id="modalContentEdit{{ $item->id }}">
            
            <div class="px-8 py-6 border-b border-slate-100 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/50 flex justify-between items-center z-10 transition-colors duration-300">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-800 dark:text-white tracking-tight transition-colors">Edit Pengguna</h3>
                        <p class="text-[12px] text-slate-500 dark:text-slate-400 font-medium mt-0.5 transition-colors">Ubah informasi untuk: <strong class="text-indigo-600 dark:text-indigo-400">{{ $item->name }}</strong></p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('modalEdit{{ $item->id }}', 'modalContentEdit{{ $item->id }}')" class="text-slate-400 dark:text-slate-500 hover:text-rose-500 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 p-2.5 rounded-xl transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form action="{{ route('manajemen-user.update', $item->id) }}" method="POST" class="overflow-y-auto p-8 scroll-smooth">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Nama Lengkap</label>
                        <input type="text" name="name" required value="{{ $item->name }}" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 outline-none text-sm font-medium text-slate-800 dark:text-slate-200 transition-all duration-300">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Alamat Email</label>
                        <input type="email" name="email" required value="{{ $item->email }}" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 outline-none text-sm font-medium text-slate-800 dark:text-slate-200 transition-all duration-300">
                    </div>

                    <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-500/10 border border-amber-100 dark:border-amber-500/20 mb-2 transition-colors duration-300">
                        <p class="text-xs font-bold text-amber-600 dark:text-amber-400 mb-1 transition-colors"><span class="text-amber-500">💡</span> Info Keamanan</p>
                        <p class="text-[11px] font-medium text-amber-700 dark:text-amber-500 transition-colors">Kosongkan kolom kata sandi di bawah jika Anda tidak ingin mengubahnya.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-2">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Kata Sandi Baru</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 outline-none text-sm text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-all duration-300">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1 transition-colors">Konfirmasi Sandi Baru</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi sandi baru" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 outline-none text-sm text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 transition-all duration-300">
                        </div>
                    </div>

                </div>

                <div class="mt-8 flex justify-end gap-3 border-t border-slate-100 dark:border-slate-700 pt-6 transition-colors duration-300">
                    <button type="button" onclick="closeModal('modalEdit{{ $item->id }}', 'modalContentEdit{{ $item->id }}')" class="px-6 py-3 font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl text-sm transition-colors duration-300">Batal</button>
                    <button type="submit" class="px-8 py-3 font-bold text-white bg-indigo-600 dark:bg-indigo-500 hover:bg-indigo-700 dark:hover:bg-indigo-600 rounded-xl shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition-all text-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    @endif
@endforeach

<script>
    // ==========================================
    // LOGIKA MODAL POPUP & SWEETALERT
    // ==========================================
    function openModalTambah() {
        const modal = document.getElementById('modalTambah');
        // Pastikan elemen ada sebelum dibuka (jaga-jaga jika login bkn super admin)
        if(modal) {
            const content = document.getElementById('modalContentTambah');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
        }
    }

    function openModalEdit(id) {
        const modal = document.getElementById('modalEdit' + id);
        if(modal) {
            const content = document.getElementById('modalContentEdit' + id);
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
        }
    }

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

    function confirmDelete(id, name) {
        const isDark = document.documentElement.classList.contains('dark');
        Swal.fire({
            title: 'Cabut Akses Pengguna?',
            html: `Anda yakin ingin menghapus akun <b>${name}</b>? Mereka tidak akan bisa masuk ke sistem lagi.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f43f5e',
            cancelButtonColor: isDark ? '#475569' : '#94a3b8',
            confirmButtonText: 'Ya, Hapus Akun!',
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