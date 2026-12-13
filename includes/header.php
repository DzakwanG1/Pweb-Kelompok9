<?php
require_once __DIR__ . '/config.php';
if (!isset($pageTitle)) $pageTitle = APP_NAME;
$inAdmin = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/');
$base = $inAdmin ? '../' : '';
$adminLogin = false;
if ($inAdmin) {
  require_once __DIR__ . '/../backend/auth/session.php';
  startAdminSession();
  $adminLogin = !empty($_SESSION['admin_id']);
  $adminPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | <?= APP_NAME ?></title>
<?php if ($inAdmin): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
<meta name="description" content="Sadida Fried Chicken - fried chicken enak dan halal, menu, harga, lokasi, dan ulasan pelanggan.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="icon" type="image/png" sizes="32x32" href="<?= $base ?>assets/images/favicon-32.png">
<link rel="shortcut icon" href="<?= $base ?>favicon.ico">
<link rel="apple-touch-icon" href="<?= $base ?>assets/images/apple-touch-icon.png">
<meta name="theme-color" content="#d9291c">
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head><body>
<header class="site-header">
  <a class="brand" href="<?= $inAdmin ? ($adminLogin ? 'dashboard.php' : 'login.php') : $base.'index.php' ?>"><img class="brand-logo" src="<?= $base ?>assets/images/logo-sadida.png" alt="Sadida Fried Chicken" width="640" height="289"></a>
<?php if (!$inAdmin): ?>
  <img class="halal-badge" src="assets/images/logo-halal.png" alt="Logo Halal Indonesia" width="203" height="360">
<?php endif; ?>
  <button class="nav-toggle" aria-label="Buka menu" aria-expanded="false">☰</button>
  <nav class="main-nav">
<?php if ($inAdmin): ?>
<?php if ($adminLogin): ?>
    <a class="<?= $adminPage === 'dashboard.php' ? 'is-active' : '' ?>" href="dashboard.php">Dashboard</a><a class="<?= $adminPage === 'kelola-menu.php' ? 'is-active' : '' ?>" href="kelola-menu.php">Kelola Menu</a><a class="<?= $adminPage === 'kelola-ulasan.php' ? 'is-active' : '' ?>" href="kelola-ulasan.php">Kelola Ulasan</a><a class="<?= $adminPage === 'kelola-lokasi.php' ? 'is-active' : '' ?>" href="kelola-lokasi.php">Kelola Lokasi</a>
    <a href="../index.php" target="_blank" rel="noopener">Lihat situs ↗</a>
    <a class="<?= $adminPage === 'ganti-password.php' ? 'is-active' : '' ?>" href="ganti-password.php">Ganti Password</a>
    <a class="button button-small button-outline" href="logout.php">Keluar</a>
<?php else: ?>
    <a href="../index.php" target="_blank" rel="noopener">Lihat situs ↗</a>
<?php endif; ?>
<?php else: ?>
    <a href="<?= $base ?>index.php">Beranda</a><a href="<?= $base ?>tentang.php">Tentang</a><a href="<?= $base ?>menu.php">Menu</a><a href="<?= $base ?>lokasi.php">Lokasi</a><a href="<?= $base ?>kontak.php">Kontak & Ulasan</a>
    <a class="button button-small" href="https://wa.me/6287770067640" target="_blank" rel="noopener">Pesan Sekarang</a>
<?php endif; ?>
  </nav>
</header>
