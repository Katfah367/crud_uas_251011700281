@extends('layouts.app')

@section('title', 'Data Film Bioskop')
@section('page-title', 'Data Film Bioskop')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="mb-0 fw-bold">Daftar Data Film Bioskop</h6>
            <small class="text-muted">Kelola data film bioskop (Create, Read, Update, Delete & Export PDF)</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('films.export-pdf') }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('films.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Film
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="filmsTable" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>ID Film</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Sutradara</th>
                        <th>Tahun Rilis</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($films as $index => $film)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge bg-dark">{{ $film->id_film }}</span></td>
                            <td>
                                <img src="{{ $film->gambar_url }}" alt="{{ $film->judul }}" class="poster-thumb">
                            </td>
                            <td class="fw-semibold">{{ $film->judul }}</td>
                            <td><span class="badge bg-info text-dark">{{ $film->genre }}</span></td>
                            <td>{{ $film->sutradara }}</td>
                            <td>{{ $film->tahun_rilis }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('films.show', $film) }}" class="btn btn-info btn-sm text-white" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('films.edit', $film) }}" class="btn btn-warning btn-sm text-white" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('films.destroy', $film) }}" method="POST" class="d-inline form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#filmsTable').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            },
            columnDefs: [
                { orderable: false, targets: [2, 7] }
            ]
        });

        $('.form-delete').on('submit', function (e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data film ini?')) {
                e.preventDefault();
            }
        });
    });
</script>
@endpush
