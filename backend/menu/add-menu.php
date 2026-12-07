<?php
require __DIR__.'/../auth/cek-session.php'; require __DIR__.'/../config/database.php'; require __DIR__.'/menu-validasi.php';
$back='../../admin/kelola-menu.php'; wajibPost();
$v=bacaFieldMenu($_POST,['name','category','price']); if($v['error'])redirectPesan('error',$v['error'],$back); $d=$v['data'];
$up=simpanGambarMenu($_FILES['image_file']??null); if($up['error'])redirectPesan('error',$up['error'],$back); if($up['path'])$d['image']=$up['path'];
try{$pdo=getDB();$featured=$d['is_featured']??0;$active=$d['is_active']??1;if(!$active)$featured=0;if($featured&&hitungMenuPilihan($pdo)>=MAKS_MENU_PILIHAN)redirectPesan('error',PESAN_PILIHAN_PENUH,$back);
$s=$pdo->prepare('INSERT INTO menus(name,category,price,image,description,is_active,is_featured) VALUES(:n,:c,:p,:i,:d,:a,:f)');
$s->execute(['n'=>$d['name'],'c'=>$d['category'],'p'=>$d['price'],'i'=>($d['image']??'')?:null,'d'=>($d['description']??'')?:null,'a'=>$active,'f'=>$featured]);
}catch(Throwable $e){error_log($e->getMessage());redirectPesan('error','Gagal menambahkan menu.',$back);}
redirectPesan('success','Menu berhasil ditambahkan.',$back);
