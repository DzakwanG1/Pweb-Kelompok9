<?php
// POST: username, password
// Sukses -> session, lalu ke admin/dashboard.php
// Gagal  -> kembali ke admin/login.php, pesan di $_SESSION['login_error']

require_once __DIR__ . '/session.php';
require __DIR__ . '/../config/database.php';

startAdminSession();

function kembaliKeLogin(string $pesan): never
{
    $_SESSION['login_error'] = $pesan;
    header('Location: ../../admin/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method tidak diizinkan.');
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    kembaliKeLogin('Username dan password wajib diisi.');
}

$stmt = getDB()->prepare('SELECT id, username, password_hash FROM admins WHERE username = :u');
$stmt->execute([':u' => $username]);
$admin = $stmt->fetch();

// Kalau username tidak ada, tetap verifikasi hash palsu supaya waktu respons
// sama dan orang luar tidak bisa menebak username yang valid.
$hash = $admin['password_hash'] ?? '$2y$10$7yGc5sAE2tjevTRVE9/JEOy5AirHVJ1uExls4/dxEB0D.8GqR8UrC';

if (!password_verify($password, $hash) || !$admin) {
    kembaliKeLogin('Username atau password salah.');
}

session_regenerate_id(true);   // cegah session fixation
$_SESSION['admin_id']       = (int) $admin['id'];
$_SESSION['admin_username'] = $admin['username'];
unset($_SESSION['login_error']);

header('Location: ../../admin/dashboard.php');
exit;
