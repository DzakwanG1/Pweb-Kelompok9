<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Allow: POST'); kirimJson(['success'=>false,'message'=>'Metode tidak diizinkan.'],405); }
$name=trim((string)($_POST['name']??'')); $message=trim((string)($_POST['message']??'')); $rating=filter_var($_POST['rating']??null,FILTER_VALIDATE_INT);
if ($name==='' || panjang($name)>100) kirimJson(['success'=>false,'message'=>'Nama wajib diisi dan maksimal 100 karakter.'],422);
if ($message==='' || panjang($message)>1000) kirimJson(['success'=>false,'message'=>'Ulasan wajib diisi dan maksimal 1.000 karakter.'],422);
if ($rating===false || $rating<1 || $rating>5) kirimJson(['success'=>false,'message'=>'Pilih rating antara 1 sampai 5.'],422);
try { $stmt=getDB()->prepare('INSERT INTO reviews(name,rating,message,is_visible) VALUES(:name,:rating,:message,0)'); $stmt->execute(['name'=>$name,'rating'=>$rating,'message'=>$message]); kirimJson(['success'=>true,'message'=>'Ulasan berhasil dikirim dan menunggu persetujuan admin.']); }
catch(Throwable $e){error_log($e->getMessage());kirimJson(['success'=>false,'message'=>'Ulasan gagal dikirim. Silakan coba lagi.'],500);}
