@extends('layouts.app-dashboard-layout')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Tambah Kelas</h1>

    <form action="{{ route('kelas.store') }}" method="POST" class="bg-white shadow rounded-lg p-4">
        @csrf
        <div class="mb-3">
            <label class="block text-sm font-medium">Nama Kelas</label>
            <input type="text" name="nama_kelas" class="w-full px-3 py-2 border rounded-lg" required>
        </div>

        <div class="mb-3">
            <label class="block text-sm font-medium">Wali Kelas</label>
            <input type="text" name="wali_kelas" class="w-full px-3 py-2 border rounded-lg">
        </div>

        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Simpan</button>
        <a href="{{ route('kelas.index') }}" class="ml-2 px-4 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500">Batal</a>
    </form>
</div>
@endsection
