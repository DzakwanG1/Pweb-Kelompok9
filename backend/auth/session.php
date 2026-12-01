<?php
// Mulai session admin dengan pengaturan cookie yang sama di semua file.

function startAdminSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_set_cookie_params([
        'httponly' => true,
        'secure'   => $https,
        'samesite' => 'Lax',   // cookie tidak ikut request POST dari situs lain
    ]);
    session_name('SADIDASESS');
    session_start();
}

// Untuk endpoint JSON (?all=1, stats): cek login tanpa redirect.
function adminSudahLogin(): bool
{
    startAdminSession();
    return !empty($_SESSION['admin_id']);
}
