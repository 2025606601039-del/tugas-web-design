<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$wishlistCount = count($_SESSION['wishlist'] ?? []);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="RuangBaca, toko buku independen dan katalog buku pilihan.">
  <title><?= htmlspecialchars($pageTitle ?? 'RuangBaca') ?> | RuangBaca</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-icon">R</span><span>ruangbaca<small>INDEPENDENT BOOKSTORE</small></span></a>
  <button class="menu-toggle" id="menuToggle" aria-label="Buka navigasi" aria-expanded="false">☰</button>
  <nav class="main-nav" id="mainNav">
    <a href="index.php" class="<?= ($pageTitle ?? '') === 'Beranda' ? 'active' : '' ?>">Beranda</a>
    <a href="katalog.php" class="<?= ($pageTitle ?? '') === 'Katalog Buku' ? 'active' : '' ?>">Katalog Buku</a>
    <a href="tentang.php" class="<?= ($pageTitle ?? '') === 'Tentang Kami' ? 'active' : '' ?>">Tentang</a>
    <a class="nav-wishlist" href="wishlist.php">Wishlist <span><?= $wishlistCount ?></span></a>
    <button class="theme-toggle" id="themeToggle" aria-label="Ganti tema">◐</button>
  </nav>
</header>
