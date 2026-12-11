<?php
// Koneksi PDO ke SQLite. Dipakai semua handler:
//   require __DIR__ . '/../config/database.php';
//   $pdo = getDB();

const DB_PATH = __DIR__ . '/../../database/sadida.db';

function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO('sqlite:' . DB_PATH);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');

        // Database lama belum punya kolom foto ulasan: tambahkan otomatis (sekali saja).
        $kolom = array_column($pdo->query('PRAGMA table_info(reviews)')->fetchAll(), 'name');
        if ($kolom && !in_array('photo', $kolom, true)) {
            $pdo->exec('ALTER TABLE reviews ADD COLUMN photo TEXT');
        }
    }

    return $pdo;
}
