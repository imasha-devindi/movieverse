<?php
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Home';

$movies = db_all("
    SELECT * FROM movies
    WHERE status = 'now_showing'
    ORDER BY release_date DESC, id DESC
    LIMIT 6
");

$upcoming = db_all("
    SELECT * FROM movies
    WHERE status = 'upcoming'
    ORDER BY release_date ASC
    LIMIT 3
");

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-new">
    <div class="hero-bg-slider">
        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=1600&q=80')"></div>
        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1600&q=80')"></div>
        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1542204165-65bf26472b9b?auto=format&fit=crop&w=1600&q=80')"></div>
        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1574267432553-4b4628081c31?auto=format&fit=crop&w=1600&q=80')"></div>
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-particles">
        <?php for ($i = 0; $i < 18; $i++): ?>
            <span class="particle" style="--x:<?= rand(0,100) ?>%;--d:<?= rand(2,7) ?>s;--s:<?= rand(2,5) ?>px;--del:<?= rand(0,5) ?>s"></span>
        <?php endfor; ?>
    </div>
    <div class="hero-content-new container">
        <div class="hero-badge">🎬 Now Showing</div>
        <h1 class="hero-title">
            Experience Cinema<br>
            <span class="hero-title-accent">Like Never Before</span>
        </h1>
        <p class="hero-sub">Book your seats instantly. Choose your showtime. Enjoy the magic.</p>
        <form action="<?= BASE_URL ?>/movies.php" method="GET" class="hero-search">
            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" name="q" placeholder="Search for a movie...">
                <button type="submit" class="btn">Search</button>
            </div>
        </form>
        <div class="hero-stats">
            <div class="hero-stat"><span><?= count($movies) ?>+</span><small>Now Showing</small></div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat"><span>64</span><small>Seats Per Show</small></div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat"><span>HD</span><small>Quality</small></div>
        </div>
    </div>
    <div class="hero-scroll-hint">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>

<!-- Now Showing -->
<section class="section section-dark">
    <div class="container">
        <div class="section-head-new">
            <div>
                <span class="section-tag">On Screen</span>
                <h2 class="section-title">Now Showing</h2>
            </div>
            <a href="<?= BASE_URL ?>/movies.php" class="link-arrow">View All <span>→</span></a>
        </div>

        <?php if (empty($movies)): ?>
            <div class="empty">No movies available right now.</div>
        <?php else: ?>
            <div class="movie-grid">
                <?php foreach ($movies as $movie): ?>
                    <div class="movie-card">
                        <div class="movie-card-img-wrap">
                            <img src="<?= h(posterUrl($movie['poster'])) ?>" alt="<?= h($movie['title']) ?>">
                            <div class="movie-card-overlay">
                                <a href="<?= BASE_URL ?>/seat-selection.php?movie_id=<?= (int)$movie['id'] ?>" class="btn overlay-btn">Book Now</a>
                            </div>
                            <span class="movie-rating-badge">⭐ <?= number_format((float)$movie['rating'], 1) ?></span>
                        </div>
                        <div class="movie-body">
                            <h3><?= h($movie['title']) ?></h3>
                            <div class="movie-meta">
                                <span><?= h($movie['genre']) ?></span>
                                <span><?= (int)$movie['duration'] ?> min</span>
                            </div>
                            <p><?= h(substr($movie['description'] ?? '', 0, 90)) ?>...</p>
                            <a href="<?= BASE_URL ?>/seat-selection.php?movie_id=<?= (int)$movie['id'] ?>" class="btn full">Book Now</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Cinema Feature Banner -->
<section class="cinema-banner">
    <div class="cinema-banner-bg" style="background-image: url('https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=1600&q=80')"></div>
    <div class="cinema-banner-overlay"></div>
    <div class="container cinema-banner-content">
        <h2>The Ultimate Cinema Experience</h2>
        <p>Dolby Surround Sound · 4K Projection · Premium Seating</p>
        <a href="<?= BASE_URL ?>/movies.php" class="btn">Browse Movies</a>
    </div>
</section>

<!-- Coming Soon -->
<section class="section section-dark">
    <div class="container">
        <div class="section-head-new">
            <div>
                <span class="section-tag">Coming Up</span>
                <h2 class="section-title">Coming Soon</h2>
            </div>
        </div>

        <?php if (empty($upcoming)): ?>
            <div class="empty">No upcoming movies.</div>
        <?php else: ?>
            <div class="upcoming-grid">
                <?php foreach ($upcoming as $movie): ?>
                    <div class="upcoming-card">
                        <div class="upcoming-img-wrap">
                            <img src="<?= h(posterUrl($movie['poster'])) ?>" alt="<?= h($movie['title']) ?>">
                            <div class="upcoming-label">Coming Soon</div>
                        </div>
                        <div class="upcoming-body">
                            <h3><?= h($movie['title']) ?></h3>
                            <div class="movie-meta">
                                <span><?= h($movie['genre']) ?></span>
                                <span><?= h($movie['language']) ?></span>
                            </div>
                            <p class="release-date">🗓 <?= h(date('M d, Y', strtotime($movie['release_date']))) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🎟️</div>
                <h3>Easy Booking</h3>
                <p>Book your tickets in just a few clicks, anytime anywhere.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💺</div>
                <h3>Seat Selection</h3>
                <p>Choose your favourite seats with our visual seat map.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Secure Payment</h3>
                <p>Safe and fast payment methods available for all users.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📧</div>
                <h3>Instant Confirmation</h3>
                <p>Get your booking confirmation instantly after payment.</p>
            </div>
        </div>
    </div>
</section>

<style>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;600;700&display=swap');

/* Hero New */
.hero-new {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
}

.hero-bg-slider {
    position: absolute;
    inset: 0;
    z-index: 0;
}

.hero-slide {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    opacity: 0;
    animation: slideShow 20s infinite;
    transform: scale(1.08);
    transition: transform 8s ease;
}

.hero-slide:nth-child(1) { animation-delay: 0s; }
.hero-slide:nth-child(2) { animation-delay: 5s; }
.hero-slide:nth-child(3) { animation-delay: 10s; }
.hero-slide:nth-child(4) { animation-delay: 15s; }

@keyframes slideShow {
    0%, 100% { opacity: 0; transform: scale(1.08); }
    5%, 20%  { opacity: 1; transform: scale(1); }
    25%      { opacity: 0; transform: scale(1.08); }
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        135deg,
        rgba(0,0,0,0.92) 0%,
        rgba(0,0,0,0.7) 50%,
        rgba(229,9,20,0.15) 100%
    );
    z-index: 1;
}

.hero-particles {
    position: absolute;
    inset: 0;
    z-index: 2;
    pointer-events: none;
}

.particle {
    position: absolute;
    left: var(--x);
    bottom: -10px;
    width: var(--s);
    height: var(--s);
    background: rgba(229,9,20,0.6);
    border-radius: 50%;
    animation: floatUp var(--d) ease-in var(--del) infinite;
}

@keyframes floatUp {
    0%   { transform: translateY(0) scale(1); opacity: 0.8; }
    100% { transform: translateY(-100vh) scale(0); opacity: 0; }
}

.hero-content-new {
    position: relative;
    z-index: 3;
    padding: 120px 0 80px;
    max-width: 780px;
}

.hero-badge {
    display: inline-block;
    background: rgba(229,9,20,0.2);
    border: 1px solid rgba(229,9,20,0.5);
    color: #ff6b6b;
    padding: 6px 16px;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 20px;
    animation: fadeUp 0.6s ease both;
}

.hero-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(3.5rem, 8vw, 7rem);
    line-height: 1;
    color: #fff;
    margin: 0 0 8px;
    letter-spacing: 2px;
    animation: fadeUp 0.6s ease 0.1s both;
}

.hero-title-accent {
    color: var(--primary);
    -webkit-text-stroke: 1px rgba(229,9,20,0.4);
}

.hero-sub {
    color: #aaa;
    font-size: 1.15rem;
    margin: 16px 0 32px;
    animation: fadeUp 0.6s ease 0.2s both;
    font-family: 'DM Sans', sans-serif;
}

.hero-search {
    animation: fadeUp 0.6s ease 0.3s both;
    margin-bottom: 40px;
}

.search-wrap {
    display: flex;
    align-items: center;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(229,9,20,0.3);
    border-radius: 14px;
    padding: 6px 6px 6px 16px;
    gap: 10px;
    max-width: 520px;
    backdrop-filter: blur(10px);
}

.search-icon { font-size: 1.1rem; }

.search-wrap input {
    flex: 1;
    background: transparent;
    border: none;
    color: #fff;
    font-size: 1rem;
    padding: 8px 0;
    outline: none;
    font-family: 'DM Sans', sans-serif;
}

.search-wrap input::placeholder { color: #666; }

.hero-stats {
    display: flex;
    align-items: center;
    gap: 24px;
    animation: fadeUp 0.6s ease 0.4s both;
}

.hero-stat span {
    display: block;
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2rem;
    color: var(--primary);
    line-height: 1;
}

.hero-stat small {
    color: #888;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-stat-divider {
    width: 1px;
    height: 40px;
    background: rgba(229,9,20,0.3);
}

.hero-scroll-hint {
    position: absolute;
    bottom: 30px;
    right: 50px;
    z-index: 3;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: #555;
    font-size: 0.75rem;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.scroll-line {
    width: 1px;
    height: 50px;
    background: linear-gradient(to bottom, rgba(229,9,20,0.6), transparent);
    animation: scrollPulse 2s ease infinite;
}

@keyframes scrollPulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Section styles */
.section-dark { background: var(--bg); }

.section-head-new {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 28px;
}

.section-tag {
    display: block;
    color: var(--primary);
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.section-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2.5rem;
    color: #fff;
    margin: 0;
    letter-spacing: 1px;
}

.link-arrow {
    color: var(--primary);
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: gap 0.2s ease;
}

.link-arrow:hover { gap: 10px; color: var(--primary-light); }

/* Movie card overlay */
.movie-card-img-wrap {
    position: relative;
    overflow: hidden;
}

.movie-card-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: 0.3s ease;
}

.movie-card:hover .movie-card-overlay { opacity: 1; }

.movie-rating-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0,0,0,0.8);
    color: #ffd700;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 700;
    border: 1px solid rgba(255,215,0,0.3);
}

/* Cinema Banner */
.cinema-banner {
    position: relative;
    padding: 100px 0;
    text-align: center;
    overflow: hidden;
}

.cinema-banner-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}

.cinema-banner-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(0,0,0,0.88), rgba(229,9,20,0.25));
}

.cinema-banner-content {
    position: relative;
    z-index: 2;
}

.cinema-banner-content h2 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(2.5rem, 5vw, 4.5rem);
    color: #fff;
    margin: 0 0 12px;
    letter-spacing: 2px;
}

.cinema-banner-content p {
    color: #bbb;
    font-size: 1.1rem;
    margin: 0 0 28px;
    letter-spacing: 2px;
}

/* Upcoming Grid */
.upcoming-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

.upcoming-card {
    background: linear-gradient(180deg, #111, #050505);
    border: 1px solid rgba(229,9,20,0.2);
    border-radius: 18px;
    overflow: hidden;
    transition: 0.3s ease;
}

.upcoming-card:hover {
    transform: translateY(-5px);
    border-color: var(--primary);
    box-shadow: 0 15px 35px rgba(229,9,20,0.2);
}

.upcoming-img-wrap {
    position: relative;
}

.upcoming-img-wrap img {
    width: 100%;
    height: 320px;
    object-fit: cover;
    display: block;
    filter: brightness(0.8);
}

.upcoming-label {
    position: absolute;
    top: 14px;
    left: 14px;
    background: rgba(229,9,20,0.85);
    color: #fff;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.upcoming-body {
    padding: 18px;
}

.upcoming-body h3 {
    color: #fff;
    margin: 0 0 10px;
    font-family: 'DM Sans', sans-serif;
}

.release-date {
    color: var(--primary);
    font-weight: 700;
    margin-top: 10px;
    font-size: 0.95rem;
}

/* Features */
.features-section {
    padding: 70px 0;
    background: linear-gradient(180deg, #050505, #000);
    border-top: 1px solid rgba(229,9,20,0.15);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
}

.feature-card {
    background: linear-gradient(180deg, #111, #070707);
    border: 1px solid rgba(229,9,20,0.2);
    border-radius: 18px;
    padding: 28px 22px;
    text-align: center;
    transition: 0.3s ease;
}

.feature-card:hover {
    border-color: var(--primary);
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(229,9,20,0.2);
}

.feature-icon {
    font-size: 2.5rem;
    margin-bottom: 14px;
}

.feature-card h3 {
    color: #fff;
    margin: 0 0 10px;
    font-family: 'DM Sans', sans-serif;
}

.feature-card p {
    color: var(--muted);
    font-size: 0.92rem;
    line-height: 1.6;
    margin: 0;
}

/* Responsive */
@media (max-width: 900px) {
    .upcoming-grid,
    .features-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .hero-scroll-hint { display: none; }
    .cinema-banner-bg { background-attachment: scroll; }
}

@media (max-width: 480px) {
    .upcoming-grid,
    .features-grid {
        grid-template-columns: 1fr;
    }
    .hero-stats { gap: 16px; }
    .hero-title { font-size: 3rem; }
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>