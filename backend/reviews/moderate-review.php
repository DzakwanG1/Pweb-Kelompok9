<?php
require __DIR__.'/../auth/cek-session.php';require __DIR__.'/../config/database.php';require __DIR__.'/../config/helpers.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Allow: POST');http_response_code(405);exit('Metode tidak diizinkan.');}
$id=bacaId($_POST['id']??'');$action=$_POST['action']??'';if(!$id||!in_array($action,['show','hide','delete'],true))redirectPesan('error','Aksi ulasan tidak valid.','../../admin/kelola-ulasan.php');
try{$pdo=getDB();if($action==='delete'){$s=$pdo->prepare('DELETE FROM reviews WHERE id=:id');}else{$s=$pdo->prepare('UPDATE reviews SET is_visible=:v WHERE id=:id');$s->bindValue(':v',$action==='show'?1:0,PDO::PARAM_INT);}$s->bindValue(':id',$id,PDO::PARAM_INT);$s->execute();if(!$s->rowCount())redirectPesan('error','Ulasan tidak ditemukan.','../../admin/kelola-ulasan.php');}
catch(Throwable $e){error_log($e->getMessage());redirectPesan('error','Gagal memperbarui ulasan.','../../admin/kelola-ulasan.php');}
redirectPesan('success','Ulasan berhasil diperbarui.','../../admin/kelola-ulasan.php');
