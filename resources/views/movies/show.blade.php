@extends('layouts.app')

@section('title', $movie->title)

@section('content')
<div class="bg-white">
    <!-- Movie Header -->
    <div class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-center">
                <div class="lg:col-span-1">
                    @if($movie->poster_url)
                        <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="w-full max-w-sm mx-auto rounded-lg shadow-2xl">
                    @else
                        <div class="w-full max-w-sm mx-auto h-96 bg-gray-700 rounded-lg flex items-center justify-center">
                            <span class="text-gray-400 text-lg">No Image</span>
                        </div>
                    @endif
                </div>
                
                <div class="lg:col-span-2">
                    <h1 class="text-4xl font-bold mb-4">{{ $movie->title }}</h1>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex items-center mr-6">
                            <span class="text-yellow-500 text-2xl">★</span>
                            <span class="ml-2 text-xl">{{ $movie->rating }}/10</span>
                        </div>
                        <span class="bg-primary-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                            {{ $movie->genre }}
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                        <div>
                            <span class="text-gray-400">Director:</span>
                            <span class="ml-2">{{ $movie->director }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400">Duration:</span>
                            <span class="ml-2">{{ $movie->duration }} minutes</span>
                        </div>
                        <div>
                            <span class="text-gray-400">Release Date:</span>
                            <span class="ml-2">{{ $movie->release_date->format('M d, Y') }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400">Cast:</span>
                            <span class="ml-2">{{ $movie->cast }}</span>
                        </div>
                    </div>
                    
                    @if($movie->trailer_url)
                        <a href="{{ $movie->trailer_url }}" target="_blank" 
                           class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                            Watch Trailer
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Movie Description -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <h2 class="text-2xl font-bold mb-4">About the Movie</h2>
                <p class="text-gray-600 leading-relaxed">{{ $movie->description }}</p>
            </div>
            
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Movie Info</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Genre:</span>
                            <span class="font-medium">{{ $movie->genre }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Duration:</span>
                            <span class="font-medium">{{ $movie->duration }} min</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Rating:</span>
                            <span class="font-medium">{{ $movie->rating }}/10</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Release:</span>
                            <span class="font-medium">{{ $movie->release_date->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Show Times -->
    @if($shows->count() > 0)
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-8">Show Times</h2>
            
            <div class="space-y-8">
                @foreach($shows as $date => $dayShows)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-semibold mb-4 text-primary-600">
                        {{ \Carbon\Carbon::parse($date)->format('l, F j, Y') }}
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($dayShows as $show)
                        <div class="border border-gray-200 rounded-lg p-4 hover:border-primary-300 transition duration-300">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <p class="font-semibold text-lg">{{ $show->show_time->format('g:i A') }}</p>
                                    <p class="text-sm text-gray-600">{{ $show->theater_name }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-primary-600">${{ number_format($show->ticket_price, 2) }}</p>
                                    <p class="text-xs text-gray-500">{{ $show->total_seats }} seats</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    {{ count($show->available_seats) }} seats available
                                </span>
                                
                                @auth
                                    @if(count($show->available_seats) > 0)
                                        <a href="{{ route('bookings.create', $show) }}" 
                                           class="bg-primary-600 text-white px-4 py-2 rounded text-sm hover:bg-primary-700 transition duration-300">
                                            Book Now
                                        </a>
                                    @else
                                        <span class="bg-red-100 text-red-800 px-4 py-2 rounded text-sm">
                                            Sold Out
                                        </span>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" 
                                       class="bg-gray-600 text-white px-4 py-2 rounded text-sm hover:bg-gray-700 transition duration-300">
                                        Login to Book
                                    </a>
                                @endauth
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @else
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-gray-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No Shows Available</h3>
            <p class="text-gray-600">There are currently no show times available for this movie.</p>
        </div>
    </div>
    @endif
</div>
@endsection
