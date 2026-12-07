<?php
require __DIR__.'/../auth/cek-session.php';require __DIR__.'/../config/database.php';require __DIR__.'/../config/helpers.php';
$back='../../admin/kelola-lokasi.php';wajibPost();$id=($_POST['id']??'')!==''?bacaId($_POST['id']):null;
$name=trim($_POST['name']??'');$address=trim($_POST['address']??'');$phone=trim($_POST['phone']??'');$wa=preg_replace('/\D+/','',$_POST['whatsapp']??'');$maps=trim($_POST['maps_url']??'');$active=bacaBool($_POST['is_active']??'1');
if($name===''||$address===''||$active===null||strlen($name)>100||strlen($address)>300)redirectPesan('error','Nama, alamat, dan status lokasi wajib valid.',$back);
if($maps!==''&&!filter_var($maps,FILTER_VALIDATE_URL))redirectPesan('error','URL Google Maps tidak valid.',$back);
try{$pdo=getDB();if($id){$s=$pdo->prepare('UPDATE locations SET name=:n,address=:a,phone=:p,whatsapp=:w,maps_url=:m,is_active=:x WHERE id=:id');$s->execute(['n'=>$name,'a'=>$address,'p'=>$phone,'w'=>$wa,'m'=>$maps,'x'=>$active,'id'=>$id]);}else{$s=$pdo->prepare('INSERT INTO locations(name,address,phone,whatsapp,maps_url,is_active) VALUES(:n,:a,:p,:w,:m,:x)');$s->execute(['n'=>$name,'a'=>$address,'p'=>$phone,'w'=>$wa,'m'=>$maps,'x'=>$active]);}}
catch(Throwable $e){error_log($e->getMessage());redirectPesan('error','Gagal menyimpan lokasi.',$back);}
redirectPesan('success','Lokasi berhasil disimpan.',$back);
