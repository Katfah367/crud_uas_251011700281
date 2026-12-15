@extends('layouts.app')

@section('title', 'Detail Film')
@section('page-title', 'Detail Data Film Bioskop')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Informasi Lengkap Film</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('films.edit', $film) }}" class="btn btn-warning btn-sm text-white">
                <i class="bi bi-pencil-square me-1"></i> Edit
            </a>
            <a href="{{ route('films.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <img src="{{ $film->gambar_url }}" alt="{{ $film->judul }}" class="img-fluid rounded-3 shadow-sm" style="max-height: 380px; object-fit: cover;">
            </div>
            <div class="col-md-8">
                <span class="badge bg-dark mb-2">{{ $film->id_film }}</span>
                <span class="badge bg-info text-dark mb-2">{{ $film->genre }}</span>
                <h3 class="fw-bold mb-3">{{ $film->judul }}</h3>

                <table class="table table-bordered">
                    <tr>
                        <th class="bg-light" style="width: 180px;">ID Film</th>
                        <td>{{ $film->id_film }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Judul</th>
                        <td>{{ $film->judul }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Genre</th>
                        <td>{{ $film->genre }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Sutradara</th>
                        <td>{{ $film->sutradara }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tahun Rilis</th>
                        <td>{{ $film->tahun_rilis }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Durasi</th>
                        <td>{{ $film->durasi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Sinopsis</th>
                        <td>{{ $film->sinopsis ?? 'Belum ada sinopsis.' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
