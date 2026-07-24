<?php
require_once __DIR__ . '/includes/db.php';
$pageTitle = 'Offers';
include __DIR__ . '/includes/header.php';
?>

<style>
.offers-page { padding: 0 0 80px; }

/* PAGE HERO */
.offers-hero {
    position: relative;
    overflow: hidden;
    padding: 80px 0 70px;
    text-align: center;
    border-bottom: 1px solid rgba(229,9,20,0.15);
    min-height: 360px;
}
.offers-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    background-image: url('<?= BASE_URL ?>/uploads/movies/8ehYxUh5MWE41AeE9gkHE8DKzvB.webp');
    background-size: cover;
    background-position: center 20%;
    background-repeat: no-repeat;
    z-index: 0;
}
.offers-hero-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(180deg, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.88) 60%, #000 100%),
        radial-gradient(ellipse 60% 80% at 50% 0%, rgba(229,9,20,0.25), transparent 60%);
    z-index: 1;
}
.offers-hero > .container {
    position: relative;
    z-index: 2;
}
.offers-hero-eyebrow {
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
.offers-hero h1 {
    font-size: clamp(2.8rem, 6vw, 5.5rem);
    font-weight: 900;
    color: #fff;
    line-height: 1;
    margin: 0 0 16px;
    letter-spacing: -1px;
}
.offers-hero h1 em {
    font-style: normal;
    color: var(--primary);
    position: relative;
}
.offers-hero p {
    color: #888;
    font-size: 1.05rem;
    max-width: 480px;
    margin: 0 auto;
    line-height: 1.7;
}

/* FEATURED OFFER */
.featured-offer {
    margin: 56px 0 48px;
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    border: 1px solid rgba(229,9,20,0.35);
    background: linear-gradient(135deg, #1a0003 0%, #0a0a0a 50%, #001a03 100%);
    padding: 0;
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 320px;
}
.featured-offer::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 320px; height: 320px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(229,9,20,0.18), transparent 70%);
    pointer-events: none;
    z-index: 1;
}
.featured-offer-content {
    padding: 52px 48px;
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.featured-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(229,9,20,0.2);
    border: 1px solid rgba(229,9,20,0.5);
    color: #ff6b6b;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    padding: 5px 12px;
    border-radius: 6px;
    margin-bottom: 20px;
    width: fit-content;
}
.featured-offer-content h2 {
    font-size: 2.4rem;
    font-weight: 900;
    color: #fff;
    margin: 0 0 12px;
    line-height: 1.1;
    letter-spacing: -0.5px;
}
.featured-offer-content p {
    color: #999;
    line-height: 1.75;
    margin: 0 0 28px;
    font-size: 0.95rem;
    max-width: 360px;
}
.offer-code-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.offer-code {
    background: rgba(229,9,20,0.12);
    border: 1.5px dashed rgba(229,9,20,0.5);
    color: #ff6b6b;
    font-family: 'Courier New', monospace;
    font-size: 1rem;
    font-weight: 700;
    letter-spacing: 3px;
    padding: 10px 20px;
    border-radius: 10px;
}
.offer-discount-badge {
    font-size: 2.5rem;
    font-weight: 900;
    color: #fff;
    line-height: 1;
}
.offer-discount-badge small {
    font-size: 1rem;
    color: #777;
    font-weight: 400;
}
.featured-offer-visual {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.featured-offer-visual::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, #0a0a0a 0%, transparent 40%);
    z-index: 1;
}
.featured-big-text {
    position: absolute;
    font-size: 14rem;
    font-weight: 900;
    color: rgba(229,9,20,0.06);
    line-height: 1;
    letter-spacing: -10px;
    user-select: none;
    z-index: 0;
}
.featured-offer-icon {
    font-size: 6rem;
    position: relative;
    z-index: 2;
    filter: drop-shadow(0 0 40px rgba(229,9,20,0.4));
    animation: pulse-icon 3s ease-in-out infinite;
}

@keyframes pulse-icon {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.06); }
}

/* OFFER CARDS GRID */
.offers-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 48px;
}
.offer-card-new {
    background: linear-gradient(160deg, #111 0%, #080808 100%);
    border: 1px solid rgba(229,9,20,0.18);
    border-radius: 20px;
    padding: 0;
    overflow: hidden;
    transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    position: relative;
}
.offer-card-new:hover {
    transform: translateY(-7px);
    border-color: rgba(229,9,20,0.6);
    box-shadow: 0 20px 50px rgba(229,9,20,0.15);
}
.offer-card-top {
    height: 10px;
    background: linear-gradient(90deg, var(--accent-a), var(--accent-b));
}
.offer-card-body {
    padding: 28px 26px;
}
.offer-card-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    margin-bottom: 18px;
    background: rgba(229,9,20,0.1);
    border: 1px solid rgba(229,9,20,0.2);
}
.offer-card-new h3 {
    color: #fff;
    font-size: 1.15rem;
    font-weight: 700;
    margin: 0 0 8px;
}
.offer-card-new p {
    color: #888;
    font-size: 0.88rem;
    line-height: 1.7;
    margin: 0 0 20px;
}
.offer-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}
.offer-pill {
    background: rgba(229,9,20,0.1);
    border: 1px dashed rgba(229,9,20,0.4);
    color: #ff6b6b;
    font-family: 'Courier New', monospace;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 2px;
    padding: 6px 12px;
    border-radius: 6px;
}
.offer-tag {
    font-size: 0.72rem;
    color: #555;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* HOW IT WORKS */
.how-section {
    border-top: 1px solid rgba(255,255,255,0.05);
    padding-top: 56px;
    text-align: center;
}
.how-section h2 {
    font-size: 1.8rem;
    font-weight: 900;
    color: #fff;
    margin: 0 0 6px;
}
.how-section > p {
    color: #666;
    margin: 0 0 40px;
    font-size: 0.9rem;
}
.steps-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0;
    position: relative;
}
.steps-row::before {
    content: '';
    position: absolute;
    top: 28px;
    left: 17%;
    right: 17%;
    height: 1px;
    background: repeating-linear-gradient(90deg, rgba(229,9,20,0.3) 0, rgba(229,9,20,0.3) 6px, transparent 6px, transparent 12px);
}
.step-item {
    padding: 0 20px;
    position: relative;
    z-index: 1;
}
.step-num {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: linear-gradient(135deg, #e50914, #7f0006);
    color: #fff;
    font-size: 1.2rem;
    font-weight: 900;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
    box-shadow: 0 0 0 6px rgba(229,9,20,0.12);
}
.step-item h4 {
    color: #fff;
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0 0 6px;
}
.step-item p {
    color: #666;
    font-size: 0.82rem;
    line-height: 1.6;
    margin: 0;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .featured-offer { grid-template-columns: 1fr; min-height: auto; }
    .featured-offer-visual { display: none; }
    .featured-offer-content { padding: 36px 30px; }
    .offers-grid { grid-template-columns: 1fr 1fr; }
    .steps-row { grid-template-columns: 1fr; gap: 28px; }
    .steps-row::before { display: none; }
}
@media (max-width: 580px) {
    .offers-grid { grid-template-columns: 1fr; }
    .offers-hero h1 { font-size: 2.5rem; }
}
</style>

<div class="offers-page">
    <div class="offers-hero">
        <div class="offers-hero-bg"></div>
        <div class="offers-hero-overlay"></div>
        <div class="container">
            <div class="offers-hero-eyebrow">🔥 Limited Time</div>
            <h1>Exclusive <em>Deals</em> &amp;<br>Special Offers</h1>
            <p>Save more on every booking. From weekend discounts to student specials — there's an offer for everyone.</p>
        </div>
    </div>

    <div class="container">

        <!-- FEATURED OFFER -->
        <div class="featured-offer">
            <div class="featured-offer-content">
                <div class="featured-label">⭐ Featured Deal</div>
                <h2>Early Bird Special — 30% Off</h2>
                <p>Book any movie before 12 noon and save 30% on your tickets. The earlier you plan, the more you save. Valid every day of the week.</p>
                <div class="offer-code-wrap">
                    <span class="offer-discount-badge">30% <small>off</small></span>
                    <div class="offer-code">EARLYBIRD30</div>
                </div>
            </div>
            <div class="featured-offer-visual">
                <div class="featured-big-text">30%</div>
                <div class="featured-offer-icon">🎬</div>
            </div>
        </div>

        <!-- OFFER CARDS -->
        <div class="offers-grid">

            <div class="offer-card-new">
                <div class="offer-card-top" style="--accent-a:#e50914;--accent-b:#ff6b6b"></div>
                <div class="offer-card-body">
                    <div class="offer-card-icon">🏖️</div>
                    <h3>Weekend Deal</h3>
                    <p>Every Saturday and Sunday, grab 15% off on any movie booking. Perfect for a weekend outing with friends or family.</p>
                    <div class="offer-card-footer">
                        <span class="offer-pill">WEEKEND15</span>
                        <span class="offer-tag">15% off</span>
                    </div>
                </div>
            </div>

            <div class="offer-card-new">
                <div class="offer-card-top" style="--accent-a:#185FA5;--accent-b:#378ADD"></div>
                <div class="offer-card-body">
                    <div class="offer-card-icon">🎓</div>
                    <h3>Student Offer</h3>
                    <p>Show your student ID at the counter and enjoy 10% off on selected movie screenings. Valid with any university or school ID.</p>
                    <div class="offer-card-footer">
                        <span class="offer-pill">STUDENT10</span>
                        <span class="offer-tag">10% off</span>
                    </div>
                </div>
            </div>

            <div class="offer-card-new">
                <div class="offer-card-top" style="--accent-a:#1D9E75;--accent-b:#5DCAA5"></div>
                <div class="offer-card-body">
                    <div class="offer-card-icon">👨‍👩‍👧‍👦</div>
                    <h3>Family Combo</h3>
                    <p>Book 4 or more seats in a single transaction and unlock special family pricing. More people, more savings — bring everyone.</p>
                    <div class="offer-card-footer">
                        <span class="offer-pill">FAMILY</span>
                        <span class="offer-tag">Group deal</span>
                    </div>
                </div>
            </div>

            <div class="offer-card-new">
                <div class="offer-card-top" style="--accent-a:#854F0B;--accent-b:#EF9F27"></div>
                <div class="offer-card-body">
                    <div class="offer-card-icon">🎂</div>
                    <h3>Birthday Treat</h3>
                    <p>Celebrating your birthday this month? Use your special birthday code to get 2 tickets for the price of 1 on your big day.</p>
                    <div class="offer-card-footer">
                        <span class="offer-pill">BDAY2FOR1</span>
                        <span class="offer-tag">2 for 1</span>
                    </div>
                </div>
            </div>

            <div class="offer-card-new">
                <div class="offer-card-top" style="--accent-a:#534AB7;--accent-b:#7F77DD"></div>
                <div class="offer-card-body">
                    <div class="offer-card-icon">🌙</div>
                    <h3>Late Night Show</h3>
                    <p>Night owl? All screenings after 9 PM come with a flat 20% discount. Grab your popcorn and enjoy the big screen after dark.</p>
                    <div class="offer-card-footer">
                        <span class="offer-pill">LATENIGHT20</span>
                        <span class="offer-tag">20% off</span>
                    </div>
                </div>
            </div>

            <div class="offer-card-new">
                <div class="offer-card-top" style="--accent-a:#993556;--accent-b:#D4537E"></div>
                <div class="offer-card-body">
                    <div class="offer-card-icon">💳</div>
                    <h3>First Booking</h3>
                    <p>New to MovieVerse? Your very first booking gets a 25% discount automatically applied at checkout. Welcome to the experience.</p>
                    <div class="offer-card-footer">
                        <span class="offer-pill">NEWUSER25</span>
                        <span class="offer-tag">25% off</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- HOW IT WORKS -->
        <div class="how-section">
            <h2>How to redeem</h2>
            <p>Using an offer code takes just seconds during checkout</p>
            <div class="steps-row">
                <div class="step-item">
                    <div class="step-num">1</div>
                    <h4>Pick your movie</h4>
                    <p>Browse the lineup and choose a showtime that works for you.</p>
                </div>
                <div class="step-item">
                    <div class="step-num">2</div>
                    <h4>Select your seats</h4>
                    <p>Choose your favourite seats on the live seating map.</p>
                </div>
                <div class="step-item">
                    <div class="step-num">3</div>
                    <h4>Apply the code</h4>
                    <p>Enter your offer code at payment and your discount is applied instantly.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>