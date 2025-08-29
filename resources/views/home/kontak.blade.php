@extends('layouts.home')

@section('title', 'Kontak | SMP PGRI 9')

@section('content')
    <main class="container py-5">
        <div class="row">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="contact-container" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="contact-header">Kontak</h2>
                    
                    <div class="map-card">
    <div class="map-header">
        <i class="fas fa-map-marker-alt me-2"></i>
        Peta Lokasi
    </div>
    <iframe src="https://maps.google.com/maps?q=SMP%20PGRI%209%20Gedebage,%20Jl.%20Gedebege%20Selatan%20No.17,%20Babakan%20Penghulu,%20Kec.%20Cinambo,%20Kota%20Bandung,%20Jawa%20Barat%2040295&t=&z=15&ie=UTF8&iwloc=&output=embed" 
        allowfullscreen="" loading="lazy"></iframe>
</div>


                    <div class="contact-details-box mt-4">
                        <div class="contact-item">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <div class="text-content">
                                <h5>Alamat</h5>
                                <p>Jl. Inovasi No. 89, Cyber City</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fa-solid fa-envelope"></i>
                            <div class="text-content">
                                <h5>Email</h5>
                                <p>info@smp9pgri.sch.id</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fa-brands fa-whatsapp"></i>
                            <div class="text-content">
                                <h5>Whatsapp</h5>
                                <p>+62 887-6543-210</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fa-solid fa-phone"></i>
                            <div class="text-content">
                                <h5>Telepon</h5>
                                <p>(022) 987-6543</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mt-4 mt-lg-0" data-aos="fade-left" data-aos-duration="1000">
                <div class="popular-articles">

   <!-- Artikel Populer -->
<h2 class="popular-title" data-aos="fade-left">
    <span class="text-orange">Artikel</span> 
    <span class="text-dark">Popular</span>
</h2>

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
    <div class="announcement-number">17 Mei</div>
    <div class="popular-text">
        <a href="#">Pengumuman Hasil Seleksi Pengurus Osis</a>
        <small><i class="fa-regular fa-calendar me-1"></i>17 Mei 2025</small>
    </div>
</div>
<div class="popular-item" style="border:none;" data-aos="fade-left" data-aos-delay="600">
    <div class="announcement-number">17 Mei</div>
    <div class="popular-text">
        <a href="#">Pengumuman Pelaksanaan Kegiatan Rutin Pramuka</a>
        <small><i class="fa-regular fa-calendar me-1"></i>17 Mei 2025</small>
    </div>
</div>
<div class="popular-item" style="border:none;" data-aos="fade-left" data-aos-delay="700">
    <div class="announcement-number">17 Mei</div>
    <div class="popular-text">
        <a href="#">Pengumuman Seleksi OSN Tingkat Kabupaten</a>
        <small><i class="fa-regular fa-calendar me-1"></i>17 Mei 2025</small>
    </div>
</div>
<div class="text-center mt-3" data-aos="fade-left" data-aos-delay="800">
    <a href="#" class="btn btn-outline-custom">Lihat Semua Pengumuman</a>
</div>

            </div>
        </div>
    </main>
@endsection