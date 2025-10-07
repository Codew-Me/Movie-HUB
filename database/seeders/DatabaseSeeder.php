<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Movie;
use App\Models\Show;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@moviehub.com',
            'password' => Hash::make('123'),
            'role' => 'admin',
            'phone' => '+1 (555) 123-4567',
            'date_of_birth' => '1990-01-01',
            'address' => '123 Admin Street, Admin City, AC 12345',
        ]);

        // Create sample regular user
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '+1 (555) 987-6543',
            'date_of_birth' => '1995-05-15',
            'address' => '456 User Avenue, User City, UC 54321',
        ]);

        // Create sample movies
        $movies = [
            [
                'title' => 'The Dark Knight',
                'description' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.',
                'genre' => 'Action',
                'duration' => 152,
                'director' => 'Christopher Nolan',
                'cast' => 'Christian Bale, Heath Ledger, Aaron Eckhart',
                'poster_url' => 'https://images.unsplash.com/photo-1489599804151-0b0b0b0b0b0b?w=300&h=450&fit=crop',
                'trailer_url' => 'https://www.youtube.com/watch?v=EXeTwQWrcwY',
                'rating' => 9.0,
                'release_date' => '2008-07-18',
                'is_active' => true,
            ],
            [
                'title' => 'Inception',
                'description' => 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
                'genre' => 'Sci-Fi',
                'duration' => 148,
                'director' => 'Christopher Nolan',
                'cast' => 'Leonardo DiCaprio, Marion Cotillard, Tom Hardy',
                'poster_url' => 'https://images.unsplash.com/photo-1489599804151-0b0b0b0b0b0b?w=300&h=450&fit=crop',
                'trailer_url' => 'https://www.youtube.com/watch?v=YoHD9XEInc0',
                'rating' => 8.8,
                'release_date' => '2010-07-16',
                'is_active' => true,
            ],
            [
                'title' => 'Interstellar',
                'description' => 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.',
                'genre' => 'Sci-Fi',
                'duration' => 169,
                'director' => 'Christopher Nolan',
                'cast' => 'Matthew McConaughey, Anne Hathaway, Jessica Chastain',
                'poster_url' => 'https://images.unsplash.com/photo-1489599804151-0b0b0b0b0b0b?w=300&h=450&fit=crop',
                'trailer_url' => 'https://www.youtube.com/watch?v=zSWdZVtXT7E',
                'rating' => 8.6,
                'release_date' => '2014-11-07',
                'is_active' => true,
            ],
            [
                'title' => 'The Shawshank Redemption',
                'description' => 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.',
                'genre' => 'Drama',
                'duration' => 142,
                'director' => 'Frank Darabont',
                'cast' => 'Tim Robbins, Morgan Freeman, Bob Gunton',
                'poster_url' => 'https://images.unsplash.com/photo-1489599804151-0b0b0b0b0b0b?w=300&h=450&fit=crop',
                'trailer_url' => 'https://www.youtube.com/watch?v=6hB3S9bIaco',
                'rating' => 9.3,
                'release_date' => '1994-09-23',
                'is_active' => true,
            ],
            [
                'title' => 'Pulp Fiction',
                'description' => 'The lives of two mob hitmen, a boxer, a gangster and his wife, and a pair of diner bandits intertwine in four tales of violence and redemption.',
                'genre' => 'Crime',
                'duration' => 154,
                'director' => 'Quentin Tarantino',
                'cast' => 'John Travolta, Uma Thurman, Samuel L. Jackson',
                'poster_url' => 'https://images.unsplash.com/photo-1489599804151-0b0b0b0b0b0b?w=300&h=450&fit=crop',
                'trailer_url' => 'https://www.youtube.com/watch?v=s7EdQ4FqbhY',
                'rating' => 8.9,
                'release_date' => '1994-10-14',
                'is_active' => true,
            ],
            [
                'title' => 'The Godfather',
                'description' => 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.',
                'genre' => 'Crime',
                'duration' => 175,
                'director' => 'Francis Ford Coppola',
                'cast' => 'Marlon Brando, Al Pacino, James Caan',
                'poster_url' => 'https://images.unsplash.com/photo-1489599804151-0b0b0b0b0b0b?w=300&h=450&fit=crop',
                'trailer_url' => 'https://www.youtube.com/watch?v=sY1S34973zA',
                'rating' => 9.2,
                'release_date' => '1972-03-24',
                'is_active' => true,
            ],
        ];

        foreach ($movies as $movieData) {
            $movie = Movie::create($movieData);

            // Create shows for each movie
            $showDates = [
                now()->addDays(1),
                now()->addDays(2),
                now()->addDays(3),
                now()->addDays(4),
                now()->addDays(5),
            ];

            $showTimes = ['14:00', '17:00', '20:00', '23:00'];
            $theaters = ['Cinema 1', 'Cinema 2', 'Cinema 3', 'IMAX Theater'];

            foreach ($showDates as $date) {
                foreach ($showTimes as $time) {
                    Show::create([
                        'movie_id' => $movie->id,
                        'show_date' => $date,
                        'show_time' => $time,
                        'theater_name' => $theaters[array_rand($theaters)],
                        'total_seats' => rand(50, 100),
                        'ticket_price' => rand(10, 25),
                        'is_active' => true,
                    ]);
                }
            }
        }
    }
}