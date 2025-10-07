@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="bg-white">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6 text-white" style="color: #ffffff !important;">About MovieHub</h1>
                <p class="text-xl text-purple-100 max-w-3xl mx-auto" style="color: #f3e8ff !important;">
                    Your premier destination for movie bookings and cinema experiences
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6" style="color: #111827 !important;">Our Story</h2>
                <p class="text-lg text-gray-600 mb-6" style="color: #4b5563 !important;">
                    MovieHub was founded with a simple mission: to make movie booking effortless and enjoyable for everyone. 
                    We believe that going to the movies should be a seamless experience from the moment you decide to watch 
                    a film to the moment you leave the theater.
                </p>
                <p class="text-lg text-gray-600 mb-6" style="color: #4b5563 !important;">
                    Our platform combines cutting-edge technology with user-friendly design to provide you with the best 
                    movie booking experience. Whether you're planning a date night, a family outing, or a solo adventure, 
                    we've got you covered.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('movies.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300 text-center" style="background-color: #2563eb !important; color: #ffffff !important;">
                        Browse Movies
                    </a>
                    <a href="{{ route('contact') }}" class="border-2 border-blue-600 text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-600 hover:text-white transition duration-300 text-center" style="border-color: #2563eb !important; color: #2563eb !important;">
                        Contact Us
                    </a>
                </div>
            </div>
            <div class="bg-gray-100 rounded-lg p-8">
                <div class="grid grid-cols-2 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2" style="color: #2563eb !important;">10K+</div>
                        <div class="text-gray-600" style="color: #4b5563 !important;">Happy Customers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2" style="color: #2563eb !important;">500+</div>
                        <div class="text-gray-600" style="color: #4b5563 !important;">Movies Available</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2" style="color: #2563eb !important;">50+</div>
                        <div class="text-gray-600" style="color: #4b5563 !important;">Partner Theaters</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2" style="color: #2563eb !important;">24/7</div>
                        <div class="text-gray-600" style="color: #4b5563 !important;">Customer Support</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4" style="color: #111827 !important;">What Makes Us Different</h2>
                <p class="text-lg text-gray-600" style="color: #4b5563 !important;">We're committed to providing the best movie booking experience</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="bg-blue-100 w-12 h-12 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #2563eb !important;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #111827 !important;">Lightning Fast Booking</h3>
                    <p class="text-gray-600" style="color: #4b5563 !important;">Book your tickets in seconds with our optimized booking system.</p>
                </div>
                
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="bg-blue-100 w-12 h-12 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #2563eb !important;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #111827 !important;">Secure & Reliable</h3>
                    <p class="text-gray-600" style="color: #4b5563 !important;">Your data and payments are protected with industry-standard security.</p>
                </div>
                
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="bg-blue-100 w-12 h-12 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #2563eb !important;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #111827 !important;">Customer First</h3>
                    <p class="text-gray-600" style="color: #4b5563 !important;">We prioritize customer satisfaction and are always here to help.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4" style="color: #111827 !important;">Meet Our Team</h2>
                <p class="text-lg text-gray-600" style="color: #4b5563 !important;">The passionate people behind MovieHub</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-gray-200 w-32 h-32 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-2xl font-bold text-gray-600">JD</span>
                    </div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #111827 !important;">John Doe</h3>
                    <p class="text-blue-600 mb-2" style="color: #2563eb !important;">CEO & Founder</p>
                    <p class="text-gray-600" style="color: #4b5563 !important;">Passionate about technology and cinema, John leads our vision to revolutionize movie booking.</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-gray-200 w-32 h-32 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-2xl font-bold text-gray-600">JS</span>
                    </div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #111827 !important;">Jane Smith</h3>
                    <p class="text-blue-600 mb-2" style="color: #2563eb !important;">CTO</p>
                    <p class="text-gray-600" style="color: #4b5563 !important;">Jane ensures our platform runs smoothly and securely, bringing years of tech expertise.</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-gray-200 w-32 h-32 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-2xl font-bold text-gray-600">MJ</span>
                    </div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #111827 !important;">Mike Johnson</h3>
                    <p class="text-blue-600 mb-2" style="color: #2563eb !important;">Head of Customer Experience</p>
                    <p class="text-gray-600" style="color: #4b5563 !important;">Mike makes sure every customer has an amazing experience with our platform.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
