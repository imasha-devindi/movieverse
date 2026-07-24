<?php
require_once __DIR__ . '/../includes/db.php';
requireAdmin();
// Set the page title
$pageTitle = 'Manage Movies';

if (isset($_GET['delete'])) {
    $movieId = (int)$_GET['delete'];

    $movie = db_one(
        "SELECT poster FROM movies WHERE id = ? LIMIT 1",
        "i",
        [$movieId]
    );

    if ($movie) {// Delete the movie if it exists
        db_execute(// Remove the movie from the database
            "DELETE FROM movies WHERE id = ?",
            "i",
            [$movieId]
        );
// Delete the poster image from the uploads folder
        if (!empty($movie['poster'])) {
            $posterPath = __DIR__ . '/../uploads/movies/' . $movie['poster'];

            if (is_file($posterPath)) {
                unlink($posterPath);
            }
        }

        $_SESSION['flash'] = 'Movie deleted successfully.';
    }
// Redirect back to the Manage Movies page
    redirect(BASE_URL . '/admin/movies.php');
}
// Retrieve all movies with their total number of showtimes
$movies = db_all("
    SELECT 
        m.*,
        (SELECT COUNT(*) FROM showtimes s WHERE s.movie_id = m.id) AS show_count
    FROM movies m
    ORDER BY m.id DESC
");

include __DIR__ . '/../includes/admin_header.php';
?>

<section class="section">
    <div class="section-head">
        <h1>Manage Movies</h1>
        <a href="<?= BASE_URL ?>/admin/add-movie.php" class="btn">Add Movie</a>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Poster</th>
                    <th>Title</th>
                    <th>Genre</th>
                    <th>Status</th>
                    <th>Showtimes</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <!-- Display a message if no movies are available -->
                <?php if (empty($movies)): ?>
                    <tr>
                        <td colspan="6">No movies found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($movies as $movie): ?><!-- Display all movies -->
                        <tr>
                            <td>
                             <!-- Movie poster -->
                                <img class="poster-thumb" src="<?= h(posterUrl($movie['poster'])) ?>" alt="<?= h($movie['title']) ?>">
                            </td>
                            <td><?= h($movie['title']) ?></td><!-- Movie title -->
                            <td><?= h($movie['genre']) ?></td>
                            <td><?= h(str_replace('_', ' ', ucfirst($movie['status']))) ?></td>
                            <td><?= (int)$movie['show_count'] ?></td>
                            <td>
                                <a class="btn btn-small" href="<?= BASE_URL ?>/admin/edit-movie.php?id=<?= (int)$movie['id'] ?>">Edit</a>

                                <a class="btn btn-small btn-danger"
                                   onclick="return confirm('Delete this movie?')"
                                   href="<?= BASE_URL ?>/admin/movies.php?delete=<?= (int)$movie['id'] ?>">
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