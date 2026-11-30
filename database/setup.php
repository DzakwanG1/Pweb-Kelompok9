<?php
// Setup database lokal (dijalankan lewat terminal, bukan browser).
//
//   php database/setup.php                       -> buat tabel (+ isi seed.sql kalau menus masih kosong)
//   php database/setup.php <username> <password> -> sama, ditambah buat/ganti akun admin
//
// Password admin disimpan sebagai hash dan tidak pernah ditulis ke file mana pun.

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Hanya bisa dijalankan dari terminal.');
}

require __DIR__ . '/../backend/config/database.php';

$pdo = getDB();

$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
echo "Tabel siap.\n";

$seedFile   = __DIR__ . '/seed.sql';
$jumlahMenu = (int) $pdo->query('SELECT COUNT(*) FROM menus')->fetchColumn();
if (is_file($seedFile) && $jumlahMenu === 0) {
    $pdo->exec(file_get_contents($seedFile));
    echo "seed.sql dimuat.\n";
}

if ($argc >= 3) {
    [$username, $password] = [trim($argv[1]), $argv[2]];
    if ($username === '' || strlen($password) < 8) {
        exit("Username tidak boleh kosong dan password minimal 8 karakter.\n");
    }
    $stmt = $pdo->prepare(
        'INSERT INTO admins (username, password_hash) VALUES (:u, :h)
         ON CONFLICT(username) DO UPDATE SET password_hash = excluded.password_hash'
    );
    $stmt->execute([':u' => $username, ':h' => password_hash($password, PASSWORD_DEFAULT)]);
    echo "Admin '$username' siap.\n";
}
