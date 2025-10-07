@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">My Bookings</h1>
            <p class="text-gray-600">View and manage your movie bookings</p>
        </div>

        @if($bookings->count() > 0)
            <div class="space-y-6">
                @foreach($bookings as $booking)
                <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
                    <div class="p-6">
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <!-- Movie Poster -->
                            <div class="lg:col-span-1">
                                @if($booking->show->movie->poster_url)
                                    <img src="{{ $booking->show->movie->poster_url }}" 
                                         alt="{{ $booking->show->movie->title }}" 
                                         class="w-full h-64 object-cover rounded-lg">
                                @else
                                    <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <span class="text-gray-500">No Image</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Booking Details -->
                            <div class="lg:col-span-2">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="text-xl font-semibold text-gray-900 mb-1">
                                            {{ $booking->show->movie->title }}
                                        </h3>
                                        <p class="text-gray-600">{{ $booking->show->movie->genre }}</p>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-sm font-medium
                                        @if($booking->status === 'confirmed') bg-green-100 text-green-800
                                        @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Date:</span>
                                            <span class="font-medium">{{ $booking->show->show_date->format('M d, Y') }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Time:</span>
                                            <span class="font-medium">{{ $booking->show->show_time->format('g:i A') }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Theater:</span>
                                            <span class="font-medium">{{ $booking->show->theater_name }}</span>
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Seats:</span>
                                            <span class="font-medium">{{ $booking->formatted_seats }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Tickets:</span>
                                            <span class="font-medium">{{ $booking->total_seats }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Total:</span>
                                            <span class="font-medium text-lg text-primary-600">${{ number_format($booking->total_amount, 2) }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center">
                                    <div class="text-sm text-gray-500">
                                        <p>Booking Ref: <span class="font-medium text-gray-900">{{ $booking->booking_reference }}</span></p>
                                        <p>Booked on: {{ $booking->created_at->format('M d, Y g:i A') }}</p>
                                    </div>
                                    <a href="{{ route('bookings.show', $booking) }}" 
                                       class="bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition duration-300">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $bookings->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="bg-gray-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No Bookings Yet</h3>
                <p class="text-gray-600 mb-6">You haven't made any bookings yet. Start exploring our movies!</p>
                <a href="{{ route('movies.index') }}" 
                   class="bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition duration-300">
                    Browse Movies
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
