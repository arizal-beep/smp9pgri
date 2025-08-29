@extends('layouts.app-dashboard-layout')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Daftar Kelas</h1>
        <a href="{{ route('kelas.create') }}" class="px-5 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
            + Tambah Kelas
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-100 text-green-800 rounded-lg shadow">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto mt-4">
        <table class="min-w-full border divide-y divide-gray-200 shadow rounded-lg">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-gray-600 font-medium uppercase tracking-wider">#</th>
                    <th class="px-6 py-3 text-left text-gray-600 font-medium uppercase tracking-wider">Nama Kelas</th>
                    <th class="px-6 py-3 text-left text-gray-600 font-medium uppercase tracking-wider">Wali Kelas</th>
                    <th class="px-6 py-3 text-left text-gray-600 font-medium uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($kelas as $index => $k)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-800">{{ $k->nama_kelas }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ $k->wali_kelas ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap space-x-2">
                        <a href="{{ route('kelas.edit', $k->id) }}" class="px-3 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition">Edit</a>
                        <form action="{{ route('kelas.destroy', $k->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
