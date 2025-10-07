<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredMovies = Movie::where('is_active', true)
            ->orderBy('rating', 'desc')
            ->take(6)
            ->get();
        
        $latestMovies = Movie::where('is_active', true)
            ->orderBy('release_date', 'desc')
            ->take(6)
            ->get();

        return view('home', compact('featuredMovies', 'latestMovies'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
