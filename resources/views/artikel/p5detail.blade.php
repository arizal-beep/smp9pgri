<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bermain dan Berkarya: Serunya P5 - SMP PGRI</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
       .diagonal-gradient {
        background-image: linear-gradient(to top right, #4CAF50, #FF0000);
        transform: skewX(-12deg);
        transform-origin: bottom right;
    }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex flex-col bg-white">
        <header class="bg-orange-500 py-4 shadow-md text-white">
            <div class="container mx-auto px-6 flex justify-between items-center">
                <div class="flex items-center">
                    <img src="{{ asset('images/pgri.png') }}" alt="Logo PGRI" class="h-10 w-auto">
                    <p class="ml-2 font-semibold text-lg">SMP PGRI 9 BANDUNG</p>
                </div>
                <nav class="space-x-4">
                    <a href="{{ route('welcome')}}" class="font-semibold hover:underline">Beranda</a>
                    <a href="{{ route('aboutus')}}" class="font-semibold hover:underline">About Us</a>
                    <a href="{{ route('struktur') }}" class="font-semibold hover:underline">Struktur</a>
                    <a href="{{ route('ekstrakulikuler') }}" class="font-semibold hover:underline">Ekstrakulikuler</a>
                    <a href="{{ route('artikel') }}" class="font-semibold hover:underline">Berita</a>
                </nav>
            </div>
        </header>
        
        <main class="flex-grow flex flex-col items-center justify-start p-6">
            <div class="w-full max-w-4xl mx-auto mt-8 bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-8">
                    <h1 class="text-3xl font-extrabold text-gray-900 leading-tight">
                        Bermain dan Berkarya: Serunya P5 di SMP PGRI 9 Bandung
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Posted in <a href="{{ route('welcome')}}" class="underline">General</a> / By smppgri9bandung
                    </p>
                    <div class="mt-8 prose max-w-none text-gray-600">

                        <img src="{{ asset('images/p5.jpg') }}" alt="Kegiatan P5" class="w-full h-auto rounded-lg shadow-md my-6">

                        <p>Selama tiga hari berturut-turut, mulai dari 28 April hingga 30 April 2025, suasana SMP PGRI 9 Bandung berubah menjadi panggung budaya yang penuh warna. Bukan dengan panggung besar atau sorotan lampu, tapi dengan semangat siswa-siswi yang begitu antusias mengikuti kegiatan Proyek Penguatan Profil Pelajar Pancasila (P5).</p>
                        <ul>
                            <li> era serba digital seperti sekarang, melihat para siswa sibuk menggambar poster manual dan berlarian memainkan permainan tradisional terasa seperti napas segar di tengah rutinitas belajar yang padat. Tema yang diangkat dalam P5 kali ini adalah permainan tradisional Indonesia, salah satu warisan budaya yang tak boleh hilang begitu saja.</li>
                        </ul>
                        <p>Kegiatan dimulai dengan pembuatan poster manual. Siswa-siswi menuangkan imajinasi dan pengetahuan mereka tentang permainan tradisional ke dalam gambar yang penuh warna yang dilengkapi pesan-pesan menarik tentang pentingnya melestarikan budaya bangsa. Setiap poster bercerita, setiap gambar punya makna.</p>
                        
                        <img src="{{ asset('images/p52.jpg') }}" alt="Kegiatan P5" class="w-full h-auto rounded-lg shadow-md my-6">

                        <p>Tak berhenti di situ, kegiatan berlanjut ke sesi yang paling ditunggu-tunggu: lomba permainan tradisional. Suasana halaman sekolah mendadak dipenuhi semangat. Ada tawa, sorakan, dan kebersamaan yang jarang terlihat saat pelajaran berlangsung. Para siswa berlomba congklak, engklek, lempar sandal, dan saling bekerja sama di permainan perepet jengkol. Semua berpartisipasi, semua bersenang-senang.</p>

                        <img src="{{ asset('images/p53.jpg') }}" alt="Kegiatan Permainan Tradisional" class="w-full h-auto rounded-lg shadow-md my-6">

                        <p>Yang paling berkesan dari kegiatan ini bukan hanya kemenangannya, tapi bagaimana siswa belajar dari pengalaman. Mereka merasakan langsung pentingnya kerja sama, sportivitas, rasa hormat terhadap teman, dan nilai-nilai kebersamaan. Pelajaran hidup yang tidak selalu bisa ditemukan di dalam buku.</p>

                        <img src="{{ asset('images/p54.jpg') }}" alt="Penghargaan P5" class="w-full h-auto rounded-lg shadow-md my-6">
                        
                        <p>Kegiatan P5 di SMP PGRI 9 Bandung bukan sekadar program tahunan, tapi menjadi momen yang memperkaya karakter dan mempererat kebersamaan. Lewat permainan dan kreativitas, siswa belajar mencintai budaya dan saling menghargai. Dan di sanalah nilai sejati pendidikan dimulai dari hal sederhana yang dilakukan bersama.</p>
                        
                        <div class="mt-12 flex justify-between">
                            <a href="{{ route('detail')}}" class="inline-flex items-center text-blue-600 hover:underline">
                                ← Previous Pos
                            </a>
                            <a href="{{ route('literasi')}}" class="inline-flex items-center text-blue-600 hover:underline">
                                Next Pos →
                            </a>
                        </div>
                    </div>

                    <div class="mt-12">
                        <h2 class="text-2xl font-bold text-gray-900">Leave a Comment</h2>
                        <p class="mt-2 text-sm text-gray-500">Alamat email Anda tidak akan dipublikasikan. Ruas yang wajib ditandai *</p>
                        <form class="mt-4 space-y-4">
                            <textarea class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" rows="6" placeholder="Type here.."></textarea>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <input type="text" class="border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Name*">
                                <input type="email" class="border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Email*">
                                <input type="url" class="border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Website">
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="save-info" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                <label for="save-info" class="ml-2 text-sm text-gray-600">Simpan nama, email, dan situs web saya pada peramban ini untuk komentar saya berikutnya.</label>
                            </div>
                            <button type="submit" class="bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md hover:bg-blue-700 transition duration-300">
                                Post Comment
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>

        <footer class="bg-orange-500 py-4 text-white text-center">
            <p>
                Copyright © 2025 SMP PGRI. All Rights Reserved.
            </p>
        </footer>
    </div>
</body>
</html>