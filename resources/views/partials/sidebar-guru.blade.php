<!-- resources/views/partials/sidebar-guru.blade.php -->

@php
    $currentRoute = Route::currentRouteName();
@endphp

<!-- Dashboard -->
<a href="{{ route('guru.dashboard.home') }}"
   class="flex items-center space-x-3 px-4 py-2 rounded-xl transition 
          hover:bg-gray-100 text-gray-600 {{ $currentRoute == 'guru.dashboard.home' ? 'bg-gray-200 font-semibold' : '' }}">
    <div class="p-2 rounded-lg bg-green-500 text-white shadow">
        <i class="fas fa-home"></i>
    </div>
    <span>Dashboard</span>
</a>

<!-- Profil -->
<a href="{{ route('guru.profile') }}"
   class="flex items-center space-x-3 px-4 py-2 rounded-xl transition 
          hover:bg-gray-100 text-gray-600 {{ request()->routeIs('guru.profile') ? 'bg-gray-200 font-semibold' : '' }}">
    <div class="p-2 rounded-lg bg-gray-200 text-gray-600 shadow">
        <i class="fas fa-user"></i>
    </div>
    <span>Profil</span>
</a>
<!-- Jadwal Mengajar -->
<a href="#"
   class="flex items-center space-x-3 px-4 py-2 rounded-xl hover:bg-gray-100 text-gray-600">
    <div class="p-2 rounded-lg bg-gray-200 text-gray-600 shadow">
        <i class="fas fa-book-open"></i>
    </div>
    <span>Jadwal Mengajar</span>
</a>

<a href="#"
   class="flex items-center space-x-3 px-4 py-2 rounded-xl hover:bg-gray-100 text-gray-600">
    <div class="p-2 rounded-lg bg-gray-200 text-gray-600 shadow">
        <i class="fas fa-book-open"></i>
    </div>
    <span>absensi</span>
</a>

<!-- Input/Edit Nilai Siswa -->
<a href="#"
   class="flex items-center space-x-3 px-4 py-2 rounded-xl hover:bg-gray-100 text-gray-600">
    <div class="p-2 rounded-lg bg-gray-200 text-gray-600 shadow">
        <i class="fas fa-pen"></i>
    </div>
    <span>Input/Edit Nilai</span>
</a>

<!-- Daftar Siswa per Kelas -->
<a href="#"
   class="flex items-center space-x-3 px-4 py-2 rounded-xl hover:bg-gray-100 text-gray-600">
    <div class="p-2 rounded-lg bg-gray-200 text-gray-600 shadow">
        <i class="fas fa-users"></i>
    </div>
    <span>Daftar Siswa per Kelas</span>
</a>
