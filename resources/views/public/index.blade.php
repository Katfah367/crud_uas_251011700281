<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bioskop Nusantara - Katalog Film Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .hero-section {
            background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 60%, #0ea5e9 100%);
            color: #fff;
            padding: 4.5rem 0 4rem;
        }
        .film-card {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            background: #fff;
        }
        .film-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.12) !important;
        }
        .film-poster {
            height: 320px;
            width: 100%;
            object-fit: cover;
            background-color: #0f172a;
        }
        .genre-badge {
            background-color: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="bi bi-film text-info"></i>
            <span>Bioskop Nusantara</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link active" href="#beranda">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#katalog">Katalog Film</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>
                <li class="nav-item ms-lg-2">
                    @auth
                        <a href="{{ route('films.index') }}" class="btn btn-info btn-sm fw-semibold text-dark px-3">
                            <i class="bi bi-speedometer2 me-1"></i> Kelola Data
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-info btn-sm fw-semibold px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                        </a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>

<section id="beranda" class="hero-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-info text-dark mb-3 px-3 py-2 rounded-pill fw-semibold">
                    UAS Rekayasa Web &bull; NIM 251011700281
                </span>
                <h1 class="display-5 fw-bold mb-3">Jelajahi Daftar Film Bioskop Terpopuler</h1>
                <p class="lead text-light opacity-75 mb-4">
                    Informasi lengkap jadwal dan koleksi film bioskop terbaik mulai dari Drama, Horor, Komedi, hingga Sci-Fi.
                </p>
                <a href="#katalog" class="btn btn-light btn-lg fw-semibold text-primary px-4">
                    <i class="bi bi-collection-play me-2"></i> Lihat Katalog Film
                </a>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <div class="p-4 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-25">
                    <i class="bi bi-camera-reels display-1 text-info"></i>
                    <h4 class="mt-3 fw-bold">{{ $films->count() }} Film Tersedia</h4>
                    <p class="mb-0 small text-light opacity-75">Data diperbarui langsung dari sistem pengelolaan bioskop.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="katalog" class="py-5">
    <div class="container">
        <div class="row align-items-center mb-4 g-3">
            <div class="col-md-5">
                <h2 class="fw-bold mb-1">Katalog Film Bioskop</h2>
                <p class="text-muted mb-0">Temukan film berdasarkan judul, sutradara, atau genre.</p>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchFilm" class="form-control" placeholder="Cari judul atau sutradara...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="filterGenre" class="form-select">
                    <option value="">Semua Genre</option>
                    @foreach ($genres as $genre)
                        <option value="{{ strtolower($genre) }}">{{ $genre }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row g-4" id="filmGrid">
            @forelse ($films as $film)
                <div class="col-sm-6 col-lg-4 film-item"
                     data-title="{{ strtolower($film->judul . ' ' . $film->sutradara) }}"
                     data-genre="{{ strtolower($film->genre) }}">
                    <div class="card film-card shadow-sm h-100">
                        <img src="{{ $film->gambar_url }}" alt="{{ $film->judul }}" class="film-poster">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-dark">{{ $film->id_film }}</span>
                                <span class="badge genre-badge">{{ $film->genre }}</span>
                            </div>
                            <h5 class="card-title fw-bold mb-2">{{ $film->judul }}</h5>
                            <p class="text-muted small mb-1">
                                <i class="bi bi-person-video3 me-1"></i> Sutradara: <strong>{{ $film->sutradara }}</strong>
                            </p>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-calendar-event me-1"></i> Tahun Rilis: <strong>{{ $film->tahun_rilis }}</strong>
                            </p>
                            <button type="button"
                                    class="btn btn-primary mt-auto w-100 btn-detail"
                                    data-id="{{ $film->id_film }}"
                                    data-judul="{{ $film->judul }}"
                                    data-genre="{{ $film->genre }}"
                                    data-sutradara="{{ $film->sutradara }}"
                                    data-tahun="{{ $film->tahun_rilis }}"
                                    data-durasi="{{ $film->durasi ?? '-' }}"
                                    data-sinopsis="{{ $film->sinopsis ?? 'Belum ada sinopsis.' }}"
                                    data-gambar="{{ $film->gambar_url }}">
                                <i class="bi bi-eye me-1"></i> View Detail
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center py-4">
                        Belum ada data film bioskop yang tersedia.
                    </div>
                </div>
            @endforelse
        </div>

        <div id="emptySearch" class="alert alert-warning text-center mt-4 d-none">
            Film yang Anda cari tidak ditemukan.
        </div>
    </div>
</section>

<section id="tentang" class="py-5 bg-white border-top">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-3">Tentang Aplikasi</h3>
                <p class="text-muted mb-0">
                    Aplikasi Web Data Film Bioskop ini dibangun menggunakan Laravel 12, Bootstrap 5, jQuery, DataTables, dan DomPDF
                    untuk memenuhi Ujian Akhir Semester (UAS) Mata Kuliah Rekayasa Web, Program Studi Sistem Informasi S-1, Universitas Pamulang.
                </p>
            </div>
        </div>
    </div>
</section>

<footer class="bg-dark text-light py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center small">
        <span>&copy; 2026 Bioskop Nusantara &bull; Universitas Pamulang</span>
        <span class="text-info">NIM: 251011700281</span>
    </div>
</footer>

<div class="modal fade" id="filmDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="modalJudul">Detail Film</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-5">
                        <img id="modalGambar" src="" alt="Poster Film" class="img-fluid rounded-3 shadow-sm w-100" style="max-height: 360px; object-fit: cover;">
                    </div>
                    <div class="col-md-7">
                        <span id="modalIdFilm" class="badge bg-dark mb-2"></span>
                        <span id="modalGenre" class="badge bg-info text-dark mb-2"></span>
                        <h4 id="modalJudulBody" class="fw-bold mb-3"></h4>
                        <table class="table table-sm table-borderless mb-3">
                            <tr>
                                <th class="text-muted" style="width: 130px;">Sutradara</th>
                                <td id="modalSutradara" class="fw-semibold"></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Tahun Rilis</th>
                                <td id="modalTahun" class="fw-semibold"></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Durasi</th>
                                <td id="modalDurasi" class="fw-semibold"></td>
                            </tr>
                        </table>
                        <h6 class="fw-bold text-secondary">Sinopsis</h6>
                        <p id="modalSinopsis" class="text-muted mb-0"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(function () {
        function filterFilms() {
            const keyword = $('#searchFilm').val().toLowerCase().trim();
            const genre = $('#filterGenre').val().toLowerCase().trim();
            let visibleCount = 0;

            $('.film-item').each(function () {
                const title = $(this).data('title');
                const itemGenre = $(this).data('genre');
                const matchKeyword = !keyword || title.includes(keyword);
                const matchGenre = !genre || itemGenre === genre;

                if (matchKeyword && matchGenre) {
                    $(this).removeClass('d-none');
                    visibleCount++;
                } else {
                    $(this).addClass('d-none');
                }
            });

            if (visibleCount === 0 && $('.film-item').length > 0) {
                $('#emptySearch').removeClass('d-none');
            } else {
                $('#emptySearch').addClass('d-none');
            }
        }

        $('#searchFilm').on('input', filterFilms);
        $('#filterGenre').on('change', filterFilms);

        $('.btn-detail').on('click', function () {
            const btn = $(this);
            $('#modalIdFilm').text(btn.data('id'));
            $('#modalGenre').text(btn.data('genre'));
            $('#modalJudul').text(btn.data('judul'));
            $('#modalJudulBody').text(btn.data('judul'));
            $('#modalSutradara').text(btn.data('sutradara'));
            $('#modalTahun').text(btn.data('tahun'));
            $('#modalDurasi').text(btn.data('durasi'));
            $('#modalSinopsis').text(btn.data('sinopsis'));
            $('#modalGambar').attr('src', btn.data('gambar'));

            const modal = new bootstrap.Modal(document.getElementById('filmDetailModal'));
            modal.show();
        });
    });
</script>
</body>
</html>
