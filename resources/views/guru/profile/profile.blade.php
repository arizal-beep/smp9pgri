@extends('layouts.app-dashboard-layout')

@section('title', 'Profil Saya')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-10 text-gray-900 dark:text-gray-100">Profil Guru</h1>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg shadow-md transition-all">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white/70 backdrop-blur-md shadow-xl rounded-2xl p-10 flex flex-col md:flex-row items-center md:items-start gap-10 transition-all">
        <!-- Foto Profil -->
        <div class="flex flex-col items-center">
            <div class="w-40 h-40 rounded-full overflow-hidden border-4 border-blue-400 shadow-lg mb-5">
                <img id="previewFoto" 
     src="{{ $guru->foto ? asset('storage/uploads/foto_profile/'.$guru->foto) : asset('images/default-profile.png') }}" 
     alt="Foto Profil" class="w-full h-full object-cover transition-all duration-300 hover:scale-105">

            </div>
            <label class="cursor-pointer px-6 py-2 bg-blue-500 text-white rounded-full text-sm font-semibold shadow hover:bg-blue-600 transition">
                Ganti Foto
                <input type="file" name="foto" accept="image/*" class="hidden" onchange="previewImage(event)">
            </label>
        </div>

        <!-- Info Profil -->
        <div class="flex-1 w-full">
            <form action="{{ route('guru.profile.update', $guru->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 font-medium">Nama</label>
                    <input type="text" value="{{ $guru->nama }}" readonly
                           class="w-full px-5 py-3 border rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-blue-300 transition">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 font-medium">Email</label>
                    <input type="email" value="{{ $guru->email }}" readonly
                           class="w-full px-5 py-3 border rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-blue-300 transition">
                </div>

                <!-- No HP -->
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 font-medium">No HP</label>
                    <input type="text" value="{{ $guru->no_hp }}" readonly
                           class="w-full px-5 py-3 border rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-blue-300 transition">
                </div>

                <!-- Alamat -->
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 font-medium">Alamat</label>
                    <textarea readonly
                              class="w-full px-5 py-3 border rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-blue-300 transition">{{ $guru->alamat }}</textarea>
                </div>

                <button type="submit" class="w-full md:w-auto px-8 py-3 bg-gradient-to-r from-blue-500 to-indigo-500 text-white font-semibold rounded-full shadow-lg hover:from-blue-600 hover:to-indigo-600 transition-all">
                    Simpan Foto
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('previewFoto');
        output.src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection
