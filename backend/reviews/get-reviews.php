<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/helpers.php';
require __DIR__ . '/../auth/session.php';
if ($_SERVER['REQUEST_METHOD']!=='GET'){header('Allow: GET');kirimJson(['success'=>false,'message'=>'Metode tidak diizinkan.'],405);}
$all=($_GET['all']??'')==='1';
if($all && !adminSudahLogin()) kirimJson(['success'=>false,'message'=>'Akses admin diperlukan.'],401);
try{
 $sql='SELECT id,name,rating,message,photo,created_at,is_visible FROM reviews'.($all?'':' WHERE is_visible=1').' ORDER BY datetime(created_at) DESC,id DESC';
 kirimJson(['success'=>true,'data'=>getDB()->query($sql)->fetchAll()]);
}catch(Throwable $e){error_log($e->getMessage());kirimJson(['success'=>false,'message'=>'Gagal mengambil ulasan.'],500);}
