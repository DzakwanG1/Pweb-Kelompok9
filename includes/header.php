<?php
require_once __DIR__ . '/config.php';
if (!isset($pageTitle)) $pageTitle = APP_NAME;
$inAdmin = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/');
$base = $inAdmin ? '../' : '';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | <?= APP_NAME ?></title>
<meta name="description" content="Sadida Fried Chicken - ayam crispy, menu, harga, lokasi, dan ulasan pelanggan.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head><body>
<header class="site-header">
  <a class="brand" href="<?= $base ?>index.php"><span class="brand-mark">S</span><span>SADIDA<small>FRIED CHICKEN</small></span></a>
  <button class="nav-toggle" aria-label="Buka menu" aria-expanded="false">☰</button>
  <nav class="main-nav">
    <a href="<?= $base ?>index.php">Beranda</a><a href="<?= $base ?>tentang.php">Tentang</a><a href="<?= $base ?>menu.php">Menu</a><a href="<?= $base ?>lokasi.php">Lokasi</a><a href="<?= $base ?>kontak.php">Kontak & Ulasan</a>
    <a class="button button-small" href="https://wa.me/62877770067640" target="_blank" rel="noopener">Pesan Sekarang</a>
  </nav>
</header>
