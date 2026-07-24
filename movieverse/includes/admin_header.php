<?php
require_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= h(isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME . ' Admin' : SITE_NAME . ' Admin') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script defer src="<?= BASE_URL ?>/assets/js/script.js"></script>
    <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        background: #070707;
        font-family: 'DM Sans', sans-serif;
        color: #ddd;
        display: flex;
        min-height: 100vh;
    }

    /* ── Sidebar ── */
    .sidebar {
        width: 240px;
        min-width: 240px;
        background: #0c0c0c;
        border-right: 1px solid rgba(229,9,20,0.18);
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 0; left: 0;
        height: 100vh;
        z-index: 200;
        transition: width 0.3s ease;
        overflow: hidden;
    }

    .sidebar.collapsed { width: 66px; }
    .sidebar.collapsed .s-label,
    .sidebar.collapsed .s-group-title,
    .sidebar.collapsed .s-brand-name,
    .sidebar.collapsed .s-brand-tag,
    .sidebar.collapsed .s-user-info { display: none; }

    .s-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 22px 18px;
        border-bottom: 1px solid rgba(229,9,20,0.12);
        text-decoration: none;
        white-space: nowrap;
    }

    .s-brand-icon { font-size: 1.6rem; }

    .s-brand-name {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 1.35rem;
        color: #fff;
        letter-spacing: 1px;
    }

    .s-brand-tag {
        font-size: 0.6rem;
        background: rgba(229,9,20,0.2);
        border: 1px solid rgba(229,9,20,0.4);
        color: #ff6b6b;
        padding: 2px 8px;
        border-radius: 999px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .s-nav {
        flex: 1;
        padding: 18px 10px;
        display: flex;
        flex-direction: column;
        gap: 22px;
        overflow-y: auto;
    }

    .s-group { display: flex; flex-direction: column; gap: 2px; }

    .s-group-title {
        font-size: 0.67rem;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: #3a3a3a;
        padding: 0 12px;
        margin-bottom: 5px;
        white-space: nowrap;
    }

    .s-link {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 11px 13px;
        border-radius: 10px;
        color: #666;
        font-weight: 600;
        font-size: 0.92rem;
        text-decoration: none;
        transition: all 0.2s;
        white-space: nowrap;
        border-left: 3px solid transparent;
    }

    .s-link:hover { background: rgba(229,9,20,0.09); color: #ddd; }

    .s-link.active {
        background: rgba(229,9,20,0.15);
        color: #fff;
        border-left-color: #e50914;
    }

    .s-link.danger:hover { background: rgba(229,9,20,0.18); color: #ff6b6b; }

    .s-icon { font-size: 1rem; min-width: 22px; text-align: center; }

    .s-user {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 15px 16px;
        border-top: 1px solid rgba(229,9,20,0.12);
        white-space: nowrap;
    }

    .s-avatar {
        width: 36px; height: 36px; min-width: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e50914, #ff6b6b);
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; color: #fff; font-size: 0.95rem;
    }

    .s-user-name { font-weight: 700; color: #fff; font-size: 0.88rem; }
    .s-user-role { font-size: 0.72rem; color: #444; margin-top: 1px; }

    /* ── Main ── */
    .admin-wrap {
        margin-left: 240px;
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        transition: margin-left 0.3s ease;
    }

    /* Top bar */
    .admin-topbar {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 0 24px;
        height: 60px;
        background: rgba(8,8,8,0.97);
        border-bottom: 1px solid rgba(229,9,20,0.12);
        position: sticky;
        top: 0; z-index: 100;
        backdrop-filter: blur(12px);
    }

    .s-toggle {
        background: rgba(229,9,20,0.09);
        border: 1px solid rgba(229,9,20,0.2);
        color: #aaa;
        width: 36px; height: 36px;
        border-radius: 9px;
        cursor: pointer;
        font-size: 1rem;
        transition: 0.2s;
        display: flex; align-items: center; justify-content: center;
    }

    .s-toggle:hover { background: rgba(229,9,20,0.2); color: #fff; border-color: #e50914; }

    .topbar-page {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 1.3rem;
        color: #fff;
        letter-spacing: 1px;
        flex: 1;
    }

    .topbar-right { display: flex; align-items: center; gap: 12px; }

    .topbar-clock {
        color: #444;
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 1px;
        font-variant-numeric: tabular-nums;
    }

    /* Content */
    .admin-content {
        padding: 26px 28px;
        flex: 1;
    }

    /* Stat Cards */
    .admin-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: #0f0f0f;
        border: 1px solid rgba(229,9,20,0.18);
        border-radius: 16px;
        padding: 22px 20px;
        position: relative;
        overflow: hidden;
        transition: 0.25s ease;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #e50914 0%, transparent 70%);
    }

    .stat-card:hover {
        border-color: #e50914;
        transform: translateY(-3px);
        box-shadow: 0 10px 26px rgba(229,9,20,0.14);
    }

    .stat-card h3 {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #444;
        margin-bottom: 14px;
    }

    .stat-card p {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 2.5rem;
        color: #fff;
        line-height: 1;
        letter-spacing: 1px;
    }

    /* Section head */
    .section-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid rgba(229,9,20,0.12);
    }

    .section-head h1,
    .section-head h2 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 1.7rem;
        color: #fff;
        letter-spacing: 1px;
    }

    /* Table */
    .table-wrap {
        background: #0d0d0d;
        border: 1px solid rgba(229,9,20,0.14);
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 28px;
    }

    .admin-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }

    .admin-table thead tr {
        background: rgba(229,9,20,0.07);
        border-bottom: 1px solid rgba(229,9,20,0.15);
    }

    .admin-table th {
        padding: 13px 16px;
        text-align: left;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #444;
    }

    .admin-table td {
        padding: 13px 16px;
        border-bottom: 1px solid rgba(255,255,255,0.035);
        color: #bbb;
        vertical-align: middle;
    }

    .admin-table tbody tr:hover { background: rgba(229,9,20,0.04); }
    .admin-table tbody tr:last-child td { border-bottom: none; }

    .poster-thumb {
        width: 42px; height: 58px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid rgba(229,9,20,0.2);
    }

    .poster-preview {
        max-width: 110px;
        border-radius: 10px;
        border: 1px solid rgba(229,9,20,0.25);
        margin: 8px 0 16px;
        display: block;
    }

    /* Buttons */
    .btn {
        display: inline-block;
        padding: 10px 20px;
        background: #e50914;
        color: #fff;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.92rem;
        cursor: pointer;
        text-decoration: none;
        transition: 0.2s ease;
        font-family: 'DM Sans', sans-serif;
    }

    .btn:hover { background: #c20812; transform: translateY(-1px); }
    .btn.full { width: 100%; text-align: center; }

    .btn-secondary {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.12);
        color: #ccc;
    }

    .btn-secondary:hover { background: rgba(255,255,255,0.12); color: #fff; }

    .btn-small { padding: 6px 13px; font-size: 0.8rem; border-radius: 8px; }

    .btn-danger {
        background: rgba(229,9,20,0.12);
        color: #ff6b6b;
        border: 1px solid rgba(229,9,20,0.25);
    }

    .btn-danger:hover { background: rgba(229,9,20,0.3); color: #fff; }

    /* Forms */
    .form-card {
        background: #0d0d0d;
        border: 1px solid rgba(229,9,20,0.14);
        border-radius: 16px;
        padding: 26px;
        margin-bottom: 26px;
    }

    .form-group { margin-bottom: 16px; }

    .form-group label {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #4a4a4a;
        margin-bottom: 7px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea,
    .form-group small {
        width: 100%;
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(229,9,20,0.18);
        border-radius: 10px;
        padding: 10px 13px;
        color: #ddd;
        font-size: 0.92rem;
        font-family: 'DM Sans', sans-serif;
        transition: 0.2s;
        box-sizing: border-box;
    }

    .form-group small {
        background: none;
        border: none;
        padding: 4px 0 0;
        color: #444;
        font-size: 0.78rem;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #e50914;
        background: rgba(229,9,20,0.04);
    }

    .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* Alerts */
    .error-box {
        background: rgba(229,9,20,0.08);
        border: 1px solid rgba(229,9,20,0.28);
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 20px;
        color: #ff6b6b;
    }

    .alert {
        background: rgba(229,9,20,0.1);
        border: 1px solid rgba(229,9,20,0.25);
        border-radius: 12px;
        padding: 13px 18px;
        margin-bottom: 20px;
        color: #ff9999;
    }

    .link { color: #e50914; font-weight: 700; text-decoration: none; }
    .link:hover { color: #ff6b6b; }

    /* Responsive */
    @media (max-width: 1024px) { .admin-grid { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 768px) {
        .sidebar { transform: translateX(-100%); width: 240px !important; }
        .sidebar.open { transform: translateX(0); box-shadow: 10px 0 40px rgba(0,0,0,0.6); }
        .admin-wrap { margin-left: 0 !important; }
        .two-col { grid-template-columns: 1fr; }
        .admin-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 480px) {
        .admin-grid { grid-template-columns: 1fr; }
        .admin-content { padding: 14px; }
    }
    </style>
</head>
<body>

<aside class="sidebar" id="sidebar">
    <a href="<?= BASE_URL ?>/admin/index.php" class="s-brand">
        <span class="s-brand-icon">🎬</span>
        <span class="s-brand-name"><?= SITE_NAME ?></span>
        <span class="s-brand-tag">Admin</span>
    </a>

    <nav class="s-nav">
        <div class="s-group">
            <span class="s-group-title">Main</span>
            <a href="<?= BASE_URL ?>/admin/index.php"
               class="s-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
                <span class="s-icon">📊</span><span class="s-label">Dashboard</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/movies.php"
               class="s-link <?= basename($_SERVER['PHP_SELF']) === 'movies.php' ? 'active' : '' ?>">
                <span class="s-icon">🎬</span><span class="s-label">Movies</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/add-movie.php"
               class="s-link <?= basename($_SERVER['PHP_SELF']) === 'add-movie.php' ? 'active' : '' ?>">
                <span class="s-icon">➕</span><span class="s-label">Add Movie</span>
            </a>
        </div>

        <div class="s-group">
            <span class="s-group-title">Site</span>
            <a href="<?= BASE_URL ?>/index.php" class="s-link" target="_blank">
                <span class="s-icon">🌐</span><span class="s-label">View Site</span>
            </a>
            <a href="<?= BASE_URL ?>/logout.php" class="s-link danger">
                <span class="s-icon">🚪</span><span class="s-label">Logout</span>
            </a>
        </div>
    </nav>

    <div class="s-user">
        <div class="s-avatar"><?= strtoupper(substr($_SESSION['name'] ?? 'A', 0, 1)) ?></div>
        <div class="s-user-info">
            <div class="s-user-name"><?= h($_SESSION['name'] ?? 'Admin') ?></div>
            <div class="s-user-role">Administrator</div>
        </div>
    </div>
</aside>

<div class="admin-wrap" id="adminWrap">
    <div class="admin-topbar">
        <button class="s-toggle" id="sidebarToggle">☰</button>
        <div class="topbar-page"><?= h($pageTitle ?? 'Dashboard') ?></div>
        <div class="topbar-right">
            <span class="topbar-clock" id="adminClock"></span>
            <a href="<?= BASE_URL ?>/index.php" target="_blank" class="btn btn-small btn-secondary">🌐 Site</a>
        </div>
    </div>

    <div class="admin-content">
        <?= flash() ?>