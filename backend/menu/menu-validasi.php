<?php
require_once __DIR__ . '/../config/helpers.php';

const HARGA_MIN = 1;
const HARGA_MAX = 1000000;
const MAKS_MENU_PILIHAN = 3;
const PESAN_PILIHAN_PENUH = 'Menu Pilihan sudah 3, hapus centang menu lain dulu.';

function bacaFieldMenu(array $input, array $wajib): array
{
    foreach ($input as $nilai) {
        if (is_array($nilai)) {
            return ['data' => [], 'error' => 'Data yang dikirim tidak valid.'];
        }
    }

    $label = ['name' => 'Nama menu', 'category' => 'Kategori', 'price' => 'Harga'];
    foreach ($wajib as $field) {
        if (trim($input[$field] ?? '') === '') {
            return ['data' => [], 'error' => $label[$field] . ' wajib diisi.'];
        }
    }

    $data = [];

    if (isset($input['name'])) {
        $nama = trim($input['name']);
        if ($nama === '' || panjang($nama) > 100) {
            return ['data' => [], 'error' => 'Nama menu wajib diisi (maksimal 100 karakter).'];
        }
        $data['name'] = $nama;
    }

    if (isset($input['category'])) {
        $kategori = trim($input['category']);
        if ($kategori === '' || panjang($kategori) > 50) {
            return ['data' => [], 'error' => 'Kategori wajib diisi (maksimal 50 karakter).'];
        }
        $data['category'] = $kategori;
    }

    if (isset($input['price'])) {
        $harga = bacaHarga($input['price']);
        if ($harga === null) {
            return ['data' => [], 'error' => 'Harga harus berupa angka, contoh: 17000.'];
        }
        if ($harga < HARGA_MIN || $harga > HARGA_MAX) {
            return ['data' => [], 'error' => 'Harga harus antara Rp1 dan Rp1.000.000.'];
        }
        $data['price'] = $harga;
    }

    if (isset($input['description'])) {
        $deskripsi = trim($input['description']);
        if (panjang($deskripsi) > 300) {
            return ['data' => [], 'error' => 'Deskripsi maksimal 300 karakter.'];
        }
        $data['description'] = $deskripsi;
    }

    if (isset($input['image'])) {
        $gambar = trim($input['image']);
        // tolak ".." supaya path tidak keluar dari folder gambar, dan hanya terima file gambar
        if ($gambar !== '' && (strpos($gambar, '..') !== false
            || !preg_match('/^[A-Za-z0-9_\-\.\/]+\.(jpe?g|png|webp)$/i', $gambar))) {
            return ['data' => [], 'error' => 'Path gambar tidak valid (harus .jpg, .png, atau .webp).'];
        }
        $data['image'] = $gambar;
    }

    $fieldBool = ['is_active' => 'Status aktif', 'is_featured' => 'Tampilkan di Beranda'];
    foreach ($fieldBool as $field => $nama) {
        if (isset($input[$field])) {
            $nilai = bacaBool($input[$field]);
            if ($nilai === null) {
                return ['data' => [], 'error' => $nama . ' tidak valid.'];
            }
            $data[$field] = $nilai;
        }
    }

    return ['data' => $data, 'error' => null];
}

function hitungMenuPilihan(PDO $pdo, int $kecualiId = 0): int
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM menus WHERE is_active = 1 AND is_featured = 1 AND id != :id'
    );
    $stmt->execute(['id' => $kecualiId]);
    return (int) $stmt->fetchColumn();
}
