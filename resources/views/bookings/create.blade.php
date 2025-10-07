@extends('layouts.app')

@section('title', 'Book Tickets')

@section('content')
<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Show Information -->
        <div class="bg-gray-50 rounded-lg p-6 mb-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">Book Tickets</h1>
                    <h2 class="text-2xl font-semibold text-primary-600 mb-2">{{ $show->movie->title }}</h2>
                    <div class="space-y-2 text-gray-600">
                        <p><strong>Date:</strong> {{ $show->show_date->format('l, F j, Y') }}</p>
                        <p><strong>Time:</strong> {{ $show->show_time->format('g:i A') }}</p>
                        <p><strong>Theater:</strong> {{ $show->theater_name }}</p>
                        <p><strong>Price:</strong> ${{ number_format($show->ticket_price, 2) }} per ticket</p>
                    </div>
                </div>
                <div class="text-right">
                    @if($show->movie->poster_url)
                        <img src="{{ $show->movie->poster_url }}" alt="{{ $show->movie->title }}" class="w-32 h-48 object-cover rounded-lg mx-auto">
                    @else
                        <div class="w-32 h-48 bg-gray-200 rounded-lg mx-auto flex items-center justify-center">
                            <span class="text-gray-500">No Image</span>
                        </div>
                    @endif
                </div>
            </div>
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

        <!-- Seat Selection -->
        <div class="bg-white rounded-lg shadow-lg p-6" x-data="seatBooking()">
            <h3 class="text-xl font-semibold mb-6">Select Your Seats</h3>
            
            <!-- Seat Map -->
            <div class="mb-8">
                <div class="text-center mb-4">
                    <div class="inline-block bg-gray-200 w-32 h-8 rounded mb-2"></div>
                    <p class="text-sm text-gray-600">Screen</p>
                </div>
                
                <div class="grid grid-cols-10 gap-2 max-w-2xl mx-auto">
                    @for($i = 1; $i <= $show->total_seats; $i++)
                        @php
                            $isBooked = in_array($i, $bookedSeats);
                            $isSelected = false;
                        @endphp
                        
                        <button 
                            type="button"
                            @click="toggleSeat({{ $i }})"
                            :disabled="{{ $isBooked ? 'true' : 'false' }}"
                            :class="{
                                'bg-red-500 text-white': {{ $isBooked ? 'true' : 'false' }},
                                'bg-green-500 text-white': selectedSeats.includes({{ $i }}),
                                'bg-gray-200 hover:bg-gray-300': !selectedSeats.includes({{ $i }}) && !{{ $isBooked ? 'true' : 'false' }}
                            }"
                            class="w-8 h-8 rounded text-xs font-medium transition duration-200 disabled:cursor-not-allowed"
                        >
                            {{ $i }}
                        </button>
                    @endfor
                </div>
                
                <!-- Legend -->
                <div class="flex justify-center space-x-6 mt-6 text-sm">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-gray-200 rounded mr-2"></div>
                        <span>Available</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-green-500 rounded mr-2"></div>
                        <span>Selected</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-500 rounded mr-2"></div>
                        <span>Booked</span>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <form method="POST" action="{{ route('bookings.store', $show) }}" x-show="selectedSeats.length > 0">
                @csrf
                
                <!-- Selected Seats -->
                <div class="mb-6">
                    <h4 class="text-lg font-semibold mb-2">Selected Seats:</h4>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="seat in selectedSeats" :key="seat">
                            <span class="bg-primary-100 text-primary-800 px-3 py-1 rounded-full text-sm font-medium" x-text="seat"></span>
                        </template>
                    </div>
                </div>

                <!-- Hidden inputs for selected seats -->
                <template x-for="seat in selectedSeats" :key="seat">
                    <input type="hidden" name="seats[]" :value="seat">
                </template>

                <!-- Booking Summary -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="text-lg font-semibold mb-3">Booking Summary</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span>Number of Seats:</span>
                            <span x-text="selectedSeats.length"></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Price per Seat:</span>
                            <span>${{ number_format($show->ticket_price, 2) }}</span>
                        </div>
                        <div class="flex justify-between font-semibold text-lg border-t pt-2">
                            <span>Total Amount:</span>
                            <span x-text="'$' + (selectedSeats.length * {{ $show->ticket_price }}).toFixed(2)"></span>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button type="submit" 
                            class="btn-primary">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Book Now
                    </button>
                </div>
            </form>

            <!-- No seats selected message -->
            <div x-show="selectedSeats.length === 0" class="text-center py-8">
                <p class="text-gray-600">Please select at least one seat to continue with your booking.</p>
            </div>
        </div>
    </div>
</div>

<script>
function seatBooking() {
    return {
        selectedSeats: [],
        
        toggleSeat(seatNumber) {
            const index = this.selectedSeats.indexOf(seatNumber);
            if (index > -1) {
                this.selectedSeats.splice(index, 1);
            } else {
                this.selectedSeats.push(seatNumber);
            }
        }
    }
}
</script>
@endsection
