<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Apa Itu Kurikulum Merdeka? - SMP PGRI</title>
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
                <img src="{{ asset('images/merdeka.jpg') }}" alt="Artikel Kurikulum Merdeka" class="w-full h-auto object-cover">
                <div class="p-8">
                    <h1 class="text-3xl font-extrabold text-gray-900 leading-tight">
                        Apa Itu Kurikulum Merdeka? Kenapa Sekolah Mulai Menerapkannya?
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Posted in <a href="{{ route('welcome')}}" class="underline">General</a> / By smppgri9bandung
                    </p>
                    <div class="mt-8 prose max-w-none text-gray-600">
                        <p>Beberapa dari kamu mungkin masih bingung "Apa sih bedanya Kurikulum Merdeka sama kurikulum yang dulu-dulu?" Nah, di artikel ini kita bakal bahas secara simpel soal Kurikulum Merdeka dan bagaimana penerapannya di SMP PGRI 9 Bandung.</p>
                        
                        <h2 class="mt-8 text-2xl font-bold">
                            Kurikulum Merdeka Itu Apa?
                        </h2>
                        <p>Kurikulum Merdeka adalah kurikulum baru dari Kementerian Pendidikan yang bertujuan memberi ruang lebih luas bagi siswa untuk berkembang. Di kurikulum ini, pembelajaran lebih fleksibel, banyak praktik langsung, dan fokusnya bukan hanya pada nilai, tapi juga pada karakter dan kemampuan berpikir kritis.</p>
                        
                        <h2 class="mt-8 text-2xl font-bold">
                            Apa Bedanya Dengan Kurikulum 2013?
                        </h2>
                        <p>Kalau di Kurikulum 2013 (K13), pembelajaran cenderung seragam yang fokus pada pencapaian nilai, lebih banyak teori dan mengikuti buku secara terstruktur. Maka, di Kurikulum Merdeka siswa diajak untuk lebih aktif mengeksplorasi proyek-proyek nyata, diskusi kelompok, dan kegiatan kreatif jadi bagian penting dalam proses belajar.</p>
                        
                        <h2 class="mt-8 text-2xl font-bold">
                            Di SMP PGRI 9 Bandung Bagaimana?
                        </h2>
                        <p>Menariknya, SMP PGRI 9 Bandung saat ini menerapkan dua kurikulum sekaligus:</p>
                        <ul>
                            <li>Kelas 7 menggunakan Kurikulum Merdeka, yang lebih berbasis proyek dan penanaman karakter.</li>
                            <li>Kelas 8 dan 9 masih menjalankan Kurikulum 2013, yang lebih fokus pada pemahaman materi pelajaran secara menyeluruh.</li>
                        </ul>
                        <p>Langkah ini diambil agar transisi ke kurikulum baru bisa berjalan bertahap. Kelas 7 sudah mulai mengikuti berbagai kegiatan berbasis proyek, seperti Proyek Penguatan Profil Pelajar Pancasila (P5).</p>
                        
                        <h2 class="mt-8 text-2xl font-bold">
                            Dampaknya ke Siswa dan Guru?
                        </h2>
                        <ul>
                            <li>Untuk siswa, pembelajaran jadi lebih interaktif dan relevan dengan kehidupan nyata. Siswa juga punya kesempatan untuk mengembangkan bakat dan minatnya.</li>
                            <li>Untuk guru, mereka lebih leluasa dalam memilih metode pembelajaran yang cocok untuk muridnya.</li>
                            <li>Untuk orang tua, pendekatan ini bikin anak-anak lebih semangat dan nggak terlalu tertekan sama nilai.</li>
                        </ul>

                        <div class="mt-12 flex justify-between">
                            <a href="{{ route('artikel')}}" class="inline-flex items-center text-blue-600 hover:underline">
                                ← Previous Pos
                            </a>
                            <a href="{{ route('p5detail')}}" class="inline-flex items-center text-blue-600 hover:underline">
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