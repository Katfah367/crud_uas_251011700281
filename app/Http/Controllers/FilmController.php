<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FilmController extends Controller
{
    /**
     * Display a listing of the films (with DataTables).
     */
    public function index(): View
    {
        $films = Film::orderByDesc('id')->get();

        return view('films.index', compact('films'));
    }

    /**
     * Show the form for creating a new film.
     */
    public function create(): View
    {
        $nextNumber = (Film::max('id') ?? 0) + 1;
        $suggestedId = 'FLM-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('films.create', compact('suggestedId'));
    }

    /**
     * Store a newly created film in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFilm($request);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('films', 'public');
        } else {
            $validated['gambar'] = 'images/default-poster.svg';
        }

        Film::create($validated);

        return redirect()->route('films.index')
            ->with('success', 'Data film "' . $validated['judul'] . '" berhasil ditambahkan.');
    }

    /**
     * Display the specified film.
     */
    public function show(Film $film): View
    {
        return view('films.show', compact('film'));
    }

    /**
     * Show the form for editing the specified film.
     */
    public function edit(Film $film): View
    {
        return view('films.edit', compact('film'));
    }

    /**
     * Update the specified film in storage.
     */
    public function update(Request $request, Film $film): RedirectResponse
    {
        $validated = $this->validateFilm($request, $film);

        if ($request->hasFile('gambar')) {
            $this->deleteStoredImage($film->gambar);
            $validated['gambar'] = $request->file('gambar')->store('films', 'public');
        }

        $film->update($validated);

        return redirect()->route('films.index')
            ->with('success', 'Data film "' . $film->judul . '" berhasil diperbarui.');
    }

    /**
     * Remove the specified film from storage.
     */
    public function destroy(Film $film): RedirectResponse
    {
        $judul = $film->judul;
        $this->deleteStoredImage($film->gambar);
        $film->delete();

        return redirect()->route('films.index')
            ->with('success', 'Data film "' . $judul . '" berhasil dihapus.');
    }

    /**
     * Export all films data to a PDF report.
     */
    public function exportPdf(): Response
    {
        $films = Film::orderBy('id_film')->get();
        $pdf = Pdf::loadView('films.pdf', compact('films'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-film-bioskop.pdf');
    }

    /**
     * Validate film request fields with Indonesian error messages.
     */
    private function validateFilm(Request $request, ?Film $film = null): array
    {
        return $request->validate([
            'id_film' => [
                'required',
                'string',
                'max:20',
                Rule::unique('films', 'id_film')->ignore($film?->id),
            ],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'judul' => ['required', 'string', 'max:150'],
            'genre' => ['required', 'string', 'max:100'],
            'sutradara' => ['required', 'string', 'max:120'],
            'tahun_rilis' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 5)],
            'durasi' => ['nullable', 'string', 'max:50'],
            'sinopsis' => ['nullable', 'string', 'max:2000'],
        ], [
            'id_film.required' => 'ID Film wajib diisi.',
            'id_film.unique' => 'ID Film sudah digunakan, silakan gunakan ID lain.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'judul.required' => 'Judul film wajib diisi.',
            'genre.required' => 'Genre film wajib diisi.',
            'sutradara.required' => 'Nama sutradara wajib diisi.',
            'tahun_rilis.required' => 'Tahun rilis wajib diisi.',
            'tahun_rilis.integer' => 'Tahun rilis harus berupa angka.',
            'tahun_rilis.min' => 'Tahun rilis minimal 1900.',
        ]);
    }

    /**
     * Delete uploaded image from public disk if it was stored under films/.
     */
    private function deleteStoredImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'films/') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
