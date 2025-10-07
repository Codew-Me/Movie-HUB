<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Show;
use App\Models\Booking;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Middleware will be applied via routes instead of constructor

    public function dashboard()
    {
        $stats = [
            'total_movies' => Movie::count(),
            'total_shows' => Show::count(),
            'total_bookings' => Booking::count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'active_movies' => Movie::where('is_active', true)->count(),
        ];

        $recentBookings = Booking::with(['user', 'show.movie'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentUsers = User::where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentMovies = Movie::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'recentUsers', 'recentMovies'));
    }

    public function movies()
    {
        $movies = Movie::with('shows')->paginate(10);
        return view('admin.movies.index', compact('movies'));
    }

    public function createMovie()
    {
        return view('admin.movies.create');
    }

    public function storeMovie(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'genre' => 'required|string|max:100',
            'duration' => 'required|integer|min:1',
            'director' => 'required|string|max:255',
            'cast' => 'required|string',
            'poster_url' => 'nullable|url',
            'trailer_url' => 'nullable|url',
            'poster_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
            'trailer_file' => 'nullable|file|mimes:mp4,avi,mov,wmv,webm|max:51200', // 50MB max
            'rating' => 'nullable|numeric|min:0|max:10',
            'release_date' => 'required|date',
        ]);

        $data = $request->all();

        // Handle poster file upload
        if ($request->hasFile('poster_file')) {
            $posterFile = $request->file('poster_file');
            $posterFileName = time() . '_' . $posterFile->getClientOriginalName();
            $posterFile->storeAs('public/movies/posters', $posterFileName);
            $data['poster_file'] = 'movies/posters/' . $posterFileName;
        }

        // Handle trailer file upload
        if ($request->hasFile('trailer_file')) {
            $trailerFile = $request->file('trailer_file');
            $trailerFileName = time() . '_' . $trailerFile->getClientOriginalName();
            $trailerFile->storeAs('public/movies/trailers', $trailerFileName);
            $data['trailer_file'] = 'movies/trailers/' . $trailerFileName;
        }

        Movie::create($data);

        return redirect()->route('admin.movies')
            ->with('success', 'Movie created successfully!');
    }

    public function editMovie(Movie $movie)
    {
        return view('admin.movies.edit', compact('movie'));
    }

    public function updateMovie(Request $request, Movie $movie)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'genre' => 'required|string|max:100',
            'duration' => 'required|integer|min:1',
            'director' => 'required|string|max:255',
            'cast' => 'required|string',
            'poster_url' => 'nullable|url',
            'trailer_url' => 'nullable|url',
            'poster_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
            'trailer_file' => 'nullable|file|mimes:mp4,avi,mov,wmv,webm|max:51200', // 50MB max
            'rating' => 'nullable|numeric|min:0|max:10',
            'release_date' => 'required|date',
            'is_active' => 'boolean',
        ]);

        $data = $request->all();

        // Handle poster file upload
        if ($request->hasFile('poster_file')) {
            // Delete old poster file if exists
            if ($movie->poster_file && Storage::disk('public')->exists($movie->poster_file)) {
                Storage::disk('public')->delete($movie->poster_file);
            }
            
            $posterFile = $request->file('poster_file');
            $posterFileName = time() . '_' . $posterFile->getClientOriginalName();
            $posterFile->storeAs('public/movies/posters', $posterFileName);
            $data['poster_file'] = 'movies/posters/' . $posterFileName;
        }

        // Handle trailer file upload
        if ($request->hasFile('trailer_file')) {
            // Delete old trailer file if exists
            if ($movie->trailer_file && Storage::disk('public')->exists($movie->trailer_file)) {
                Storage::disk('public')->delete($movie->trailer_file);
            }
            
            $trailerFile = $request->file('trailer_file');
            $trailerFileName = time() . '_' . $trailerFile->getClientOriginalName();
            $trailerFile->storeAs('public/movies/trailers', $trailerFileName);
            $data['trailer_file'] = 'movies/trailers/' . $trailerFileName;
        }

        $movie->update($data);

        return redirect()->route('admin.movies')
            ->with('success', 'Movie updated successfully!');
    }

    public function deleteMovie(Movie $movie)
    {
        $movie->delete();
        return redirect()->route('admin.movies')
            ->with('success', 'Movie deleted successfully!');
    }

    public function shows()
    {
        $shows = Show::with('movie')->paginate(10);
        return view('admin.shows.index', compact('shows'));
    }

    public function createShow()
    {
        $movies = Movie::where('is_active', true)->get();
        return view('admin.shows.create', compact('movies'));
    }

    public function storeShow(Request $request)
    {
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'show_date' => 'required|date|after_or_equal:today',
            'show_time' => 'required',
            'theater_name' => 'required|string|max:255',
            'total_seats' => 'required|integer|min:1',
            'ticket_price' => 'required|numeric|min:0',
        ]);

        Show::create($request->all());

        return redirect()->route('admin.shows')
            ->with('success', 'Show created successfully!');
    }

    public function editShow(Show $show)
    {
        $movies = Movie::where('is_active', true)->get();
        return view('admin.shows.edit', compact('show', 'movies'));
    }

    public function updateShow(Request $request, Show $show)
    {
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'show_date' => 'required|date',
            'show_time' => 'required',
            'theater_name' => 'required|string|max:255',
            'total_seats' => 'required|integer|min:1',
            'ticket_price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $show->update($request->all());

        return redirect()->route('admin.shows')
            ->with('success', 'Show updated successfully!');
    }

    public function deleteShow(Show $show)
    {
        $show->delete();
        return redirect()->route('admin.shows')
            ->with('success', 'Show deleted successfully!');
    }

    public function bookings()
    {
        $bookings = Booking::with(['user', 'show.movie'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    // User management
    public function users()
    {
        $users = User::where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function deleteUser(User $user)
    {
        // Prevent deleting admin users
        if ($user->role === 'admin') {
            return back()->with('error', 'Cannot delete admin users.');
        }

        // Delete user's bookings first
        $user->bookings()->delete();
        
        // Delete user
        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'User deleted successfully!');
    }

    // Message management
    public function messages()
    {
        $messages = Message::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.messages.index', compact('messages'));
    }
}
