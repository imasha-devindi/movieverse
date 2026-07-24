<?php
require_once __DIR__ . '/includes/db.php';
requireLogin();

$pageTitle = 'Payment';

function getBookingDetails($movieId, $showtimeId) {
    return db_one(
        "SELECT 
            m.id AS movie_id,
            m.title,
            m.poster,
            m.genre,
            m.language,
            s.id AS showtime_id,
            s.show_date,
            s.show_time,
            s.price
         FROM showtimes s
         JOIN movies m ON m.id = s.movie_id
         WHERE m.id = ? AND s.id = ?
         LIMIT 1",
        "ii",
        [$movieId, $showtimeId]
    );
}

function bookedSeatsForShowtime($showtimeId) {
    $booked = [];
    $rows = db_all(
        "SELECT seats FROM bookings WHERE showtime_id = ? AND status = 'confirmed'",
        "i",
        [$showtimeId]
    );
    foreach ($rows as $booking) {
        foreach (explode(',', $booking['seats']) as $seat) {
            $seat = trim($seat);
            if ($seat !== '') {
                $booked[] = $seat;
            }
        }
    }
    return array_unique($booked);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movieId    = (int)($_POST['movie_id']    ?? 0);
    $showtimeId = (int)($_POST['showtime_id'] ?? 0);
    $seatsRaw   = trim($_POST['seats']        ?? '');

    if ($movieId <= 0 || $showtimeId <= 0 || $seatsRaw === '') {
        $_SESSION['flash'] = 'Please select at least one seat.';
        redirect(BASE_URL . '/seat-selection.php?movie_id=' . $movieId . '&showtime_id=' . $showtimeId);
    }

    $seats = array_values(array_unique(array_filter(array_map('trim', explode(',', $seatsRaw)))));

    if (empty($seats)) {
        $_SESSION['flash'] = 'Please select at least one seat.';
        redirect(BASE_URL . '/seat-selection.php?movie_id=' . $movieId . '&showtime_id=' . $showtimeId);
    }

    foreach ($seats as $seat) {
        if (!preg_match('/^[A-H][1-8]$/', $seat)) {
            $_SESSION['flash'] = 'Invalid seat selected.';
            redirect(BASE_URL . '/seat-selection.php?movie_id=' . $movieId . '&showtime_id=' . $showtimeId);
        }
    }

    $details = getBookingDetails($movieId, $showtimeId);

    if (!$details) {
        $_SESSION['flash'] = 'Invalid booking details.';
        redirect(BASE_URL . '/movies.php');
    }

    $booked    = bookedSeatsForShowtime($showtimeId);
    $conflicts = array_intersect($seats, $booked);

    if (!empty($conflicts)) {
        $_SESSION['flash'] = 'Some selected seats are already booked. Please select again.';
        redirect(BASE_URL . '/seat-selection.php?movie_id=' . $movieId . '&showtime_id=' . $showtimeId);
    }

    $total = count($seats) * (float)$details['price'];

    $_SESSION['pending_booking'] = [
        'movie_id'    => $movieId,
        'showtime_id' => $showtimeId,
        'seats'       => $seats,
        'total'       => $total
    ];

} else {
    if (empty($_SESSION['pending_booking'])) {
        $_SESSION['flash'] = 'No pending booking found.';
        redirect(BASE_URL . '/movies.php');
    }

    $pending = $_SESSION['pending_booking'];
    $details = getBookingDetails($pending['movie_id'], $pending['showtime_id']);

    if (!$details) {
        unset($_SESSION['pending_booking']);
        $_SESSION['flash'] = 'Booking details not found.';
        redirect(BASE_URL . '/movies.php');
    }

    $seats = $pending['seats'];
    $total = $pending['total'];
}

include __DIR__ . '/includes/header.php';
?>

<style>
.payment-layout {
    display: grid;
    grid-template-columns: 1fr 1.1fr;
    gap: 28px;
    padding: 40px 0;
    align-items: start;
}

.summary-card {
    background: linear-gradient(180deg, #111111, #070707);
    border: 1px solid rgba(229,9,20,0.25);
    border-radius: 18px;
    padding: 28px;
}
.summary-card h2 {
    color: #fff;
    font-size: 1.1rem;
    margin: 0 0 20px;
    padding-bottom: 14px;
    border-bottom: 1px solid rgba(229,9,20,0.2);
}
.summary-movie { display: flex; gap: 16px; align-items: flex-start; margin-bottom: 20px; }
.summary-movie img {
    width: 90px; height: 130px; object-fit: cover; border-radius: 10px;
    border: 1px solid rgba(229,9,20,0.25); flex-shrink: 0;
}
.summary-movie-info h3 { color: #fff; margin: 0 0 6px; font-size: 1rem; }
.summary-movie-info p { color: #b3b3b3; font-size: 0.85rem; margin: 0 0 4px; }
.summary-rows { border-top: 1px solid rgba(229,9,20,0.15); padding-top: 16px; }
.summary-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 8px 0; font-size: 0.88rem; border-bottom: 1px solid rgba(255,255,255,0.04);
}
.summary-row:last-child {
    border: none; font-size: 1rem; font-weight: 700;
    padding-top: 14px; margin-top: 4px; border-top: 1px solid rgba(229,9,20,0.2);
}
.summary-row span:first-child { color: #b3b3b3; }
.summary-row span:last-child  { color: #fff; }
.summary-row:last-child span:last-child { color: #e50914; font-size: 1.1rem; }

.form-card {
    background: linear-gradient(180deg, #111111, #070707);
    border: 1px solid rgba(229,9,20,0.25);
    border-radius: 18px;
    padding: 28px;
}
.form-card h2 { color: #fff; font-size: 1.1rem; margin: 0 0 20px; }
.form-section-title {
    color: #e50914; font-size: 0.75rem; font-weight: 700;
    letter-spacing: 2px; text-transform: uppercase; margin: 0 0 14px;
}

.pm-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-bottom: 22px; }
.pm-option {
    border: 1.5px solid rgba(255,255,255,0.08); border-radius: 12px;
    padding: 14px 12px; cursor: pointer; text-align: center;
    transition: 0.2s ease; background: transparent;
}
.pm-option:hover { border-color: rgba(229,9,20,0.4); background: rgba(229,9,20,0.05); }
.pm-option.selected { border-color: #e50914; background: rgba(229,9,20,0.1); }
.pm-option input[type="radio"] { display: none; }
.pm-icon { font-size: 1.4rem; margin-bottom: 6px; display: block; }
.pm-label { font-size: 0.78rem; font-weight: 600; color: #fff; display: block; }
.pm-sub { font-size: 0.7rem; color: #b3b3b3; display: block; margin-top: 2px; }

.test-card-hint {
    background: rgba(34,197,94,0.08);
    border: 1px solid rgba(34,197,94,0.25);
    border-radius: 10px;
    padding: 12px 14px;
    font-size: 0.78rem;
    color: #86efac;
    margin-bottom: 18px;
    line-height: 1.6;
}
.test-card-hint strong { color: #fff; }
.test-card-hint code {
    background: rgba(0,0,0,0.4);
    padding: 2px 6px;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
}

.decline-banner {
    background: rgba(220,38,38,0.1);
    border: 1px solid rgba(220,38,38,0.35);
    color: #ff8787;
    border-radius: 10px;
    padding: 12px 14px;
    font-size: 0.85rem;
    margin-bottom: 16px;
    display: none;
}

.form-group { margin-bottom: 14px; }
.form-group:last-child { margin-bottom: 0; }
.form-group label {
    display: block; font-size: 0.82rem; color: #b3b3b3;
    margin-bottom: 6px; font-weight: 500;
}
.form-group input, .form-group select {
    width: 100%;
    background: #050505;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    padding: 12px 14px;
    color: #fff;
    font-size: 0.9rem;
    font-family: inherit;
}
.form-group input:focus { border-color: #e50914; outline: none; }
.two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

.field-error {
    color: #ff5c5c;
    font-size: 0.76rem;
    margin-top: 5px;
    display: none;
}
.form-group.has-error input { border-color: #dc2626; }
.form-group.has-error .field-error { display: block; }

.pm-fields-wrap { display: none; }
.pm-fields-wrap.visible { display: block; }

.info-box {
    background: rgba(229,9,20,0.06);
    border: 1px solid rgba(229,9,20,0.2);
    border-radius: 10px;
    padding: 14px;
    font-size: 0.85rem;
    color: #b3b3b3;
    line-height: 1.7;
    margin-bottom: 14px;
}
.info-box strong { color: #fff; }

.btn-pay {
    width: 100%;
    background: linear-gradient(135deg, #e50914, #b20710);
    color: #fff;
    border: none;
    border-radius: 12px;
    padding: 15px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    letter-spacing: 0.5px;
    transition: 0.2s ease;
    margin-top: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.btn-pay:hover:not(:disabled) {
    background: linear-gradient(135deg, #ff1f2d, #e50914);
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(229,9,20,0.35);
}
.btn-pay:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

.spinner {
    width: 16px; height: 16px;
    border: 2px solid rgba(255,255,255,0.4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
    display: none;
}
@keyframes spin { to { transform: rotate(360deg); } }

.secure-note {
    text-align: center;
    color: #555;
    font-size: 0.78rem;
    margin-top: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

@media (max-width: 960px) {
    .payment-layout { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
    .pm-grid { grid-template-columns: 1fr 1fr; }
    .two-col { grid-template-columns: 1fr; }
}
</style>

<section class="section">
    <div class="payment-layout">

        <!-- LEFT: Summary -->
        <div class="summary-card">
            <h2>Booking Summary</h2>
            <div class="summary-movie">
                <img src="<?= h(posterUrl($details['poster'])) ?>" alt="<?= h($details['title']) ?>">
                <div class="summary-movie-info">
                    <h3><?= h($details['title']) ?></h3>
                    <p><?= h($details['genre']) ?> &middot; <?= h($details['language']) ?></p>
                    <p>📅 <?= h(date('M d, Y', strtotime($details['show_date']))) ?></p>
                    <p>🕐 <?= h(date('h:i A', strtotime($details['show_time']))) ?></p>
                </div>
            </div>
            <div class="summary-rows">
                <div class="summary-row"><span>Seats</span><span><?= h(implode(', ', $seats)) ?></span></div>
                <div class="summary-row"><span>No. of tickets</span><span><?= count($seats) ?></span></div>
                <div class="summary-row"><span>Price per ticket</span><span><?= money($details['price']) ?></span></div>
                <div class="summary-row"><span>Total</span><span><?= money($total) ?></span></div>
            </div>
        </div>

        <!-- RIGHT: Payment Form -->
        <form action="<?= BASE_URL ?>/process-booking.php" method="POST" class="form-card" id="payment-form" novalidate>

            <h2>Payment</h2>

            <div class="form-section-title">Select payment method</div>

            <div class="pm-grid">
                <label class="pm-option selected" id="pm-card" onclick="selectPM('card')">
                    <input type="radio" name="payment_method" value="Card" checked>
                    <span class="pm-icon">💳</span>
                    <span class="pm-label">Card</span>
                    <span class="pm-sub">Visa / Master</span>
                </label>
                <label class="pm-option" id="pm-paypal" onclick="selectPM('paypal')">
                    <input type="radio" name="payment_method" value="PayPal">
                    <span class="pm-icon">🅿</span>
                    <span class="pm-label">PayPal</span>
                    <span class="pm-sub">Pay with PayPal</span>
                </label>
                <label class="pm-option" id="pm-venmo" onclick="selectPM('venmo')">
                    <input type="radio" name="payment_method" value="Venmo">
                    <span class="pm-icon">💸</span>
                    <span class="pm-label">Venmo</span>
                    <span class="pm-sub">@username</span>
                </label>
                <label class="pm-option" id="pm-cashapp" onclick="selectPM('cashapp')">
                    <input type="radio" name="payment_method" value="Cash App">
                    <span class="pm-icon">💵</span>
                    <span class="pm-label">Cash App</span>
                    <span class="pm-sub">$Cashtag</span>
                </label>
                <label class="pm-option" id="pm-bank" onclick="selectPM('bank')">
                    <input type="radio" name="payment_method" value="Bank Transfer">
                    <span class="pm-icon">🏦</span>
                    <span class="pm-label">Bank</span>
                    <span class="pm-sub">Local transfer</span>
                </label>
                <label class="pm-option" id="pm-crypto" onclick="selectPM('crypto')">
                    <input type="radio" name="payment_method" value="Crypto">
                    <span class="pm-icon">₿</span>
                    <span class="pm-label">Crypto</span>
                    <span class="pm-sub">BTC / ETH / USDT</span>
                </label>
            </div>

            <div class="decline-banner" id="decline-banner">
                ❌ Payment declined. Please check your card details and try again.
            </div>

            <!-- CARD FIELDS -->
            <div class="pm-fields-wrap visible" id="fields-card">

                <div class="test-card-hint">
                    ✅ Test card <strong><code>1111 2222 3333 4444</code></strong> with any future expiry &amp; any 3-digit CVV = <strong>approved</strong>.<br>
                    Any other card number = <strong>declined</strong>.
                </div>

                <div class="form-group" id="group-number">
                    <label>Card Number</label>
                    <input type="text" id="card_number_input" placeholder="1111 2222 3333 4444" maxlength="19">
                    <input type="hidden" name="card_number" id="card_number">
                    <div class="field-error">Please enter a valid 16-digit card number.</div>
                </div>

                <div class="two-col">
                    <div class="form-group" id="group-expiry">
                        <label>Expiry</label>
                        <input type="text" name="card_expiry" id="card_expiry" placeholder="MM/YY" maxlength="5">
                        <div class="field-error">Enter a valid future expiry date.</div>
                    </div>
                    <div class="form-group" id="group-cvv">
                        <label>CVV</label>
                        <input type="text" name="card_cvv" id="card_cvv" placeholder="123" maxlength="3">
                        <div class="field-error">Enter a valid 3-digit CVV.</div>
                    </div>
                </div>

                <div class="form-group" id="group-name">
                    <label>Cardholder Name</label>
                    <input type="text" name="card_name" id="card_name" placeholder="Name on card">
                    <div class="field-error">Please enter the name on the card.</div>
                </div>
            </div>

            <!-- PAYPAL -->
            <div class="pm-fields-wrap" id="fields-paypal">
                <div class="form-group">
                    <label>PayPal email</label>
                    <input type="email" name="paypal_email" placeholder="you@paypal.com">
                </div>
                <div class="info-box">You will be redirected to PayPal to complete payment of <strong><?= money($total) ?></strong>.</div>
            </div>

            <!-- VENMO -->
            <div class="pm-fields-wrap" id="fields-venmo">
                <div class="form-group">
                    <label>Venmo username</label>
                    <input type="text" name="venmo_username" placeholder="@username">
                </div>
                <div class="info-box">Send <strong><?= money($total) ?></strong> to <strong>@MovieVerse</strong> on Venmo with your booking reference in the note.</div>
            </div>

            <!-- CASH APP -->
            <div class="pm-fields-wrap" id="fields-cashapp">
                <div class="form-group">
                    <label>Your Cash App $Cashtag</label>
                    <input type="text" name="cashapp_tag" placeholder="$YourName">
                </div>
                <div class="info-box">Send <strong><?= money($total) ?></strong> to <strong>$MovieVerse</strong> on Cash App. Include your name in the note.</div>
            </div>

            <!-- BANK -->
            <div class="pm-fields-wrap" id="fields-bank">
                <div class="info-box">
                    <strong>Bank:</strong> People's Bank<br>
                    <strong>Account No:</strong> 0012345678901<br>
                    <strong>Account Name:</strong> MovieVerse (Pvt) Ltd<br>
                    Transfer amount: <strong><?= money($total) ?></strong>
                </div>
                <div class="form-group">
                    <label>Transaction / Reference number</label>
                    <input type="text" name="bank_ref" placeholder="e.g. TXN20240601XXXX">
                </div>
            </div>

            <!-- CRYPTO -->
            <div class="pm-fields-wrap" id="fields-crypto">
                <div class="form-group">
                    <label>Select cryptocurrency</label>
                    <select name="crypto_type">
                        <option value="BTC">Bitcoin (BTC)</option>
                        <option value="ETH">Ethereum (ETH)</option>
                        <option value="USDT_TRC20">USDT (TRC20)</option>
                    </select>
                </div>
                <div class="info-box">
                    <strong>BTC Wallet:</strong><br>
                    <span style="font-family:monospace;font-size:0.78rem;word-break:break-all;color:#e50914">bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh</span>
                </div>
                <div class="form-group">
                    <label>Transaction hash (TX ID)</label>
                    <input type="text" name="crypto_txhash" placeholder="0x... or your TX hash">
                </div>
            </div>

            <input type="hidden" name="movie_id" value="<?= (int)$details['movie_id'] ?>">
            <input type="hidden" name="showtime_id" value="<?= (int)$details['showtime_id'] ?>">
            <input type="hidden" name="seats" value="<?= h(implode(',', $seats)) ?>">
            <input type="hidden" name="gateway_status" id="gateway_status" value="">

            <button type="submit" class="btn-pay" id="pay-btn">
                <span class="spinner" id="pay-spinner"></span>
                <span id="pay-btn-text">🔒 Pay <?= money($total) ?></span>
            </button>
            <div class="secure-note">🔒 Test environment &middot; Your data is encrypted</div>
        </form>
    </div>
</section>

<script>
const TEST_CARD = '1111222233334444';
let currentPM = 'card';

function selectPM(type) {
    currentPM = type;
    const all = ['card','paypal','venmo','cashapp','bank','crypto'];
    all.forEach(t => {
        document.getElementById('pm-' + t).classList.remove('selected');
        document.getElementById('fields-' + t).classList.remove('visible');
    });
    document.getElementById('pm-' + type).classList.add('selected');
    document.getElementById('fields-' + type).classList.add('visible');
    document.getElementById('decline-banner').style.display = 'none';
}

const cardNumberInput  = document.getElementById('card_number_input');
const cardNumberHidden = document.getElementById('card_number');
const cardExpiryInput  = document.getElementById('card_expiry');
const cardCvvInput     = document.getElementById('card_cvv');
const cardNameInput    = document.getElementById('card_name');

cardNumberInput.addEventListener('input', function () {
    let digits = this.value.replace(/\D/g, '').slice(0, 16);
    this.value = digits.replace(/(.{4})/g, '$1 ').trim();
    cardNumberHidden.value = digits;
    clearError('group-number');
});

cardExpiryInput.addEventListener('input', function () {
    let v = this.value.replace(/\D/g, '').slice(0, 4);
    if (v.length > 2) v = v.slice(0, 2) + '/' + v.slice(2);
    this.value = v;
    clearError('group-expiry');
});

cardCvvInput.addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 3);
    clearError('group-cvv');
});

cardNameInput.addEventListener('input', function () {
    clearError('group-name');
});

function showError(groupId) { document.getElementById(groupId).classList.add('has-error'); }
function clearError(groupId) { document.getElementById(groupId).classList.remove('has-error'); }

function validateExpiry(value) {
    const match = /^(\d{2})\/(\d{2})$/.exec(value);
    if (!match) return false;
    const month = parseInt(match[1], 10);
    const year  = parseInt(match[2], 10) + 2000;
    if (month < 1 || month > 12) return false;
    const now = new Date();
    const expiryDate = new Date(year, month);
    return expiryDate > now;
}

document.getElementById('payment-form').addEventListener('submit', function (e) {
    document.getElementById('decline-banner').style.display = 'none';

    // Only run the dummy gateway check for Card payment method
    if (currentPM !== 'card') {
        return; // let non-card methods submit normally (no real validation needed for dummy)
    }

    e.preventDefault();

    let valid = true;
    const digits = cardNumberHidden.value;

    if (digits.length !== 16) { showError('group-number'); valid = false; }
    if (!validateExpiry(cardExpiryInput.value)) { showError('group-expiry'); valid = false; }
    if (cardCvvInput.value.length !== 3) { showError('group-cvv'); valid = false; }
    if (cardNameInput.value.trim().length < 2) { showError('group-name'); valid = false; }

    if (!valid) return;

    const payBtn  = document.getElementById('pay-btn');
    const spinner = document.getElementById('pay-spinner');
    const btnText = document.getElementById('pay-btn-text');

    payBtn.disabled = true;
    spinner.style.display = 'inline-block';
    btnText.textContent = 'Processing payment...';

    setTimeout(function () {
        const isTestCard = digits === TEST_CARD;

        if (isTestCard) {
            document.getElementById('gateway_status').value = 'approved';
            btnText.textContent = '✅ Approved! Redirecting...';
            setTimeout(function () {
                document.getElementById('payment-form').submit();
            }, 600);
        } else {
            payBtn.disabled = false;
            spinner.style.display = 'none';
            btnText.textContent = '🔒 Pay <?= money($total) ?>';
            document.getElementById('decline-banner').style.display = 'block';
            document.getElementById('decline-banner').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }, 1600);
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>