<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ManajemenUserController extends Controller
{
    // Menampilkan halaman dan data user
    public function index()
    {
        $users = User::latest()->get();
        return view('manajemen-user.index', compact('users'));
    }

    // Menyimpan user baru
    public function store(Request $request)
    {
        // 1. GEMBOK TAMBAH USER: Jika yang login BUKAN Super Admin (ID 1) -> TOLAK!
        if (auth()->id() !== 1) {
            return back()->with('error', 'Akses Ditolak! Hanya Super Admin yang berhak menambahkan pengguna baru.');
        }

        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // Harus ada input password_confirmation
        ]);

        // Simpan ke database dengan password yang dienkripsi
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('manajemen-user.index')->with('success', 'Akun pengguna baru berhasil ditambahkan!');
    }

    // Memperbarui data & password user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $currentUser = auth()->user();

        // 1. GEMBOK EDIT: Jika yang login BUKAN Super Admin (ID 1), 
        // dan dia mencoba mengedit ID yang BUKAN miliknya sendiri -> TOLAK!
        if ($currentUser->id !== 1 && $currentUser->id !== $user->id) {
            return back()->with('error', 'Akses Ditolak! Anda hanya diizinkan mengubah kata sandi untuk akun Anda sendiri.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed', 
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        // Hanya ubah password jika kolom password diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('manajemen-user.index')->with('success', 'Data akun berhasil diperbarui!');
    }

    // Menghapus user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $currentUser = auth()->user();
        
        // 1. GEMBOK HAPUS UTAMA: Jika yang login BUKAN Super Admin (ID 1) -> TOLAK!
        if ($currentUser->id !== 1) {
            return back()->with('error', 'Akses Ditolak! Hanya Super Admin yang berhak menghapus akun pengguna.');
        }

        // 2. PROTEKSI SUPER ADMIN: Akun Super Admin mutlak tidak boleh dihapus oleh siapapun
        if ($user->id === 1) {
            return back()->with('error', 'Gagal! Akun Super Admin adalah akun mutlak dan tidak boleh dihapus.');
        }
        
        // 3. PROTEKSI DIRI SENDIRI: Mencegah Super Admin menghapus akunnya sendiri saat sedang login
        if ($currentUser->id === $user->id) {
            return back()->with('error', 'Gagal! Anda tidak bisa menghapus akun Anda sendiri saat sedang login.');
        }

        $user->delete();
        return redirect()->route('manajemen-user.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}