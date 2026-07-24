<?php
require_once __DIR__ . '/includes/db.php';
$pageTitle = 'About';
include __DIR__ . '/includes/header.php';
?>

<style>
.about-page { padding: 0 0 80px; }

/* HERO */
.about-hero-new {
    position: relative;
    overflow: hidden;
    padding: 90px 0 70px;
    text-align: center;
    border-bottom: 1px solid rgba(229,9,20,0.15);
    min-height: 380px;
}
.about-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    background-image: url('<?= BASE_URL ?>/uploads/movies/movie_6a11e5330ccb18.09297610.jpg');
    background-size: cover;
    background-position: center 20%;
    background-repeat: no-repeat;
    z-index: 0;
}
.about-hero-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(180deg, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.88) 60%, #000 100%),
        radial-gradient(ellipse 60% 80% at 50% 0%, rgba(229,9,20,0.25), transparent 60%);
    z-index: 1;
}
.about-hero-new > .container {
    position: relative;
    z-index: 2;
}
.about-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(229,9,20,0.12);
    border: 1px solid rgba(229,9,20,0.4);
    color: #ff6b6b;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    padding: 6px 16px;
    border-radius: 999px;
    margin-bottom: 22px;
}
.about-hero-new h1 {
    font-size: clamp(2.8rem, 6vw, 5.5rem);
    font-weight: 900;
    color: #fff;
    line-height: 1;
    margin: 0 0 16px;
    letter-spacing: -1px;
}
.about-hero-new h1 span { color: var(--primary); }
.about-hero-new p {
    color: #888;
    font-size: 1.05rem;
    max-width: 540px;
    margin: 0 auto;
    line-height: 1.8;
}

/* STATS STRIP */
.about-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1px;
    background: rgba(229,9,20,0.15);
    border: 1px solid rgba(229,9,20,0.15);
    border-radius: 18px;
    overflow: hidden;
    margin: 50px 0;
}
.about-stat {
    background: #0a0a0a;
    padding: 30px 20px;
    text-align: center;
    transition: background 0.25s;
}
.about-stat:hover { background: #111; }
.about-stat-num {
    font-size: 2.6rem;
    font-weight: 900;
    color: var(--primary);
    line-height: 1;
}
.about-stat-label {
    color: #777;
    font-size: 0.76rem;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-top: 8px;
}

/* MISSION SPLIT */
.mission-split {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    margin-bottom: 70px;
}
.mission-tag {
    color: var(--primary);
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 16px;
}
.mission-split h2 {
    font-size: 2.3rem;
    font-weight: 900;
    color: #fff;
    line-height: 1.15;
    margin: 0 0 20px;
    letter-spacing: -0.5px;
}
.mission-split p {
    color: #999;
    line-height: 1.85;
    margin: 0 0 16px;
    font-size: 0.95rem;
}
.mission-visual {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    aspect-ratio: 4/3;
    background: linear-gradient(135deg, #1a0003, #0a0a0a 60%, #000);
    border: 1px solid rgba(229,9,20,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
}

.mission-visual-bgimg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    background-image: url('<?= BASE_URL ?>/uploads/movies/movie_6a11e5330ccb18.09297610.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.55;
}
.mission-visual::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(229,9,20,0.25), transparent 70%);
    z-index: 1;
}
.mission-icon-big {
    font-size: 7rem;
    position: relative;
    z-index: 1;
    filter: drop-shadow(0 0 50px rgba(229,9,20,0.4));
}

/* FEATURES */
.about-features-head {
    text-align: center;
    margin-bottom: 44px;
}
.about-features-head h2 {
    font-size: 2rem;
    font-weight: 900;
    color: #fff;
    margin: 0 0 6px;
}
.about-features-head p {
    color: #666;
    font-size: 0.92rem;
}
.about-features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 70px;
}
.about-feature-card {
    background: linear-gradient(160deg, #111, #080808);
    border: 1px solid rgba(229,9,20,0.18);
    border-radius: 18px;
    padding: 30px 26px;
    transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
}
.about-feature-card:hover {
    transform: translateY(-6px);
    border-color: rgba(229,9,20,0.55);
    box-shadow: 0 18px 44px rgba(229,9,20,0.15);
}
.about-feature-icon {
    width: 50px;
    height: 50px;
    border-radius: 13px;
    background: rgba(229,9,20,0.1);
    border: 1px solid rgba(229,9,20,0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 18px;
}
.about-feature-card h3 {
    color: #fff;
    font-size: 1.05rem;
    font-weight: 700;
    margin: 0 0 8px;
}
.about-feature-card p {
    color: #888;
    font-size: 0.86rem;
    line-height: 1.7;
    margin: 0;
}

/* TIMELINE / JOURNEY */
.journey-section { margin-bottom: 70px; }
.journey-head {
    text-align: center;
    margin-bottom: 44px;
}
.journey-head h2 {
    font-size: 2rem;
    font-weight: 900;
    color: #fff;
    margin: 0 0 6px;
}
.journey-head p { color: #666; font-size: 0.92rem; }
.journey-flow {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0;
    position: relative;
}
.journey-flow::before {
    content: '';
    position: absolute;
    top: 26px;
    left: 12%;
    right: 12%;
    height: 1px;
    background: repeating-linear-gradient(90deg, rgba(229,9,20,0.3) 0, rgba(229,9,20,0.3) 6px, transparent 6px, transparent 12px);
}
.journey-step { text-align: center; padding: 0 14px; position: relative; z-index: 1; }
.journey-icon-circle {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: linear-gradient(135deg, #e50914, #7f0006);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    margin: 0 auto 16px;
    box-shadow: 0 0 0 6px rgba(229,9,20,0.12);
}
.journey-step h4 { color: #fff; font-size: 0.92rem; font-weight: 700; margin: 0 0 6px; }
.journey-step p { color: #666; font-size: 0.8rem; line-height: 1.6; margin: 0; }

/* TECH STACK */
.tech-section-new {
    border-top: 1px solid rgba(255,255,255,0.05);
    padding-top: 56px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
}
.tech-section-new h2 {
    font-size: 1.9rem;
    font-weight: 900;
    color: #fff;
    margin: 0 0 14px;
}
.tech-section-new > div > p {
    color: #888;
    line-height: 1.8;
    font-size: 0.92rem;
}
.tech-chips-new { display: flex; flex-wrap: wrap; gap: 10px; }
.chip-new {
    padding: 9px 18px;
    border-radius: 999px;
    border: 1px solid rgba(229,9,20,0.3);
    color: #ddd;
    font-size: 0.83rem;
    font-weight: 600;
    background: rgba(229,9,20,0.06);
    letter-spacing: 0.3px;
    transition: 0.2s;
}
.chip-new:hover {
    border-color: var(--primary);
    background: rgba(229,9,20,0.16);
    color: #fff;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .mission-split { grid-template-columns: 1fr; gap: 36px; }
    .about-stats { grid-template-columns: repeat(2, 1fr); }
    .about-features-grid { grid-template-columns: 1fr 1fr; }
    .journey-flow { grid-template-columns: 1fr; gap: 28px; }
    .journey-flow::before { display: none; }
    .tech-section-new { grid-template-columns: 1fr; gap: 30px; }
}
@media (max-width: 580px) {
    .about-features-grid { grid-template-columns: 1fr; }
    .about-hero-new h1 { font-size: 2.5rem; }
}
</style>

<div class="about-page">

    <div class="about-hero-new">
        <div class="about-hero-bg"></div>
        <div class="about-hero-overlay"></div>
        <div class="container">
            <div class="about-eyebrow">🎬 Our Story</div>
            <h1>About <span><?= SITE_NAME ?></span></h1>
            <p>A modern movie ticket booking platform built to take the friction out of going to the cinema — browse, book, and walk in ready.</p>
        </div>
    </div>

    <div class="container">

        <!-- STATS -->
        <div class="about-stats">
            <div class="about-stat">
                <div class="about-stat-num">100+</div>
                <div class="about-stat-label">Movies Listed</div>
            </div>
            <div class="about-stat">
                <div class="about-stat-num">50+</div>
                <div class="about-stat-label">Daily Bookings</div>
            </div>
            <div class="about-stat">
                <div class="about-stat-num">3</div>
                <div class="about-stat-label">Seat Classes</div>
            </div>
            <div class="about-stat">
                <div class="about-stat-num">24/7</div>
                <div class="about-stat-label">Always Open</div>
            </div>
        </div>

        <!-- MISSION -->
        <div class="mission-split">
            <div>
                <div class="mission-tag">What We Do</div>
                <h2>Movie Booking,<br>Made Simple</h2>
                <p><?= SITE_NAME ?> is built to remove the friction from movie-going. No queues, no confusion — just a clean interface that gets you straight to your seat.</p>
                <p>Browse what's showing, pick a showtime, choose your seats on a live visual map, and complete payment in seconds. Your confirmation arrives instantly with a scannable QR ticket.</p>
                <p>From the admin dashboard to the checkout flow, every detail is designed with speed and clarity in mind.</p>
            </div>
            <div class="mission-visual">
                <div class="mission-visual-bgimg"></div>
                <!--div class="mission-icon-big" style="position:relative;z-index:2">🍿</div-->
            </div>
        </div>

        <!-- FEATURES -->
        <div class="about-features-head">
            <h2>Everything You Need</h2>
            <p>One platform, every step of your movie night handled</p>
        </div>
        <div class="about-features-grid">
            <div class="about-feature-card">
                <div class="about-feature-icon">🎟️</div>
                <h3>Easy Booking</h3>
                <p>Book your tickets in just a few steps — select a movie, pick a showtime, choose your seats and pay, all without leaving the page.</p>
            </div>
            <div class="about-feature-card">
                <div class="about-feature-icon">🪑</div>
                <h3>Visual Seat Selection</h3>
                <p>See the entire theatre layout in real time. Available, booked, and selected seats are all visible before you commit.</p>
            </div>
            <div class="about-feature-card">
                <div class="about-feature-icon">⚡</div>
                <h3>Instant Confirmation</h3>
                <p>Complete your payment and get your booking confirmation immediately, complete with a QR ticket ready to scan at the door.</p>
            </div>
            <div class="about-feature-card">
                <div class="about-feature-icon">🎬</div>
                <h3>Rich Movie Listings</h3>
                <p>Browse movies with full details — genre, duration, language and showtimes — so you always know exactly what you're booking.</p>
            </div>
            <div class="about-feature-card">
                <div class="about-feature-icon">🏷️</div>
                <h3>Offers &amp; Deals</h3>
                <p>Exclusive discounts and seasonal promotions available directly on the platform, so you save more on the movies you love.</p>
            </div>
            <div class="about-feature-card">
                <div class="about-feature-icon">🛠️</div>
                <h3>Admin Panel</h3>
                <p>A full management dashboard to add movies, manage showtimes, track bookings and keep the platform running — all in one place.</p>
            </div>
        </div>

        <!-- JOURNEY -->
        <div class="journey-section">
            <div class="journey-head">
                <h2>Your Journey With Us</h2>
                <p>From browsing to walking into the theatre</p>
            </div>
            <div class="journey-flow">
                <div class="journey-step">
                    <div class="journey-icon-circle">🔍</div>
                    <h4>Browse</h4>
                    <p>Explore movies and showtimes that fit your schedule.</p>
                </div>
                <div class="journey-step">
                    <div class="journey-icon-circle">🪑</div>
                    <h4>Select Seats</h4>
                    <p>Pick your favourite seats from a live seating map.</p>
                </div>
                <div class="journey-step">
                    <div class="journey-icon-circle">💳</div>
                    <h4>Pay Securely</h4>
                    <p>Checkout with your preferred payment method.</p>
                </div>
                <div class="journey-step">
                    <div class="journey-icon-circle">🎫</div>
                    <h4>Get Your Ticket</h4>
                    <p>Receive an instant QR ticket — scan and walk in.</p>
                </div>
            </div>
        </div>

        <!-- TECH -->
        <div class="tech-section-new">
            <div>
                <div class="mission-tag">Built With</div>
                <h2>The Tech Behind <?= SITE_NAME ?></h2>
                <p>A clean, server-rendered stack with no unnecessary complexity. PHP handles the backend, MySQL stores the data, and vanilla HTML, CSS and JavaScript keep the frontend fast and accessible on any device.</p>
            </div>
            <div class="tech-chips-new">
                <span class="chip-new">PHP</span>
                <span class="chip-new">MySQL</span>
                <span class="chip-new">HTML5</span>
                <span class="chip-new">CSS3</span>
                <span class="chip-new">JavaScript</span>
                <span class="chip-new">Responsive Design</span>
                <span class="chip-new">Session Auth</span>
                <span class="chip-new">Admin Dashboard</span>
                <span class="chip-new">QR Ticketing</span>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>