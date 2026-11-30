<?php
// Fungsi bantu yang dipakai banyak handler.

function kirimJson(array $isi, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($isi, JSON_UNESCAPED_UNICODE);
    exit;
}

// Simpan pesan di session lalu pindah halaman.
// $jenis: 'success' -> $_SESSION['flash_success'], 'error' -> $_SESSION['flash_error']
function redirectPesan(string $jenis, string $pesan, string $tujuan): never
{
    $_SESSION['flash_' . $jenis] = $pesan;
    header('Location: ' . $tujuan);
    exit;
}

function wajibPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Method tidak diizinkan.');
    }
}

function bacaId(mixed $mentah): ?int
{
    $id = filter_var($mentah, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

// "17000" atau "Rp 17.000" -> 17000. Selain itu null.
function bacaHarga(string $mentah): ?int
{
    $h = trim(preg_replace('/^\s*rp\.?\s*/i', '', trim($mentah)));

    if (preg_match('/^\d{1,3}(\.\d{3})+$/', $h)) {   // 17.000
        $h = str_replace('.', '', $h);
    }
    return preg_match('/^\d+$/', $h) ? (int) $h : null;
}

// Checkbox/pilihan ya-tidak -> 1 / 0. Nilai aneh -> null.
function bacaBool(mixed $v): ?int
{
    $v = strtolower(trim((string) $v));
    if (in_array($v, ['1', 'on', 'true', 'ya'], true)) {
        return 1;
    }
    if (in_array($v, ['0', 'off', 'false', 'tidak', ''], true)) {
        return 0;
    }
    return null;
}

// Hitung panjang karakter (huruf non-ASCII dihitung 1), tanpa butuh ekstensi mbstring.
function panjang(string $s): int
{
    $n = preg_match_all('/./su', $s);
    return $n === false ? strlen($s) : $n;   // false = bukan UTF-8 valid
}
