<?php

namespace Database\Seeders;

use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    /**
     * Seed sample cinema film records.
     */
    public function run(): void
    {
        $films = [
            [
                'id_film' => 'FLM-001',
                'gambar' => 'images/default-poster.svg',
                'judul' => 'Laskar Pelangi',
                'genre' => 'Drama',
                'sutradara' => 'Riri Riza',
                'tahun_rilis' => 2008,
                'durasi' => '125 Menit',
                'sinopsis' => 'Kisah perjuangan sepuluh anak dari keluarga kurang mampu di Pulau Belitung yang bersekolah di SD Muhammadiyah Gantong dengan penuh semangat dan harapan.',
            ],
            [
                'id_film' => 'FLM-002',
                'gambar' => 'images/default-poster.svg',
                'judul' => 'Pengabdi Setan 2: Communion',
                'genre' => 'Horor',
                'sutradara' => 'Joko Anwar',
                'tahun_rilis' => 2022,
                'durasi' => '119 Menit',
                'sinopsis' => 'Beberapa tahun setelah berhasil menyelamatkan diri dari kejadian mengerikan, Rini dan keluarganya tinggal di rumah susun yang menyimpan teror baru.',
            ],
            [
                'id_film' => 'FLM-003',
                'gambar' => 'images/default-poster.svg',
                'judul' => 'Mencuri Raden Saleh',
                'genre' => 'Aksi / Heist',
                'sutradara' => 'Angga Dwimas Sasongko',
                'tahun_rilis' => 2022,
                'durasi' => '154 Menit',
                'sinopsis' => 'Sekelompok anak muda dengan keahlian berbeda merencanakan pencurian lukisan bersejarah Penangkapan Pangeran Diponegoro karya Raden Saleh di Istana Negara.',
            ],
            [
                'id_film' => 'FLM-004',
                'gambar' => 'images/default-poster.svg',
                'judul' => 'Agak Laen',
                'genre' => 'Komedi',
                'sutradara' => 'Muhadkly Acho',
                'tahun_rilis' => 2024,
                'durasi' => '119 Menit',
                'sinopsis' => 'Empat sekawan penjaga rumah hantu pasar malam harus menghadapi situasi kacau ketika seorang pengunjung meninggal karena serangan jantung di wahana mereka.',
            ],
            [
                'id_film' => 'FLM-005',
                'gambar' => 'images/default-poster.svg',
                'judul' => 'Interstellar',
                'genre' => 'Sci-Fi',
                'sutradara' => 'Christopher Nolan',
                'tahun_rilis' => 2014,
                'durasi' => '169 Menit',
                'sinopsis' => 'Tim penjelajah luar angkasa melakukan perjalanan melewati lubang cacing demi menemukan planet baru yang layak huni bagi kelangsungan hidup umat manusia.',
            ],
            [
                'id_film' => 'FLM-006',
                'gambar' => 'images/default-poster.svg',
                'judul' => 'Jumbo',
                'genre' => 'Animasi',
                'sutradara' => 'Ryan Adriandhy',
                'tahun_rilis' => 2025,
                'durasi' => '102 Menit',
                'sinopsis' => 'Petualangan hangat seorang anak bernama Don yang berusaha membuktikan dirinya melalui pertunjukan dongeng warisan orang tuanya bersama sahabat-sahabatnya.',
            ],
        ];

        foreach ($films as $film) {
            Film::updateOrCreate(
                ['id_film' => $film['id_film']],
                $film
            );
        }
    }
}
