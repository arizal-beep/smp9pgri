<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shalat Dhuha dan Mabit - SMP PGRI</title>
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
                        Shalat Dhuha dan Mabit: Membentuk Pribadi Disiplin dan Beriman di SMP PGRI 9 Bandung
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Posted in <a href="{{ route('welcome')}}" class="underline">General</a> / By smppgri9bandung
                    </p>
                    <div class="mt-8 prose max-w-none text-gray-600">
                        <p>Sebagai pelajar, kita tidak hanya dituntut untuk cerdas secara akademik, tetapi juga harus memiliki akhlak yang baik serta kedekatan dengan Allah SWT. Dua kegiatan yang sangat dianjurkan dalam Islam dan bisa membentuk karakter disiplin serta keimanan yang kuat adalah Shalat Dhuha dan Mabit. Keduanya bukan sekadar ibadah tambahan, tetapi juga bentuk latihan mental dan spiritual yang berdampak positif dalam kehidupan sehari-hari.</p>
                        
                        <img src="{{ asset('images/shalat.jpg') }}" alt="Kegiatan Shalat Dhuha" class="w-full h-auto rounded-lg shadow-md my-6">

                        <h2 class="text-2xl font-bold mt-8">Apa Itu Shalat Dhuha?</h2>
                        <p>
                            Shalat Dhuha adalah salah satu shalat sunnah yang dilakukan di pagi hari. Waktunya dimulai setelah matahari terbit hingga sebelum masuk waktu Zuhur. Meskipun hukumnya sunnah, banyak keutamaan yang terkandung di dalamnya. Shalat ini dipercaya menjadi pembuka rezeki, penghapus dosa, serta memberi ketenangan jiwa. Di lingkungan sekolah, Shalat Dhuha menjadi salah satu bentuk latihan kedisiplinan dan ketekunan dalam menjalankan kewajiban sebagai pelajar Muslim. Dengan membiasakan shalat ini, siswa dilatih untuk memulai hari dengan penuh semangat dan rasa syukur kepada Allah SWT.
                        </p>

                        <h2 class="text-2xl font-bold mt-8">Keutamaan Shalat Dhuha:</h2>
                        <ul>
                            <li>Merupakan salah satu amalan yang dicintai Rasulullah SAW</li>
                            <li>Menjadi sumber pembuka pintu rezeki</li>
                            <li>Menghapus dosa-dosa seperti dedaunan yang gugur dari pohon</li>
                            <li>Melatih kedisiplinan dan membentuk rutinitas positif di pagi hari</li>
                        </ul>
                        
                        <h2 class="text-2xl font-bold mt-8">Apa Itu Mabit?</h2>
                        <p>
                            Mabit adalah kegiatan bermalam di masjid atau lingkungan sekolah yang diisi dengan berbagai kegiatan islami, seperti kajian, zikir, shalat malam, dan muhasabah diri. Dalam suasana malam yang tenang, siswa diajak untuk lebih dekat kepada Allah dan merefleksikan perjalanan hidup mereka. Mabit bukan hanya tentang ibadah, tetapi juga tentang kebersamaan, rasa peduli, serta belajar introspeksi dan memperbaiki diri. Kegiatan ini biasanya diadakan oleh Rohani Islam (Rohis) dan menjadi momen yang selalu dinanti oleh siswa.
                        </p>

                        <h2 class="text-2xl font-bold mt-8">Manfaat Mabit:</h2>
                        <ul>
                            <li>Meningkatkan keimanan dan ketakwaan kepada Allah SWT melalui ibadah malam.</li>
                            <li>Melatih kedisiplinan dan tanggung jawab, dengan mengikuti jadwal kegiatan yang terstruktur.</li>
                            <li>Mempererat ukhuwah Islamiyah, membangun kebersamaan dan solidaritas antar siswa.</li>
                            <li>Memberikan ruang untuk introspeksi diri, merenungkan perbuatan dan memperbaiki akhlak.</li>
                        </ul>
                        
                        <p>
                            Melalui Shalat Dhuha dan Mabit, SMP PGRI 9 Bandung berusaha menciptakan lingkungan pendidikan yang seimbang antara ilmu pengetahuan dan nilai keagamaan. Harapannya, siswa tidak hanya menjadi pintar secara akademis, tetapi juga menjadi pribadi yang berakhlak mulia, bertanggung jawab, dan siap menghadapi tantangan kehidupan dengan hati yang teguh.
                        </p>

                        <div class="mt-12 flex justify-between">
                            <a href="{{ route('literasi')}}" class="inline-flex items-center text-blue-600 hover:underline">
                                ← Previous Pos
                            </a>
                            <a href="{{ route('camp')}}" class="inline-flex items-center text-blue-600 hover:underline">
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