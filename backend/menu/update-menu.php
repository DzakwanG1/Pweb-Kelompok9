<?php
require __DIR__ . '/../auth/cek-session.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/menu-validasi.php';

$kembali = '../../admin/kelola-menu.php';

wajibPost();

$id = bacaId($_POST['id'] ?? '');
if ($id === null) {
    redirectPesan('error', 'Menu tidak valid.', $kembali);
}

$hasil = bacaFieldMenu($_POST, ['price']);
if ($hasil['error'] !== null) {
    redirectPesan('error', $hasil['error'], $kembali);
}
$data = $hasil['data'];

$up = simpanGambarMenu($_FILES['image_file'] ?? null);
if ($up['error'] !== null) {
    redirectPesan('error', $up['error'], $kembali);
}
if ($up['path'] !== null) {
    $data['image'] = $up['path'];
}

try {
    $pdo = getDB();

    $stmt = $pdo->prepare('SELECT * FROM menus WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $menu = $stmt->fetch();
    if (!$menu) {
        redirectPesan('error', 'Menu tidak ditemukan.', $kembali);
    }

    // field yang tidak dikirim tetap memakai nilai lama
    $nama = $data['name'] ?? $menu['name'];
    $kategori = $data['category'] ?? $menu['category'];
    $harga = $data['price'];
    $deskripsi = $data['description'] ?? $menu['description'];
    $gambar = $data['image'] ?? $menu['image'];
    $aktif = $data['is_active'] ?? (int) $menu['is_active'];
    $pilihan = $data['is_featured'] ?? (int) $menu['is_featured'];

    if ($deskripsi === '') {
        $deskripsi = null;
    }
    if ($gambar === '') {
        $gambar = null;
    }

    // menu yang dinonaktifkan otomatis keluar dari Menu Pilihan
    if ($aktif === 0) {
        $pilihan = 0;
    }

    // Menu Pilihan maksimal 3 menu aktif (menu ini tidak ikut dihitung)
    if ($pilihan === 1 && hitungMenuPilihan($pdo, $id) >= MAKS_MENU_PILIHAN) {
        redirectPesan('error', PESAN_PILIHAN_PENUH, $kembali);
    }

    $sql = 'UPDATE menus
            SET name = :name, category = :category, price = :price,
                description = :description, image = :image,
                is_active = :is_active, is_featured = :is_featured
            WHERE id = :id';
    $pdo->prepare($sql)->execute([
        'name' => $nama,
        'category' => $kategori,
        'price' => $harga,
        'description' => $deskripsi,
        'image' => $gambar,
        'is_active' => $aktif,
        'is_featured' => $pilihan,
        'id' => $id,
    ]);

    if ($up['path'] !== null) {
        hapusGambarUpload($menu['image'] ?? null);
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    redirectPesan('error', 'Gagal menyimpan menu. Coba lagi.', $kembali);
}

redirectPesan('success', 'Menu berhasil diperbarui.', $kembali);
