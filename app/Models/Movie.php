<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'genre',
        'duration',
        'director',
        'cast',
        'poster_url',
        'trailer_url',
        'poster_file',
        'trailer_file',
        'rating',
        'release_date',
        'is_active'
    ];

    protected $casts = [
        'release_date' => 'date',
        'is_active' => 'boolean',
        'rating' => 'decimal:1'
    ];

    public function shows()
    {
        return $this->hasMany(Show::class);
    }

    public function activeShows()
    {
        return $this->hasMany(Show::class)->where('is_active', true);
    }

    /**
     * Get the full URL for the poster (either uploaded file or external URL)
     */
    public function getPosterUrlAttribute()
    {
        // Check if we have a poster_file and it exists
        if ($this->attributes['poster_file'] && \Storage::disk('public')->exists($this->attributes['poster_file'])) {
            return asset('storage/' . $this->attributes['poster_file']);
        }
        
        // Fall back to poster_url if available
        if ($this->attributes['poster_url']) {
            return $this->attributes['poster_url'];
        }
        
        // Return null if no poster available
        return null;
    }

    /**
     * Get the full URL for the trailer (either uploaded file or external URL)
     */
    public function getTrailerUrlAttribute()
    {
        // Check if we have a trailer_file and it exists
        if ($this->attributes['trailer_file'] && \Storage::disk('public')->exists($this->attributes['trailer_file'])) {
            return asset('storage/' . $this->attributes['trailer_file']);
        }
        
        // Fall back to trailer_url if available
        if ($this->attributes['trailer_url']) {
            return $this->attributes['trailer_url'];
        }
        
        // Return null if no trailer available
        return null;
    }
}
