@extends('layouts.home')

@section('title', 'PPDB | SMP PGRI 9')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="text-center mb-5" data-aos="fade-down" data-aos-duration="1200">
        <div class="bg-danger text-white rounded-3 p-4 shadow-sm">
            <h2 class="fw-bold mb-1">Penerimaan Peserta Didik Baru</h2>
            <p class="mb-0">Tahun Ajaran 2025/2026</p>
        </div>
    </div>

    {{-- Jadwal PPDB --}}
    <div class="row mb-5 justify-content-center">
        <div class="col-md-3 mb-3" data-aos="zoom-in" data-aos-delay="100">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-calendar-alt fa-2x mb-3 text-orange"></i>
                    <h5 class="fw-bold">Pendaftaran Dibuka</h5>
                    <p class="mb-0">1 Juni 2025</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3" data-aos="zoom-in" data-aos-delay="200">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-calendar-times fa-2x mb-3 text-orange"></i>
                    <h5 class="fw-bold">Pendaftaran Ditutup</h5>
                    <p class="mb-0">30 Juni 2025</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3" data-aos="zoom-in" data-aos-delay="300">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-users fa-2x mb-3 text-orange"></i>
                    <h5 class="fw-bold">Seleksi & Wawancara</h5>
                    <p class="mb-0">5 – 10 Juli 2025</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3" data-aos="zoom-in" data-aos-delay="400">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-bullhorn fa-2x mb-3 text-orange"></i>
                    <h5 class="fw-bold">Pengumuman Hasil</h5>
                    <p class="mb-0">21 Juli 2025</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Persyaratan --}}
    <div class="card shadow-sm mb-5 card-soft-orange" data-aos="fade-right" data-aos-duration="1200">
        <div class="card-body">
            <h4 class="fw-bold mb-3">
                <i class="fas fa-file-alt me-2 text-orange"></i> Syarat Pendaftaran
            </h4>
            <ul class="list-unstyled">
                <li><i class="fas fa-check-circle me-2 text-orange"></i> Fotokopi Akta Kelahiran</li>
                <li><i class="fas fa-check-circle me-2 text-orange"></i> Fotokopi Kartu Keluarga</li>
                <li><i class="fas fa-check-circle me-2 text-orange"></i> Pas Foto 3x4 sebanyak 3 lembar</li>
                <li><i class="fas fa-check-circle me-2 text-orange"></i> Fotokopi Rapor kelas terakhir</li>
                <li><i class="fas fa-check-circle me-2 text-orange"></i> Surat Keterangan Lulus dari sekolah asal</li>
            </ul>
        </div>
    </div>

    {{-- Tata Cara --}}
    <div class="card shadow-sm mb-5 card-soft-orange" data-aos="fade-left" data-aos-duration="1200">
        <div class="card-body">
            <h4 class="fw-bold mb-3">
                <i class="fas fa-pen me-2 text-orange"></i> Tata Cara Pendaftaran
            </h4>
            <ol>
                <li>Calon siswa menyiapkan dokumen persyaratan.</li>
                <li>Mengisi formulir pendaftaran (offline di sekolah / online melalui website).</li>
                <li>Melakukan verifikasi data di panitia PPDB.</li>
                <li>Mengikuti tes seleksi & wawancara.</li>
                <li>Menunggu pengumuman hasil.</li>
            </ol>
        </div>
    </div>

    {{-- Kontak --}}
    <div class="card shadow-sm mb-5 card-soft-orange" data-aos="fade-up" data-aos-duration="1200">
        <div class="card-body">
            <h4 class="fw-bold mb-3">
                <i class="fas fa-phone-alt me-2 text-orange"></i> Kontak Panitia
            </h4>
            <p><i class="fas fa-map-marker-alt me-2 text-orange"></i> Alamat: Jl. Raya Pendidikan No. 123, Bandung</p>
            <p><i class="fab fa-whatsapp me-2 text-orange"></i> WhatsApp: 0812-3456-7890</p>
            <p><i class="fas fa-envelope me-2 text-orange"></i> Email: ppdb@smp9pgri.sch.id</p>
        </div>
    </div>

    {{-- Tombol --}}
    <div class="text-center" data-aos="zoom-in" data-aos-delay="200">
        <a href="{{ url('/ppdb/daftar') }}" class="btn btn-danger btn-lg px-4">
            <i class="fas fa-edit me-2"></i> Daftar Sekarang
        </a>
    </div>
</div>
@endsection
