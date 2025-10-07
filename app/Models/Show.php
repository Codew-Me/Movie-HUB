<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Show extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_id',
        'show_date',
        'show_time',
        'theater_name',
        'total_seats',
        'ticket_price',
        'is_active'
    ];

    protected $casts = [
        'show_date' => 'date',
        'show_time' => 'datetime:H:i',
        'is_active' => 'boolean',
        'ticket_price' => 'decimal:2'
    ];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getAvailableSeatsAttribute()
    {
        $bookedSeats = $this->bookings()
            ->where('status', 'confirmed')
            ->get()
            ->pluck('seats')
            ->flatten()
            ->toArray();
        
        $allSeats = range(1, $this->total_seats);
        return array_diff($allSeats, $bookedSeats);
    }
}
