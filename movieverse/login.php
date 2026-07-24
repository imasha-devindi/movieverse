<?php
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Login';

// If someone is already logged in, don't show the login page again - send them home
if (isLoggedIn()) {
    redirect(BASE_URL . '/index.php');
}

$error = '';

// This runs only when the user submits the login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } else {
        // Look for a user with this email in the database
        $user = db_one(
            "SELECT * FROM users WHERE email = ? LIMIT 1",
            "s",
            [$email]
        );

        // Check if the user exists AND the password they typed matches the saved (hashed) password
        if ($user && password_verify($password, $user['password'])) {

            // Create a fresh session ID for extra safety after logging in
            session_regenerate_id(true);

            // Save the user's info in the session so other pages know who is logged in
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = strtolower(trim($user['role']));

            // If the user was trying to visit a page before being asked to log in,
            // send them back to that page now
            $redirectTo = $_SESSION['redirect_after_login'] ?? null;
            unset($_SESSION['redirect_after_login']);

            if ($redirectTo) {
                redirect($redirectTo);
            }

            // Admins go to the admin dashboard, normal users go to the homepage
            if ($user['role'] === 'admin') {
                redirect(BASE_URL . '/admin/index.php');
            }

            redirect(BASE_URL . '/index.php');
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="auth-section">
    <form method="POST" class="form-card auth-card">
        <h1>Login</h1>

        <?php if ($error): ?>
            <div class="error-box"><?= h($error) ?></div>
        <?php endif; ?>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button class="btn full" type="submit">Login</button>

        <p class="form-note">
            No account?
            <a href="<?= BASE_URL ?>/register.php">Register here</a>
        </p>

        <p class="form-note small">
            Admin: admin@movieverse.com / password
        </p>
    </form>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>