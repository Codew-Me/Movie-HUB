# Database Setup Guide

## Option 1: MySQL Setup (Recommended for XAMPP)

### Prerequisites
- XAMPP installed and running
- MySQL service started in XAMPP Control Panel

### Automatic Setup
1. Run the database setup script:
   ```bash
   setup-database.bat
   ```

### Manual Setup
1. **Start XAMPP Services:**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

2. **Create Database:**
   - Go to http://localhost/phpmyadmin
   - Click "New" in the left sidebar
   - Enter database name: `moviehub`
   - Click "Create"

3. **Update .env File:**
   Open `.env` file and update these lines:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=moviehub
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

5. **Seed Database:**
   ```bash
   php artisan db:seed
   ```

## Option 2: SQLite Setup (Simpler)

### Automatic Setup
1. The application is already configured for SQLite by default
2. Just run the main setup script:
   ```bash
   setup.bat
   ```

### Manual Setup
1. **Keep SQLite Configuration:**
   The `.env` file should have:
   ```env
   DB_CONNECTION=sqlite
   ```

2. **Create SQLite Database:**
   ```bash
   touch database/database.sqlite
   ```

3. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

4. **Seed Database:**
   ```bash
   php artisan db:seed
   ```

## Database Structure

The application creates the following tables:

### Users Table
- `id` - Primary key
- `name` - User's full name
- `email` - User's email (unique)
- `password` - Hashed password
- `role` - 'user' or 'admin'
- `phone` - Phone number (optional)
- `date_of_birth` - Date of birth (optional)
- `address` - Address (optional)
- `email_verified_at` - Email verification timestamp
- `remember_token` - Remember me token
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

### Movies Table
- `id` - Primary key
- `title` - Movie title
- `description` - Movie description
- `genre` - Movie genre
- `duration` - Duration in minutes
- `director` - Director name
- `cast` - Cast information
- `poster_url` - Movie poster URL
- `trailer_url` - Trailer URL
- `rating` - Movie rating (0-10)
- `release_date` - Release date
- `is_active` - Whether movie is active
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

### Shows Table
- `id` - Primary key
- `movie_id` - Foreign key to movies table
- `show_date` - Show date
- `show_time` - Show time
- `theater_name` - Theater name
- `total_seats` - Total number of seats
- `ticket_price` - Price per ticket
- `is_active` - Whether show is active
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

### Bookings Table
- `id` - Primary key
- `user_id` - Foreign key to users table
- `show_id` - Foreign key to shows table
- `seats` - JSON array of seat numbers
- `total_seats` - Number of seats booked
- `total_amount` - Total booking amount
- `status` - Booking status (pending, confirmed, cancelled)
- `booking_reference` - Unique booking reference
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

### Messages Table
- `id` - Primary key
- `user_id` - Foreign key to users table (nullable)
- `name` - Sender's name
- `email` - Sender's email
- `subject` - Message subject
- `message` - Message content
- `is_read` - Whether message is read
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

## Sample Data

The seeder creates:
- 1 Admin user (admin@moviehub.com / password: 123)
- 1 Regular user (john@example.com / password: password)
- 6 Sample movies with complete information
- Multiple shows for each movie with different times and theaters

## Troubleshooting

### MySQL Connection Issues
1. Make sure XAMPP MySQL service is running
2. Check if port 3306 is available
3. Verify database credentials in .env file
4. Try creating database manually in phpMyAdmin

### SQLite Issues
1. Make sure database/database.sqlite file exists
2. Check file permissions
3. Verify SQLite extension is enabled in PHP

### Migration Issues
1. Check database connection
2. Verify all required PHP extensions are installed
3. Make sure database exists and is accessible
4. Try running migrations one by one

## Database Management Commands

```bash
# Create new migration
php artisan make:migration create_table_name

# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Reset all migrations
php artisan migrate:reset

# Fresh migration with seeding
php artisan migrate:fresh --seed

# Seed database
php artisan db:seed

# Check migration status
php artisan migrate:status
```
