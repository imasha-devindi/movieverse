<?php
require_once __DIR__ . '/includes/db.php';
requireLogin();

$pageTitle = 'Seat Selection';

$movieId = (int)($_GET['movie_id'] ?? 0);

if ($movieId <= 0) {
    $_SESSION['flash'] = 'Please select a movie.';
    redirect(BASE_URL . '/movies.php');
}
// Only allow booking movies that are currently showing
$movie = db_one(
    "SELECT * FROM movies WHERE id = ? AND status = 'now_showing'",
    "i",
    [$movieId]
);

if (!$movie) {
    $_SESSION['flash'] = 'Movie not found.';
    redirect(BASE_URL . '/movies.php');
}
// Get all upcoming showtimes for this movie (today or later)
$showtimes = db_all(
    "SELECT * FROM showtimes 
     WHERE movie_id = ? AND show_date >= CURDATE()
     ORDER BY show_date ASC, show_time ASC",
    "i",
    [$movieId]
);
// If there are no showtimes at all, show a simple message instead of the seat map
if (empty($showtimes)) {
    include __DIR__ . '/includes/header.php';
    ?>
    <section class="section">
        <div class="empty">
            No showtimes available for this movie.
            <br><br>
            <a href="<?= BASE_URL ?>/movies.php" class="btn">Back to Movies</a>
        </div>
    </section>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

// showtime_id URL එකේ නැත්නම් first showtime එකට redirect කරනවා
$requestedShowtimeId = (int)($_GET['showtime_id'] ?? 0);

if ($requestedShowtimeId <= 0) {
    redirect(BASE_URL . '/seat-selection.php?movie_id=' . $movieId . '&showtime_id=' . (int)$showtimes[0]['id']);
}

// Requested showtime validate කරනවා
$currentShowtime = null;
foreach ($showtimes as $showtime) {
    if ((int)$showtime['id'] === $requestedShowtimeId) {
        $currentShowtime = $showtime;
        break;
    }
}

// Invalid showtime_id නම් first showtime එකට redirect
if (!$currentShowtime) {
    redirect(BASE_URL . '/seat-selection.php?movie_id=' . $movieId . '&showtime_id=' . (int)$showtimes[0]['id']);
}

$showtimeId = (int)$currentShowtime['id'];

// Booked seats ගන්නවා
$bookedSeats = [];
$bookingRows = db_all(
    "SELECT seats FROM bookings WHERE showtime_id = ? AND status = 'confirmed'",
    "i",
    [$showtimeId]
);

foreach ($bookingRows as $booking) {
    foreach (explode(',', $booking['seats']) as $seat) {
        $seat = trim($seat);
        if ($seat !== '') {
            $bookedSeats[] = $seat;
        }
    }
}

$bookedSeats = array_unique($bookedSeats);
$rows = range('A', 'H');

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="booking-layout">
        <div>
            <img class="booking-poster" src="<?= h(posterUrl($movie['poster'])) ?>" alt="<?= h($movie['title']) ?>">
        </div>

        <div>
            <h1><?= h($movie['title']) ?></h1>
            <p><?= h($movie['description']) ?></p>

            <div class="movie-meta big">
                <span><?= h($movie['genre']) ?></span>
                <span><?= h($movie['language']) ?></span>
                <span><?= (int)$movie['duration'] ?> min</span>
                <span>⭐ <?= number_format((float)$movie['rating'], 1) ?></span>
            </div>

            <h3>Select Showtime</h3>

            <div class="showtime-list">
                <?php foreach ($showtimes as $showtime): ?>
                    <?php
                    $bookedCount = db_value(
                        "SELECT COUNT(*) FROM bookings WHERE showtime_id = ? AND status = 'confirmed'",
                        "i",
                        [(int)$showtime['id']]
                    );
                    $isFull = (int)$bookedCount >= (int)$showtime['total_seats'];
                    ?>
                    <a class="showtime-pill <?= (int)$showtime['id'] === $showtimeId ? 'active' : '' ?> <?= $isFull ? 'full' : '' ?>"
                       href="<?= BASE_URL ?>/seat-selection.php?movie_id=<?= $movieId ?>&showtime_id=<?= (int)$showtime['id'] ?>">
                        <?= h(date('M d', strtotime($showtime['show_date']))) ?>
                        <br>
                        <?= h(date('h:i A', strtotime($showtime['show_time']))) ?>
                        <br>
                        <?= money($showtime['price']) ?>
                        <?php if ($isFull): ?>
                            <br><small>Full</small>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <form action="<?= BASE_URL ?>/payment.php" method="POST" id="seatForm">
                <input type="hidden" name="movie_id" value="<?= (int)$movie['id'] ?>">
                <input type="hidden" name="showtime_id" value="<?= $showtimeId ?>">
                <input type="hidden" name="seats" id="selectedSeatsInput">

                <div class="seat-layout">
                    <div class="screen">SCREEN</div>

                    <div class="seats" data-price="<?= h($currentShowtime['price']) ?>">
                        <?php foreach ($rows as $row): ?>
                            <div class="seat-row">
                                <span class="row-label"><?= h($row) ?></span>
                                <?php for ($i = 1; $i <= 8; $i++): ?>
                                    <?php
                                    $seat = $row . $i;
                                    $isBooked = in_array($seat, $bookedSeats, true);
                                    ?>
                                    <button type="button"
                                            class="seat <?= $isBooked ? 'booked' : '' ?>"
                                            data-seat="<?= h($seat) ?>"
                                            <?= $isBooked ? 'disabled' : '' ?>>
                                        <?= h($seat) ?>
                                    </button>
                                <?php endfor; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="legend">
                        <span><i class="box available"></i> Available</span>
                        <span><i class="box selected"></i> Selected</span>
                        <span><i class="box booked"></i> Booked</span>
                    </div>

                    <div class="seat-summary">
                        <p>Selected Seats: <strong id="selectedSeatsText">None</strong></p>
                        <p>Total: <strong id="totalPrice"><?= money(0) ?></strong></p>
                    </div>

                    <button type="submit" class="btn">Continue to Payment</button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>