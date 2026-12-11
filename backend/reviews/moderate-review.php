<?php
require __DIR__.'/../auth/cek-session.php';require __DIR__.'/../config/database.php';require __DIR__.'/../config/helpers.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Allow: POST');http_response_code(405);exit('Metode tidak diizinkan.');}
$tujuan='../../admin/kelola-ulasan.php';
$id=bacaId($_POST['id']??'');$action=$_POST['action']??'';
if(!$id||!in_array($action,['show','hide','delete','remove-photo'],true))redirectPesan('error','Aksi ulasan tidak valid.',$tujuan);

// Hapus berkas foto dari server (hanya yang ada di uploads/reviews/).
function hapusFotoUlasan(?string $path): void
{
    if(!$path||!preg_match('#^uploads/reviews/[A-Za-z0-9._-]+$#',$path))return;
    $file=__DIR__.'/../../'.$path;
    if(is_file($file))@unlink($file);
}

try{
    $pdo=getDB();
    if($action==='delete'||$action==='remove-photo'){
        $q=$pdo->prepare('SELECT photo FROM reviews WHERE id=:id');$q->bindValue(':id',$id,PDO::PARAM_INT);$q->execute();
        $row=$q->fetch();
        if(!$row)redirectPesan('error','Ulasan tidak ditemukan.',$tujuan);
        $foto=$row['photo']??null;
        if($action==='delete'){
            $s=$pdo->prepare('DELETE FROM reviews WHERE id=:id');
        }else{
            $s=$pdo->prepare('UPDATE reviews SET photo=NULL WHERE id=:id');
        }
        $s->bindValue(':id',$id,PDO::PARAM_INT);$s->execute();
        hapusFotoUlasan($foto);
        redirectPesan('success',$action==='delete'?'Ulasan berhasil dihapus.':'Foto ulasan berhasil dihapus.',$tujuan);
    }
    $s=$pdo->prepare('UPDATE reviews SET is_visible=:v WHERE id=:id');
    $s->bindValue(':v',$action==='show'?1:0,PDO::PARAM_INT);$s->bindValue(':id',$id,PDO::PARAM_INT);$s->execute();
    if(!$s->rowCount())redirectPesan('error','Ulasan tidak ditemukan.',$tujuan);
}
catch(Throwable $e){error_log($e->getMessage());redirectPesan('error','Gagal memperbarui ulasan.',$tujuan);}
redirectPesan('success','Ulasan berhasil diperbarui.',$tujuan);
