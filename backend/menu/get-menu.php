<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/helpers.php';
require __DIR__ . '/../auth/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    kirimJson(['success' => false, 'message' => 'Method tidak diizinkan.'], 405);
}

$modeAdmin = ($_GET['all'] ?? '') === '1';
if ($modeAdmin && !adminSudahLogin()) {
    kirimJson(['success' => false, 'message' => 'Harus login sebagai admin.'], 401);
}

$kolom = 'id, name, category, price, image, description, is_featured';
if ($modeAdmin) {
    $kolom .= ', is_active';
}

try {
    $pdo = getDB();

    if (isset($_GET['id'])) {
        $id = bacaId($_GET['id']);
        if ($id === null) {
            kirimJson(['success' => false, 'message' => 'ID menu tidak valid.'], 400);
        }

        $sql = "SELECT $kolom FROM menus WHERE id = :id";
        if (!$modeAdmin) {
            $sql .= ' AND is_active = 1';
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $menu = $stmt->fetch();

        if (!$menu) {
            kirimJson(['success' => false, 'message' => 'Menu tidak ditemukan.'], 404);
        }
        kirimJson(['success' => true, 'data' => $menu]);
    }

    if (!$modeAdmin && ($_GET['featured'] ?? '') === '1') {
        $pilihan = $pdo->query(
            "SELECT $kolom FROM menus WHERE is_active = 1 AND is_featured = 1 ORDER BY id LIMIT 3"
        )->fetchAll();

        // kalau Menu Pilihan kurang dari 3, lengkapi dengan menu aktif pertama berdasarkan id
        $kurang = 3 - count($pilihan);
        if ($kurang > 0) {
            $stmt = $pdo->prepare(
                "SELECT $kolom FROM menus WHERE is_active = 1 AND is_featured = 0 ORDER BY id LIMIT :n"
            );
            $stmt->bindValue(':n', $kurang, PDO::PARAM_INT);
            $stmt->execute();
            foreach ($stmt->fetchAll() as $menu) {
                $pilihan[] = $menu;
            }
        }
        kirimJson(['success' => true, 'data' => $pilihan]);
    }

    $sql = "SELECT $kolom FROM menus";
    if (!$modeAdmin) {
        $sql .= ' WHERE is_active = 1';
    }
    $sql .= ' ORDER BY id';
    kirimJson(['success' => true, 'data' => $pdo->query($sql)->fetchAll()]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    kirimJson(['success' => false, 'message' => 'Gagal mengambil data menu.'], 500);
}