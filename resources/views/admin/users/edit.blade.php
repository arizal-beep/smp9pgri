@extends('layouts.app-dashboard-layout')

@section('title', 'Edit User')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-200">
        
        {{-- Foto Profil di Atas --}}
        <div class="flex flex-col items-center mb-6">
            @if($user->foto)
                <img src="{{ asset('storage/' . $user->foto) }}" 
                     alt="Foto Profil" 
                     class="h-28 w-28 rounded-full border-4 border-blue-500 shadow-md object-cover mb-3">
            @else
                <div class="h-28 w-28 flex items-center justify-center bg-gray-200 rounded-full text-gray-500 mb-3">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round"
                               d="M5.121 17.804A13.937 13.937 0 0112 15c2.485 0 
                               4.779.655 6.879 1.804M15 11a3 3 0 11-6 
                               0 3 3 0 016 0z" />
                    </svg>
                </div>
            @endif

            {{-- Input ganti foto --}}
            <label class="block">
                <input type="file" name="foto" id="foto"
                       class="hidden" onchange="previewImage(event)">
                <span class="cursor-pointer px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 text-sm">
                    Ganti Foto
                </span>
            </label>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            Edit User: {{ $user->name }}
        </h1>

        <form action="{{ route('admin.users.update', $user) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" id="name" value="{{ $user->name }}" required
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="email" value="{{ $user->email }}" required
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" id="password" placeholder="Kosongkan jika tidak ingin diubah"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            {{-- Role --}}
            <div>
                <label for="role" class="block text-sm font-semibold text-gray-700 mb-1">Role</label>
                <select name="role" id="role" required
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        onchange="toggleRoleFields()">
                    <option value="murid" {{ $user->role == 'murid' ? 'selected' : '' }}>Murid</option>
                    <option value="guru" {{ $user->role == 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            {{-- Alamat --}}
            <div id="alamat-field" class="{{ in_array($user->role, ['murid','guru','admin']) ? '' : 'hidden' }}">
                <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
                <textarea name="alamat" id="alamat" rows="2"
                          class="w-full px-4 py-2 rounded-lg border border-gray-300 resize-none
                                 focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('alamat', $user->alamat ?? '') }}</textarea>
            </div>

            {{-- Kelas --}}
            <div id="kelas-field" class="{{ $user->role == 'murid' ? '' : 'hidden' }}">
                <label for="kelas" class="block text-sm font-semibold text-gray-700 mb-1">Kelas</label>
                <input type="text" name="kelas" id="kelas" 
                       value="{{ old('kelas', $user->kelas ?? '') }}"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            {{-- Submit --}}
            <div class="flex justify-end">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-300">
                    Perbarui User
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
            const img = document.querySelector('img');
            img.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
