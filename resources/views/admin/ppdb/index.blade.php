@extends('layouts.admin')

@section('title', 'Data Pendaftaran PPDB | SMP PGRI 9')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Data Pendaftaran PPDB</h2>
        <a href="{{ url('/home/ppdb') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    {{-- Tabel --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="tabel-ppdb">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NISN</th>
                            <th>Asal Sekolah</th>
                            <th>Email</th>
                            <th>Nomor HP</th>
                            <th>Tanggal Daftar</th>
                            <th>Berkas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendaftar as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->nisn }}</td>
                            <td>{{ $p->asal_sekolah }}</td>
                            <td>{{ $p->email_murid }}</td>
                            <td>{{ $p->no_hp }}</td>
                            <td>{{ $p->created_at->format('d M Y') }}</td>
                            <td>
                                @if($p->foto)
                                    <a href="{{ asset('uploads/foto_ppdb/'.$p->foto) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        Foto
                                    </a>
                                @endif
                                @if($p->rapor)
                                    <a href="{{ asset('uploads/rapor_ppdb/'.$p->rapor) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                        Rapor
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof DataTable !== 'undefined') {
        new DataTable('#tabel-ppdb');
    }
});
</script>
@endpush
