<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kegiatan Literasi - SMP PGRI</title>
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
                        Kegiatan Literasi di SMP PGRI 9 Bandung: Baca Buku, Bangun Karakter
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Posted in <a href="{{ route('welcome')}}" class="underline">General</a> / By smppgri9bandung
                    </p>
                    <div class="mt-8 prose max-w-none text-gray-600">
                        <img src="{{ asset('images/literasi.jpg') }}" alt="Kegiatan Literasi" class="w-full h-auto rounded-lg shadow-md my-6">

                        <h2 class="text-2xl font-bold mt-8">Mengapa Literasi?</h2>
                        <p>
                            Kegiatan literasi ini memiliki manfaat yang sangat besar bagi perkembangan siswa. Dengan membaca, siswa tidak hanya mendapatkan informasi baru, tetapi juga mengasah keterampilan berpikir kritis, meningkatkan imajinasi, dan membangun rasa empati. Selain itu, membaca buku yang memiliki nilai moral akan membantu mereka mengembangkan karakter yang lebih baik, seperti kejujuran, disiplin, dan rasa tanggung jawab.
                        </p>

                        <h2 class="text-2xl font-bold mt-8">Kegiatan Setiap Rabu Pagi</h2>
                        <p>
                            Setiap Rabu pagi, para siswa akan diajak untuk membaca buku. Buku-buku tidak hanya terkait dengan pelajaran akademik, tetapi juga mengandung pesan moral dan cerita inspiratif. Setelah sesi membaca, siswa akan berpartisipasi dalam diskusi kelompok untuk berbagai pemikiran, pengalaman, dan nilai yang mereka peroleh dari buku tersebut. Diskusi ini bertujuan untuk mengasah kemampuan komunikasi, memperluas perspektif, dan memupuk rasa percaya diri.
                        </p>

                        <h2 class="text-2xl font-bold mt-8">Manfaat Kegiatan Literasi</h2>
                        <ul>
                            <li>
                                <strong>Meningkatkan Keterampilan Membaca dan Menulis:</strong> Dengan membiasakan diri membaca secara rutin, siswa dapat meningkatkan kemampuan membaca dan menulis mereka.
                            </li>
                            <li>
                                <strong>Membangun Karakter Positif:</strong> Buku-buku pilihan yang mengandung nilai moral akan membantu siswa membentuk karakter yang kuat dan positif.
                            </li>
                            <li>
                                <strong>Meningkatkan Kemampuan Berpikir Kritis:</strong> Diskusi tentang isi buku membantu siswa untuk berpikir lebih kritis dan analitis.
                            </li>
                            <li>
                                <strong>Memperluas Wawasan:</strong> Buku memberikan pengetahuan baru yang dapat memperluas pandangan dan pemahaman siswa terhadap dunia.
                            </li>
                        </ul>
                        
                        <div class="mt-12 flex justify-between">
                            <a href="{{ route('p5detail')}}" class="inline-flex items-center text-blue-600 hover:underline">
                                ← Previous Pos
                            </a>
                            <a href="{{ route('shalat')}}" class="inline-flex items-center text-blue-600 hover:underline">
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