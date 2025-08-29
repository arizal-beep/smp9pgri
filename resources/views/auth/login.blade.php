<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SMP PGRI 9 Bandung</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="min-h-screen flex items-center justify-center bg-cover bg-center" style="background-image: url('{{ asset('images/sekolah1.jpg') }}');">
        <div class="max-w-md w-full mx-auto bg-white dark:bg-white rounded-xl shadow-lg p-8">
            <div class="text-center">
                <img class="h-20 w-auto mx-auto" src="{{ asset('images/logo-pgri.png') }}" alt="Logo SMP PGRI">
                <h2 class="mt-6 text-3xl font-extrabold text-orange-500">
                    Selamat Datang
                </h2>
                <p class="mt-2 text-sm text-gray-800">
                    di Sistem Informasi Manajemen Terpadu Sekolah
                </p>
            </div>

            @if ($errors->any())
                <div x-data="{ show: true }" x-show="show" class="bg-red-600 text-white px-4 py-3 rounded relative mt-6 mb-4" role="alert">
                    <div class="flex items-center">
                        <span class="block sm:inline">{{ $errors->first() }}</span>
                    </div>
                    <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" @click="show = false">
                        <svg class="fill-current h-6 w-6 text-white" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.03a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15L5.651 6.849a1.2 1.2 0 1 1 1.697-1.697L10 8.181l2.651-3.03a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.15 2.758 3.151z"/></svg>
                    </span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-800">NIS/Email</label>
                    <input id="email" name="email" type="text" autocomplete="username" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="NIS/Email">
                </div>

                <div x-data="{ show: false }">
                    <label for="password" class="block text-sm font-medium text-gray-800">Password</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input id="password" x-bind:type="show ? 'text' : 'password'" name="password" autocomplete="current-password" required class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md placeholder-gray-400 focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm pr-10" placeholder="Password">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 cursor-pointer" @click="show = !show">
                            <svg x-show="!show" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.25V18a3 3 0 00-3-3H9.5a3 3 0 00-3 3v.25M7 11.25a5.25 5.25 0 0110.5 0M21 12c-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7z" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-orange-500 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                        MASUK
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>