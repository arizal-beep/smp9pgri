@extends('layouts.home')

@section('title', 'Formulir Pendaftaran | SMP PGRI 9')

@section('content')

    @if(session('success'))
    <div class="alert alert-success" data-aos="fade-down">
        {{ session('success') }}
    </div>
    @endif

<div class="container py-5">

    {{-- Header --}}
    <div class="text-center mb-5" data-aos="fade-down">
        <div class="bg-danger text-white rounded-3 p-4 shadow-sm">
            <h2 class="fw-bold mb-1">Formulir Pendaftaran PPDB</h2>
            <p class="mb-0">Tahun Ajaran 2025/2026</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="card shadow-sm border-0" data-aos="fade-up">
        <div class="card-body p-4">
            <form action="{{ url('/ppdb/daftar/store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Data Diri --}}
                <h5 class="fw-bold text-orange mb-3"><i class="fas fa-user-graduate me-2"></i> Data Diri</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Masukkan nama lengkap" required>
                        @error('nama')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Email Siswa</label>
                        <input type="email" name="email_murid" value="{{ old('email_murid') }}" class="form-control @error('email_murid') is-invalid @enderror" placeholder="Masukkan email siswa" required>
                        @error('email_murid')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Nomor Induk Siswa Nasional (NISN)</label>
                        <input type="text" name="nisn" value="{{ old('nisn') }}" class="form-control @error('nisn') is-invalid @enderror" placeholder="Masukkan NISN" required>
                        @error('nisn')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah') }}" class="form-control @error('asal_sekolah') is-invalid @enderror" placeholder="Masukkan asal sekolah" required>
                        @error('asal_sekolah')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="form-control @error('tempat_lahir') is-invalid @enderror" placeholder="Masukkan tempat lahir" required>
                        @error('tempat_lahir')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir') }}" class="form-control @error('tgl_lahir') is-invalid @enderror" required>
                        @error('tgl_lahir')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Jenis Kelamin</label>
                        <select name="jk" class="form-select @error('jk') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jk')=='Laki-laki' ? 'selected':'' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jk')=='Perempuan' ? 'selected':'' }}>Perempuan</option>
                        </select>
                        @error('jk')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Agama</label>
                        <select name="agama" class="form-select @error('agama') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="Islam" {{ old('agama')=='Islam' ? 'selected':'' }}>Islam</option>
                            <option value="Kristen" {{ old('agama')=='Kristen' ? 'selected':'' }}>Kristen</option>
                            <option value="Katolik" {{ old('agama')=='Katolik' ? 'selected':'' }}>Katolik</option>
                            <option value="Hindu" {{ old('agama')=='Hindu' ? 'selected':'' }}>Hindu</option>
                            <option value="Buddha" {{ old('agama')=='Buddha' ? 'selected':'' }}>Buddha</option>
                            <option value="Konghucu" {{ old('agama')=='Konghucu' ? 'selected':'' }}>Konghucu</option>
                        </select>
                        @error('agama')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="fw-bold">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                {{-- Data Orang Tua --}}
                <h5 class="fw-bold text-orange mb-3"><i class="fas fa-users me-2"></i> Data Orang Tua</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Nama Ayah</label>
                        <input type="text" name="nama_ayah" value="{{ old('nama_ayah') }}" class="form-control @error('nama_ayah') is-invalid @enderror" placeholder="Masukkan nama ayah" required>
                        @error('nama_ayah')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Pekerjaan Ayah</label>
                        <input type="text" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah') }}" class="form-control @error('pekerjaan_ayah') is-invalid @enderror" placeholder="Masukkan pekerjaan ayah" required>
                        @error('pekerjaan_ayah')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Nama Ibu</label>
                        <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}" class="form-control @error('nama_ibu') is-invalid @enderror" placeholder="Masukkan nama ibu" required>
                        @error('nama_ibu')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Pekerjaan Ibu</label>
                        <input type="text" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu') }}" class="form-control @error('pekerjaan_ibu') is-invalid @enderror" placeholder="Masukkan pekerjaan ibu" required>
                        @error('pekerjaan_ibu')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Nomor HP Orang Tua</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-control @error('no_hp') is-invalid @enderror" placeholder="Masukkan nomor HP aktif" required>
                        @error('no_hp')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Email Orang Tua</label>
                        <input type="email" name="email_ortu" value="{{ old('email_ortu') }}" class="form-control @error('email_ortu') is-invalid @enderror" placeholder="Masukkan email orang tua" required>
                        @error('email_ortu')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                {{-- Upload Dokumen --}}
                <h5 class="fw-bold text-orange mb-3"><i class="fas fa-file-upload me-2"></i> Upload Dokumen</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Upload Pas Foto (3x4)</label>
                        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*" required>
                        <small class="text-muted d-block mt-1">Gunakan <strong>background merah</strong>, ukuran maksimal 1 MB.</small>
                        @error('foto')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Upload Dokumen (PDF)</label>
                        <input type="file" name="rapor" class="form-control @error('rapor') is-invalid @enderror" accept="application/pdf" required>
                        <small class="text-muted d-block mt-1">Gabungan <strong>Akta, KK, dan Rapor</strong> dalam satu file PDF (maksimal 2 MB).</small>
                        @error('rapor')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-danger btn-lg px-4 shadow-sm">
                        <i class="fas fa-paper-plane me-2"></i> Kirim Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
