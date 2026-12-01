<?php
// Hapus session admin lalu kembali ke halaman login.

require_once __DIR__ . '/session.php';
startAdminSession();

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

header('Location: ../../admin/login.php');
exit;
