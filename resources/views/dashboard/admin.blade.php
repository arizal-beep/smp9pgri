<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-6">

                <div class="bg-white rounded-md shadow-md p-4">
                    <h3 class="font-semibold text-lg text-gray-700 mb-4">Menu</h3>
                    <nav>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-600 hover:bg-gray-200 rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h12a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                    </svg>
                                    Dashboard Utama
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 text-gray-600 hover:bg-gray-200 rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                    </svg>
                                    Manajemen User
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>

                <div class="bg-white rounded-md shadow-md p-6 md:col-span-3">
                    <h3 class="font-semibold text-lg text-gray-700 mb-4">Informasi Singkat</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-green-100 rounded-md p-4 text-center">
                            <h4 class="font-semibold text-gray-600">Total User</h4>
                            <p class="text-xl font-bold text-green-700">{{ $totalUsers ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-blue-100 rounded-md p-4 text-center">
                            <h4 class="font-semibold text-gray-600">User Baru</h4>
                            <p class="text-xl font-bold text-blue-700">{{ $newUsers ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-yellow-100 rounded-md p-4 text-center">
                            <h4 class="font-semibold text-gray-600">Admin</h4>
                            <p class="text-xl font-bold text-yellow-700">{{ $adminCount ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <h3 class="font-semibold text-lg text-gray-700 mb-4">Aktivitas Terakhir</h3>
                    <ul class="space-y-2">
                        <li>User baru ditambahkan: ...</li>
                        <li>Data user diperbarui: ...</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>