<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>School Camp - SMP PGRI</title>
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
                        School Camp: Belajar, Bersahabat, dan Bertumbuh di Alam Terbuka SMP PGRI 9 Bandung
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Posted in <a href="{{ route('welcome')}}" class="underline">General</a> / By smppgri9bandung
                    </p>
                    <div class="mt-8 prose max-w-none text-gray-600">
                        <img src="{{ asset('images/camp.jpg') }}" alt="Kegiatan School Camp" class="w-full h-auto rounded-lg shadow-md my-6">

                        <p>School Camp bukan sekadar kegiatan menginap di alam terbuka, tapi jadi momen berharga bagi siswa SMP PGRI 9 Bandung untuk belajar hal baru, mempererat kebersamaan, dan menumbuhkan rasa tanggung jawab. Di tengah suasana alam yang sejuk, peserta diajak keluar dari rutinitas harian dan menikmati pengalaman seru yang penuh pelajaran.</p>
                        <ul>
                            <li> Saat tiba di lokasi, kegiatan dimulai dengan membangun tenda bersama-sama. Ini bukan cuma soal memasang tenda, tapi melatih komunikasi, kerja sama, dan pembagian tugas supaya tenda berdiri kuat dan nyaman untuk dipakai. </li>
                        </ul>                      
                        <p>Setelah semua tenda berdiri, selanjutnya ada juga kegiatan permainan puzzle kelompok yang sangat menantang. Dalam permainan ini, tiap kelompok harus menyelesaikan puzzle dengan strategi dan komunikasi yang baik. Permainan ini tidak hanya mengasah kemampuan berpikir, tapi juga mengajarkan pentingnya kekompakan dan saling membantu agar tujuan bersama bisa tercapai.</p>
                        
                        <div class="flex flex-row gap-4 my-6">
                            <img src="{{ asset('images/camp2.jpg') }}" alt="Kegiatan Puzzle" class="w-1/3 h-auto rounded-lg shadow-md">
                            <img src="{{ asset('images/camp3.jpg') }}" alt="Kegiatan Api Unggun" class="w-1/3 h-auto rounded-lg shadow-md">
                            <img src="{{ asset('images/camp4.jpg') }}" alt="Kegiatan Senam Pagi" class="w-1/3 h-auto rounded-lg shadow-md">
                        </div>

                        <p>Saat malam tiba, seluruh peserta berkumpul mengelilingi api unggun yang hangat. Api unggun bukan hanya mengusir dingin, tapi juga menjadi momen spesial untuk berbagi cerita, menampilkan yel-yel, drama, dan lagu-lagu kreatif dari tiap kelompok. Suasana hangat dan penuh keakraban ini mempererat persaudaraan antar siswa dan menciptakan kenangan tak terlupakan.</p>
                        
                        <img src="{{ asset('images/camp5.jpg') }}" alt="Kegiatan School Camp" class="w-full h-auto rounded-lg shadow-md my-6">
                        <p>Setelah malam yang penuh keseruan dan kehangatan di sekitar api unggun, seluruh peserta beristirahat di dalam tenda masing-masing untuk mengumpulkan kembali tenaga. Suasana malam yang tenang dan udara sejuk menjadi waktu yang pas untuk melepas lelah setelah seharian beraktivitas. Tidur bersama teman-teman dalam suasana perkemahan pun menjadi pengalaman baru yang menyenangkan dan mengesankan bagi para siswa.</p>
                        
                        <p>Keesokan harinya, saat matahari mulai terbit dan embun pagi masih terasa, para siswa dibangunkan untuk memulai hari dengan penuh semangat. Mereka langsung berkumpul di lapangan untuk mengikuti senam pagi bersama. Gerakan-gerakan senam yang energik diiringi musik ceria membuat tubuh terasa lebih segar dan siap untuk menjalani aktivitas berikutnya. Kegiatan ini tidak hanya menyehatkan, tapi juga mempererat kekompakan karena dilakukan secara serempak, diiringi tawa, canda, dan semangat kebersamaan. Senam pagi menjadi momen penting untuk membangkitkan semangat baru setelah semalam diisi dengan kehangatan dan keceriaan.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 my-6">
                            <img src="{{ asset('images/camp6.jpg') }}" alt="Kegiatan Senam Pagi" class="w-full h-auto rounded-lg shadow-md">
                            <img src="{{ asset('images/camp7.jpg') }}" alt="Kegiatan Senam Pagi dengan Tenda" class="w-full h-auto rounded-lg shadow-md">
                        </div>

                        <div class="mt-12 flex justify-between">
                            <a href="{{ route('shalat')}}" class="inline-flex items-center text-blue-600 hover:underline">
                                ← Previous Pos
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