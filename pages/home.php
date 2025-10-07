<?php
// Get featured movies
$stmt = $db->prepare("SELECT * FROM movies WHERE is_active = 1 ORDER BY rating DESC LIMIT 6");
$stmt->execute();
$featuredMovies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16 rounded-lg mb-8">
    <div class="text-center">
        <h1 class="text-4xl font-bold mb-4">Welcome to MovieHub</h1>
        <p class="text-xl mb-8">Book your favorite movies and enjoy the ultimate cinema experience</p>
        <a href="?page=movies" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
            Browse Movies
        </a>
    </div>
</div>

<?php if (!empty($featuredMovies)): ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php foreach ($featuredMovies as $movie): ?>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
        <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
            <span class="text-gray-500 text-lg">Movie Poster</span>
        </div>
        <div class="p-6">
            <h3 class="text-xl font-semibold mb-2"><?= htmlspecialchars($movie['title']) ?></h3>
            <p class="text-gray-600 mb-4"><?= htmlspecialchars(substr($movie['description'], 0, 100)) ?>...</p>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <span class="text-yellow-500">★</span>
                    <span class="ml-1 text-gray-600"><?= $movie['rating'] ?>/10</span>
                </div>
                <a href="?page=movies&movie=<?= $movie['id'] ?>" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition duration-300">
                    View Details
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
