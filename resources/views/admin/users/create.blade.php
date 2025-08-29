@extends('layouts.app-dashboard-layout')

@section('title', 'Tambah User')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round"
                       d="M12 11c0 1.657-1.343 3-3 3s-3-1.343-3-3 
                          1.343-3 3-3 3 1.343 3 3zM4 21v-2a4 4 0 
                          014-4h8a4 4 0 014 4v2" />
            </svg>
            Tambah User Baru
        </h1>

        <form action="{{ route('admin.users.store') }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="space-y-6">
            @csrf

            {{-- Foto Profil --}}
            <div id="foto-field" class="flex flex-col items-center">
                <div class="relative w-24 h-24 mb-4">
                    <img id="previewFoto" src="{{ asset('default-avatar.png') }}" 
                         alt="Preview Foto" 
                         class="h-24 w-24 rounded-full border shadow-md object-cover">
                </div>
                <input type="file" name="foto" id="foto"
                       class="block text-sm text-gray-500 file:mr-4 file:py-2 file:px-4
                              file:rounded-full file:border-0 file:text-sm file:font-semibold
                              file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                       onchange="previewImage(event)">
            </div>

            {{-- Nama --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" id="name" required
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 
                              focus:ring-blue-500 focus:outline-none">
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="email" required
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 
                              focus:ring-blue-500 focus:outline-none">
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" id="password" required
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 
                              focus:ring-blue-500 focus:outline-none">
            </div>

            {{-- Role --}}
            <div>
                <label for="role" class="block text-sm font-semibold text-gray-700 mb-1">Role</label>
                <select name="role" id="role" required
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 
                               focus:ring-blue-500 focus:outline-none"
                        onchange="toggleRoleFields()">
                    <option value="murid">Murid</option>
                    <option value="guru">Guru</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            {{-- Alamat --}}
            <div id="alamat-field" class="hidden">
                <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
                <textarea name="alamat" id="alamat" rows="2"
                          class="w-full px-4 py-2 rounded-lg border border-gray-300 resize-none
                                 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
            </div>

            {{-- Kelas (khusus murid) --}}
            <div id="kelas-field" class="hidden">
                <label for="kelas" class="block text-sm font-semibold text-gray-700 mb-1">Kelas</label>
                <input type="text" name="kelas" id="kelas"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 
                              focus:ring-blue-500 focus:outline-none">
            </div>

            {{-- Tombol Submit --}}
            <div class="flex justify-end">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold 
                               rounded-lg shadow-md transition duration-300">
                    ➕ Tambah User
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleRoleFields() {
        const role = document.getElementById('role').value;
        document.getElementById('alamat-field').classList.toggle('hidden', !['murid','guru','admin'].includes(role));
        document.getElementById('kelas-field').classList.toggle('hidden', role !== 'murid');
    }

    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            document.getElementById('previewFoto').src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
