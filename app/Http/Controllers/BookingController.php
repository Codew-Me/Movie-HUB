<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Show;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // Middleware is applied via routes

    public function create(Show $show)
    {
        $availableSeats = $show->available_seats;
        $bookedSeats = $show->bookings()
            ->where('status', 'confirmed')
            ->get()
            ->pluck('seats')
            ->flatten()
            ->toArray();

        return view('bookings.create', compact('show', 'availableSeats', 'bookedSeats'));
    }

    public function store(Request $request, Show $show)
    {
        $request->validate([
            'seats' => 'required|array|min:1',
            'seats.*' => 'integer|min:1|max:' . $show->total_seats,
        ]);

        // Check if seats are available
        $bookedSeats = $show->bookings()
            ->where('status', 'confirmed')
            ->get()
            ->pluck('seats')
            ->flatten()
            ->toArray();

        $requestedSeats = $request->seats;
        $conflictingSeats = array_intersect($requestedSeats, $bookedSeats);

        if (!empty($conflictingSeats)) {
            return back()->withErrors(['seats' => 'Some selected seats are already booked.']);
        }

        $totalAmount = count($requestedSeats) * $show->ticket_price;
        $bookingReference = 'BK' . strtoupper(Str::random(8));

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'show_id' => $show->id,
            'seats' => $requestedSeats,
            'total_seats' => count($requestedSeats),
            'total_amount' => $totalAmount,
            'status' => 'confirmed',
            'booking_reference' => $bookingReference,
        ]);

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Booking confirmed successfully!');
    }

    public function show(Booking $booking)
    {
        // Check if the authenticated user owns this booking or is an admin
        if (auth()->id() !== $booking->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('bookings.show', compact('booking'));
    }

    public function index()
    {
        $bookings = auth()->user()->bookings()
            ->with(['show.movie'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }
}
