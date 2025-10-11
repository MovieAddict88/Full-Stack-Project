<?php if (session_status() == PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Tracking Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="sidebar">
    <div class="logo">
        <a href="/index.php">DTMS</a>
    </div>
    <ul class="nav-links">
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="/dashboard.php">Dashboard</a></li>
            <li><a href="/documents.php">Documents</a></li>
            <li><a href="/archive.php">Archive</a></li>
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <li><a href="/admin/index.php">Admin</a></li>
            <?php endif; ?>
            <li><a href="/logout.php">Logout</a></li>
        <?php else: ?>
            <li><a href="/login.php">Login</a></li>
        <?php endif; ?>
    </ul>
</div>

<div class="main-content">
    <header>
        <div class="burger">
            <div class="line1"></div>
            <div class="line2"></div>
            <div class="line3"></div>
        </div>
        <div class="header-title">
            <h2>Dashboard</h2>
        </div>
    </header>
<main>