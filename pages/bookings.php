<?php if (!$user): ?>
<div class="text-center">
    <h2 class="text-2xl font-bold mb-4">Please login to view your bookings</h2>
    <a href="?page=login" class="bg-blue-600 text-white px-6 py-3 rounded-lg">Login</a>
</div>
<?php else: ?>
<h1 class="text-3xl font-bold mb-8">My Bookings</h1>

<?php
// Get user's bookings
$stmt = $db->prepare("
    SELECT b.*, m.title as movie_title, s.show_date, s.show_time, s.theater_name 
    FROM bookings b 
    JOIN shows s ON b.show_id = s.id 
    JOIN movies m ON s.movie_id = m.id 
    WHERE b.user_id = ? 
    ORDER BY b.created_at DESC
");
$stmt->execute([$user['id']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if (!empty($bookings)): ?>
<div class="space-y-6">
    <?php foreach ($bookings as $booking): ?>
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-xl font-semibold text-gray-900 mb-1">
                    <?= htmlspecialchars($booking['movie_title']) ?>
                </h3>
                <p class="text-gray-600"><?= date('M d, Y', strtotime($booking['show_date'])) ?> at <?= date('g:i A', strtotime($booking['show_time'])) ?></p>
                <p class="text-gray-600"><?= htmlspecialchars($booking['theater_name']) ?></p>
            </div>
            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                <?= ucfirst($booking['status']) ?>
            </span>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div>
                <span class="text-gray-600">Seats:</span>
                <span class="font-medium"><?= htmlspecialchars($booking['seats']) ?></span>
            </div>
            <div>
                <span class="text-gray-600">Tickets:</span>
                <span class="font-medium"><?= $booking['total_seats'] ?></span>
            </div>
            <div>
                <span class="text-gray-600">Total:</span>
                <span class="font-medium text-lg text-blue-600">$<?= number_format($booking['total_amount'], 2) ?></span>
            </div>
        </div>
        
        <div class="text-sm text-gray-500">
            <p>Booking Ref: <span class="font-medium text-gray-900"><?= htmlspecialchars($booking['booking_reference']) ?></span></p>
            <p>Booked on: <?= date('M d, Y g:i A', strtotime($booking['created_at'])) ?></p>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="text-center py-12">
    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Bookings Yet</h3>
    <p class="text-gray-600 mb-6">You haven't made any bookings yet. Start exploring our movies!</p>
    <a href="?page=movies" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
        Browse Movies
    </a>
</div>
<?php endif; ?>
<?php endif; ?>
