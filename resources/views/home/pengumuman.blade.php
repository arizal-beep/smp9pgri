@extends('layouts.home')

@section('title', 'Pengumuman | SMP PGRI 9')

@section('content')
  <!-- Main -->
  <main class="container py-5">
    <div class="row">
      <!-- Artikel Terbaru -->
      <div class="col-lg-8" data-aos="fade-up">
        <h2 class="section-title mb-4">Pengumuman Terbaru</h2>

        <!-- Card Artikel -->
        <div class="article-card" data-aos="fade-up" data-aos-delay="200">
          <div class="article-content">
            <h5>Apa Itu Kurikulum Merdeka? Kenapa Sekolah Mulai Menerapkannya?</h5>
            <small><i class="fa-regular fa-calendar me-1"></i>18 Mei 2025</small>
            <p>Beberapa dari kamu mungkin masih bingung "Apa sih bedanya Kurikulum Merdeka sama kurikulum yang dulu-dulu?" Nah, di artikel ini kita bakal bahas secara simpel soal Kurikulum Merdeka.</p>
            <a href="{{ route('detail')}}" class="read-more">Baca selengkapnya →</a>
          </div>
        </div>

        <div class="article-card" data-aos="fade-up" data-aos-delay="400">
          <div class="article-content">
            <h5>Bermain dan Berkarya: Serunya P5 di SMP PGRI 9 Bandung</h5>
            <small><i class="fa-regular fa-calendar me-1"></i>17 Mei 2025</small>
            <p>Selama tiga hari berturut-turut, suasana SMP PGRI 9 Bandung berubah menjadi panggung budaya yang penuh warna. Proyek Penguatan Profil Pelajar Pancasila (P5) menjadi wadah kreativitas siswa.</p>
            <a href="{{ route('p5detail')}}" class="read-more">Baca selengkapnya →</a>
          </div>
        </div>
      </div>

      <!-- Artikel Populer -->
      <div class="col-lg-4 mt-4 mt-lg-0" data-aos="fade-left" data-aos-duration="1000">
        <div class="popular-articles">
          <h2 class="popular-title"><span class="text-orange">Artikel</span> <span class="text-dark">Popular</span></h2>

          <div class="popular-item" data-aos="fade-left" data-aos-delay="200">
            <div class="popular-number">1</div>
            <div class="popular-text">
              <a href="{{ route('detail')}}">Apa Itu Kurikulum Merdeka?</a>
              <small><i class="fa-regular fa-calendar me-1"></i>17 Mei 2025</small>
            </div>
          </div>

          <div class="popular-item" data-aos="fade-left" data-aos-delay="400">
            <div class="popular-number">2</div>
            <div class="popular-text">
              <a href="{{ route('p5detail')}}">Serunya P5 di SMP PGRI 9 Bandung</a>
              <small><i class="fa-regular fa-calendar me-1"></i>18 Mei 2025</small>
            </div>
          </div> 

          <div class="popular-item" data-aos="fade-left" data-aos-delay="600">
            <div class="popular-number">3</div>
            <div class="popular-text">
              <a href="{{ route('literasi')}}">Kegiatan Literasi di SMP PGRI 9 Bandung</a>
              <small><i class="fa-regular fa-calendar me-1"></i>17 Mei 2025</small>
            </div>
          </div>

          <div class="text-center mt-3">
            <a href="{{ route('artikel')}}" class="btn btn-outline-custom">Lihat Semua Artikel</a>
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection