<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

// Authentication routes (with sessions but without CSRF protection)
Route::middleware(['web'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// Contact form
Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');

// Test route for CSRF debugging
Route::get('/test-csrf', function() {
    return response()->json([
        'csrf_token' => csrf_token(),
        'session_id' => session()->getId(),
        'app_url' => config('app.url'),
        'session_driver' => config('session.driver'),
        'session_domain' => config('session.domain')
    ]);
});

// Test POST route for CSRF debugging
Route::post('/test-csrf-post', function(\Illuminate\Http\Request $request) {
    return response()->json([
        'success' => true,
        'received_token' => $request->input('_token'),
        'expected_token' => csrf_token(),
        'token_match' => $request->input('_token') === csrf_token()
    ]);
});

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    // Booking routes
    Route::get('/shows/{show}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/shows/{show}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Admin routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Movie management
    Route::get('/movies', [AdminController::class, 'movies'])->name('admin.movies');
    Route::get('/movies/create', [AdminController::class, 'createMovie'])->name('admin.movies.create');
    Route::post('/movies', [AdminController::class, 'storeMovie'])->name('admin.movies.store');
    Route::get('/movies/{movie}/edit', [AdminController::class, 'editMovie'])->name('admin.movies.edit');
    Route::put('/movies/{movie}', [AdminController::class, 'updateMovie'])->name('admin.movies.update');
    Route::delete('/movies/{movie}', [AdminController::class, 'deleteMovie'])->name('admin.movies.delete');
    
    // Show management
    Route::get('/shows', [AdminController::class, 'shows'])->name('admin.shows');
    Route::get('/shows/create', [AdminController::class, 'createShow'])->name('admin.shows.create');
    Route::post('/shows', [AdminController::class, 'storeShow'])->name('admin.shows.store');
    Route::get('/shows/{show}/edit', [AdminController::class, 'editShow'])->name('admin.shows.edit');
    Route::put('/shows/{show}', [AdminController::class, 'updateShow'])->name('admin.shows.update');
    Route::delete('/shows/{show}', [AdminController::class, 'deleteShow'])->name('admin.shows.delete');
    
    // Booking management
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
    
    // User management
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    
    // Message management
    Route::get('/messages', [AdminController::class, 'messages'])->name('admin.messages');
});
