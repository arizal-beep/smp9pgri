@extends('layouts.home')

@section('title', 'Artikel | SMP PGRI 9')

@section('content')
  <!-- Main -->
  <main class="container py-5">
    <div class="row">
      <!-- Artikel Terbaru -->
      <div class="col-lg-8" data-aos="fade-up">
        <h2 class="section-title mb-4">Artikel Terbaru</h2>

        <!-- Card Artikel -->
        <div class="article-card" data-aos="fade-up" data-aos-delay="200">
          <img src="{{ asset('images/merdeka.jpg') }}" alt="Kurikulum Merdeka">
          <div class="article-content">
            <h5>Apa Itu Kurikulum Merdeka? Kenapa Sekolah Mulai Menerapkannya?</h5>
            <small><i class="fa-regular fa-calendar me-1"></i>18 Mei 2025</small>
            <p>Beberapa dari kamu mungkin masih bingung "Apa sih bedanya Kurikulum Merdeka sama kurikulum yang dulu-dulu?" Nah, di artikel ini kita bakal bahas secara simpel soal Kurikulum Merdeka dan bagaimana penerapannya di SMP PGRI 9 Bandung.</p>
            <a href="{{ route('detail')}}" class="read-more">Baca selengkapnya →</a>
          </div>
        </div>

        <div class="article-card" data-aos="fade-up" data-aos-delay="400">
          <img src="{{ asset('images/p5.jpg') }}" alt="P5">
          <div class="article-content">
            <h5>Bermain dan Berkarya: Serunya P5 di SMP PGRI 9 Bandung</h5>
            <small><i class="fa-regular fa-calendar me-1"></i>17 Mei 2025</small>
            <p> Selama tiga hari berturut-turut, mulai dari 28 April hingga 30 April 2025, suasana SMP PGRI 9 Bandung berubah menjadi panggung budaya yang penuh warna. Bukan dengan panggung besar atau sorotan lampu, tapi dengan semangat siswa-siswi yang begitu antusias mengikuti kegiatan Proyek Penguatan Profil Pelajar Pancasila (P5).</p>
            <a href="{{ route('p5detail')}}" class="read-more">Baca selengkapnya →</a>
          </div>
        </div>

        <!-- Tambahan Artikel -->
        <div class="article-card" data-aos="fade-up" data-aos-delay="600">
          <img src="{{ asset('images/literasi.jpg')}}" alt="Kegiatan Literasi">
          <div class="article-content">
            <h5>Kegiatan Literasi di SMP PGRI 9 Bandung: Baca Buku, Bangun Karakter</h5>
            <small><i class="fa-regular fa-calendar me-1"></i>18 Mei 2025</small>
            <p>Literasi bukan hanya tentang membaca, tetapi juga tentang membentuk karakter dan membuka cakrawala pengetahuan. Di SMP PGRI 9 Bandung, kami berkomitmen untuk membudayakan literasi yang tidak hanya melatih kemampuan membaca, tetapi juga menggali nilai-nilai penting yang bisa diterapkan dalam kehidupan sehari-hari. Setiap Rabu pagi, kami mengundang seluruh siswa untuk bergabung dalam kegiatan literasi yang bertujuan memperkaya pengetahuan dan membangun karakter positif.</p>
            <a href="{{ route('literasi')}}" class="read-more">Baca selengkapnya →</a>
          </div>
        </div>

        <div class="article-card" data-aos="fade-up" data-aos-delay="600">
          <img src="{{ asset('images/shalat.jpg')}}" alt="Shalat Dhuha">
          <div class="article-content">
            <h5>Shalat Dhuha dan Mabit: Membentuk Pribadi Disiplin dan Beriman di SMP PGRI 9 Bandung</h5>
            <small><i class="fa-regular fa-calendar me-1"></i>18 Mei 2025</small>
            <p>Sebagai pelajar, kita tidak hanya dituntut untuk cerdas secara akademik, tetapi juga harus memiliki akhlak yang baik serta kedekatan dengan Allah SWT. Dua kegiatan yang sangat dianjurkan dalam Islam dan bisa membentuk karakter disiplin serta keimanan yang kuat adalah Shalat Dhuha dan Mabit. Keduanya bukan sekadar ibadah tambahan, tetapi juga bentuk latihan mental dan spiritual yang berdampak positif dalam kehidupan sehari-hari.</p>
            <a href="{{ route('shalat')}}" class="read-more">Baca selengkapnya →</a>
          </div>
        </div>

        <div class="article-card" data-aos="fade-up" data-aos-delay="600">
          <img src="{{ asset('images/camp.jpg')}}" alt="Artikel School Camp">
          <div class="article-content">
            <h5>School Camp: Belajar, Bersahabat, dan Bertumbuh di Alam Terbuka SMP PGRI 9 Bandung</h5>
            <small><i class="fa-regular fa-calendar me-1"></i>18 Mei 2025</small>
            <p>School Camp bukan sekadar kegiatan menginap di alam terbuka, tapi jadi momen berharga bagi siswa SMP PGRI 9 Bandung untuk belajar hal baru, mempererat kebersamaan, dan menumbuhkan rasa tanggung jawab. Di tengah suasana alam yang sejuk, peserta diajak keluar dari rutinitas harian dan menikmati pengalaman seru yang penuh pelajaran.</p>
            <a href="{{ route('camp')}}" class="read-more">Baca selengkapnya →</a>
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
              <a href="{{ route('detail')}}">Apa Itu Kurikulum Merdeka? Kenapa Sekolah Mulai Menerapkannya?</a>
              <small><i class="fa-regular fa-calendar me-1"></i>17 Mei 2025</small>
            </div>
          </div>

          <div class="popular-item" data-aos="fade-left" data-aos-delay="400">
            <div class="popular-number">2</div>
            <div class="popular-text">
              <a href="{{ route('p5detail')}}">Bermain dan Berkarya: Serunya P5 di SMP PGRI 9 Bandung</a>
              <small><i class="fa-regular fa-calendar me-1"></i>18 Mei 2025</small>
            </div>
          </div>

          <div class="popular-item" data-aos="fade-left" data-aos-delay="600">
            <div class="popular-number">3</div>
            <div class="popular-text">
              <a href="{{ route('literasi')}}">Kegiatan Literasi di SMP PGRI 9 Bandung: Baca Buku, Bangun Karakter</a>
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