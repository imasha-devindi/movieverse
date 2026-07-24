<?php
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Register';

if (isLoggedIn()) {
    redirect(BASE_URL . '/index.php');
}

$errors = [];
// This runs when the user submits the registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
// Checks the email is in a proper email format (e.g. name@example.com
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {// Check if this email is already registered
        $exists = db_one(
            "SELECT id FROM users WHERE email = ? LIMIT 1",
            "s",
            [$email]
        );

        if ($exists) {
            $errors[] = 'Email already registered.';
        }
    }
// If everything is fine, create the new user
    if (empty($errors)) {
        db_execute(
            "INSERT INTO users (name, email, password, role)
             VALUES (?, ?, ?, 'user')",
            "sss",
            [
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT)
            ]
        );

        $_SESSION['flash'] = 'Registration successful. Please login.';
        redirect(BASE_URL . '/login.php');
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="auth-section">
    <form method="POST" class="form-card auth-card">
        <h1>Create Account</h1>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $error): ?>
                    <p><?= h($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required value="<?= h($_POST['name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>
        </div>

        <button class="btn full" type="submit">Register</button>

        <p class="form-note">
            Already have an account?
            <a href="<?= BASE_URL ?>/login.php">Login here</a>
        </p>
    </form>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>