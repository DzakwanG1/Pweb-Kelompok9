<?php
// Konfigurasi lokal. Jangan commit secret/credential.
define('APP_NAME','Sadida Fried Chicken');
define('WHATSAPP_DEFAULT','6282232640637');
// Link pesan & sosmed. Isi dengan alamat lengkap (https://...). Kosongkan kalau belum ada, otomatis tidak tampil.
define('LINK_GRABFOOD','https://app.grab.com/s/DgkbjkAy');
define('LINK_GOFOOD','https://gofood.link/a/PsWaxHE');
define('LINK_INSTAGRAM','https://www.instagram.com/sadidafc');
define('LINK_TIKTOK','https://www.tiktok.com/@sadidafc');
define('LINK_FACEBOOK','');
function linkPesan(string $class=''): string {
  $o=''; foreach(['GrabFood'=>LINK_GRABFOOD,'GoFood'=>LINK_GOFOOD] as $n=>$u) if($u!=='') $o.='<a href="'.htmlspecialchars($u).'" target="_blank" rel="noopener">'.$n.'</a>';
  return $o===''?'':'<p class="order-links '.$class.'"><span>Atau pesan lewat</span>'.$o.'</p>';
}
function linkSosmed(): string {
  $o=''; foreach(['Instagram'=>LINK_INSTAGRAM,'TikTok'=>LINK_TIKTOK,'Facebook'=>LINK_FACEBOOK] as $n=>$u) if($u!=='') $o.='<a href="'.htmlspecialchars($u).'" target="_blank" rel="noopener">'.$n.'</a>';
  return $o===''?'':'<span class="social-links">'.$o.'</span>';
}
define('REVIEW_AUTO_APPROVE', false); // default: review menunggu moderasi
