<?php
// Start a session if one is not already running (sessions are used to remember logged-in users)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/* Database Config - your database name, username, password */
define('DB_HOST', 'localhost');
define('DB_NAME', 'movieverse_db');
define('DB_USER', 'root');
define('DB_PASS', '');

/* Website Config */
define('SITE_NAME', 'MovieVerse');
define('BASE_URL', '/movieverse');

/* Connect to the MySQL database */
try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// This function safely attaches your values (like email, id, etc.) to a query.
// You don't need to call this yourself - it's used inside the functions below.
function bindParams($stmt, $types, $params) {
    if ($types === '' || empty($params)) {
        return;
    }

    $bind = [];
    $bind[] = $types;

    foreach ($params as $key => $value) {
        $bind[] = &$params[$key];
    }

    call_user_func_array([$stmt, 'bind_param'], $bind);
}

// Use this when you want to get MULTIPLE rows from the database
// Example: get all movies, get all bookings
function db_all($sql, $types = '', $params = []) {
    global $conn;

    $stmt = mysqli_prepare($conn, $sql);
    bindParams($stmt, $types, $params);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $rows = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];

    mysqli_stmt_close($stmt);

    return $rows;
}

// Use this when you only want ONE row from the database
// Example: get one specific user, get one specific movie
function db_one($sql, $types = '', $params = []) {
    $rows = db_all($sql, $types, $params);
    return $rows[0] ?? null;
}

// Use this when you only want ONE value (not a full row)
// Example: just get a price, or just get a count
function db_value($sql, $types = '', $params = []) {
    $row = db_one($sql, $types, $params);

    if (!$row) {
        return null;
    }

    $values = array_values($row);
    return $values[0] ?? null;
}

// Use this for INSERT, UPDATE, or DELETE queries (changing the database)
function db_execute($sql, $types = '', $params = []) {
    global $conn;

    $stmt = mysqli_prepare($conn, $sql);
    bindParams($stmt, $types, $params);
    mysqli_stmt_execute($stmt);

    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/* Common helper functions used across the whole website */

// Makes text safe to show on the page (stops people from injecting harmful code)
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Sends the user to a different page
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Checks if someone is currently logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Checks if the logged-in person is an admin
function isAdmin() {
    return isset($_SESSION['role']) && strtolower(trim($_SESSION['role'])) === 'admin';
}

// Put this at the top of any page that only logged-in users should see.
// If they're not logged in, it sends them to the login page.
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['flash'] = 'Please login first.';
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? BASE_URL . '/index.php';
        redirect(BASE_URL . '/login.php');
    }
}

// Put this at the top of any admin-only page.
// If a normal user tries to open it, they get sent away.
function requireAdmin() {
    if (!isAdmin()) {
        $_SESSION['flash'] = 'Admin access required.';
        redirect(BASE_URL . '/login.php');
    }
}

// Shows a one-time message to the user (like "Login successful") then deletes it
function flash() {
    if (!empty($_SESSION['flash'])) {
        $message = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return '<div class="alert">' . h($message) . '</div>';
    }

    return '';
}

// Gets the movie poster image link, or a placeholder if there's no poster
function posterUrl($poster) {
    if (!empty($poster)) {
        return BASE_URL . '/uploads/movies/' . rawurlencode($poster);
    }

    return 'https://placehold.co/400x600/111111/ffffff?text=MovieVerse';
}

// Formats a number as money, like "Rs. 1,500.00"
function money($amount) {
    return 'Rs. ' . number_format((float)$amount, 2);
}