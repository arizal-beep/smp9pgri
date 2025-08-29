<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMP PGRI 9')</title>
 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

    <style>
        body { margin: 0; padding: 0; overflow-x: hidden; background-color: #f8f9fa; }
        .navbar { background-color: #F97316; }
        .navbar-brand { font-weight: bold; color: white !important; display: flex; align-items: center; gap: 10px; }
        .navbar-brand img { height: 40px; }
        .navbar-nav .nav-link { position: relative; color: white !important; font-weight: 500; padding: 10px 20px; }
        .navbar-nav .nav-link.dropdown-toggle::after { content: none !important; }
        .navbar-nav .nav-link::after {
            content: ""; position: absolute; left: 50%; bottom: 0;
            transform: translateX(-50%) scaleX(0); transform-origin: center;
            width: 60%; height: 2px; background: #fff; transition: transform 0.3s ease;
        }
        .navbar-nav .nav-link:hover::after { transform: translateX(-50%) scaleX(1); }
        .dropdown-menu {background-color: rgba(249, 115, 22, 0.9);border: none;padding: 0.5rem 0;
            border-radius: 0.25rem;box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);}
        .dropdown-item {color: white;padding: 0.5rem 1.5rem;transition: background-color 0.3s ease;}
        .dropdown-item:hover {background-color: #EA580C;color: white;}

        /* Footer */
        .footer-section { background-color: #F97316; color: white; font-size: 14px; }
        .footer-link { color: white; text-decoration: none; transition: color 0.3s ease; }
        .footer-link:hover { color: #EA580C;}

        /* Judul Section */
        .section-title {font-size: 1.5rem; font-weight: 700;border-left: 5px solid #F97316; padding-left: 12px; color: #111827;}

        /* Artikel Terbaru */
        .article-card {display: flex;gap: 16px;background: #fff; border-radius: 12px;padding: 16px; margin-bottom: 20px;box-shadow: 0 2px 8px rgba(0,0,0,0.06);border-left: 5px solid #F97316;}
        .article-content h5 {font-size: 1rem; font-weight: 700;margin-bottom: 6px; color: #111827;}
        .article-content small {font-size: 0.85rem; color: #6b7280;display: block; margin-bottom: 8px;}
        .article-card img {width: 140px;height: 100px;border-radius: 8px;object-fit: cover;flex-shrink: 0;}
        .article-content p {font-size: 0.9rem; color: #374151; margin-bottom: 6px;}
        .read-more {font-weight: 600; font-size: 0.9rem;color: #F97316; text-decoration: none;}
        .read-more:hover { color: #F97316; }

        /* Artikel Populer */
        .popular-articles {background: #fff; border-radius: 12px; padding: 20px;box-shadow: 0 2px 8px rgba(0,0,0,0.06);border-left: 5px solid #F97316;}
        .popular-title {font-size: 1.2rem; font-weight: 700; display: inline-block;margin-bottom: 12px; position: relative;}
        .popular-title::after {content: ""; display: block; height: 3px;background: linear-gradient(to right, #F97316 25%, #111827 100%);width: 100%; margin-top: 6px;}
        .popular-item {display: flex; align-items: flex-start; gap: 12px;border: 1px solid #e5e7eb; border-radius: 8px;padding: 10px 12px; margin-bottom: 12px; background: #fff;}
        .popular-number {background: #F97316; color: #fff; font-size: 0.85rem;font-weight: 700; padding: 6px 10px; border-radius: 6px;min-width: 28px; text-align: center;}
        .popular-text a {font-weight: 600; font-size: 0.9rem;color: #111827; text-decoration: none;display: block; white-space: nowrap; overflow: hidden;text-overflow: ellipsis; max-width: 220px;}
        .popular-text small { font-size: 0.8rem; color: #6b7280; }

        /* Tombol */
        .btn-outline-custom {border-radius: 50px; padding: 6px 18px; font-size: 0.85rem;transition: all 0.2s; color: #F97316; border-color: #F97316;}
        .btn-outline-custom:hover { background: #F97316; color: #fff; }

        /* Ekstrakurikuler Card */
        .ekskul-card {background: #fff;border-radius: 12px;box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);overflow: hidden;display: flex;margin-bottom: 2rem;flex-direction: column;transition: transform 0.4s ease, box-shadow 0.4s ease;cursor: pointer;}@media (min-width: 768px) {
        .ekskul-card { flex-direction: row; }}
        /* Hover keseluruhan kotak */
        .ekskul-card:hover {transform: scale(1.03);box-shadow: 0 8px 20px rgba(0,0,0,0.15);}
        /* Gambar Ekskul */
        .ekskul-card .ekskul-image {position: relative;flex: 1 1 40%;height: 250px;overflow: hidden;}@media (min-width: 768px) {
        .ekskul-card .ekskul-image { height: auto; }}
        .ekskul-card .ekskul-image img {width: 100%;height: 100%;object-fit: cover;transition: transform 0.4s ease, filter 0.4s ease;}
        /* Overlay Nama Ekskul */
        .ekskul-card .ekskul-title-overlay {position: absolute;bottom: -50px;left: 0;width: 100%;background-color: rgba(0, 0, 0, 0.6);color: white;padding: 12px 0;
            font-weight: bold;font-size: 1.3rem;text-align: center;backdrop-filter: blur(5px);
            opacity: 0;transition: all 0.4s ease;border-top-left-radius: 12px;border-top-right-radius: 12px;}
        /* Hover efek */
        .ekskul-card:hover .ekskul-image img {transform: scale(1.08);filter: brightness(0.8);}
        .ekskul-card:hover .ekskul-title-overlay {bottom: 0;opacity: 1;}
        /* Detail Ekskul */
        .ekskul-card .ekskul-details {padding: 1.5rem;flex: 1 1 60%;}
        .ekskul-card .ekskul-details h5 {font-weight: 700;color: #F97316;margin-bottom: 0.5rem;}
        .ekskul-card .ekskul-details p {color: #6c757d;font-size: 0.9rem;}
        .ekskul-card .detail-item {display: flex;align-items: flex-start;margin-bottom: 0.75rem;}.ekskul-card .detail-item i {color: #F97316;
            font-size: 1rem;min-width: 25px;text-align: center;margin-top: 5px;}
        .ekskul-card .detail-item .detail-text { line-height: 1.2; }
        .ekskul-card .detail-item .detail-text small {font-size: 0.75rem;color: #6c757d;}
        .ekskul-card .detail-item .detail-text p {font-weight: 600;font-size: 0.9rem;color: #343a40;margin-bottom: 0;}

        .text-orange { color: #F97316; font-weight: 700; }
        .text-dark { color: #111827; font-weight: 700; }

        .announcement-number {width: 30px;height: 30px;background-color: #F97316;color: #fff;
            border-radius: 50%;display: flex;align-items: center;justify-content: center;font-size: 0.6rem;
            font-weight: 700;text-align: center;}

        /* Halaman */
        .page-header { border-bottom: 3px solid #F97316; width: fit-content; }
        .page-title { font-size: 2rem; font-weight: bold; color: #F97316; }
        .search-bar-container { width: 250px; }

        /* Card Guru */
        .guru-card {
            background-color: white; border: none; border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 20px; display: flex; flex-direction: column; height: 100%;
        }
        .guru-photo-container {
            width: 80px; height: 80px; border-radius: 50%;
            background-color: #e9ecef;
            display: flex; justify-content: center; align-items: center; flex-shrink: 0;
        }
        .guru-photo-container .fa-user { font-size: 2.5rem; color: #F97316; }
        .guru-name { font-weight: bold; font-size: 1.1rem; color: #343a40; }
        .guru-role { font-size: 0.9rem; color: #F97316; }
        .guru-info { margin-top: 10px; font-size: 0.9rem; line-height: 1.5; }
        .guru-info-row { display: flex; align-items: flex-start; }
        .guru-info-label {font-weight: bold;color: #F97316; /* Orange */flex-shrink: 0;margin-right: 5px;width: 100px;}
        .guru-info-data { color: #555; flex-grow: 1; }

        /* Search bar */
        .search-bar-container { position: relative; width: 250px; }
        .search-bar-container input { border-radius: 20px; padding-left: 40px; }
        .search-bar-container .search-icon {position: absolute; top: 50%; left: 15px;transform: translateY(-50%); color: #6c757d;}

        /* Pagination */
        .pagination .page-item .page-link {border-radius: 5px; border: 1px solid #dee2e6;color: #F97316; margin: 0 2px;}
        .pagination .page-item.active .page-link {background-color: #F97316; border-color: #F97316; color: white;}
        .pagination .page-item .page-link:hover {background-color: #F97316; color: white;}

        /* Contact Section */
        .contact-container {background-color: #F97316; /* Orange utama */color: white;border-radius: 12px;padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);margin-bottom: 2rem;position: relative;}
        .contact-container .contact-header {font-weight: bold;font-size: 2rem;margin-bottom: 20px;color: white;text-align: center;}
        .map-card {position: relative;background-color: #fb923c; /* Orange lebih terang */border-radius: 8px;overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);margin-bottom: 20px;border: 15px solid #fb923c;}
        .map-card iframe {width: 100%;height: 400px;border: none;}
    
        .map-card .map-title {position: absolute;top: 15px;left: 15px;background-color: rgba(255, 255, 255, 0.9);color: #000;
            padding: 5px 10px;border-radius: 5px;font-weight: 600;}
        .contact-details-box {background-color: #fb923c; /* Orange terang */color: white;padding: 30px;border-radius: 12px;}
        .contact-details-box h5 {font-weight: bold;margin-bottom: 20px;}
        .contact-details-box .contact-item {display: flex;align-items: flex-start;margin-bottom: 15px;gap: 15px;}
        .contact-details-box .contact-item i {color: white;font-size: 1.25rem;min-width: 25px;}
        .contact-details-box .contact-item .text-content {flex-grow: 1;}
        .contact-details-box .contact-item .text-content h5,
        .contact-details-box .contact-item .text-content p {margin: 0;}
        .contact-details-box .contact-item .text-content h5 {font-size: 1rem;}
        .contact-details-box .contact-item .text-content p {font-size: 0.9rem;}

        /* Header */
        .bg-danger {background-color: #F97316 !important;}

        /* Card default */
        .card {border-radius: 12px;transition: transform 0.2s ease, box-shadow 0.2s ease;}
        .card:hover {transform: translateY(-5px);box-shadow: 0 6px 15px rgba(0,0,0,0.15);}

        /* Card khusus PPDB */
        .card-soft-orange {background: #fff7f3; /* soft orange */border-left: 5px solid #fb923c; /* garis kiri */border-radius: 8px;padding-left: 15px; }

        /* Heading card */
        .card-soft-orange h4 {color: #F97316;}

        /* Ikon */
        .text-orange {color: #fb923c !important;}

        /* List */
        .card-body ul li {padding: 6px 0;font-size: 1rem;}
        .card-body ul li i {color: #F97316;}

        /* Tombol */
        .btn-danger {background-color: #F97316;border-radius: 30px;border: none;}
        .btn-danger:hover {background-color: #fb923c;}
    </style>
    @stack('styles')
</head>
<body>

    {{-- Navbar --}}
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

    {{-- Konten Halaman --}}
        @yield('content')

    {{-- Footer --}}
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
                        <li>Telp: 0895-3765-58919</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; {{ date('Y') }} SMP PGRI 9. Semua Hak Dilindungi.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                    <a href="#" class="footer-link mx-2">Instagram</a>
                    <a href="#" class="footer-link mx-2">YouTube</a>
                    <a href="#" class="footer-link mx-2">LinkedIn</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

@stack('scripts')

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Kalau ada spinner loading
        const spinner = document.getElementById("loading-spinner");
        const guruList = document.getElementById("guru-list");

        if (spinner && guruList) {
            setTimeout(() => {
                spinner.classList.add("d-none");
                guruList.classList.remove("d-none");

                // Inisialisasi AOS
                AOS.init({
                    duration: 800,
                    once: true
                });
            }, 800);
        } else {
            // Inisialisasi AOS langsung kalau tidak ada spinner
            AOS.init({
                duration: 800,
                once: true
            });
        }
    });
</script>
</body>
</html>
