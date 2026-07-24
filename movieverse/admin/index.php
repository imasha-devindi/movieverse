<?php
require_once __DIR__ . '/../includes/db.php';
requireAdmin();// Allow only admin users to access this page

$pageTitle = 'Admin Dashboard';

$totalMovies = db_value("SELECT COUNT(*) FROM movies");
$totalUsers = db_value("SELECT COUNT(*) FROM users WHERE role = 'user'");
$totalBookings = db_value("SELECT COUNT(*) FROM bookings");
$totalRevenue = db_value("SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE status = 'confirmed'");
// Retrieve the latest 8 bookings with user and movie details
$recentBookings = db_all("
    SELECT b.booking_ref, b.total_amount, b.booked_at, u.name, m.title
    FROM bookings b
    JOIN users u ON u.id = b.user_id
    JOIN movies m ON m.id = b.movie_id
    ORDER BY b.booked_at DESC
    LIMIT 8
");

include __DIR__ . '/../includes/admin_header.php';
?>
 <!-- Dashboard heading and Add Movie button -->
<section class="section">
    <div class="section-head">
        <h1>Admin Dashboard</h1>
        <a href="<?= BASE_URL ?>/admin/add-movie.php" class="btn">Add Movie</a>
    </div>

    <div class="admin-grid">
        <div class="stat-card">
            <h3>Total Movies</h3>
            <p><?= (int)$totalMovies ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Users</h3>
            <p><?= (int)$totalUsers ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Bookings</h3>
            <p><?= (int)$totalBookings ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Revenue</h3>
            <p><?= money($totalRevenue) ?></p>
        </div>
    </div>

    <div class="section-head">
        <h2>Recent Bookings</h2>
        <a href="<?= BASE_URL ?>/admin/movies.php" class="link">Manage Movies</a><!-- Link to manage movies -->
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>User</th>
                    <th>Movie</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <!-- Show message if there are no bookings -->
                <?php if (empty($recentBookings)): ?>
                    <tr>
                        <td colspan="5">No bookings yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentBookings as $booking): ?>
                        <tr>
                            <td><?= h($booking['booking_ref']) ?></td>
                            <td><?= h($booking['name']) ?></td>
                            <td><?= h($booking['title']) ?></td>
                            <td><?= money($booking['total_amount']) ?></td>
                            <td><?= h(date('M d, Y h:i A', strtotime($booking['booked_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>