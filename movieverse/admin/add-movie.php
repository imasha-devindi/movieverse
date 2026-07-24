<?php
require_once __DIR__ . '/../includes/db.php';      /*include database & admin protection*/
requireAdmin();

$pageTitle = 'Add Movie';

$errors = [];

$values = [
    'title' => '',
    'genre' => '',                                             /*default form values*/
    'duration' => '',
    'language' => '',
    'rating' => '',
    'description' => '',
    'release_date' => date('Y-m-d'),
    'status' => 'now_showing',
    'show_start_date' => date('Y-m-d'),
    'days' => 3,
    'show_times' => '10:30,14:30,18:30',
    'price' => '1000',
    'total_seats' => 64
];
// This runs when the admin submits the "Add Movie" form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {                  /*Check form submission*/
    foreach ($values as $key => $default) {                   /*get form data*/
        $values[$key] = trim($_POST[$key] ?? $default);
    }
 // Store form data into variables
    $title = $values['title'];
    $genre = $values['genre'];
    $duration = (int)$values['duration'];
    $language = $values['language'];
    $rating = (float)$values['rating'];                  
    $description = $values['description'];
    $releaseDate = $values['release_date'] ?: date('Y-m-d');
    $status = in_array($values['status'], ['now_showing', 'upcoming', 'inactive'], true) ? $values['status'] : 'now_showing';
    $showStart = $values['show_start_date'] ?: date('Y-m-d');
    $days = max(1, (int)$values['days']);
    $price = max(0, (float)$values['price']);
    $totalSeats = max(1, (int)$values['total_seats']);

    if ($title === '') {
        $errors[] = 'Title is required.';
    }

    if ($genre === '') {
        $errors[] = 'Genre is required.';
    }                                                            /* Checks whether inputs are valid.*/

    if ($duration <= 0) {
        $errors[] = 'Duration must be valid.';
    }

    if ($language === '') {
        $errors[] = 'Language is required.';
    }

    $validTimes = [];

    foreach (explode(',', $values['show_times']) as $time) {
        $time = trim($time);

        if ($time === '') {
            continue;
        }

        $timestamp = strtotime($time);

        if ($timestamp === false) {
            $errors[] = 'Invalid show time: ' . $time;
        } else {
            $validTimes[] = date('H:i:s', $timestamp);
        }
    }
// Remove any duplicate times (e.g. if admin typed the same time twice)
    $validTimes = array_values(array_unique($validTimes));           /*Remove Duplicate Times */                     

    if (empty($validTimes)) {
        $errors[] = 'Please add at least one show time.';
    }

    $posterName = null;
// Check if there are no validation errors and a poster file has been selected
    if (empty($errors) && !empty($_FILES['poster']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
 // Get the uploaded file's extension and convert it to lowercase
        $ext = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            $errors[] = 'Poster must be JPG, PNG or WEBP.';
        } else {
            $uploadDir = __DIR__ . '/../uploads/movies/';
// Create the directory if it does not exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
 // Generate a unique file name for the uploaded poster
            $posterName = uniqid('movie_', true) . '.' . $ext;
            $target = $uploadDir . $posterName;
 // Move the uploaded file to the target directory
            if (!move_uploaded_file($_FILES['poster']['tmp_name'], $target)) {
                $errors[] = 'Poster upload failed.';
            }
        }
    }

    if (empty($errors)) {
        $transactionStarted = false;

        try {
            mysqli_begin_transaction($conn);// Start a database transaction
            $transactionStarted = true;
            // Insert movie details into the movies table
            db_execute(
                "INSERT INTO movies
                 (title, genre, duration, language, rating, description, poster, release_date, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                "ssisdssss",
                [
                    $title,
                    $genre,
                    $duration,
                    $language,
                    $rating,
                    $description,
                    $posterName,
                    $releaseDate,
                    $status
                ]
            );

            $movieId = mysqli_insert_id($conn);
// Create showtimes for the specified number of days
            for ($i = 0; $i < $days; $i++) {
                $showDate = date('Y-m-d', strtotime($showStart . " +$i days"));

                foreach ($validTimes as $showTime) {
                    db_execute(// Insert each showtime into the database
                        "INSERT INTO showtimes
                         (movie_id, show_date, show_time, price, total_seats)              /*insert showtime*/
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
                }
            }

            mysqli_commit($conn);

            $_SESSION['flash'] = 'Movie added successfully.';
            redirect(BASE_URL . '/admin/movies.php');

        } catch (Exception $e) {
            if ($transactionStarted) {
                mysqli_rollback($conn);
            }

            if ($posterName) {
                $posterPath = __DIR__ . '/../uploads/movies/' . $posterName;

                if (is_file($posterPath)) {
                    unlink($posterPath);
                }
            }

            $errors[] = 'Could not add movie.';
        }
    }
}

include __DIR__ . '/../includes/admin_header.php';
?>

<section class="section">
    <div class="section-head">
        <h1>Add Movie</h1>
        <a href="<?= BASE_URL ?>/admin/movies.php" class="btn btn-secondary">Back</a>
    </div>
<!-- Display validation errors if any -->
    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <?php foreach ($errors as $error): ?>
                <p><?= h($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="form-card">
        <div class="two-col">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required value="<?= h($values['title']) ?>">
            </div>

            <div class="form-group">
                <label>Genre</label>
                <input type="text" name="genre" required value="<?= h($values['genre']) ?>">
            </div>
        </div>

        <div class="two-col">
            <div class="form-group">
                <label>Duration Minutes</label>
                <input type="number" name="duration" required value="<?= h($values['duration']) ?>">
            </div>

            <div class="form-group">
                <label>Language</label>
                <input type="text" name="language" required value="<?= h($values['language']) ?>">
            </div>
        </div>

        <div class="two-col">
            <div class="form-group">
                <label>Rating</label>
                <input type="number" step="0.1" max="10" min="0" name="rating" value="<?= h($values['rating']) ?>">
            </div>

            <div class="form-group">
                <label>Release Date</label>
                <input type="date" name="release_date" value="<?= h($values['release_date']) ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5"><?= h($values['description']) ?></textarea>
        </div>

        <div class="two-col">
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="now_showing" <?= $values['status'] === 'now_showing' ? 'selected' : '' ?>>Now Showing</option>
                    <option value="upcoming" <?= $values['status'] === 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
                    <option value="inactive" <?= $values['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <div class="form-group">
                <label>Poster</label>
                <input type="file" name="poster" accept="image/*">
            </div>
        </div>

        <h2>Showtime Setup</h2>

        <div class="two-col">
            <div class="form-group">
                <label>Start Date</label>
                <input type="date" name="show_start_date" value="<?= h($values['show_start_date']) ?>">
            </div>

            <div class="form-group">
                <label>Number of Days</label>
                <input type="number" name="days" min="1" value="<?= h($values['days']) ?>">
            </div>
        </div>

        <div class="two-col">
            <div class="form-group">
                <label>Show Times</label>
                <input type="text" name="show_times" value="<?= h($values['show_times']) ?>">
                <small>Example: 10:30,14:30,18:30</small>
            </div>

            <div class="form-group">
                <label>Ticket Price</label>
                <input type="number" step="0.01" name="price" value="<?= h($values['price']) ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Total Seats</label>
            <input type="number" name="total_seats" value="<?= h($values['total_seats']) ?>">
        </div>

        <button class="btn full" type="submit">Add Movie</button>
    </form>
</section>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>