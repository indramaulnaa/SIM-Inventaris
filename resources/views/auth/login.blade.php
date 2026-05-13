<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIM Inventaris Dinas Kesehatan</title>
    
    <link rel="icon" type="image/png" href="{{ asset('images/logo_pemkab.png') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Animasi Latar Belakang Pola (Grid) Bergerak */
        @keyframes moveGrid {
            0% { background-position: 0 0, 10px 10px; }
            100% { background-position: 40px 40px, 50px 50px; }
        }
        .bg-pattern {
            background-color: #f0f9ff;
            background-image: radial-gradient(#3b82f6 0.6px, transparent 0.6px), radial-gradient(#3b82f6 0.6px, #f0f9ff 0.6px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            animation: moveGrid 15s linear infinite;
        }

        /* Efek Kaca (Glassmorphism) untuk Kotak Login */
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        /* Animasi Cahaya Latar Belakang (Blobs) */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 7s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }

        /* Animasi Muncul Halus saat Halaman Dibuka */
        @keyframes slideUpFade {
            0% { opacity: 0; transform: translateY(40px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-up {
            animation: slideUpFade 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="bg-pattern min-h-screen flex items-center justify-center p-4 relative overflow-hidden selection:bg-blue-200 selection:text-blue-900">

    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob pointer-events-none"></div>
    <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-cyan-300 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000 pointer-events-none"></div>
    <div class="absolute -bottom-10 left-1/3 w-96 h-96 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000 pointer-events-none"></div>

    <div class="glass-card w-full max-w-md rounded-3xl shadow-2xl shadow-blue-900/10 p-8 sm:p-10 relative z-10 animate-slide-up opacity-0">
        
        <div class="text-center mb-8">
            <img src="{{ asset('images/logo_pemkab.png') }}" alt="Logo Kabupaten Batang" class="w-20 h-20 mx-auto mb-5 object-contain drop-shadow-md transform transition duration-500 hover:scale-110">
            <h2 class="text-3xl font-black text-gray-900 tracking-tight">Selamat Datang</h2>
            <p class="text-gray-500 mt-2 text-sm font-medium">SIM Inventaris Dinas Kesehatan</p>
        </div>

        <form action="{{ route('login.proses') }}" method="POST" class="space-y-5">
            @csrf
            
            @error('email')
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm flex items-center shadow-sm animate-pulse">
                <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ $message }}
            </div>
            @enderror

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5 ml-1">Alamat Email</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-blue-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full pl-11 pr-4 py-3 bg-white/60 border-2 border-gray-200 rounded-xl focus:bg-white focus:border-blue-500 outline-none transition-all duration-300 text-sm placeholder-gray-400"
                        placeholder="admin@dinkes.go.id">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5 ml-1">Kata Sandi</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-blue-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <input type="password" name="password" required
                        class="w-full pl-11 pr-4 py-3 bg-white/60 border-2 border-gray-200 rounded-xl focus:bg-white focus:border-blue-500 outline-none transition-all duration-300 text-sm placeholder-gray-400"
                        placeholder="••••••••">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full relative inline-flex group items-center justify-center px-6 py-3.5 font-bold text-white transition-all duration-300 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-xl hover:from-blue-700 hover:to-cyan-600 overflow-hidden shadow-lg shadow-blue-200/50 hover:shadow-xl hover:-translate-y-1">
                    <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover:w-full group-hover:h-56 opacity-10"></span>
                    <span class="relative flex items-center gap-2">
                        Login
                        <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </span>
                </button>
            </div>
        </form>

        <div class="mt-8 text-center">
            <a href="{{ route('landing') }}" class="inline-flex items-center text-sm font-bold text-gray-400 hover:text-blue-600 transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Beranda
            </a>
        </div>

    </div>

    <div class="absolute bottom-6 left-0 w-full text-center z-10 px-4">
        <a href="https://www.linkedin.com/in/indramaulanahasan" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-slate-500 hover:text-blue-600 transition-colors duration-300">
            &copy; 2026 Sistem Informasi Manajemen Inventaris - Magang UNNES.
        </a>
    </div>

</body>
</html>