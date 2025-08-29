@extends('layouts.home')

@section('title', 'Guru | SMP PGRI 9')

@section('content')
    {{-- Konten --}}
    <div class="container py-4">
        <div class="row align-items-center mb-3">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="page-header">
                    <h2 class="page-title mb-0">Daftar Guru & Staff</h2>
                </div>
            </div>
            <div class="col-md-6 d-flex justify-content-md-end">
                <div class="search-bar-container">
                    <i class="fas fa-search search-icon"></i>
                    <form method="GET" action="{{ route('guru') }}">
                        <input type="text" class="form-control" name="q" placeholder="Cari guru & staff..." value="{{ request('q') }}">
                    </form>
                </div>
            </div>
        </div>

        {{-- Spinner loading --}}
        <div id="loading-spinner" class="d-flex justify-content-center align-items-center py-5">
            <div class="spinner-border text-warning" role="status">
                <span class="visually-hidden">Loading data guru...</span>
            </div>
        </div>

        {{-- List Guru (disembunyikan dulu) --}}
        <div id="guru-list" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 d-none">
            @foreach ($gurus as $index => $guru)
            <div class="col" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="guru-card d-flex flex-column h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="guru-photo-container me-3">
    @if($guru->foto)
        <img src="{{ asset('storage/' . $guru->foto) }}" 
             alt="{{ $guru->nama }}" 
             class="img-fluid rounded-circle"
             style="width:60px; height:60px; object-fit:cover;">
    @else
        <i class="fas fa-user fa-2x"></i>
    @endif
</div>

                        <div>
                            <h5 class="guru-name mb-0">{{ $guru->nama }}</h5>
                            <small class="guru-role">{{ $guru->jabatan }}</small>
                        </div>
                    </div>
                    <div class="guru-info mt-auto">
                        <div class="guru-info-row"><div class="guru-info-label">Nomor Induk:</div><div class="guru-info-data">{{ $guru->nomor_induk }}</div></div>
                        <div class="guru-info-row"><div class="guru-info-label">Tanggal Lahir:</div><div class="guru-info-data">{{ \Carbon\Carbon::parse($guru->tanggal_lahir)->locale('id')->translatedFormat('d F Y') }}</div></div>
                        <div class="guru-info-row"><div class="guru-info-label">Jenis Kelamin:</div><div class="guru-info-data">{{ $guru->jenis_kelamin }}</div></div>
                        <div class="guru-info-row"><div class="guru-info-label">Alamat:</div><div class="guru-info-data">{{ $guru->alamat }}</div></div>
                        <div class="guru-info-row"><div class="guru-info-label">No HP:</div><div class="guru-info-data">{{ $guru->no_hp }}</div></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $gurus->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
