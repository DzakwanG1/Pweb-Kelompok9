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

// Upload gambar menu dari form admin.
// Hasil: ['path' => 'assets/images/uploads/xxx.jpg' | null, 'error' => string | null]
// path null + error null = tidak ada file yang diunggah (gambar lama tetap dipakai).
const FOLDER_UPLOAD_MENU = 'assets/images/uploads/';
const UKURAN_GAMBAR_MAKS = 2 * 1024 * 1024; // 2 MB

function simpanGambarMenu(?array $file): array
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => null, 'error' => null];
    }
    if (is_array($file['error'])) {
        return ['path' => null, 'error' => 'Data yang dikirim tidak valid.'];
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        return ['path' => null, 'error' => 'Ukuran gambar maksimal 2 MB.'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return ['path' => null, 'error' => 'Gambar gagal diunggah. Coba lagi.'];
    }
    if ($file['size'] > UKURAN_GAMBAR_MAKS) {
        return ['path' => null, 'error' => 'Ukuran gambar maksimal 2 MB.'];
    }

    // cek isi file yang sebenarnya (bukan dari nama/ekstensi yang dikirim browser)
    $info = @getimagesize($file['tmp_name']);
    $tipe = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if ($info === false || !isset($tipe[$info[2]])) {
        return ['path' => null, 'error' => 'File harus berupa gambar JPG, PNG, atau WEBP.'];
    }

    $folder = __DIR__ . '/../../' . FOLDER_UPLOAD_MENU;
    if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
        return ['path' => null, 'error' => 'Folder gambar tidak bisa dibuat.'];
    }

    // nama file dibuat sendiri: tanpa spasi dan tidak bisa bentrok
    $nama = 'menu-' . bin2hex(random_bytes(8)) . '.' . $tipe[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], $folder . $nama)) {
        return ['path' => null, 'error' => 'Gambar gagal disimpan.'];
    }
    return ['path' => FOLDER_UPLOAD_MENU . $nama, 'error' => null];
}

// Hapus gambar lama hanya kalau memang hasil upload admin (foto bawaan tidak disentuh).
function hapusGambarUpload(?string $path): void
{
    if ($path !== null && preg_match('#^' . preg_quote(FOLDER_UPLOAD_MENU, '#') . 'menu-[a-f0-9]+\.(jpg|png|webp)$#', $path)) {
        @unlink(__DIR__ . '/../../' . $path);
    }
}
