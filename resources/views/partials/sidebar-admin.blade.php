<!-- Sidebar Admin -->
<!-- Dashboard -->
<a href="{{ route('home') }}"
   class="flex items-center space-x-3 px-4 py-2 rounded-xl transition 
          {{ request()->routeIs('home') ? 'bg-green-100 text-green-600 font-semibold shadow-sm' : 'hover:bg-gray-100 text-gray-600' }}">
    <div class="p-2 rounded-lg bg-green-500 text-white shadow">
        <i class="fas fa-home"></i>
    </div>
    <span>Dashboard</span>
</a>

<!-- Manajemen User -->
<a href="{{ route('admin.users.index') }}"
   class="flex items-center w-full px-4 py-2 rounded-xl hover:bg-gray-100 text-gray-600 transition">
    <div class="p-2 rounded-lg bg-gray-200 text-gray-600 shadow">
        <i class="fas fa-users-cog"></i>
    </div>
    <span class="ml-3">Manajemen User</span>
</a>

<!-- Manajemen Kelas -->
<div x-data="{ openKelas: false }">
    <button @click="openKelas=!openKelas"
            class="flex items-center justify-between w-full px-4 py-2 rounded-xl hover:bg-gray-100 text-gray-600 transition">
        <span class="flex items-center space-x-3">
            <div class="p-2 rounded-lg bg-gray-200 text-gray-600 shadow">
                <i class="fas fa-school"></i>
            </div>
            <span>Manajemen Kelas</span>
        </span>
        <i :class="openKelas ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
    </button>

    <div x-show="openKelas" x-cloak class="ml-14 mt-2 space-y-1 text-sm text-gray-500">
        <a href="{{ route('kelas.index') }}" class="block hover:text-green-600">CRUD Kelas</a>
        <a href="#" class="block hover:text-green-600">Daftar Siswa</a>
    </div>
</div>

<!-- Mata Pelajaran -->
<div x-data="{ openMapel: false }">
    <button @click="openMapel=!openMapel"
            class="flex items-center justify-between w-full px-4 py-2 rounded-xl hover:bg-gray-100 text-gray-600 transition">
        <span class="flex items-center space-x-3">
            <div class="p-2 rounded-lg bg-gray-200 text-gray-600 shadow">
                <i class="fas fa-book"></i>
            </div>
            <span>Mata Pelajaran</span>
        </span>
        <i :class="openMapel ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
    </button>
    <div x-show="openMapel" x-cloak class="ml-14 mt-2 space-y-1 text-sm text-gray-500">
        <a href="#" class="block hover:text-green-600">CRUD Mapel</a>
        <a href="#" class="block hover:text-green-600">Guru Pengampu</a>
        <a href="#" class="block hover:text-green-600">Jadwal</a>
    </div>
</div>

