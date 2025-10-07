@extends('layouts.app')

@section('title', 'Movies')

@section('content')
<div class="bg-slate-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-slate-900 mb-4">Now Showing</h1>
                <p class="text-lg text-slate-600">Premium cinema experience with the latest releases</p>
            </div>
        </div>
    </div>

    <!-- Movies Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if($movies->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($movies as $movie)
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-lg hover:border-slate-300 transition-all duration-300 group">
                    @if($movie->poster_url)
                        <div class="relative overflow-hidden">
                            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute top-3 right-3">
                                <span class="bg-slate-900 text-white text-xs font-medium px-2 py-1 rounded-full">
                                    {{ $movie->genre }}
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="w-full h-80 bg-slate-100 flex items-center justify-center">
                            <span class="text-slate-400 text-sm">No Image Available</span>
                        </div>
                    @endif
                    
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-slate-900 mb-2 line-clamp-2">{{ $movie->title }}</h3>
                        <p class="text-slate-600 text-sm mb-4 line-clamp-2">{{ Str::limit($movie->description, 100) }}</p>
                        
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-amber-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="text-slate-700 font-medium">{{ $movie->rating }}/10</span>
                            </div>
                            <span class="text-slate-500 text-sm">{{ $movie->duration }} min</span>
                        </div>
                        
                        <div class="text-xs text-slate-500 mb-4">
                            <p><span class="font-medium">Director:</span> {{ $movie->director }}</p>
                            <p><span class="font-medium">Release:</span> {{ $movie->release_date->format('M d, Y') }}</p>
                        </div>
                        
                        <div class="flex flex-col space-y-3">
                            <a href="{{ route('movies.show', $movie) }}" 
                               class="bg-slate-900 text-white px-4 py-2.5 rounded-lg hover:bg-slate-800 transition-colors duration-200 text-center text-sm font-medium">
                                View Details & Book
                            </a>
                            
                            @if($movie->activeShows->count() > 0)
                                <p class="text-xs text-emerald-600 text-center font-medium">
                                    {{ $movie->activeShows->count() }} show(s) available
                                </p>
                            @else
                                <p class="text-xs text-slate-400 text-center">
                                    No shows available
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-12">
                {{ $movies->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <div class="bg-slate-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-slate-900 mb-2">No Movies Available</h3>
                <p class="text-slate-600">Check back later for new releases!</p>
            </div>
        @endif
    </div>
</div>
@endsection
