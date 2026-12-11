<?php
// POST: password_lama, password_baru, password_ulang
require __DIR__ . '/cek-session.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/helpers.php';

wajibPost();

$tujuan = '../../admin/ganti-password.php';
$lama   = (string) ($_POST['password_lama'] ?? '');
$baru   = (string) ($_POST['password_baru'] ?? '');
$ulang  = (string) ($_POST['password_ulang'] ?? '');

$pdo  = getDB();
$stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = :id');
$stmt->execute([':id' => $_SESSION['admin_id']]);
$hash = $stmt->fetchColumn();

if (!$hash || !password_verify($lama, $hash)) {
    redirectPesan('error', 'Password sekarang salah.', $tujuan);
}
// bcrypt hanya membaca 72 byte pertama
if (strlen($baru) < 8 || strlen($baru) > 72) {
    redirectPesan('error', 'Password baru harus 8 sampai 72 karakter.', $tujuan);
}
if ($baru !== $ulang) {
    redirectPesan('error', 'Ulangan password baru tidak sama.', $tujuan);
}
if ($baru === $lama) {
    redirectPesan('error', 'Password baru harus berbeda dari yang sekarang.', $tujuan);
}

$stmt = $pdo->prepare('UPDATE admins SET password_hash = :h WHERE id = :id');
$stmt->execute([':h' => password_hash($baru, PASSWORD_DEFAULT), ':id' => $_SESSION['admin_id']]);

session_regenerate_id(true);
redirectPesan('success', 'Password berhasil diganti.', $tujuan);
