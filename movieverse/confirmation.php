<?php
require_once __DIR__ . '/includes/db.php';
requireLogin();

$pageTitle = 'Booking Confirmed';

$ref = trim($_GET['ref'] ?? '');

if ($ref === '') {
    redirect(BASE_URL . '/movies.php');
}

$booking = db_one(
    "SELECT 
        b.*,
        m.title,
        m.poster,
        m.genre,
        m.duration,
        m.language,
        s.show_date,
        s.show_time,
        u.name AS user_name,
        u.email
     FROM bookings b
     JOIN movies m ON m.id = b.movie_id
     JOIN showtimes s ON s.id = b.showtime_id
     JOIN users u ON u.id = b.user_id
     WHERE b.booking_ref = ?
     AND (b.user_id = ? OR ? = 'admin')
     LIMIT 1",
    "sis",
    [
        $ref,
        (int)$_SESSION['user_id'],
        $_SESSION['role'] ?? 'user'
    ]
);

if (!$booking) {
    $_SESSION['flash'] = 'Booking not found.';
    redirect(BASE_URL . '/movies.php');
}

// Build QR data JSON
$qrData = json_encode([
    'booking_ref'    => $booking['booking_ref'],
    'movie'          => $booking['title'],
    'date'           => date('M d, Y', strtotime($booking['show_date'])),
    'time'           => date('h:i A', strtotime($booking['show_time'])),
    'seats'          => $booking['seats'],
    'name'           => $booking['user_name'],
    'email'          => $booking['email'],
    'amount'         => 'Rs. ' . number_format((float)$booking['total_amount'], 2),
    'payment_method' => $booking['payment_method'],
    'status'         => $booking['status'],
]);

include __DIR__ . '/includes/header.php';
?>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js">//draw QR code </script>

<style>
.confirmation-wrap {
    padding: 40px 0 60px;
    max-width: 900px;
    margin: auto;
}

.confirm-header {
    text-align: center;
    margin-bottom: 36px;
}

.confirm-header .badge-success {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(22,163,74,0.15);
    color: #4ade80;
    border: 1px solid rgba(22,163,74,0.35);
    border-radius: 999px;
    padding: 8px 20px;
    font-size: 0.9rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 16px;
}

.confirm-header h1 {
    color: #fff;
    font-size: 2rem;
    margin: 0 0 8px;
}

.confirm-header p {
    color: #b3b3b3;
    font-size: 0.95rem;
}

/* Ticket card */
.e-ticket {
    background: linear-gradient(180deg, #111111, #0a0a0a);
    border: 1px solid rgba(229,9,20,0.35);
    border-radius: 24px;
    overflow: hidden;
    margin-bottom: 28px;
}

.ticket-top {
    background: linear-gradient(135deg, #e50914, #7f0006);
    padding: 24px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.ticket-top h2 {
    color: #fff;
    font-size: 1.3rem;
    margin: 0;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.ticket-top .e-ticket-sub {
    color: rgba(255,255,255,0.75);
    font-size: 0.8rem;
    margin-top: 2px;
}

.ticket-status {
    background: rgba(255,255,255,0.15);
    color: #fff;
    padding: 6px 16px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.ticket-main {
    display: grid;
    grid-template-columns: 200px 1fr auto;
    gap: 28px;
    padding: 28px;
    align-items: start;
}

.ticket-poster img {
    width: 200px;
    height: 280px;
    object-fit: cover;
    border-radius: 14px;
    border: 1px solid rgba(229,9,20,0.3);
    display: block;
}

.ticket-info-block h2 {
    color: #fff;
    font-size: 1.5rem;
    margin: 0 0 6px;
}

.ticket-meta {
    color: #b3b3b3;
    font-size: 0.85rem;
    margin-bottom: 20px;
}

.ticket-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.td-item {
    background: #050505;
    border: 1px solid rgba(229,9,20,0.12);
    border-radius: 10px;
    padding: 10px 14px;
}

.td-label {
    color: #777;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 3px;
}

.td-value {
    color: #fff;
    font-size: 0.9rem;
    font-weight: 600;
}

.td-value.highlight { color: #e50914; }
.td-value.success   { color: #4ade80; }

.ticket-divider {
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    margin: 0 -28px;
    padding: 0 28px;
}

.ticket-divider::before,
.ticket-divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: repeating-linear-gradient(90deg, rgba(229,9,20,0.25) 0, rgba(229,9,20,0.25) 6px, transparent 6px, transparent 12px);
}

.ticket-divider-dot {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #000;
    border: 1px solid rgba(229,9,20,0.3);
    margin: 0 12px;
    flex-shrink: 0;
}

/* QR section */
.ticket-qr-col {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    border-left: 1px dashed rgba(229,9,20,0.2);
    padding-left: 28px;
}

#qr-canvas-wrap canvas,
#qr-canvas-wrap img {
    border-radius: 10px;
    border: 4px solid #fff;
    display: block;
}

.qr-label {
    font-size: 0.72rem;
    color: #777;
    text-align: center;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.booking-ref-display {
    font-family: monospace;
    font-size: 0.82rem;
    color: #e50914;
    letter-spacing: 2px;
    text-align: center;
}

/* Actions */
.ticket-actions {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
}

@media (max-width: 860px) {
    .ticket-main { grid-template-columns: 1fr; }
    .ticket-qr-col { border-left: none; border-top: 1px dashed rgba(229,9,20,0.2); padding-left: 0; padding-top: 20px; }
    .ticket-details { grid-template-columns: 1fr; }
}

@media (max-width: 600px) {
    .ticket-top { flex-direction: column; align-items: flex-start; gap: 10px; }
    .ticket-poster img { width: 100%; height: auto; }
    .ticket-actions { flex-direction: column; }
    .ticket-actions .btn { width: 100%; text-align: center; }
}

@media print {
    .topbar, footer, .ticket-actions { display: none !important; }
    body { background: #fff !important; color: #000 !important; }
    .e-ticket { border: 2px solid #e50914 !important; }
}
</style>

<section class="section">
<div class="confirmation-wrap">

    <div class="confirm-header">
        <div class="badge-success">✓ &nbsp;Payment Successful</div>
        <h1>Your ticket is confirmed!</h1>
        <p>Scan the QR code at the theatre entrance. A copy has been sent to <?= h($booking['email']) ?>.</p>
    </div>

    <div class="e-ticket">

        <div class="ticket-top">
            <div>
                <h2>🎬 MovieVerse E-Ticket</h2>
                <div class="e-ticket-sub">Present this QR code at the entrance</div>
            </div>
            <div class="ticket-status">✓ Confirmed</div>
        </div>

        <div style="padding: 28px 28px 0;">
            <div style="display:grid;grid-template-columns:200px 1fr auto;gap:28px;align-items:start;">

                <!-- Poster -->
                <div class="ticket-poster">
                    <img src="<?= h(posterUrl($booking['poster'])) ?>" alt="<?= h($booking['title']) ?>">
                </div>

                <!-- Details -->
                <div class="ticket-info-block">
                    <h2><?= h($booking['title']) ?></h2>
                    <div class="ticket-meta">
                        <?= h($booking['genre']) ?> &middot; <?= h($booking['language']) ?> &middot; <?= (int)$booking['duration'] ?> min
                    </div>

                    <div class="ticket-details">
                        <div class="td-item">
                            <div class="td-label">Booking Ref</div>
                            <div class="td-value highlight"><?= h($booking['booking_ref']) ?></div>
                        </div>
                        <div class="td-item">
                            <div class="td-label">Name</div>
                            <div class="td-value"><?= h($booking['user_name']) ?></div>
                        </div>
                        <div class="td-item">
                            <div class="td-label">Date</div>
                            <div class="td-value"><?= h(date('M d, Y', strtotime($booking['show_date']))) ?></div>
                        </div>
                        <div class="td-item">
                            <div class="td-label">Time</div>
                            <div class="td-value"><?= h(date('h:i A', strtotime($booking['show_time']))) ?></div>
                        </div>
                        <div class="td-item">
                            <div class="td-label">Seats</div>
                            <div class="td-value"><?= h($booking['seats']) ?></div>
                        </div>
                        <div class="td-item">
                            <div class="td-label">Amount Paid</div>
                            <div class="td-value success"><?= money($booking['total_amount']) ?></div>
                        </div>
                        <div class="td-item">
                            <div class="td-label">Payment Method</div>
                            <div class="td-value"><?= h($booking['payment_method']) ?></div>
                        </div>
                        <div class="td-item">
                            <div class="td-label">Status</div>
                            <div class="td-value success">✓ <?= ucfirst(h($booking['status'])) ?></div>
                        </div>
                    </div>
                </div>

                <!-- QR Code -->
                <div class="ticket-qr-col">
                    <div id="qr-canvas-wrap"></div>
                    <div class="qr-label">Scan to verify</div>
                    <div class="booking-ref-display"><?= h($booking['booking_ref']) ?></div>
                </div>

            </div>

            <div style="display:flex;align-items:center;margin:24px -28px;padding:0 28px;">
                <div style="flex:1;height:1px;background:repeating-linear-gradient(90deg,rgba(229,9,20,0.25) 0,rgba(229,9,20,0.25) 6px,transparent 6px,transparent 12px)"></div>
                <div style="width:16px;height:16px;border-radius:50%;background:#000;border:1px solid rgba(229,9,20,0.3);margin:0 12px;flex-shrink:0"></div>
                <div style="flex:1;height:1px;background:repeating-linear-gradient(90deg,rgba(229,9,20,0.25) 0,rgba(229,9,20,0.25) 6px,transparent 6px,transparent 12px)"></div>
            </div>
        </div>

        <div style="padding:0 28px 28px;">
            <div class="ticket-actions">
                <button onclick="window.print()" class="btn">🖨 Print Ticket</button>
                <button onclick="downloadQR()" class="btn btn-secondary">⬇ Download QR</button>
                <a href="<?= BASE_URL ?>/movies.php" class="btn btn-secondary">🎬 Book Another</a>
            </div>
        </div>

    </div>
</div>
</section>

<script>
const qrData = <?= json_encode($qrData) ?>;
//QR code generation
document.addEventListener('DOMContentLoaded', function() {
    const wrap = document.getElementById('qr-canvas-wrap');
    new QRCode(wrap, {
        text: qrData,
        width: 160,
        height: 160,
        colorDark: '#000000',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.M
    });
});

function downloadQR() { // QR code download
    setTimeout(function() {
        const canvas = document.querySelector('#qr-canvas-wrap canvas');
        const img    = document.querySelector('#qr-canvas-wrap img');
        if (canvas) {
            const a = document.createElement('a');
            a.download = 'movieverse-ticket-<?= h($booking['booking_ref']) ?>.png';
            a.href = canvas.toDataURL('image/png');
            a.click();
        } else if (img) {
            const a = document.createElement('a');
            a.download = 'movieverse-ticket-<?= h($booking['booking_ref']) ?>.png';
            a.href = img.src;
            a.click();
        }
    }, 300);
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>