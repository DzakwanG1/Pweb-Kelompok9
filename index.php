<?php
$pageTitle='Beranda';
require __DIR__.'/includes/header.php';
require_once __DIR__.'/backend/config/database.php';
$featured=[];
try {
 $featured=getDB()->query("SELECT id,name,category,price,image,description FROM menus WHERE is_active=1 ORDER BY is_featured DESC,id LIMIT 3")->fetchAll();
} catch(Throwable $e) { error_log($e->getMessage()); }
function rupiahHome($n){return 'Rp'.number_format((int)$n,0,',','.');}
?>
<main>
<section class="hero-home">
 <div class="hero-copy"><span class="eyebrow">FRESH • CRISPY • DELICIOUS</span><h1>Renyahnya bikin <em>nagih.</em></h1>
 <p>Nikmati fried chicken dengan pilihan menu yang lezat dan harga yang tetap bersahabat.</p>
 <div class="hero-actions"><a class="button" href="menu.php">Jelajahi Menu <span>→</span></a><a class="text-link" href="https://wa.me/62877770067640" target="_blank" rel="noopener">Pesan via WhatsApp ↗</a></div>
 <div class="hero-note"><span>✦</span> Dibuat untuk menemani waktu makanmu</div></div>
 <div class="hero-visual"><div class="hero-photo"><img src="assets/images/fried chicken jumbo + sambal.jpeg" alt="Fried chicken jumbo dengan sambal"></div><div class="photo-tag"><b>GOOD FOOD</b><span>GOOD MOOD!</span></div><div class="hero-sticker">CRISPY<br>EVERY DAY</div></div>
</section>
<section class="section container"><div class="section-heading"><div><span class="eyebrow">FAVORIT PELANGGAN</span><h2>Menu pilihan</h2></div><a class="text-link" href="menu.php">Lihat semua menu →</a></div>
<div class="menu-grid featured-grid">
<?php if ($featured): foreach($featured as $m): ?>
<article class="menu-card"><div class="menu-card-image"><?php if(!empty($m['image']) && is_file(__DIR__.'/'.$m['image'])): ?><img src="<?= htmlspecialchars($m['image']) ?>" alt="<?= htmlspecialchars($m['name']) ?>"><?php else: ?><img src="assets/images/fried chicken jumbo + sambal.jpeg" alt="Fried chicken"><?php endif; ?><span class="category-pill"><?= htmlspecialchars($m['category']) ?></span></div><div class="menu-card-body"><h3><?= htmlspecialchars($m['name']) ?></h3><p><?= htmlspecialchars($m['description'] ?: 'Pilihan lezat dari Sadida Fried Chicken.') ?></p><strong><?= rupiahHome($m['price']) ?></strong></div></article>
<?php endforeach; else: ?><p class="empty-state">Menu sedang disiapkan. Silakan cek kembali nanti.</p><?php endif; ?>
</div></section>
<section class="benefit-band"><div class="container benefit-grid"><div><span>01</span><h3>Rasa yang nikmat</h3><p>Menu ayam dengan pilihan saus dan sambal.</p></div><div><span>02</span><h3>Harga bersahabat</h3><p>Pilihan menu untuk menemani aktivitasmu.</p></div><div><span>03</span><h3>Mudah dipesan</h3><p>Hubungi kami melalui WhatsApp untuk pemesanan.</p></div></div></section>
<section class="cta-section container"><div><span class="eyebrow">LAPAR? SADIDA AJA</span><h2>Sudah tahu mau makan apa hari ini?</h2><p>Lihat pilihan menu kami dan pesan dengan mudah.</p></div><a class="button" href="menu.php">Lihat Menu Sekarang →</a></section>
</main><?php require __DIR__.'/includes/footer.php'; ?>
