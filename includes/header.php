<?php
// includes/header.php — Shared site header

require_once __DIR__ . '/../includes/functions.php';
startSession();

// $pageTitle must be set before including header
$pageTitle = $pageTitle ?? 'Book Galaxy';
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — Book Galaxy</title>
  <meta name="description" content="Book Galaxy — Discover Worlds Between Pages. Browse, save, and download e-books across fiction, poetry, education and more.">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Lora:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Book Galaxy CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= e($bodyClass) ?>">

<!-- ── Navigation ─────────────────────────────────────── -->
<nav class="navbar navbar-galaxy navbar-expand-lg">
  <div class="container">

    <a class="navbar-brand" href="index.php">
      Book<span>Galaxy</span>
    </a>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMenu"
            aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="books.php">Browse Books</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>

        <?php if (isLoggedIn()): ?>
          <li class="nav-item">
            <a class="nav-link" href="favorites.php">Favorites</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="dashboard.php">Dashboard</a>
          </li>
          <li class="nav-item ms-lg-2">
            <a class="nav-link btn-nav-login" href="logout.php">Logout</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="register.php">Register</a>
          </li>
          <li class="nav-item ms-lg-2">
            <a class="nav-link btn-nav-login" href="login.php">Login</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>

  </div>
</nav>
<!-- ── End Navigation ──────────────────────────────────── -->
