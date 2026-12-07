<?php
require __DIR__.'/../auth/cek-session.php'; require __DIR__.'/../config/database.php'; require __DIR__.'/../config/helpers.php';
$back='../../admin/kelola-menu.php'; wajibPost();$id=bacaId($_POST['id']??'');if(!$id)redirectPesan('error','ID menu tidak valid.',$back);
try{$s=getDB()->prepare('UPDATE menus SET is_active=0,is_featured=0 WHERE id=:id');$s->execute(['id'=>$id]);if(!$s->rowCount())redirectPesan('error','Menu tidak ditemukan.',$back);}
catch(Throwable $e){error_log($e->getMessage());redirectPesan('error','Gagal menonaktifkan menu.',$back);}
redirectPesan('success','Menu berhasil dinonaktifkan.',$back);
