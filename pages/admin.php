<?php if (!$user || $user['role'] !== 'admin'): ?>
<div class="text-center">
    <h2 class="text-2xl font-bold mb-4">Access Denied</h2>
    <p class="text-gray-600 mb-6">You need admin privileges to access this page.</p>
    <a href="?page=login" class="bg-blue-600 text-white px-6 py-3 rounded-lg">Login as Admin</a>
</div>
<?php else: ?>
<h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <?php
    $movieCount = $db->query("SELECT COUNT(*) FROM movies")->fetchColumn();
    $showCount = $db->query("SELECT COUNT(*) FROM shows")->fetchColumn();
    $bookingCount = $db->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    ?>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-2 bg-blue-100 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Movies</p>
                <p class="text-2xl font-semibold text-gray-900"><?= $movieCount ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-2 bg-green-100 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Shows</p>
                <p class="text-2xl font-semibold text-gray-900"><?= $showCount ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-2 bg-yellow-100 rounded-lg">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Bookings</p>
                <p class="text-2xl font-semibold text-gray-900"><?= $bookingCount ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900">Recent Bookings</h2>
    </div>
    <div class="p-6">
        <?php
        $stmt = $db->prepare("
            SELECT b.*, u.name as user_name, m.title as movie_title, s.show_date, s.show_time 
            FROM bookings b 
            JOIN users u ON b.user_id = u.id 
            JOIN shows s ON b.show_id = s.id 
            JOIN movies m ON s.movie_id = m.id 
            ORDER BY b.created_at DESC 
            LIMIT 5
        ");
        $stmt->execute();
        $recentBookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        
        <?php if (!empty($recentBookings)): ?>
            <div class="space-y-4">
                <?php foreach ($recentBookings as $booking): ?>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900"><?= htmlspecialchars($booking['movie_title']) ?></p>
                        <p class="text-sm text-gray-600"><?= htmlspecialchars($booking['user_name']) ?> - <?= date('M d, Y', strtotime($booking['show_date'])) ?></p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-blue-600">$<?= number_format($booking['total_amount'], 2) ?></p>
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                            <?= ucfirst($booking['status']) ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-600 text-center py-4">No recent bookings</p>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
