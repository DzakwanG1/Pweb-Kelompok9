<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/helpers.php';

const FOTO_MAKS_BYTE = 3 * 1024 * 1024;           // 3 MB (browser sudah mengecilkan foto sebelum dikirim)
const FOTO_FOLDER    = __DIR__ . '/../../uploads/reviews/';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Allow: POST'); kirimJson(['success'=>false,'message'=>'Metode tidak diizinkan.'],405); }

// Kalau total kiriman melebihi post_max_size, PHP mengosongkan $_POST. Jelaskan penyebabnya.
if (empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    kirimJson(['success'=>false,'message'=>'Ukuran foto terlalu besar. Pilih foto lain (maksimal 3 MB).'],413);
}

$name=trim((string)($_POST['name']??'')); $message=trim((string)($_POST['message']??'')); $rating=filter_var($_POST['rating']??null,FILTER_VALIDATE_INT);
if ($name==='' || panjang($name)>100) kirimJson(['success'=>false,'message'=>'Nama wajib diisi dan maksimal 100 karakter.'],422);
if ($message==='' || panjang($message)>1000) kirimJson(['success'=>false,'message'=>'Ulasan wajib diisi dan maksimal 1.000 karakter.'],422);
if ($rating===false || $rating<1 || $rating>5) kirimJson(['success'=>false,'message'=>'Pilih rating antara 1 sampai 5.'],422);

// ---- Foto (opsional) ----
$fotoPath = null;
$f = $_FILES['photo'] ?? null;
if ($f && ($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) kirimJson(['success'=>false,'message'=>'Ukuran foto terlalu besar. Maksimal 3 MB.'],413);
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) kirimJson(['success'=>false,'message'=>'Foto gagal diunggah. Coba lagi.'],422);
    if ($f['size'] > FOTO_MAKS_BYTE) kirimJson(['success'=>false,'message'=>'Ukuran foto terlalu besar. Maksimal 3 MB.'],413);

    // Jenis file dibaca dari isinya, bukan dari nama/ekstensi kiriman pengunjung.
    $info = @getimagesize($f['tmp_name']);
    $tipe = $info[2] ?? null;
    $peta = [IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png', IMAGETYPE_WEBP=>'webp'];
    if (!$info || !isset($peta[$tipe])) kirimJson(['success'=>false,'message'=>'Format foto harus JPG, PNG, atau WEBP.'],422);
    if ($info[0] > 6000 || $info[1] > 6000) kirimJson(['success'=>false,'message'=>'Dimensi foto terlalu besar.'],422);

    if (!is_dir(FOTO_FOLDER) && !@mkdir(FOTO_FOLDER, 0755, true)) { error_log('Folder uploads/reviews tidak bisa dibuat.'); kirimJson(['success'=>false,'message'=>'Foto belum bisa disimpan. Coba lagi nanti.'],500); }

    $ext  = $peta[$tipe];
    $nama = 'ulasan-' . date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
    $tujuan = FOTO_FOLDER . $nama;

    // Simpan ulang lewat GD bila tersedia: membuang data EXIF (termasuk lokasi GPS) dan memastikan file benar-benar gambar.
    $tersimpan = false;
    if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
        $img = @imagecreatefromstring((string)file_get_contents($f['tmp_name']));
        if ($img) {
            if ($ext === 'png' && function_exists('imagepng')) { imagealphablending($img,false); imagesavealpha($img,true); $tersimpan = imagepng($img,$tujuan,6); }
            elseif ($ext === 'webp' && function_exists('imagewebp')) { $tersimpan = imagewebp($img,$tujuan,82); }
            elseif ($ext === 'jpg') { $tersimpan = imagejpeg($img,$tujuan,85); }
            imagedestroy($img);
        }
    }
    if (!$tersimpan) $tersimpan = move_uploaded_file($f['tmp_name'], $tujuan);
    if (!$tersimpan) { error_log('Gagal menyimpan foto ulasan ke ' . $tujuan); kirimJson(['success'=>false,'message'=>'Foto belum bisa disimpan. Coba lagi nanti.'],500); }
    @chmod($tujuan, 0644);
    $fotoPath = 'uploads/reviews/' . $nama;
}

try {
    $stmt=getDB()->prepare('INSERT INTO reviews(name,rating,message,photo,is_visible) VALUES(:name,:rating,:message,:photo,0)');
    $stmt->execute(['name'=>$name,'rating'=>$rating,'message'=>$message,'photo'=>$fotoPath]);
    kirimJson(['success'=>true,'message'=>'Ulasan berhasil dikirim dan menunggu persetujuan admin.']);
} catch(Throwable $e){
    if ($fotoPath) @unlink(__DIR__.'/../../'.$fotoPath);   // jangan tinggalkan foto yatim kalau database gagal
    error_log($e->getMessage());
    kirimJson(['success'=>false,'message'=>'Ulasan gagal dikirim. Silakan coba lagi.'],500);
}
