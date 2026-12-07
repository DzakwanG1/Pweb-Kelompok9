<?php
$pageTitle='Lokasi';
require __DIR__.'/includes/header.php';
require_once __DIR__.'/backend/config/database.php';

$locations=[];
try {
 $locations=getDB()->query('SELECT id,name,address,phone,whatsapp,maps_url FROM locations WHERE is_active=1 ORDER BY id')->fetchAll();
} catch(Throwable $e) { error_log($e->getMessage()); }

function hLokasi($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
// 0877xxx -> 62877xxx (format wa.me)
function nomorWaLokasi($n){$n=preg_replace('/\D+/','',(string)$n);if($n==='')return '';return str_starts_with($n,'0')?'62'.substr($n,1):$n;}
?>
<main><section class="page-hero container"><span class="eyebrow">TEMUKAN KAMI</span><h1>Kunjungi <em>Sadida.</em></h1><p>Kami tunggu kedatanganmu.</p></section>
<?php if(!$locations): ?>
<section class="container"><p class="empty-state">Belum ada lokasi yang ditampilkan.</p></section>
<?php endif; ?>
<?php foreach($locations as $i=>$l):
 $wa=nomorWaLokasi($l['whatsapp']);
 $bukaMaps=preg_match('#^https?://#i',(string)$l['maps_url'])?$l['maps_url']:'https://maps.google.com/?q='.rawurlencode($l['address']);
 $embed='https://maps.google.com/maps?q='.rawurlencode($l['address']).'&t=&z=15&ie=UTF8&iwloc=&output=embed';
?>
<section class="container location-layout"><div class="location-info"><span class="eyebrow"><?= $i===0?'LOKASI UTAMA':'LOKASI' ?></span><h2><?= hLokasi($l['name']) ?></h2><p><?= hLokasi($l['address']) ?></p>
<?php if($l['phone']): ?><p><b>Telepon:</b> <?= hLokasi($l['phone']) ?></p><?php endif; ?>
<?php if($wa): ?><p><b>WhatsApp:</b> <a class="text-link" href="https://wa.me/<?= hLokasi($wa) ?>" target="_blank" rel="noopener"><?= hLokasi($l['whatsapp']) ?></a></p><?php endif; ?>
<a class="button" href="<?= hLokasi($bukaMaps) ?>" target="_blank" rel="noopener">Buka Google Maps ↗</a></div>
<div class="map-frame"><iframe title="Peta lokasi <?= hLokasi($l['name']) ?>" src="<?= hLokasi($embed) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div></section>
<?php endforeach; ?>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
