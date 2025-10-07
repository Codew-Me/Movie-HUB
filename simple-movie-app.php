<?php
// Simple Movie Booking Application
// This is a basic version that works without Laravel

session_start();

// Simple database connection (SQLite)
$db = new PDO('sqlite:database/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create tables if they don't exist
try {
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        role TEXT DEFAULT 'user',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    $db->exec("CREATE TABLE IF NOT EXISTS movies (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        genre TEXT,
        duration INTEGER,
        director TEXT,
        cast TEXT,
        rating REAL DEFAULT 0,
        release_date DATE,
        is_active INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    $db->exec("CREATE TABLE IF NOT EXISTS shows (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        movie_id INTEGER,
        show_date DATE,
        show_time TIME,
        theater_name TEXT,
        total_seats INTEGER,
        ticket_price REAL,
        is_active INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (movie_id) REFERENCES movies(id)
    )");
    
    $db->exec("CREATE TABLE IF NOT EXISTS bookings (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        show_id INTEGER,
        seats TEXT,
        total_seats INTEGER,
        total_amount REAL,
        status TEXT DEFAULT 'confirmed',
        booking_reference TEXT UNIQUE,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (show_id) REFERENCES shows(id)
    )");
    
    // Insert sample data if tables are empty
    $userCount = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($userCount == 0) {
        // Insert admin user
        $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Admin', 'admin@moviehub.com', password_hash('123', PASSWORD_DEFAULT), 'admin']);
        
        // Insert regular user
        $stmt->execute(['John Doe', 'john@example.com', password_hash('password', PASSWORD_DEFAULT), 'user']);
        
        // Insert sample movies
        $movies = [
            ['The Dark Knight', 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.', 'Action', 152, 'Christopher Nolan', 'Christian Bale, Heath Ledger, Aaron Eckhart', 9.0, '2008-07-18'],
            ['Inception', 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.', 'Sci-Fi', 148, 'Christopher Nolan', 'Leonardo DiCaprio, Marion Cotillard, Tom Hardy', 8.8, '2010-07-16'],
            ['Interstellar', 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.', 'Sci-Fi', 169, 'Christopher Nolan', 'Matthew McConaughey, Anne Hathaway, Jessica Chastain', 8.6, '2014-11-07']
        ];
        
        $stmt = $db->prepare("INSERT INTO movies (title, description, genre, duration, director, cast, rating, release_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($movies as $movie) {
            $stmt->execute($movie);
        }
        
        // Insert sample shows
        $shows = [
            [1, date('Y-m-d', strtotime('+1 day')), '14:00', 'Cinema 1', 50, 12.00],
            [1, date('Y-m-d', strtotime('+1 day')), '17:00', 'Cinema 1', 50, 12.00],
            [1, date('Y-m-d', strtotime('+1 day')), '20:00', 'Cinema 1', 50, 15.00],
            [2, date('Y-m-d', strtotime('+2 days')), '14:00', 'Cinema 2', 60, 13.00],
            [2, date('Y-m-d', strtotime('+2 days')), '17:00', 'Cinema 2', 60, 13.00],
            [3, date('Y-m-d', strtotime('+3 days')), '19:00', 'IMAX Theater', 40, 18.00]
        ];
        
        $stmt = $db->prepare("INSERT INTO shows (movie_id, show_date, show_time, theater_name, total_seats, ticket_price) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($shows as $show) {
            $stmt->execute($show);
        }
    }
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Simple routing
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? '';

// Handle login
if ($action === 'login' && $_POST) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header('Location: ?page=home');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}

// Handle logout
if ($action === 'logout') {
    session_destroy();
    header('Location: ?page=home');
    exit;
}

// Get current user
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieHub - Movie Booking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="?page=home" class="text-2xl font-bold text-blue-600">MovieHub</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="?page=home" class="text-gray-600 hover:text-gray-900">Home</a>
                    <a href="?page=movies" class="text-gray-600 hover:text-gray-900">Movies</a>
                    <?php if ($user): ?>
                        <a href="?page=bookings" class="text-gray-600 hover:text-gray-900">My Bookings</a>
                        <span class="text-gray-600">Welcome, <?= htmlspecialchars($user['name']) ?></span>
                        <a href="?action=logout" class="bg-red-600 text-white px-4 py-2 rounded">Logout</a>
                    <?php else: ?>
                        <a href="?page=login" class="bg-blue-600 text-white px-4 py-2 rounded">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php
        switch ($page) {
            case 'login':
                include 'pages/login.php';
                break;
            case 'movies':
                include 'pages/movies.php';
                break;
            case 'bookings':
                include 'pages/bookings.php';
                break;
            case 'admin':
                include 'pages/admin.php';
                break;
            default:
                include 'pages/home.php';
                break;
        }
        ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2024 MovieHub. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
