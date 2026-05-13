@extends('layouts.app')

@section('header', 'Master Kategori Barang')

@section('content')
<div class="container mx-auto max-w-4xl">
    
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
            <h3 class="font-bold text-gray-700">Daftar Kategori ATK</h3>
            <button onclick="openModal('add')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition transform hover:scale-105">
                + Tambah Kategori
            </button>
        </div>

        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">No</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Nama Kategori</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-gray-600 uppercase">Jumlah Barang</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $index => $kat)
                <tr class="hover:bg-indigo-50/30 transition">
                    <td class="px-5 py-4 border-b text-sm">{{ $index + 1 }}</td>
                    <td class="px-5 py-4 border-b text-sm font-bold text-gray-800">{{ $kat->nama_kategori }}</td>
                    <td class="px-5 py-4 border-b text-sm text-center">
                        <span class="bg-gray-100 text-gray-600 py-1 px-3 rounded-full text-xs font-bold">
                            {{ $kat->barangs_count }} Item
                        </span>
                    </td>
                    <td class="px-5 py-4 border-b text-sm text-center">
                        <div class="flex justify-center space-x-3">
                            <button onclick="openModal('edit', {{ $kat->id }}, '{{ $kat->nama_kategori }}')" class="text-blue-600 hover:underline font-bold">Edit</button>
                            <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-bold">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-10 text-center text-gray-400">Belum ada kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="modalKategori" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border-t-8 border-indigo-600">
        <div class="p-6">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-800 mb-4">Tambah Kategori</h3>
            <form id="formKategori" action="{{ route('kategori.store') }}" method="POST">
                @csrf
                <div id="methodField"></div>
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="inputNama" required 
                        class="w-full px-4 py-2 border-2 border-gray-100 rounded-xl focus:border-indigo-500 outline-none transition">
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-500 font-bold hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg shadow-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(mode, id = null, nama = '') {
        const modal = document.getElementById('modalKategori');
        const title = document.getElementById('modalTitle');
        const form = document.getElementById('formKategori');
        const input = document.getElementById('inputNama');
        const methodField = document.getElementById('methodField');

        modal.classList.remove('hidden');
        input.value = nama;

        if (mode === 'edit') {
            title.innerText = 'Edit Kategori';
            form.action = `/kategori/${id}`;
            methodField.innerHTML = '@method("PUT")';
        } else {
            title.innerText = 'Tambah Kategori';
            form.action = "{{ route('kategori.store') }}";
            methodField.innerHTML = '';
        }
    }

    function closeModal() {
        document.getElementById('modalKategori').classList.add('hidden');
    }
</script>
@endsection