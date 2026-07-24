<?php
require_once __DIR__ . '/../includes/db.php';
requireAdmin();

$pageTitle = 'Edit Movie';

$movieId = (int)($_GET['id'] ?? 0);

if ($movieId <= 0) {
    $_SESSION['flash'] = 'Invalid movie.';
    redirect(BASE_URL . '/admin/movies.php');
}

if (isset($_GET['delete_showtime'])) {
    $showtimeId = (int)$_GET['delete_showtime'];

    db_execute(
        "DELETE FROM showtimes WHERE id = ? AND movie_id = ?",
        "ii",
        [$showtimeId, $movieId]
    );

    $_SESSION['flash'] = 'Showtime deleted.';
    redirect(BASE_URL . '/admin/edit-movie.php?id=' . $movieId);
}

$movie = db_one(
    "SELECT * FROM movies WHERE id = ? LIMIT 1",
    "i",
    [$movieId]
);

if (!$movie) {
    $_SESSION['flash'] = 'Movie not found.';
    redirect(BASE_URL . '/admin/movies.php');
}

$errors = [];
$showtimeErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? '';

    if ($formType === 'movie') {
        $title = trim($_POST['title'] ?? '');
        $genre = trim($_POST['genre'] ?? '');
        $duration = (int)($_POST['duration'] ?? 0);
        $language = trim($_POST['language'] ?? '');
        $rating = (float)($_POST['rating'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $releaseDate = $_POST['release_date'] ?: date('Y-m-d');
        $status = in_array($_POST['status'] ?? '', ['now_showing', 'upcoming', 'inactive'], true)
            ? $_POST['status']
            : 'now_showing';

        if ($title === '') {
            $errors[] = 'Title is required.';
        }

        if ($genre === '') {
            $errors[] = 'Genre is required.';
        }

        if ($duration <= 0) {
            $errors[] = 'Duration must be valid.';
        }

        if ($language === '') {
            $errors[] = 'Language is required.';
        }

        $newPoster = null;

        if (empty($errors) && !empty($_FILES['poster']['name'])) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed, true)) {
                $errors[] = 'Poster must be JPG, PNG or WEBP.';
            } else {
                $uploadDir = __DIR__ . '/../uploads/movies/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $newPoster = uniqid('movie_', true) . '.' . $ext;
                $target = $uploadDir . $newPoster;

                if (!move_uploaded_file($_FILES['poster']['tmp_name'], $target)) {
                    $errors[] = 'Poster upload failed.';
                    $newPoster = null;
                }
            }
        }

        if (empty($errors)) {
            $posterToSave = $newPoster ?: $movie['poster'];

            db_execute(
                "UPDATE movies 
                 SET title = ?, genre = ?, duration = ?, language = ?, rating = ?, 
                     description = ?, poster = ?, release_date = ?, status = ?
                 WHERE id = ?",
                "ssisdssssi",
                [
                    $title,
                    $genre,
                    $duration,
                    $language,
                    $rating,
                    $description,
                    $posterToSave,
                    $releaseDate,
                    $status,
                    $movieId
                ]
            );

            if ($newPoster && !empty($movie['poster'])) {
                $oldPoster = __DIR__ . '/../uploads/movies/' . $movie['poster'];

                if (is_file($oldPoster)) {
                    unlink($oldPoster);
                }
            }

            $_SESSION['flash'] = 'Movie updated successfully.';
            redirect(BASE_URL . '/admin/edit-movie.php?id=' . $movieId);
        }

        $movie = array_merge($movie, [
            'title' => $title,
            'genre' => $genre,
            'duration' => $duration,
            'language' => $language,
            'rating' => $rating,
            'description' => $description,
            'release_date' => $releaseDate,
            'status' => $status
        ]);
    }

    if ($formType === 'showtime') {
        $showDate = trim($_POST['show_date'] ?? '');
        $showTimeInput = trim($_POST['show_time'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $totalSeats = (int)($_POST['total_seats'] ?? 64);

        if ($showDate === '') {
            $showtimeErrors[] = 'Show date is required.';
        }

        $showTime = '';
        $timestamp = strtotime($showTimeInput);

        if ($timestamp === false || $showTimeInput === '') {
            $showtimeErrors[] = 'Valid show time is required.';
        } else {
            $showTime = date('H:i:s', $timestamp);
        }

        if ($price <= 0) {
            $showtimeErrors[] = 'Price must be valid.';
        }

        if ($totalSeats <= 0) {
            $showtimeErrors[] = 'Total seats must be valid.';
        }

        if (empty($showtimeErrors)) {
            try {
                db_execute(
                    "INSERT INTO showtimes
                     (movie_id, show_date, show_time, price, total_seats)
                     VALUES (?, ?, ?, ?, ?)",
                    "issdi",
                    [
                        $movieId,
                        $showDate,
                        $showTime,
                        $price,
                        $totalSeats
                    ]
                );

                $_SESSION['flash'] = 'Showtime added successfully.';
                redirect(BASE_URL . '/admin/edit-movie.php?id=' . $movieId);

            } catch (Exception $e) {
                $showtimeErrors[] = 'Showtime already exists or could not be added.';
            }
        }
    }
}

$showtimes = db_all(
    "SELECT * FROM showtimes
     WHERE movie_id = ?
     ORDER BY show_date ASC, show_time ASC",
    "i",
    [$movieId]
);

include __DIR__ . '/../includes/admin_header.php';
?>

<section class="section">
    <div class="section-head">
        <h1>Edit Movie</h1>
        <a href="<?= BASE_URL ?>/admin/movies.php" class="btn btn-secondary">Back</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <?php foreach ($errors as $error): ?>
                <p><?= h($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="form-card">
        <input type="hidden" name="form_type" value="movie">

        <div class="two-col">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required value="<?= h($movie['title']) ?>">
            </div>

            <div class="form-group">
                <label>Genre</label>
                <input type="text" name="genre" required value="<?= h($movie['genre']) ?>">
            </div>
        </div>

        <div class="two-col">
            <div class="form-group">
                <label>Duration Minutes</label>
                <input type="number" name="duration" required value="<?= h($movie['duration']) ?>">
            </div>

            <div class="form-group">
                <label>Language</label>
                <input type="text" name="language" required value="<?= h($movie['language']) ?>">
            </div>
        </div>

        <div class="two-col">
            <div class="form-group">
                <label>Rating</label>
                <input type="number" step="0.1" max="10" min="0" name="rating" value="<?= h($movie['rating']) ?>">
            </div>

            <div class="form-group">
                <label>Release Date</label>
                <input type="date" name="release_date" value="<?= h($movie['release_date']) ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5"><?= h($movie['description']) ?></textarea>
        </div>

        <div class="two-col">
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="now_showing" <?= $movie['status'] === 'now_showing' ? 'selected' : '' ?>>Now Showing</option>
                    <option value="upcoming" <?= $movie['status'] === 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
                    <option value="inactive" <?= $movie['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <div class="form-group">
                <label>Change Poster</label>
                <input type="file" name="poster" accept="image/*">
            </div>
        </div>

        <?php if (!empty($movie['poster'])): ?>
            <p>Current Poster:</p>
            <img class="poster-preview" src="<?= h(posterUrl($movie['poster'])) ?>" alt="<?= h($movie['title']) ?>">
        <?php endif; ?>

        <button class="btn full" type="submit">Update Movie</button>
    </form>

    <div class="section-head">
        <h2>Showtimes</h2>
    </div>

    <?php if (!empty($showtimeErrors)): ?>
        <div class="error-box">
            <?php foreach ($showtimeErrors as $error): ?>
                <p><?= h($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="form-card">
        <input type="hidden" name="form_type" value="showtime">

        <div class="two-col">
            <div class="form-group">
                <label>Show Date</label>
                <input type="date" name="show_date" required>
            </div>

            <div class="form-group">
                <label>Show Time</label>
                <input type="time" name="show_time" required>
            </div>
        </div>

        <div class="two-col">
            <div class="form-group">
                <label>Price</label>
                <input type="number" step="0.01" name="price" required>
            </div>

            <div class="form-group">
                <label>Total Seats</label>
                <input type="number" name="total_seats" value="64" required>
            </div>
        </div>

        <button class="btn" type="submit">Add Showtime</button>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Price</th>
                    <th>Total Seats</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($showtimes)): ?>
                    <tr>
                        <td colspan="5">No showtimes found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($showtimes as $showtime): ?>
                        <tr>
                            <td><?= h(date('M d, Y', strtotime($showtime['show_date']))) ?></td>
                            <td><?= h(date('h:i A', strtotime($showtime['show_time']))) ?></td>
                            <td><?= money($showtime['price']) ?></td>
                            <td><?= (int)$showtime['total_seats'] ?></td>
                            <td>
                                <a class="btn btn-small btn-danger"
                                   onclick="return confirm('Delete this showtime?')"
                                   href="<?= BASE_URL ?>/admin/edit-movie.php?id=<?= $movieId ?>&delete_showtime=<?= (int)$showtime['id'] ?>">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>