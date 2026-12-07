<?php
require __DIR__.'/../auth/cek-session.php';require __DIR__.'/../config/database.php';require __DIR__.'/../config/helpers.php';
$back='../../admin/kelola-lokasi.php';wajibPost();$id=bacaId($_POST['id']??'');if(!$id)redirectPesan('error','ID lokasi tidak valid.',$back);
try{$s=getDB()->prepare('DELETE FROM locations WHERE id=:id');$s->execute(['id'=>$id]);if(!$s->rowCount())redirectPesan('error','Lokasi tidak ditemukan.',$back);}
catch(Throwable $e){error_log($e->getMessage());redirectPesan('error','Gagal menghapus lokasi.',$back);}
redirectPesan('success','Lokasi berhasil dihapus.',$back);
