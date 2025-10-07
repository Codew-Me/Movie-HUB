@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<div class="relative text-white overflow-hidden min-h-screen">
    <!-- Banner Image as Background -->
    <div class="absolute inset-0">
        <img src="{{ asset('banner.jpg') }}" alt="MovieHub Banner" class="w-full h-full object-cover">
    </div>
    <!-- Dark overlay for better text readability -->
    <div class="absolute inset-0 bg-black bg-opacity-60"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative py-32 lg:py-48 z-10">
        <div class="text-center flex flex-col items-center justify-center">
            <p class="text-lg sm:text-xl mb-6 sm:mb-8 max-w-3xl mx-auto text-white px-4" style="text-shadow: 2px 2px 4px rgba(0,0,0,1), 0 0 8px rgba(0,0,0,0.8); color: #ffffff !important;">
                Skip the lines, grab the best seats, and dive into blockbuster magic! Book your tickets in seconds and make every movie night unforgettable.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center items-center px-4">
                <a href="{{ route('movies.index') }}" class="bg-white text-black px-6 sm:px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors duration-200 flex items-center border-2 border-white w-full sm:w-auto" style="color: #000000 !important; background-color: #ffffff !important;">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #000000 !important;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    Browse Movies
                </a>
                @guest
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 sm:px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors duration-200 flex items-center border border-blue-600 w-full sm:w-auto" style="background-color: #2563eb !important; color: #ffffff !important;">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #ffffff !important;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Get Started
                    </a>
                @endguest
            </div>
            
            <!-- Professional Stats -->
            <div class="mt-8 sm:mt-12 grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 lg:gap-8 max-w-4xl mx-auto px-4">
                <div class="text-center bg-black bg-opacity-80 backdrop-blur-sm rounded-2xl p-4 sm:p-6 lg:p-8 border-2 border-white">
                    <div class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-2 text-white" style="text-shadow: 2px 2px 4px rgba(0,0,0,1); color: #ffffff !important;">500+</div>
                    <div class="text-xs sm:text-sm lg:text-base text-white" style="text-shadow: 2px 2px 4px rgba(0,0,0,1); color: #ffffff !important;">Movies Available</div>
                </div>
                <div class="text-center bg-black bg-opacity-80 backdrop-blur-sm rounded-2xl p-4 sm:p-6 lg:p-8 border-2 border-white">
                    <div class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-2 text-white" style="text-shadow: 2px 2px 4px rgba(0,0,0,1); color: #ffffff !important;">50+</div>
                    <div class="text-xs sm:text-sm lg:text-base text-white" style="text-shadow: 2px 2px 4px rgba(0,0,0,1); color: #ffffff !important;">Cinema Locations</div>
                </div>
                <div class="text-center bg-black bg-opacity-80 backdrop-blur-sm rounded-2xl p-4 sm:p-6 lg:p-8 border-2 border-white">
                    <div class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-2 text-white" style="text-shadow: 2px 2px 4px rgba(0,0,0,1); color: #ffffff !important;">10K+</div>
                    <div class="text-xs sm:text-sm lg:text-base text-white" style="text-shadow: 2px 2px 4px rgba(0,0,0,1); color: #ffffff !important;">Happy Customers</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Movies Section -->
@if($featuredMovies->count() > 0)
<div id="featured-movies" class="py-16 lg:py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="container-professional">
        <div class="section-header">
            <h2 class="section-title text-gray-900">Featured Movies</h2>
            <p class="section-subtitle text-gray-600">Discover our top-rated movies and book your seats now</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @foreach($featuredMovies as $movie)
            <div class="movie-card group">
                <div class="relative overflow-hidden">
                    @if($movie->poster_url)
                        <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="w-full h-80 object-cover transform transition-transform duration-500 group-hover:scale-110">
                    @else
                        <div class="movie-poster-placeholder">
                            <div class="text-center">
                                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-gray-500 text-lg font-medium">{{ $movie->title }}</span>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Overlay on hover -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">
                        <div class="p-6 text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            <a href="{{ route('movies.show', $movie) }}" class="btn-primary inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="p-4 lg:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between mb-3 gap-2">
                        <h3 class="text-lg lg:text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors duration-300 leading-tight">{{ $movie->title }}</h3>
                        <div class="star-rating flex-shrink-0">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="star {{ $i <= floor($movie->rating / 2) ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                            @endfor
                            <span class="ml-2 text-sm font-semibold text-gray-600">{{ $movie->rating }}/10</span>
                        </div>
                    </div>
                    
                    <p class="text-gray-600 mb-4 line-clamp-3 leading-relaxed text-sm lg:text-base">{{ Str::limit($movie->description, 120) }}</p>
                    
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500">
                            <span class="flex items-center bg-gray-100 px-3 py-1 rounded-full">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $movie->duration }}min
                            </span>
                            <span class="flex items-center bg-gray-100 px-3 py-1 rounded-full">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m0 0V1a1 1 0 011-1h2a1 1 0 011 1v18a1 1 0 01-1 1H4a1 1 0 01-1-1V1a1 1 0 011-1h2a1 1 0 011 1v3m0 0h10"></path>
                                </svg>
                                {{ $movie->genre }}
                            </span>
                        </div>
                        <a href="{{ route('movies.show', $movie) }}" class="btn-primary text-sm px-4 py-2 w-full sm:w-auto justify-center group-hover:translate-x-1 transition-transform duration-300">
                            Book Now
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- View All Movies Button -->
        <div class="text-center mt-12">
            <a href="{{ route('movies.index') }}" class="btn-primary inline-flex items-center">
                View All Movies
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>
</div>
@endif

<!-- Latest Movies Section -->
@if($latestMovies->count() > 0)
<div class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Latest Releases</h2>
            <p class="text-lg text-gray-600">Check out the newest movies in theaters</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($latestMovies as $movie)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                @if($movie->poster_url)
                    <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="w-full h-64 object-cover">
                @else
                    <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500 text-lg">No Image</span>
                    </div>
                @endif
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">{{ $movie->title }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-3">{{ Str::limit($movie->description, 100) }}</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <span class="text-yellow-500">★</span>
                            <span class="ml-1 text-gray-600">{{ $movie->rating }}/10</span>
                        </div>
                        <a href="{{ route('movies.show', $movie) }}" class="bg-primary-600 text-white px-4 py-2 rounded hover:bg-primary-700 transition duration-300">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Features Section -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Why Choose MovieHub?</h2>
            <p class="text-lg text-gray-600">Experience the best in movie booking</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Easy Booking</h3>
                <p class="text-gray-600">Book your favorite movies in just a few clicks with our intuitive interface.</p>
            </div>
            
            <div class="text-center">
                <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Secure Payment</h3>
                <p class="text-gray-600">Your payment information is safe and secure with our encrypted payment system.</p>
            </div>
            
            <div class="text-center">
                <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Real-time Updates</h3>
                <p class="text-gray-600">Get instant updates on show times, seat availability, and booking confirmations.</p>
            </div>
        </div>
    </div>
</div>
@endsection
