@extends('layouts.app')

@section('title', 'Booking Confirmation')

@section('content')
<div class="bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Booking Confirmation -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-primary-600 text-white px-6 py-4">
                <h1 class="text-2xl font-bold">Booking Confirmed!</h1>
                <p class="text-primary-100">Your tickets have been successfully booked</p>
            </div>

            <!-- Booking Details -->
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Movie Information -->
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Movie Details</h2>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Movie:</span>
                                <span class="font-medium">{{ $booking->show->movie->title }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Date:</span>
                                <span class="font-medium">{{ $booking->show->show_date->format('l, F j, Y') }}</span>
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
                    </div>

                    <!-- Booking Information -->
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Booking Information</h2>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Booking Reference:</span>
                                <span class="font-medium text-primary-600">{{ $booking->booking_reference }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Seats:</span>
                                <span class="font-medium">{{ $booking->formatted_seats }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Number of Tickets:</span>
                                <span class="font-medium">{{ $booking->total_seats }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Amount:</span>
                                <span class="font-medium text-lg">${{ number_format($booking->total_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Booked On:</span>
                                <span class="font-medium">{{ $booking->created_at->format('M d, Y g:i A') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Movie Poster -->
                @if($booking->show->movie->poster_url)
                    <div class="mt-8 text-center">
                        <img src="{{ $booking->show->movie->poster_url }}" 
                             alt="{{ $booking->show->movie->title }}" 
                             class="w-48 h-72 object-cover rounded-lg mx-auto shadow-md">
                    </div>
                @endif

                <!-- Important Notes -->
                <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-yellow-800 mb-2">Important Notes:</h3>
                    <ul class="text-yellow-700 space-y-1 text-sm">
                        <li>• Please arrive at least 15 minutes before the show time</li>
                        <li>• Bring a valid ID for verification</li>
                        <li>• Keep your booking reference number safe</li>
                        <li>• No refunds for cancellations within 2 hours of show time</li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('bookings.index') }}" 
                       class="bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition duration-300 text-center">
                        View All Bookings
                    </a>
                    <a href="{{ route('movies.index') }}" 
                       class="border-2 border-primary-600 text-primary-600 px-6 py-3 rounded-lg font-semibold hover:bg-primary-600 hover:text-white transition duration-300 text-center">
                        Book More Movies
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
