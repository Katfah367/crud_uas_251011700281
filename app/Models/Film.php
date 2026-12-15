<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $table = 'films';

    protected $fillable = [
        'id_film',
        'gambar',
        'judul',
        'genre',
        'sutradara',
        'tahun_rilis',
        'durasi',
        'sinopsis',
    ];

    /**
     * Get the public URL for the film poster image.
     */
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(public_path('storage/' . $this->gambar))) {
            return asset('storage/' . $this->gambar);
        }

        if ($this->gambar && file_exists(public_path($this->gambar))) {
            return asset($this->gambar);
        }

        return asset('images/default-poster.svg');
    }
}
