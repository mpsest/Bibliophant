<?php
require_once __DIR__ . '/auth.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bibliophant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="shortcut icon" href="../assets/images/bibliophant.ico" type="image/x-icon">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="index.php">
            <img class="logo" src="../assets/images/bibliophant.png" alt="bibliophant logo">
            <span>Bibliophant</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item"><a class="nav-link <?= $currentPage === 'my_library.php' ? 'active' : '' ?>" href="my_library.php">My Library</a></li>
                    <li class="nav-item"><a class="nav-link <?= in_array($currentPage, ['books.php', 'book_form.php'], true) ? 'active' : '' ?>" href="books.php">Books</a></li>
                    <li class="nav-item"><a class="nav-link <?= in_array($currentPage, ['authors.php', 'author_form.php'], true) ? 'active' : '' ?>" href="authors.php">Authors</a></li>
                    <li class="nav-item"><a class="nav-link <?= in_array($currentPage, ['genres.php', 'genre_form.php'], true) ? 'active' : '' ?>" href="genres.php">Genres</a></li>
                    <?php if (currentUserType() === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link <?= in_array($currentPage, ['users.php', 'user_form.php'], true) ? 'active' : '' ?>" href="users.php">Users</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <span class="navbar-text me-3"><?= htmlspecialchars(currentUserName()) ?></span>
                    </li>
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
