<?php
require_once __DIR__ . '/includes/db.php';
requireLogin();
// Only allow this page to run when the payment form is submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/movies.php');
}
// The booking info (movie, showtime, seats) was saved earlier on the payment page
if (empty($_SESSION['pending_booking'])) {
    $_SESSION['flash'] = 'No pending booking found.';
    redirect(BASE_URL . '/movies.php');
}

$pending       = $_SESSION['pending_booking'];
$paymentMethod = trim($_POST['payment_method'] ?? 'Card');
$cardNumber    = preg_replace('/\D/', '', $_POST['card_number'] ?? '');
$gatewayStatus = trim($_POST['gateway_status'] ?? '');

$allowedMethods = ['Card', 'PayPal', 'Venmo', 'Cash App', 'Bank Transfer', 'Crypto'];

if (!in_array($paymentMethod, $allowedMethods, true)) {
    $paymentMethod = 'Card';
}

// Dummy gateway: the only "valid" test card is 1111 2222 3333 4444.
// JS already checks this client-side, but we re-check here in case the
// form gets submitted directly (JS disabled, dev tools, curl, etc.)
$testCardNumber = '1111222233334444';

if ($paymentMethod === 'Card') {
    if ($cardNumber !== $testCardNumber || $gatewayStatus !== 'approved') {
        $_SESSION['flash'] = 'Payment was declined by the gateway. Please use a valid test card.';
        redirect(BASE_URL . '/payment.php');
    }
}

$movieId    = (int)$pending['movie_id'];
$showtimeId = (int)$pending['showtime_id'];
$seats      = $pending['seats'];

global $conn;
$transactionStarted = false;

try {
    mysqli_begin_transaction($conn);
    $transactionStarted = true;
// Get the showtime price. "FOR UPDATE" temporarily locks this row so that
    // no other booking can touch it while we are checking it.
    $showtime = db_one(
        "SELECT price 
         FROM showtimes 
         WHERE id = ? AND movie_id = ?
         FOR UPDATE",
        "ii",
        [$showtimeId, $movieId]
    );

    if (!$showtime) {
        throw new Exception('Showtime not found.');
    }

    $bookedSeats = [];

    $bookingRows = db_all(
        "SELECT seats 
         FROM bookings 
         WHERE showtime_id = ? AND status = 'confirmed'
         FOR UPDATE",
        "i",
        [$showtimeId]
    );
// Turn "A1,A2,B3" style strings into a simple list of seats
    foreach ($bookingRows as $booking) {
        foreach (explode(',', $booking['seats']) as $seat) {
            $seat = trim($seat);

            if ($seat !== '') {
                $bookedSeats[] = $seat;
            }
        }
    }
// Check: are any of the seats the user picked already taken by someone else?
    $conflicts = array_intersect($seats, $bookedSeats);

    if (!empty($conflicts)) {
        mysqli_rollback($conn);// Someone else grabbed the seat first - cancel everything and tell the user
        $_SESSION['flash'] = 'Selected seats were just booked by someone else.';
        redirect(BASE_URL . '/seat-selection.php?movie_id=' . $movieId . '&showtime_id=' . $showtimeId);
    }
// Calculate total price (number of seats × price per seat)
    $total      = count($seats) * (float)$showtime['price'];
    // Create a unique booking reference number, e.g. MV-20260705-A1B2C3
    $bookingRef = 'MV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
// Save the booking permanently into the database
    db_execute(
        "INSERT INTO bookings
         (user_id, movie_id, showtime_id, seats, total_amount, payment_method, booking_ref, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed')",
        "iiisdss",
        [
            (int)$_SESSION['user_id'],
            $movieId,
            $showtimeId,
            implode(',', $seats),
            $total,
            $paymentMethod,
            $bookingRef
        ]
    );

    mysqli_commit($conn);

    unset($_SESSION['pending_booking']);

    redirect(BASE_URL . '/confirmation.php?ref=' . urlencode($bookingRef));

} catch (Exception $e) {// Something went wrong - undo any changes we started making 
    if ($transactionStarted) {
        mysqli_rollback($conn);
    }

    $_SESSION['flash'] = 'Booking failed. Please try again.';
    redirect(BASE_URL . '/payment.php');
}