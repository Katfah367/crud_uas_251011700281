<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Film Bioskop</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 11px;
            color: #475569;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .poster-img {
            width: 42px;
            height: 58px;
            object-fit: cover;
        }
        .footer {
            margin-top: 18px;
            font-size: 10px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Film Bioskop</h2>
        <p>Program Studi Sistem Informasi S-1 &bull; Fakultas Ilmu Komputer &bull; Universitas Pamulang</p>
        <p>NIM: 251011700281 &bull; Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px; text-align: center;">No</th>
                <th style="width: 75px;">ID Film</th>
                <th style="width: 55px; text-align: center;">Gambar</th>
                <th>Judul Film</th>
                <th style="width: 100px;">Genre</th>
                <th style="width: 130px;">Sutradara</th>
                <th style="width: 70px; text-align: center;">Tahun Rilis</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($films as $index => $film)
                @php
                    $rasterPath = null;
                    if ($film->gambar && !str_ends_with(strtolower($film->gambar), '.svg')) {
                        $storageFile = public_path('storage/' . $film->gambar);
                        $publicFile = public_path($film->gambar);
                        if (file_exists($storageFile)) {
                            $rasterPath = $storageFile;
                        } elseif (file_exists($publicFile)) {
                            $rasterPath = $publicFile;
                        }
                    }
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td><strong>{{ $film->id_film }}</strong></td>
                    <td style="text-align: center;">
                        @if ($rasterPath)
                            <img src="{{ $rasterPath }}" class="poster-img" alt="Poster">
                        @else
                            <span style="font-size: 9px; color: #64748b;">Poster</span>
                        @endif
                    </td>
                    <td><strong>{{ $film->judul }}</strong></td>
                    <td>{{ $film->genre }}</td>
                    <td>{{ $film->sutradara }}</td>
                    <td style="text-align: center;">{{ $film->tahun_rilis }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data film.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Data Film: {{ $films->count() }}
    </div>
</body>
</html>
