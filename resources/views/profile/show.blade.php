@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">My Profile</h1>
            <p class="text-gray-600">Manage your account information and preferences</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Information -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
                    <div class="flex items-center mb-6">
                        <div class="bg-primary-600 w-16 h-16 rounded-full flex items-center justify-center mr-4">
                            <span class="text-white text-2xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <h2 class="text-2xl font-semibold text-gray-900">{{ $user->name }}</h2>
                            <p class="text-gray-600">{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                                    <p class="mt-1 text-gray-900">{{ $user->name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email Address</label>
                                    <p class="mt-1 text-gray-900">{{ $user->email }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                    <p class="mt-1 text-gray-900">{{ $user->phone ?? 'Not provided' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                    <p class="mt-1 text-gray-900">{{ $user->date_of_birth ? $user->date_of_birth->format('M d, Y') : 'Not provided' }}</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Member Since</label>
                                    <p class="mt-1 text-gray-900">{{ $user->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Account Type</label>
                                    <p class="mt-1">
                                        <span class="px-2 py-1 bg-primary-100 text-primary-800 rounded-full text-sm font-medium">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Total Bookings</label>
                                    <p class="mt-1 text-gray-900">{{ $user->bookings->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($user->address)
                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Address</h3>
                        <p class="text-gray-900">{{ $user->address }}</p>
                    </div>
                    @endif

                    <div class="mt-6 flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('profile.edit') }}" 
                           class="btn-primary">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit Profile
                        </a>
                        <a href="{{ route('bookings.index') }}" 
                           class="btn-secondary">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            View Bookings
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Total Bookings</span>
                            <span class="font-semibold text-primary-600">{{ $user->bookings->count() }}</span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Confirmed Bookings</span>
                            <span class="font-semibold text-green-600">{{ $user->bookings->where('status', 'confirmed')->count() }}</span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Total Spent</span>
                            <span class="font-semibold text-primary-600">${{ number_format($user->bookings->sum('total_amount'), 2) }}</span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Favorite Genre</span>
                            <span class="font-semibold text-gray-900">
                                @php
                                    $genres = $user->bookings->load('show.movie')->pluck('show.movie.genre');
                                    $favoriteGenre = $genres->countBy()->sortDesc()->keys()->first();
                                @endphp
                                {{ $favoriteGenre ?? 'N/A' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Recent Bookings -->
                @if($user->bookings->count() > 0)
                <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6 mt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Bookings</h3>
                    
                    <div class="space-y-3">
                        @foreach($user->bookings->take(3) as $booking)
                        <div class="border-b border-gray-200 pb-3 last:border-b-0">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $booking->show->movie->title }}</p>
                                    <p class="text-sm text-gray-600">{{ $booking->show->show_date->format('M d') }} at {{ $booking->show->show_time->format('g:i A') }}</p>
                                </div>
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    @if($user->bookings->count() > 3)
                        <div class="mt-4 text-center">
                            <a href="{{ route('bookings.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                                View All Bookings
                            </a>
                        </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
