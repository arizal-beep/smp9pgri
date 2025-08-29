<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMP PGRI 9 Bandung</title> 
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        body { margin: 0; padding: 0; overflow-x: hidden; }

        /* Navbar */
        .navbar { background-color: #F97316; }
        .navbar-brand {
          font-weight: bold;
          color: white !important;
          display: flex;
          align-items: center;
          gap: 10px;
        }
        .navbar-brand img { height: 40px; }
        .navbar-nav .nav-link {
          position: relative;
          color: white !important;
          font-weight: 500;
          padding: 10px 20px;
        }
        .navbar-nav .nav-link.dropdown-toggle::after {
            content: none !important;
        }
        .navbar-nav .nav-link::after {
          content: "";
          position: absolute;
          left: 50%; bottom: 0;
          transform: translateX(-50%) scaleX(0);
          transform-origin: center;
          width: 60%; height: 2px;
          background: #fff;
          transition: transform 0.3s ease;
        }
        .navbar-nav .nav-link:hover::after { transform: translateX(-50%) scaleX(1); }

        /* Hero */
        .hero {
          position: relative;
          background: url("{{ asset('images/sekolah.jpg') }}") no-repeat center center;
          background-size: cover;
          min-height: 90vh;
          display: flex;
          align-items: center;
          justify-content: center;
          color: white;
          text-align: center;
          opacity: 0;
          animation: fadeInBg 2s ease forwards;
        }
        .hero::after {
          content: "";
          position: absolute; inset: 0;
          background: rgba(0,0,0,0.4);
        }
        .hero-content { position: relative; z-index: 2; }
        .hero h1 { font-size: 3rem; font-weight: bold; }

        /* Sosmed */
        .social-icons {
          position: fixed;
          top: 50%; right: 10px;
          transform: translateY(-50%);
          display: flex;
          flex-direction: column;
          gap: 15px;
          z-index: 999;
          opacity: 0;
          animation: fadeInRight 1.5s ease forwards;
          animation-delay: 2s;
        }
        .social-icons a {
          background: #F97316;
          color: white;
          padding: 10px;
          border-radius: 50%;
          text-align: center;
          font-size: 18px;
          transition: 0.3s;
        }
        .social-icons a:hover { background: #FFC300; transform: scale(1.1); }

        /* Animasi */
        @keyframes fadeInUp {
          0% { opacity: 0; transform: translateY(20px); }
          100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInBg {
          0% { opacity: 0; }
          100% { opacity: 1; }
        }
        @keyframes fadeInRight {
          0% { opacity: 0; transform: translateX(50px); }
          100% { opacity: 1; transform: translateX(0); }
        }
        .fade-in-up {
          opacity: 0;
          animation: fadeInUp 1s ease forwards;
        }

        /* Tombol Masuk */
        .masuk-btn {
          background-color: #F97316;
          border-radius: 8px;
          transition: transform 0.3s ease, background-color 0.3s ease;
        }
        .masuk-btn:hover {
          transform: scale(1.05);
          background-color: #EA580C;
        }

        /* Animasi Scroll */
        .fade-down, .fade-up {
          opacity: 0;
          transition: all 0.8s ease-in-out;
        }
        .fade-down { transform: translateY(-50px); }
        .fade-up { transform: translateY(50px); }
        .show {
          opacity: 1 !important;
          transform: translateY(0) !important;
        }

        /* Garis Divider */
        .section-divider {
          border: none;
          height: 8px;
          background-color: #F97316;
          margin: 0;
        }

        /* Artikel Card */
        .card-body {
          display: flex;
          flex-direction: column;
        }
        .card-body p { flex-grow: 1; }
        .card-body .btn { align-self: flex-end; }

        /* Video Section */
        .video-section {
            background-color: #F97316;
            color: white;
            padding: 50px 0;
            text-align: center;
            background-image: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Crect x='0' y='0' width='10' height='10' fill='%23B3473A' fill-opacity='0.1'/%3E%3Crect x='10' y='10' width='10' height='10' fill='%23F97316' fill-opacity='0.1'/%3E%3C/svg%3E");
        }
        .video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            border: 2px solid white;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .video-button {
            background-color: #FFD700;
            color: #333;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        
        /* Footer Section */
        .footer-section {
            background-color: #F97316;
            color: white;
            font-size: 14px;
        }
        .footer-link {
            color: white;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .footer-link:hover {
            color: #FFC300;
        }

        .dropdown-menu {
            background-color: rgba(249, 115, 22, 0.9); /* Oranye transparan */
            border: none;
            padding: 0.5rem 0;
            border-radius: 0.25rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); 
        }

        .dropdown-item {
            color: white;
            padding: 0.5rem 1.5rem;
            transition: background-color 0.3s ease;
        }

        .dropdown-item:hover {
            background-color: #EA580C; /* Oranye sedikit lebih gelap saat hover */
            color: white;
        }

        /* Styling Tabs Profil Organisasi */
#profilTab .nav-link {
    border-radius: 20px;
    margin: 0 5px;
    font-weight: 600;
    color: #F97316; /* Orange teks */
    border: 2px solid #F97316;
    background-color: #fff;
    transition: all 0.3s ease;
}

#profilTab .nav-link:hover {
    background-color: #F97316;
    color: #fff;
}

#profilTab .nav-link.active {
    background-color: #F97316;
    color: #fff;
}

    </style>
</head>
<body>

    @if (session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition 
         class="alert alert-danger alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3 shadow z-50"
         role="alert"
         style="z-index: 9999; min-width: 300px;">
        {{ session('error') }}
        <button type="button" class="btn-close" @click="show = false"></button>
    </div>
    @endif

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
          <a class="navbar-brand">
            <img src="{{ asset('images/pgri.png') }}" alt="Logo PGRI"> SMP PGRI 9
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <div class="d-flex w-100 justify-content-between align-items-center">
              <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('welcome')}}">Beranda</a></li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" id="navbarDropdownMedia" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      Media <i class="fas fa-chevron-down ms-1"></i>
                  </a>
                  <ul class="dropdown-menu" aria-labelledby="navbarDropdownMedia">
                      <li><a class="dropdown-item" href="{{ route('artikel')}}">Artikel</a></li>
                      <li><a class="dropdown-item" href="{{ route('pengumuman')}}">Pengumuman</a></li>
                  </ul>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" id="navbarDropdownMedia" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      Profil <i class="fas fa-chevron-down ms-1"></i>
                  </a>
                  <ul class="dropdown-menu" aria-labelledby="navbarDropdownMedia">
                      <li><a class="dropdown-item" href="{{ route('guru')}}">Data Guru & Staff</a></li>
                      <li><a class="dropdown-item" href="{{ route('ekstrakulikuler')}}">Ekstrakulikuler</a></li>
                  </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="{{ route('kontak')}}">Kontak</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('ppdb') }}">PPDB</a></li>
              </ul>
              <div class="search-container position-relative">
                <form action="{{ route('search') }}" method="GET" class="d-flex align-items-center position-relative">
                  <input type="text" name="query" placeholder="Cari..." class="form-control ps-5">
                  <button type="submit" class="btn position-absolute start-0 ms-2">
                    <i class="fas fa-search text-secondary"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </nav>

    <section class="hero">
        <div class="hero-content">
          <h1 class="fade-in-up" style="animation-delay:0.5s;">Sistem Informasi Akademik</h1>
          <p class="fade-in-up" style="animation-delay:1s;">
            Kelola data akademik, riset, dan inovasi dengan mudah dan terintegrasi
          </p>
          <div class="mt-4 fade-in-up" style="animation-delay:1.5s;">
            <a href="{{ route('login') }}" class="btn btn-lg text-white fw-semibold px-4 py-2 shadow-lg masuk-btn">
              Masuk
            </a>
          </div>
        </div>
      </section>

    <div class="social-icons">
        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
    </div>

    <section class="container py-5" data-aos="fade-up">
    <div class="text-center mb-4" data-aos="zoom-in">
        <h2 class="fw-bold" style="color:#F97316;">Profil Organisasi</h2>
        <hr class="mx-auto" style="width: 200px; height:3px; background-color:#F97316; border:0;">
    </div>

    <!-- Tabs -->
    <ul class="nav nav-pills justify-content-center mb-4" id="profilTab" role="tablist" data-aos="fade-down" data-aos-delay="100">
        <li class="nav-item">
            <button class="nav-link active px-4 py-2" id="sejarah-tab" data-bs-toggle="pill"
                    data-bs-target="#sejarah" type="button" role="tab">Sejarah</button>
        </li>
        <li class="nav-item">
            <button class="nav-link px-4 py-2" id="visi-tab" data-bs-toggle="pill"
                    data-bs-target="#visi" type="button" role="tab">Visi Misi & Tujuan</button>
        </li>

         <li class="nav-item">
        <button class="nav-link px-4 py-2" id="profil-tab" data-bs-toggle="pill"
                data-bs-target="#profil" type="button" role="tab">Profil Sekolah</button>
    </li>
    </ul>

    <!-- Content -->
    <div class="tab-content">
        <!-- Sejarah -->
        <div class="tab-pane fade show active" id="sejarah" role="tabpanel">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0" data-aos="fade-right" data-aos-delay="200">
                    <img src="{{ asset('images/sekolah2.jpg') }}" alt="Foto Sekolah" class="img-fluid rounded shadow">
                </div>
                <div class="col-md-6" data-aos="fade-left" data-aos-delay="300">
                    <h3 class="fw-bold mb-3" style="color:#F97316;">Sejarah SMP PGRI 9</h3>
                    <p style="text-align: justify;" data-aos="fade-up" data-aos-delay="400">
                        SMP PGRI 9 Bandung didirikan sebagai bagian dari komitmen Yayasan Pembina Lembaga Pendidikan Persatuan Guru Republik Indonesia (YPLP PGRI) untuk memajukan dunia pendidikan di Kota Bandung. Pendirian sekolah ini secara resmi disahkan pada tanggal 18 November 1979, berdasarkan Surat Keputusan (SK) Pendirian Nomor 23/YP.PGRI/IV/KEP/1979.
                    </p>
                    <p style="text-align: justify;" data-aos="fade-up" data-aos-delay="500">
                        Sebagai lembaga pendidikan swasta yang berlokasi di Jl. A.H. Nasution No. 278, Kota Bandung, SMP PGRI 9 bertekad untuk menjadi sekolah yang berprestasi dan berkarakter. Visi sekolah ini adalah "Terwujudnya SMP PGRI 9 Gedebage Bandung yang berprestasi, berbudaya dengan mengembangkan pendekatan ilmiah, dan berwawasan lingkungan berdasarkan Iman dan Taqwa."
                    </p>
                    <p style="text-align: justify;" data-aos="fade-up" data-aos-delay="600">
                        Sejak awal berdirinya, SMP PGRI 9 telah berupaya untuk memberikan pendidikan berkualitas yang tidak hanya fokus pada pengembangan akademik, tetapi juga pembentukan moral, karakter, dan kesadaran lingkungan. Dengan dukungan dari para guru yang berdedikasi dan fasilitas yang terus berkembang, sekolah ini terus berupaya mencetak generasi muda yang siap menghadapi tantangan masa depan.
                    </p>
                </div>
            </div>
        </div>

        <!-- Visi & Misi -->
        <div class="tab-pane fade" id="visi" role="tabpanel">
            <div class="row">
                <div class="col-md-12" data-aos="fade-up" data-aos-delay="200">
                    <h5 class="fw-bold" style="color:#F97316;">Visi</h5>
                    <p class="text-muted" data-aos="fade-up" data-aos-delay="300">
                        “Terwujudnya Lulusan SMP PGRI 9 Bandung Yang Berprestasi, Berbudaya, Berwawasan Lingkungan, Berkarakter, Beriman Dan Bertakwa.”
                    </p>

                    <h5 class="fw-bold mt-3" style="color:#F97316;" data-aos="fade-up" data-aos-delay="400">Misi</h5>
                    <ul class="text-muted">
                        <li data-aos="fade-up" data-aos-delay="500">Menjadikan Peserta Didik Yang Unggul Dan Berprestasi Di Bidang Akademik Dan Non Akademik Dalam Ilmu Pengetahuan, Teknologi Dan Seni.</li>
                        <li data-aos="fade-up" data-aos-delay="600">Mewujudkan Sistem Manajemen Yang Partisipatif, Transparan, Dan Akuntabel Serta Terus Mengembangkan Strategi Pembelajaran Yang Aktif, Kreatif, Inovatif Untuk Meningkatkan Mutu Sekolah.</li>
                        <li data-aos="fade-up" data-aos-delay="700">Mewujudkan Sekolah Sebagai Tempat Terbentuknya Budaya Positif Peserta Didik Yang Didasari Oleh Nilai-Nilai Religius.</li>
                        <li data-aos="fade-up" data-aos-delay="800">Menciptakan Lingkungan Yang Aman, Nyaman, Bersih, Rapih, Tertib Dan Kondusif.</li>
                        <li data-aos="fade-up" data-aos-delay="900">Menumbuhkan Karakter Jujur, Disiplin, Mandiri, Percaya Diri Dan Bertanggung Jawab.</li>
                    </ul>

                    <h5 class="fw-bold mt-3" style="color:#F97316;" data-aos="fade-up" data-aos-delay="1000">Tujuan</h5>
                    <ul class="text-muted">
                        <li data-aos="fade-up" data-aos-delay="1100">Menjadikan Al-Quran Dan As-Sunnah Sebagai Pedoman Perilaku Peserta Didik.</li>
                        <li data-aos="fade-up" data-aos-delay="1200">Mengembangkan Kurikulum, Fasilitas Dan Model Pembelajaran Yang Sesuai Dan Tepat Dalam Mewujudkan Profil Pelajar Pancasila Yang Terampil Dan Berbasis Teknologi.</li>
                        <li data-aos="fade-up" data-aos-delay="1300">Menjadikan Orang Tua / Wali Peserta Didik Sebagai Mitra Sekolah Sehingga Terbina Keselarasan Dan Konsistensi Antara Rumah Dan Sekolah Sebagai Lingkungan Pembelajaran Yang Kondusif.</li>
                        <li data-aos="fade-up" data-aos-delay="1400">Menjadikan Lingkungan Sekolah Yang Kondusif Bagi Terbentuknya Peserta Didik Yang Beriman Dan Bertakwa Kepada Tuhan Yang Maha Esa.</li>
                        <li data-aos="fade-up" data-aos-delay="1500">Melaksanakan Budaya Hidup Bersih, Sehat, Tertib, Disiplin Dan Mandiri Untuk Membentuk Karakter Yang Berakhlak Mulia.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Profil Sekolah -->
    <div class="tab-pane fade" id="profil" role="tabpanel">
        <div class="row text-center">
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-user-graduate fa-3x mb-3" style="color:#F97316;"></i>
                <h5 class="fw-bold">Guru Berpengalaman</h5>
                <p class="text-muted">Semua pengajar kami berkompeten dan berdedikasi tinggi dalam membimbing siswa.</p>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                <i class="fas fa-lightbulb fa-3x mb-3" style="color:#F97316;"></i>
                <h5 class="fw-bold">Program Unggulan</h5>
                <p class="text-muted">Menyediakan beragam program pendidikan yang dirancang untuk mengembangkan potensi siswa.</p>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="600">
                <i class="fas fa-school fa-3x mb-3" style="color:#F97316;"></i>
                <h5 class="fw-bold">Sarana Berkualitas</h5>
                <p class="text-muted">Dilengkapi dengan fasilitas yang memadai dan nyaman, yang dirancang khusus untuk mendukung proses pembelajaran siswa.</p>
            </div>
        </div>

        <div class="row mt-5 align-items-center">
            <div class="col-md-4 text-center" data-aos="zoom-in" data-aos-delay="800">
                <img src="{{ asset('images/kepala-sekolah.jpg') }}" alt="Kepala Sekolah" 
                     class="img-fluid rounded-circle shadow" style="width:200px; height:200px; object-fit:cover;">
                <h6 class="mt-3 fw-bold">KEPALA SEKOLAH</h6>
                <p class="mb-0">SMP PGRI 9 BANDUNG</p>
                <p class="fw-semibold text-muted">Tutty Alawiyah, S.Ag., S.Pd</p>
            </div>
            <div class="col-md-8" data-aos="fade-left" data-aos-delay="1000">
                <p style="text-align: justify;">
                    SMP PGRI 9 Bandung telah berdiri sejak 1976, dengan komitmen untuk mengembangkan potensi dan mencerdaskan generasi penerus bangsa agar siap menghadapi tantangan masa depan. Kami didukung oleh tenaga pengajar yang berkompeten dan tim yang berperan aktif dalam mengelola pendidikan, serta memberikan arahan yang jelas untuk kemajuan siswa.
                </p>
                <p style="text-align: justify;">
                    Proses belajar mengajar dilaksanakan Senin hingga Jumat, dari pukul 07.00 hingga 13.00 WIB. Setiap hari, siswa diajak untuk mengikuti kegiatan pembiasaan positif yang berbeda untuk membentuk karakter dan menanamkan nilai-nilai moral yang baik.
                </p>
                <p style="text-align: justify;">
                    Kami selalu berupaya menciptakan lingkungan belajar yang menyenangkan dan mendukung, dengan fasilitas yang memadai, agar proses pembelajaran berjalan efektif dan nyaman. Kami juga fokus pada pengembangan siswa baik dalam bidang akademik maupun non-akademik, untuk mempersiapkan mereka menjadi individu yang kompeten dan siap menghadapi tantangan di masa depan.
                </p>
            </div>
        </div>
    </div>
</div>
    </div>
</section>



    <section class="py-5" style="background-color:#F97316;" data-aos="fade-up">
      <div class="container">
        <h2 class="text-center fw-bold mb-5 text-white" data-aos="fade-down">Artikel Populer</h2>
        <div class="row g-4">
          <div class="col-md-4 article-card" data-aos="fade-up">
            <div class="card shadow border-0 h-100" style="background-color:#E85C0D; color:white;">
              <img src="{{ asset('images/merdeka.jpg') }}" class="card-img-top" alt="Artikel 1">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold">Apa Itu Kurikulum Merdeka? Kenapa Sekolah Mulai Menerapkannya?</h5>
                <p class="card-text flex-grow-1">
                  Beberapa dari kamu mungkin masih bingung "Apa sih bedanya Kurikulum Merdeka sama kurikulum yang dulu-dulu?" Nah, di artikel ini kita bakal bahas secara simpel soal Kurikulum Merdeka dan bagaimana penerapannya di SMP PGRI 9 Bandung.
                </p>
                <a href="{{ route('detail')}}" class="btn btn-warning fw-semibold rounded-pill mt-auto px-3">Selengkapnya →</a>
              </div>
            </div>
          </div>
          <div class="col-md-4 article-card" data-aos="fade-up" data-aos-delay="200">
            <div class="card shadow border-0 h-100" style="background-color:#E85C0D; color:white;">
              <img src="{{ asset('images/p5.jpg') }}" class="card-img-top" alt="Artikel 2">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold">Bermain dan Berkarya: Serunya P5 di SMP PGRI 9 Bandung</h5>
                <p class="card-text flex-grow-1">
                  Selama tiga hari berturut-turut, mulai dari 28 April hingga 30 April 2025, suasana SMP PGRI 9 Bandung berubah menjadi panggung budaya yang penuh warna. Bukan dengan panggung besar atau sorotan lampu, tapi dengan semangat siswa-siswi yang begitu antusias mengikuti kegiatan Proyek Penguatan Profil Pelajar Pancasila (P5).
                </p>
                <a href="{{ route('p5detail')}}" class="btn btn-warning fw-semibold rounded-pill mt-auto px-3">Selengkapnya →</a>
              </div>
            </div>
          </div>
          <div class="col-md-4 article-card" data-aos="fade-up" data-aos-delay="400">
            <div class="card shadow border-0 h-100" style="background-color:#E85C0D; color:white;">
              <img src="{{ asset('images/literasi.jpg') }}" class="card-img-top" alt="Artikel 3">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold">Kegiatan Literasi di SMP PGRI 9 Bandung: Baca Buku, Bangun Karakter</h5>
                <p class="card-text flex-grow-1">
                  Literasi bukan hanya tentang membaca, tetapi juga tentang membentuk karakter dan membuka cakrawala pengetahuan. Di SMP PGRI 9 Bandung, kami berkomitmen untuk membudayakan literasi yang tidak hanya melatih kemampuan membaca, tetapi juga menggali nilai-nilai penting yang bisa diterapkan dalam kehidupan sehari-hari. Setiap Rabu pagi, kami mengundang seluruh siswa untuk bergabung dalam kegiatan literasi yang bertujuan memperkaya pengetahuan dan membangun karakter positif.
                </p>
                <a href="{{ route('literasi')}}" class="btn btn-warning fw-semibold rounded-pill mt-auto px-3">Selengkapnya →</a>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
          <a href="{{ route('artikel')}}" class="btn btn-outline-light fw-semibold px-4 py-2 rounded-pill">Lihat Artikel Lainnya</a>
        </div>
      </div>
    </section>
        
    <section class="py-5" data-aos="fade-up">
      <div class="container">
        <h2 class="text-center fw-bold mb-5" style="color:#F97316;" data-aos="fade-down">Pengumuman Terbaru</h2>
        <div class="row g-4">
          <div class="col-md-6" data-aos="fade-right">
            <div class="card shadow border-0 h-100" style="border-radius:15px;">
              <div class="card-body">
                <h5 class="fw-bold" style="color:#F97316;">
                  Pengumuman Hasil Seleksi Pengurus Osis SMA Lorem Ipsum 2025/2026
                </h5>
                <small class="text-muted">17 May 2025</small>
                <p class="mt-2">
                  Berikut ini adalah hasil seleksi pengurus Organisasi Siswa Intra Sekolah 
                  yang bisa diakses melalui link...
                </p>
                <a href="#" class="btn fw-semibold rounded-pill mt-auto px-4 py-2" 
                   style="background-color:#F97316; color:white;">
                  Lihat →
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-left">
            <div class="card shadow border-0 h-100" style="border-radius:15px;">
              <div class="card-body">
                <h5 class="fw-bold" style="color:#F97316;">
                  Pengumuman Pelaksanaan Kegiatan Rutin Pramuka
                </h5>
                <small class="text-muted">17 May 2025</small>
                <p class="mt-2">
                  Diberitahukan kepada seluruh siswa kelas X SMA Lorem Ipsum bahwa pada 
                  Jumat, 24 Mei 2025...
                </p>
                <a href="#" class="btn fw-semibold rounded-pill mt-auto px-4 py-2" 
                   style="background-color:#F97316; color:white;">
                  Lihat →
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
          <a href="#" class="btn fw-semibold px-4 py-2 rounded-pill" 
             style="border:2px solid #F97316; color:#F97316;">
            Lihat Pengumuman Lainnya
          </a>
        </div>
      </div>
    </section>

    <div class="section-divider"></div>

    <section class="py-5" data-aos="fade-up">
      <div class="container">
        <h2 class="text-center fw-bold mb-5" style="color:#F97316;" data-aos="fade-down">Ekstrakurikuler</h2>
        <div class="row g-4">
          <div class="col-md-4" data-aos="fade-up">
            <div class="card shadow border-0 h-100" style="border-radius:15px;">
              <img src="{{ asset('images/futsal.jpg')}}" class="card-img-top" alt="Futsal">
              <div class="card-body">
                <h5 class="fw-bold" style="color:#F97316;">
                  Futsal
                </h5>
                <p class="mt-2">
                  Ekstrakulikuler futsal menjadi wadah bagi siswa yang gemar olahraga untuk mengembangkan keterampilan bermain tim, meningkatkan kebugaran, dan menanamkan nilai sportivitas serta disiplin.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card shadow border-0 h-100" style="border-radius:15px;">
              <img src="{{ asset('images/pram.jpg')}}" class="card-img-top" alt="Pramuka">
              <div class="card-body">
                <h5 class="fw-bold" style="color:#F97316;">
                  Pramuka
                </h5>
                <p class="mt-2">
                  Pramuka adalah kegiatan wajib yang membentuk karakter siswa melalui pelatihan kepemimpinan, kemandirian, kerja sama, dan cinta tanah air melalui berbagai kegiatan seru dan mendidik.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
            <div class="card shadow border-0 h-100" style="border-radius:15px;">
              <img src="{{ asset('images/musik.jpg')}}" class="card-img-top" alt="Musik">
              <div class="card-body">
                <h5 class="fw-bold" style="color:#F97316;">
                  Musik
                </h5>
                <p class="mt-2">
                  Melalui ekstrakurikuler musik, siswa dapat menyalurkan bakat dan minat dalam bermain alat musik dan bernyanyi, sekaligus melatih kreativitas, rasa percaya diri, dan kepekaan seni.
                </div>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-5" data-aos="fade-up">
          <a href="{{ route('ekstrakulikuler')}}" class="btn fw-semibold px-4 py-2 rounded-pill" 
             style="border:2px solid #F97316; color:#F97316;">
            Lihat Ekstrakulikuler Lainnya
          </a>
        </div>
      </div>
    </section>
    
    <section class="video-section" data-aos="fade-up">
      <div class="container">
        <h2 class="text-white fw-bold mb-3" data-aos="fade-down">Video Profil SMP PGRI 9</h2>
        <p class="text-white fw-light mb-4" data-aos="fade-down" data-aos-delay="200">
          Saksikan perjalanan inspiratif kami membangun generasi unggul dan penuh prestasi melalui pendidikan berkualitas.
        </p>
        <div class="row justify-content-center">
          <div class="col-lg-8" data-aos="zoom-in" data-aos-delay="400">
            <div class="video-container">
              <iframe src="https://www.youtube.com/embed/P8OHmXDGons"
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                      allowfullscreen>
              </iframe>
            </div>
          </div>
          <div class="mt-5" data-aos="fade-up" data-aos-delay="600">
          <a href="#" class="btn btn-lg fw-semibold px-4 py-2 video-button">MENGENAL LEBIH JAUH</a>
        </div>
      </div>
    </section>

    <div class="section-divider" style="background-color: #FFFFFF;"></div>

    <footer class="footer-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold text-white mb-3">SMP PGRI 9</h5>
                    <p>Membentuk pelajar tangguh dengan visi masa depan, teknologi, dan semangat nasionalisme.</p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold text-white mb-3">MENU</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('welcome')}}" class="footer-link">Beranda</a></li>
                        <li><a href="#" class="footer-link">Program</a></li>
                        <li><a href="{{ route('ekstrakulikuler')}}" class="footer-link">Ekstrakurikuler</a></li>
                        <li><a href="#" class="footer-link">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold text-white mb-3">HUBUNGI KAMI</h5>
                    <ul class="list-unstyled">
                        <li>Jl. Gedebage Selatan No.17, Babakan Penghulu, Kec. Cinambo, Kota Bandung, Jawa Barat 40295</li>
                        <li>Email: smp.pgri9bdg@gmail.com</li>
                        <li>Telp: (02) 987-6543</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; {{ date('Y') }} SMP PGRI 9. Semua Hak Dilindungi.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                    <a href="https://www.instagram.com/smp_pgri9_bandung/?igsh=OWZqdTI3bnd6eXJt#" class="footer-link mx-2">Instagram</a>
                    <a href="https://www.youtube.com/@smppgri9bandung769" class="footer-link mx-2">YouTube</a>
                    <a href="#" class="footer-link mx-2">LinkedIn</a>
                    <a href="https://www.facebook.com/people/SMP-PGRI-9-Gedebage/100064032933547/?mibextid=ZbWKwL" class="footer-link mx-2">Facebook</a>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      AOS.init();
      document.addEventListener("DOMContentLoaded", function() {
        const observer = new IntersectionObserver(entries => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              if (entry.target.classList.contains('article-card')) {
                // Tambahkan delay agar artikel muncul berurutan
                const index = Array.from(entry.target.parentNode.children).indexOf(entry.target);
                const delay = (index + 1) * 200;
                setTimeout(() => {
                  entry.target.classList.add('show');
                }, delay);
              } else {
                entry.target.classList.add('show');
              }
            }
          });
        }, { threshold: 0.2 });

        // Observe semua elemen yang pakai animasi
        document.querySelectorAll('.fade-down, .fade-up').forEach(el => observer.observe(el));
      });
    </script>
</body>
</html>