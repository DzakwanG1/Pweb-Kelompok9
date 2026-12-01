<?php
// Taruh di paling atas halaman admin (sebelum output apa pun):
//   require __DIR__ . '/../backend/auth/cek-session.php';
// Kalau belum login, otomatis diarahkan ke admin/login.php.

require_once __DIR__ . '/session.php';
startAdminSession();

if (empty($_SESSION['admin_id'])) {
    // Hitung alamat folder project dari posisi file ini, supaya jalan
    // baik di localhost maupun di subfolder hosting.
    $root    = str_replace('\\', '/', realpath(__DIR__ . '/../..'));
    $docroot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
    $base    = ($docroot !== '' && strpos($root, $docroot) === 0) ? substr($root, strlen($docroot)) : '';

    header('Location: ' . $base . '/admin/login.php');
    exit;
}
