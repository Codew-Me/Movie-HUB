<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Show;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::where('is_active', true)
            ->with('activeShows')
            ->paginate(12);

        return view('movies.index', compact('movies'));
    }

    public function show(Movie $movie)
    {
        $shows = $movie->activeShows()
            ->where('show_date', '>=', now()->toDateString())
            ->orderBy('show_date')
            ->orderBy('show_time')
            ->get()
            ->groupBy('show_date');

        return view('movies.show', compact('movie', 'shows'));
    }
}
