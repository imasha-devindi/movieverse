<?php
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Movies';

// Get search and filter values from URL
$q      = trim($_GET['q']      ?? '');
$status = trim($_GET['status'] ?? '');
// Base query: get all active movies

$sql    = "SELECT * FROM movies WHERE status <> 'inactive'";
$types  = '';
$params = [];

if ($q !== '') {
    $search   = '%' . $q . '%';
    $sql     .= " AND (title LIKE ? OR genre LIKE ? OR language LIKE ?)";
    $types   .= 'sss';
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
}

if (in_array($status, ['now_showing', 'upcoming'], true)) {
    $sql     .= " AND status = ?";
    $types   .= 's';
    $params[] = $status;
}

$sql .= " ORDER BY release_date DESC, id DESC";

$movies = db_all($sql, $types, $params);

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h1>Movies</h1>
        </div>

        <form method="GET" class="filters">
            <input type="text" name="q" placeholder="Search by title, genre or language" value="<?= h($q) ?>">

            <select name="status">
                <option value="">All Movies</option>
                <option value="now_showing" <?= $status === 'now_showing' ? 'selected' : '' ?>>Now Showing</option>
                <option value="upcoming"    <?= $status === 'upcoming'    ? 'selected' : '' ?>>Upcoming</option>
            </select>

            <button class="btn" type="submit">Filter</button>
        </form>

        <?php if (empty($movies)): ?>
            <div class="empty">No movies found.</div>
        <?php else: ?>
            <div class="movie-grid">
                <?php foreach ($movies as $movie): ?>
                    <div class="movie-card">
                        <img src="<?= h(posterUrl($movie['poster'])) ?>" alt="<?= h($movie['title']) ?>">

                        <div class="movie-body">
                            <h3><?= h($movie['title']) ?></h3>

                            <div class="movie-meta">
                                <span><?= h($movie['genre']) ?></span>
                                <span><?= h($movie['language']) ?></span>
                            </div>

                            <div class="movie-meta">
                                <span><?= (int)$movie['duration'] ?> min</span>
                                <span>⭐ <?= number_format((float)$movie['rating'], 1) ?></span>
                            </div>

                            <p><?= h(substr($movie['description'] ?? '', 0, 120)) ?>...</p>

                            <?php if ($movie['status'] === 'now_showing'): ?>
                                <a href="<?= BASE_URL ?>/seat-selection.php?movie_id=<?= (int)$movie['id'] ?>" class="btn">Book Now</a>
                            <?php else: ?>
                                <span class="btn btn-muted">Coming Soon</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>