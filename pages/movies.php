<?php
// Get all movies
$stmt = $db->prepare("SELECT * FROM movies WHERE is_active = 1 ORDER BY title");
$stmt->execute();
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="text-3xl font-bold mb-8">Now Showing</h1>

<?php if (!empty($movies)): ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php foreach ($movies as $movie): ?>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
        <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
            <span class="text-gray-500 text-lg">Movie Poster</span>
        </div>
        <div class="p-6">
            <h3 class="text-xl font-semibold mb-2"><?= htmlspecialchars($movie['title']) ?></h3>
            <p class="text-gray-600 mb-4"><?= htmlspecialchars(substr($movie['description'], 0, 120)) ?>...</p>
            
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <span class="text-yellow-500">★</span>
                    <span class="ml-1 text-gray-600"><?= $movie['rating'] ?>/10</span>
                </div>
                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                    <?= htmlspecialchars($movie['genre']) ?>
                </span>
            </div>
            
            <div class="text-sm text-gray-500 mb-4">
                <p><strong>Director:</strong> <?= htmlspecialchars($movie['director']) ?></p>
                <p><strong>Duration:</strong> <?= $movie['duration'] ?> min</p>
                <p><strong>Release:</strong> <?= date('M d, Y', strtotime($movie['release_date'])) ?></p>
            </div>
            
            <div class="flex flex-col space-y-2">
                <a href="?page=shows&movie=<?= $movie['id'] ?>" 
                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition duration-300 text-center">
                    View Show Times
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="text-center py-12">
    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Movies Available</h3>
    <p class="text-gray-600">Check back later for new releases!</p>
</div>
<?php endif; ?>
