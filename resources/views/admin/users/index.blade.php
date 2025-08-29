@extends('layouts.app-dashboard-layout')

@section('title', 'Manajemen User')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-2">
            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round"
                       d="M17 20h5v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2h5M12 12a5 5 0 100-10 5 5 0 000 10z"/>
            </svg>
            Manajemen User
        </h1>
        <a href="{{ route('admin.users.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg shadow-md font-medium transition duration-300">
           + Tambah User
        </a>
    </div>

    <div class="bg-white shadow-lg rounded-2xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Foto</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        {{-- FOTO --}}
                        <td class="px-6 py-4">
                            @if($user->foto)
                                <<img src="{{ $user->foto ? asset('storage/uploads/foto_profile/'.$user->foto) : asset('images/default-profile.png') }}" 
                                  alt="Foto Profil" class="w-10 h-10 rounded-full object-cover">

                            @else
                                <div class="w-12 h-12 flex items-center justify-center bg-gray-200 rounded-full text-gray-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                         <path stroke-linecap="round" stroke-linejoin="round"
                                               d="M5.121 17.804A13.937 13.937 0 0112 15c2.485 0 
                                               4.779.655 6.879 1.804M15 11a3 3 0 11-6 
                                               0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                            @endif
                        </td>

                        {{-- NAMA --}}
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $user->name }}</td>

                        {{-- EMAIL --}}
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>

                        {{-- ROLE --}}
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                {{ $user->role === 'admin' ? 'bg-red-100 text-red-700' : 
                                   ($user->role === 'guru' ? 'bg-green-100 text-green-700' : 
                                   'bg-blue-100 text-blue-700') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-800 font-medium transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                         viewBox="0 0 24 24">
                                         <path stroke-linecap="round" stroke-linejoin="round"
                                               d="M11 5h2m-1 0v2m0 4v6m-4-4h8"/>
                                    </svg>
                                    Edit
                                </a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 text-red-600 hover:text-red-800 font-medium transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                             <path stroke-linecap="round" stroke-linejoin="round"
                                                   d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 
                                                   01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 
                                                   00-1-1h-4a1 1 0 00-1 1v3"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
