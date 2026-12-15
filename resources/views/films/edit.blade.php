@extends('layouts.app')

@section('title', 'Edit Data Film')
@section('page-title', 'Edit Data Film Bioskop')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Form Edit Film: {{ $film->judul }}</h6>
        <a href="{{ route('films.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('films.update', $film) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('films._form')

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-warning text-white">
                    <i class="bi bi-save me-1"></i> Perbarui Data
                </button>
                <a href="{{ route('films.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
