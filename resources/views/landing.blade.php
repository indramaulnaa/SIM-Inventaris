<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Inventaris - Dinas Kesehatan</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo_pemkab.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Animasi Latar Belakang Pola (Grid) Bergerak */
        @keyframes moveGrid {
            0% { background-position: 0 0, 10px 10px; }
            100% { background-position: 40px 40px, 50px 50px; } /* Kelipatan dari background-size agar loopingnya mulus */
        }

        .bg-pattern {
            background-color: #f0f9ff;
            background-image: radial-gradient(#3b82f6 0.6px, transparent 0.6px), radial-gradient(#3b82f6 0.6px, #f0f9ff 0.6px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            /* Terapkan animasi pergerakan grid di sini selama 15 detik */
            animation: moveGrid 15s linear infinite; 
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        /* Animasi Kustom untuk Background Blobs (Cahaya Gradasi) */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }

        /* Animasi Mengambang untuk Ikon */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-pattern antialiased text-gray-800 selection:bg-blue-200 selection:text-blue-900 overflow-x-hidden">

    <nav class="fixed w-full z-50 glass-card border-b border-blue-100 shadow-sm transition-all duration-300" data-aos="fade-down" data-aos-duration="800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    
                    <img src="{{ asset('images/logo_pemkab.png') }}" alt="Logo Kab Batang" class="w-11 h-11 object-contain drop-shadow-md">
                    
                    <div>
                        <span class="font-black text-xl tracking-tight text-gray-900">SIM <span class="text-blue-600">Inventaris</span></span>
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Dinas Kesehatan Kabupaten Batang</p>
                    </div>
                </div>
                <div>
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white font-bold py-2.5 px-6 rounded-xl transition shadow-lg shadow-blue-200/50 flex items-center gap-2 transform hover:scale-105">
                            Ke Dashboard
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-blue-700 font-bold hover:bg-blue-50 px-6 py-2.5 rounded-xl transition border-2 border-blue-600 hover:border-blue-700 transform hover:scale-105 inline-block">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-32 pb-16 sm:pt-40 sm:pb-24 lg:pb-32 min-h-screen flex items-center relative">
        <div class="absolute top-20 left-10 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob"></div>
        <div class="absolute top-40 right-10 w-72 h-72 bg-cyan-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-40 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-4000"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative text-center z-10">
            
            <div data-aos="zoom-in" data-aos-duration="1000" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-100 text-blue-700 font-bold text-xs uppercase tracking-wider mb-6 border border-blue-200 shadow-sm">
                <span class="relative flex h-2.5 w-2.5">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-blue-600"></span>
                </span>
                Sistem Terpadu Aktif
            </div>

            <h1 data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000" class="mx-auto max-w-5xl font-black text-5xl sm:text-6xl md:text-7xl tracking-tight text-slate-900 mb-6 leading-tight">
                Kelola Semua Aset Instansi Lebih <br class="hidden sm:block" /> 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-cyan-500 animate-pulse">Cepat & Akurat</span>
            </h1>
            
            <p data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000" class="mx-auto max-w-2xl text-lg sm:text-xl text-gray-600 mb-8 leading-relaxed">
                Sistem modern terintegrasi untuk memantau pergerakan stok, mengelola aset, dan mencetak laporan otomatis secara real-time dalam satu dasbor cerdas.
            </p>

            <div data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000" class="flex flex-wrap justify-center gap-3 mb-12">
                <span class="px-5 py-2.5 bg-white rounded-xl shadow-sm border border-gray-100 font-bold text-gray-700 text-sm flex items-center gap-2 transform transition hover:-translate-y-1 hover:shadow-md cursor-default">
                    <span class="text-lg animate-bounce">✏️</span> Alat Tulis Kantor
                </span>
                <span class="px-5 py-2.5 bg-white rounded-xl shadow-sm border border-gray-100 font-bold text-gray-700 text-sm flex items-center gap-2 transform transition hover:-translate-y-1 hover:shadow-md cursor-default">
                    <span class="text-lg animate-bounce" style="animation-delay: 0.1s;">💻</span> Alat Elektronik
                </span>
                <span class="px-5 py-2.5 bg-white rounded-xl shadow-sm border border-gray-100 font-bold text-gray-700 text-sm flex items-center gap-2 transform transition hover:-translate-y-1 hover:shadow-md cursor-default">
                    <span class="text-lg animate-bounce" style="animation-delay: 0.2s;">🪑</span> Rumah Tangga
                </span>
                <span class="px-5 py-2.5 bg-white rounded-xl shadow-sm border border-gray-100 font-bold text-gray-700 text-sm flex items-center gap-2 transform transition hover:-translate-y-1 hover:shadow-md cursor-default">
                    <span class="text-lg animate-bounce" style="animation-delay: 0.3s;">📦</span> Perlengkapan Lain
                </span>
            </div>
            
            <div data-aos="zoom-in" data-aos-delay="500" data-aos-duration="1000" class="flex justify-center gap-4 flex-col sm:flex-row">
                @auth
                    <a href="{{ route('dashboard') }}" class="relative inline-flex group items-center justify-center px-10 py-4 font-bold text-white transition-all duration-300 bg-blue-600 rounded-2xl hover:bg-blue-700 overflow-hidden shadow-xl shadow-blue-200/50 hover:shadow-2xl hover:shadow-blue-400/50 hover:-translate-y-1">
                        <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover:w-56 group-hover:h-56 opacity-10"></span>
                        <span class="relative">Buka Dashboard Admin</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="relative inline-flex group items-center justify-center px-10 py-4 font-bold text-white transition-all duration-300 bg-blue-600 rounded-2xl hover:bg-blue-700 overflow-hidden shadow-xl shadow-blue-200/50 hover:shadow-2xl hover:shadow-blue-400/50 hover:-translate-y-1">
                        <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover:w-56 group-hover:h-56 opacity-10"></span>
                        <span class="relative">Login Administrator</span>
                    </a>
                @endauth
            </div>

            <div class="mt-28 grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                <div data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000" class="glass-card p-8 rounded-3xl shadow-xl shadow-blue-900/5 border border-white hover:border-blue-300 hover:shadow-blue-200/50 transition duration-500 transform hover:-translate-y-2 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-700 transition-colors">Pencatatan Multikategori</h3>
                    <p class="text-gray-500 leading-relaxed">Catat arus keluar-masuk barang untuk semua jenis aset, mulai dari ATK hingga perangkat elektronik bernilai tinggi.</p>
                </div>

                <div data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000" class="glass-card p-8 rounded-3xl shadow-xl shadow-blue-900/5 border border-white hover:border-red-300 hover:shadow-red-200/50 transition duration-500 transform hover:-translate-y-2 relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-50 rounded-full blur-2xl group-hover:bg-red-100 transition-colors duration-500"></div>
                    <div class="w-16 h-16 bg-gradient-to-br from-red-100 to-red-50 rounded-2xl flex items-center justify-center text-red-500 mb-6 relative group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-300 animate-pulse">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 relative group-hover:text-red-600 transition-colors">Indikator Stok Kritis</h3>
                    <p class="text-gray-500 relative leading-relaxed">Sistem cerdas dengan indikator visual otomatis saat stok barang krusial sudah mencapai batas minimum di gudang.</p>
                </div>

                <div data-aos="fade-up" data-aos-delay="600" data-aos-duration="1000" class="glass-card p-8 rounded-3xl shadow-xl shadow-blue-900/5 border border-white hover:border-cyan-300 hover:shadow-cyan-200/50 transition duration-500 transform hover:-translate-y-2 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-cyan-100 to-cyan-50 rounded-2xl flex items-center justify-center text-cyan-600 mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-cyan-700 transition-colors">Laporan & Berita Acara</h3>
                    <p class="text-gray-500 leading-relaxed">Dilengkapi fitur bukti foto nota/kwitansi, cetak dokumen Berita Acara Serah Terima, dan export rekap Excel/PDF instan.</p>
                </div>
            </div>

        </div>
    </main>

    <footer class="glass-card border-t border-blue-100 py-8 text-center text-sm mt-auto relative z-10">
        <a href="https://www.linkedin.com/in/indramaulanahasan" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-blue-600 font-medium transition-colors duration-300">
            &copy; {{ date('Y') }} Sistem Informasi Manajemen Inventaris - Magang UNNES.
        </a>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            offset: 50,
        });
    </script>
</body>
</html>