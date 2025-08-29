@extends('layouts.home')

@section('title', 'Ekstrakurikuler | SMP PGRI 9')

@section('content')
<main class="container py-5">
    <div class="row">
        <div class="col-lg-8" data-aos="fade-up">
            <h2 class="section-title mb-4">Ekstrakurikuler</h2>

            {{-- Ekskul Pramuka --}}
            <div class="ekskul-card" data-aos="fade-up" data-aos-delay="100">
                <div id="carouselPramuka" class="carousel slide ekskul-image" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ asset('images/pram.jpg') }}" alt="Pramuka 1">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/pram1.jpg') }}" alt="Pramuka 2">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/pram2.jpg') }}" alt="Pramuka 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselPramuka" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselPramuka" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    <div class="ekskul-title-overlay">Pramuka</div>
                </div>
                <div class="ekskul-details">
                    <h5>Pramuka</h5>
                    <p>Pramuka adalah kegiatan wajib yang membentuk karakter siswa melalui pelatihan kepemimpinan, kemandirian, kerja sama, dan cinta tanah air melalui berbagai kegiatan seru dan mendidik.</p>
                    <div class="row">
                        <div class="col-6 detail-item"><i class="fa-solid fa-user-tie"></i><div class="detail-text"><small>Pembina</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-users"></i><div class="detail-text"><small>Ketua</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-calendar-days"></i><div class="detail-text"><small>Jadwal</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-location-dot"></i><div class="detail-text"><small>Lokasi</small><p>-</p></div></div>
                    </div>
                </div>
            </div>

            {{-- Ekskul Musik --}}
            <div class="ekskul-card" data-aos="fade-up" data-aos-delay="200">
                <div id="carouselMusik" class="carousel slide ekskul-image" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active"><img src="{{ asset('images/musik.jpg') }}" alt="Musik 1"></div>
                        <div class="carousel-item"><img src="{{ asset('images/musik1.jpg') }}" alt="Musik 2"></div>
                        <div class="carousel-item"><img src="{{ asset('images/musik2.jpg') }}" alt="Musik 3"></div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselMusik" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselMusik" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    <div class="ekskul-title-overlay">Musik</div>
                </div>
                <div class="ekskul-details">
                    <h5>Musik</h5>
                    <p>Melalui ekstrakurikuler musik, siswa dapat menyalurkan bakat dan minat dalam bermain alat musik dan bernyanyi, sekaligus melatih kreativitas, rasa percaya diri, dan kepekaan seni.</p>
                    <div class="row">
                        <div class="col-6 detail-item"><i class="fa-solid fa-user-tie"></i><div class="detail-text"><small>Pembina</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-users"></i><div class="detail-text"><small>Ketua</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-calendar-days"></i><div class="detail-text"><small>Jadwal</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-location-dot"></i><div class="detail-text"><small>Lokasi</small><p>-</p></div></div>
                    </div>
                </div>
            </div>

            {{-- Ekskul Tari --}}
            <div class="ekskul-card" data-aos="fade-up" data-aos-delay="300">
                <div id="carouselTari" class="carousel slide ekskul-image" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active"><img src="{{ asset('images/tari.jpg') }}" alt="Tari 1"></div>
                        <div class="carousel-item"><img src="{{ asset('images/tari1.jpg') }}" alt="Tari 2"></div>
                        <div class="carousel-item"><img src="{{ asset('images/tari2.jpg') }}" alt="Tari 3"></div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselTari" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselTari" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    <div class="ekskul-title-overlay">Tari</div>
                </div>
                <div class="ekskul-details">
                    <h5>Tari</h5>
                    <p>Ekstrakurikuler tari mengenalkan siswa pada seni budaya melalui gerakan dan koreografi. Kegiatan ini menumbuhkan rasa cinta terhadap budaya Indonesia sekaligus melatih ekspresi dan kekompakan.</p>
                    <div class="row">
                        <div class="col-6 detail-item"><i class="fa-solid fa-user-tie"></i><div class="detail-text"><small>Pembina</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-users"></i><div class="detail-text"><small>Ketua</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-calendar-days"></i><div class="detail-text"><small>Jadwal</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-location-dot"></i><div class="detail-text"><small>Lokasi</small><p>-</p></div></div>
                    </div>
                </div>
            </div>

            {{-- Ekskul Futsal --}}
            <div class="ekskul-card" data-aos="fade-up" data-aos-delay="400">
                <div id="carouselFutsal" class="carousel slide ekskul-image" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active"><img src="{{ asset('images/futsal.jpg') }}" alt="Futsal 1"></div>
                        <div class="carousel-item"><img src="{{ asset('images/futsal1.jpg') }}" alt="Futsal 2"></div>
                        <div class="carousel-item"><img src="{{ asset('images/futsal2.jpg') }}" alt="Futsal 2"></div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselFutsal" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselFutsal" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    <div class="ekskul-title-overlay">Futsal</div>
                </div>
                <div class="ekskul-details">
                    <h5>Futsal</h5>
                    <p>Ekstrakulikuler futsal menjadi wadah bagi siswa yang gemar olahraga untuk mengembangkan keterampilan bermain tim, meningkatkan kebugaran, dan menanamkan nilai sportivitas serta disiplin.</p>
                    <div class="row">
                        <div class="col-6 detail-item"><i class="fa-solid fa-user-tie"></i><div class="detail-text"><small>Pembina</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-users"></i><div class="detail-text"><small>Ketua</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-calendar-days"></i><div class="detail-text"><small>Jadwal</small><p>-</p></div></div>
                        <div class="col-6 detail-item"><i class="fa-solid fa-location-dot"></i><div class="detail-text"><small>Lokasi</small><p>-</p></div></div>
                    </div>
                </div>
            </div>
        </div>

            {{-- Sidebar Artikel & Pengumuman --}}
            <div class="col-lg-4 mt-4 mt-lg-0" data-aos="fade-left" data-aos-duration="1000">
                <div class="popular-articles">
                    <h2 class="popular-title"><span class="text-orange">Artikel</span> <span class="text-dark">Popular</span></h2>

                    <div class="popular-item" data-aos="fade-left" data-aos-delay="100">
    <div class="popular-number">1</div>
    <div class="popular-text">
        <a href="{{ route('detail')}}">Apa Itu Kurikulum Merdeka? Kenapa Sekolah Mulai Menerapkannya?</a>
        <small><i class="fa-regular fa-calendar me-1"></i>17 Mei 2025</small>
    </div>
</div>
<div class="popular-item" data-aos="fade-left" data-aos-delay="200">
    <div class="popular-number">2</div>
    <div class="popular-text">
        <a href="{{ route('p5detail')}}">Bermain dan Berkarya: Serunya P5 di SMP PGRI 9 Bandung</a>
        <small><i class="fa-regular fa-calendar me-1"></i>18 Mei 2025</small>
    </div>
</div>
<div class="popular-item" data-aos="fade-left" data-aos-delay="300">
    <div class="popular-number">3</div>
    <div class="popular-text">
        <a href="{{ route('literasi')}}">Kegiatan Literasi di SMP PGRI 9 Bandung: Baca Buku, Bangun Karakter</a>
        <small><i class="fa-regular fa-calendar me-1"></i>17 Mei 2025</small>
    </div>
</div>
<div class="text-center mt-3 mb-4" data-aos="fade-left" data-aos-delay="400">
    <a href="{{ route('artikel')}}" class="btn btn-outline-custom">Lihat Semua Artikel</a>
</div>

<!-- Pengumuman Terbaru -->
<h2 class="popular-title" data-aos="fade-left">
    <span class="text-orange">Pengumuman</span> 
    <span class="text-black">Terbaru</span>
</h2>

<div class="popular-item" data-aos="fade-left" data-aos-delay="500">
    <div class="announcement-number">-</div>
    <div class="popular-text">
        <a href="#">-</a>
        <small><i class="fa-regular fa-calendar me-1"></i>-</small>
    </div>
</div>
<div class="popular-item" style="border:none;" data-aos="fade-left" data-aos-delay="600">
    <div class="announcement-number">-</div>
    <div class="popular-text">
        <a href="#">-</a>
        <small><i class="fa-regular fa-calendar me-1"></i>-</small>
    </div>
</div>
<div class="popular-item" style="border:none;" data-aos="fade-left" data-aos-delay="700">
    <div class="announcement-number">-</div>
    <div class="popular-text">
        <a href="#">-</a>
        <small><i class="fa-regular fa-calendar me-1"></i>-</small>
    </div>
</div>
<div class="text-center mt-3" data-aos="fade-left" data-aos-delay="800">
    <a href="{{ route('pengumuman')}}" class="btn btn-outline-custom">Lihat Semua Pengumuman</a>
</div>

            </div> 
        </div>
    </main>
@endsection
