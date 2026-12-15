<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Display the public landing page with cinema films.
     */
    public function index(Request $request): View
    {
        $films = Film::orderByDesc('tahun_rilis')->orderByDesc('id')->get();
        $genres = Film::select('genre')->distinct()->orderBy('genre')->pluck('genre');

        return view('public.index', compact('films', 'genres'));
    }
}
