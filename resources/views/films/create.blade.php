@extends('layouts.app')

@section('title', 'Tambah Data Film')
@section('page-title', 'Tambah Data Film Bioskop')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Form Tambah Film</h6>
        <a href="{{ route('films.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('films.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('films._form')

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Data
                </button>
                <a href="{{ route('films.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
