@extends('layouts.admin')

@section('title', 'Edit Movie')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Edit Movie</h1>
            <p class="text-gray-600">Update the movie details</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6">
            <form method="POST" action="{{ route('admin.movies.update', $movie) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h3>
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Movie Title *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $movie->title) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="genre" class="block text-sm font-medium text-gray-700 mb-2">Genre *</label>
                        <select id="genre" name="genre" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('genre') border-red-500 @enderror">
                            <option value="">Select Genre</option>
                            <option value="Action" {{ old('genre', $movie->genre) == 'Action' ? 'selected' : '' }}>Action</option>
                            <option value="Comedy" {{ old('genre', $movie->genre) == 'Comedy' ? 'selected' : '' }}>Comedy</option>
                            <option value="Drama" {{ old('genre', $movie->genre) == 'Drama' ? 'selected' : '' }}>Drama</option>
                            <option value="Horror" {{ old('genre', $movie->genre) == 'Horror' ? 'selected' : '' }}>Horror</option>
                            <option value="Romance" {{ old('genre', $movie->genre) == 'Romance' ? 'selected' : '' }}>Romance</option>
                            <option value="Sci-Fi" {{ old('genre', $movie->genre) == 'Sci-Fi' ? 'selected' : '' }}>Sci-Fi</option>
                            <option value="Thriller" {{ old('genre', $movie->genre) == 'Thriller' ? 'selected' : '' }}>Thriller</option>
                            <option value="Crime" {{ old('genre', $movie->genre) == 'Crime' ? 'selected' : '' }}>Crime</option>
                            <option value="Adventure" {{ old('genre', $movie->genre) == 'Adventure' ? 'selected' : '' }}>Adventure</option>
                            <option value="Fantasy" {{ old('genre', $movie->genre) == 'Fantasy' ? 'selected' : '' }}>Fantasy</option>
                        </select>
                        @error('genre')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="duration" class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes) *</label>
                        <input type="number" id="duration" name="duration" value="{{ old('duration', $movie->duration) }}" required min="1"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('duration') border-red-500 @enderror">
                        @error('duration')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">Rating (0-10)</label>
                        <input type="number" id="rating" name="rating" value="{{ old('rating', $movie->rating) }}" min="0" max="10" step="0.1"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('rating') border-red-500 @enderror">
                        @error('rating')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="director" class="block text-sm font-medium text-gray-700 mb-2">Director *</label>
                        <input type="text" id="director" name="director" value="{{ old('director', $movie->director) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('director') border-red-500 @enderror">
                        @error('director')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="release_date" class="block text-sm font-medium text-gray-700 mb-2">Release Date *</label>
                        <input type="date" id="release_date" name="release_date" value="{{ old('release_date', $movie->release_date->format('Y-m-d')) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('release_date') border-red-500 @enderror">
                        @error('release_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="cast" class="block text-sm font-medium text-gray-700 mb-2">Cast *</label>
                        <input type="text" id="cast" name="cast" value="{{ old('cast', $movie->cast) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('cast') border-red-500 @enderror"
                               placeholder="e.g., Actor 1, Actor 2, Actor 3">
                        @error('cast')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <textarea id="description" name="description" rows="4" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('description') border-red-500 @enderror"
                                  placeholder="Enter movie description...">{{ old('description', $movie->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Media Section -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Media</h3>
                        <p class="text-sm text-gray-600 mb-4">You can either provide URLs or upload files directly.</p>
                    </div>

                    <div>
                        <label for="poster_url" class="block text-sm font-medium text-gray-700 mb-2">Poster URL (Optional)</label>
                        <input type="url" id="poster_url" name="poster_url" value="{{ old('poster_url', $movie->poster_url) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('poster_url') border-red-500 @enderror"
                               placeholder="https://example.com/poster.jpg">
                        @error('poster_url')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="poster_file" class="block text-sm font-medium text-gray-700 mb-2">Or Upload New Poster Image</label>
                        <input type="file" id="poster_file" name="poster_file" accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('poster_file') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Accepted formats: JPEG, PNG, JPG, GIF, WebP (Max: 5MB)</p>
                        @if($movie->poster_file)
                            <p class="mt-1 text-xs text-green-600">Current file: {{ basename($movie->poster_file) }}</p>
                        @endif
                        @error('poster_file')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="trailer_url" class="block text-sm font-medium text-gray-700 mb-2">Trailer URL (Optional)</label>
                        <input type="url" id="trailer_url" name="trailer_url" value="{{ old('trailer_url', $movie->trailer_url) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('trailer_url') border-red-500 @enderror"
                               placeholder="https://youtube.com/watch?v=...">
                        @error('trailer_url')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="trailer_file" class="block text-sm font-medium text-gray-700 mb-2">Or Upload New Trailer Video</label>
                        <input type="file" id="trailer_file" name="trailer_file" accept="video/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 @error('trailer_file') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Accepted formats: MP4, AVI, MOV, WMV, WebM (Max: 50MB)</p>
                        @if($movie->trailer_file)
                            <p class="mt-1 text-xs text-green-600">Current file: {{ basename($movie->trailer_file) }}</p>
                        @endif
                        @error('trailer_file')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $movie->is_active) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Movie is active</span>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                    <button type="submit" 
                            class="btn-primary w-full sm:w-auto">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update Movie
                    </button>
                    <a href="{{ route('admin.movies') }}" 
                       class="btn-secondary w-full sm:w-auto text-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
