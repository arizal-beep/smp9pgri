<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - SMP PGRI</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="font-sans antialiased bg-gray-100">
<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white shadow-md flex flex-col">
        <!-- Logo -->
        <div class="p-6 flex items-center space-x-2 border-b">
            <img src="{{ asset('images/logo-pgri.png') }}" alt="Logo" class="w-10 h-10">
            <span class="font-bold text-lg text-gray-700">Sistem Informasi</span>
        </div>

        <!-- Menu -->
        <nav class="flex-1 p-4 space-y-2"
             x-data="{ openUser:false, openKelas:false, openMapel:false, openNilai:false, openKeuangan:false, openLaporan:false }">
             
            {{-- Panggil sidebar sesuai role --}}
            @if(auth()->user()->role == 'admin')
                @include('partials.sidebar-admin')
            @elseif(auth()->user()->role == 'guru')
                @include('partials.sidebar-guru')
            @elseif(auth()->user()->role == 'murid')
                @include('partials.sidebar-murid')
            @endif

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" class="pt-6 mt-auto">
                @csrf
                <button type="submit"
                        class="flex items-center space-x-3 px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white w-full transition-colors shadow">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </nav>
    </aside>

    <!-- CONTENT -->
    <div class="flex-grow">
        <!-- Header -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-700">

                </h1>

                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">{{ Auth::user()->name }}</span>
                    <div class="w-10 h-10">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                                 class="w-10 h-10 rounded-full object-cover border" alt="Profile">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" 
                                 class="w-10 h-10 rounded-full border" alt="Default Profile">
                        @endif
                    </div>
                </div>
            </header>
<!-- Foto profil di header -->
<img src="
    @if(auth()->user()->role == 'guru')
        {{ auth()->user()->photo ? asset('storage/profil/'.auth()->user()->photo) : asset('images/profile-placeholder.jpg') }}
    @elseif(auth()->user()->role == 'murid')
        {{ auth()->user()->photo ? asset('storage/profil/'.auth()->user()->photo) : asset('images/murid-placeholder.png') }}
    @elseif(auth()->user()->role == 'admin')
        {{ auth()->user()->photo ? asset('storage/profil/'.auth()->user()->photo) : asset('images/admin-placeholder.png') }}
    @endif
" alt="Profile" class="w-8 h-8 rounded-full object-cover">


        <!-- Main content -->
        <main class="p-6">
            @yield('content')
        </main>
    </div>

</div>
</body>
</html>