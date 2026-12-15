@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Terjadi kesalahan input:</div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-4">
        <label for="id_film" class="form-label fw-semibold">ID Film <span class="text-danger">*</span></label>
        <input type="text"
               name="id_film"
               id="id_film"
               value="{{ old('id_film', $film->id_film ?? $suggestedId ?? '') }}"
               class="form-control @error('id_film') is-invalid @enderror"
               placeholder="Contoh: FLM-001">
        @error('id_film')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="judul" class="form-label fw-semibold">Judul Film <span class="text-danger">*</span></label>
        <input type="text"
               name="judul"
               id="judul"
               value="{{ old('judul', $film->judul ?? '') }}"
               class="form-control @error('judul') is-invalid @enderror"
               placeholder="Masukkan judul film">
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="genre" class="form-label fw-semibold">Genre <span class="text-danger">*</span></label>
        <input type="text"
               name="genre"
               id="genre"
               value="{{ old('genre', $film->genre ?? '') }}"
               class="form-control @error('genre') is-invalid @enderror"
               placeholder="Contoh: Drama, Horor, Komedi">
        @error('genre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-5">
        <label for="sutradara" class="form-label fw-semibold">Sutradara <span class="text-danger">*</span></label>
        <input type="text"
               name="sutradara"
               id="sutradara"
               value="{{ old('sutradara', $film->sutradara ?? '') }}"
               class="form-control @error('sutradara') is-invalid @enderror"
               placeholder="Masukkan nama sutradara">
        @error('sutradara')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="tahun_rilis" class="form-label fw-semibold">Tahun Rilis <span class="text-danger">*</span></label>
        <input type="number"
               name="tahun_rilis"
               id="tahun_rilis"
               value="{{ old('tahun_rilis', $film->tahun_rilis ?? date('Y')) }}"
               class="form-control @error('tahun_rilis') is-invalid @enderror"
               min="1900"
               max="{{ date('Y') + 5 }}">
        @error('tahun_rilis')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="durasi" class="form-label fw-semibold">Durasi (Opsional)</label>
        <input type="text"
               name="durasi"
               id="durasi"
               value="{{ old('durasi', $film->durasi ?? '') }}"
               class="form-control @error('durasi') is-invalid @enderror"
               placeholder="Contoh: 120 Menit">
        @error('durasi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="gambar" class="form-label fw-semibold">Poster / Gambar Film</label>
        <input type="file"
               name="gambar"
               id="gambar"
               accept="image/jpeg,image/png,image/webp"
               class="form-control @error('gambar') is-invalid @enderror">
        <div class="form-text">Format JPG, PNG, atau WEBP (maks. 2 MB). Kosongkan jika ingin memakai poster default.</div>
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <label for="sinopsis" class="form-label fw-semibold">Sinopsis (Opsional)</label>
        <textarea name="sinopsis"
                  id="sinopsis"
                  rows="3"
                  class="form-control @error('sinopsis') is-invalid @enderror"
                  placeholder="Ringkasan cerita film...">{{ old('sinopsis', $film->sinopsis ?? '') }}</textarea>
        @error('sinopsis')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <div class="d-flex align-items-center gap-3 mt-1">
            <img id="previewPoster"
                 src="{{ isset($film) ? $film->gambar_url : asset('images/default-poster.svg') }}"
                 alt="Preview Poster"
                 style="width: 80px; height: 112px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;">
            <span class="small text-muted">Pratinjau Poster Film</span>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(function () {
        $('#gambar').on('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    $('#previewPoster').attr('src', ev.target.result);
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endpush
