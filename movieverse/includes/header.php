<?php
// db.php is already included by each page before header.php is loaded.
// require_once prevents double-execution, but this line is kept for
// cases where header.php might be included standalone.
require_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= h(isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script defer src="<?= BASE_URL ?>/assets/js/script.js"></script>
</head>
<body>

<header class="topbar">
    <div class="container nav-wrap">
        <a href="<?= BASE_URL ?>/index.php" class="brand">
            <span>🎬</span> <?= SITE_NAME ?>
        </a>

        <button class="menu-toggle" type="button">☰</button>

        <nav class="nav-links">
            <a href="<?= BASE_URL ?>/index.php">Home</a>
            <a href="<?= BASE_URL ?>/movies.php">Movies</a>
            <a href="<?= BASE_URL ?>/offers.php">Offers</a>
            <a href="<?= BASE_URL ?>/about.php">About</a>

            <?php if (isAdmin()): ?>
                <a href="<?= BASE_URL ?>/admin/index.php">Admin</a>
            <?php endif; ?>

            <?php if (isLoggedIn()): ?>
                <span class="hello">Hi, <?= h($_SESSION['name'] ?? 'User') ?></span>
                <a class="btn btn-small" href="<?= BASE_URL ?>/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login.php">Login</a>
                <a class="btn btn-small" href="<?= BASE_URL ?>/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
    <?php $flashMsg = flash(); if ($flashMsg): ?>
    <div class="container">
        <?= $flashMsg ?>
    </div>
    <?php endif; ?>