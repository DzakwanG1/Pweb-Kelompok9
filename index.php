<?php
$pageTitle='Beranda';
require __DIR__.'/includes/header.php';
require_once __DIR__.'/backend/config/database.php';
$featured=[];
try {
 $featured=getDB()->query("SELECT id,name,category,price,image,description,is_featured FROM menus WHERE is_active=1 ORDER BY is_featured DESC,id LIMIT 3")->fetchAll();
} catch(Throwable $e) { error_log($e->getMessage()); }
$minPrice=null;
try { $minPrice=getDB()->query("SELECT MIN(price) FROM menus WHERE is_active=1 AND category='Ayam'")->fetchColumn(); } catch(Throwable $e) { error_log($e->getMessage()); }
function rupiahHome($n){return 'Rp'.number_format((int)$n,0,',','.');}
// Badge kecil di kartu menu: Favorit (menu pilihan admin), Hemat, atau Jumbo
function badgeHome($m){
 if(!empty($m['is_featured'])) return ['Favorit','is-favorit'];
 $n=strtolower($m['name']);
 if(str_contains($n,'hemat')) return ['Hemat','is-hemat'];
 if(str_contains($n,'jumbo')) return ['Jumbo',''];
 return null;
}
// Deskripsi cadangan kalau kolom description di database kosong
function deskripsiHome($m){
 $n=strtolower($m['name']); $c=$m['category'];
 if($c==='Minuman') return 'Minuman dingin penyegar untuk menemani makanmu.';
 if($c==='Tambahan') return 'Tambahan pelengkap supaya makannya makin puas.';
 if(str_contains($n,'paket')) $base=str_contains($n,'es teh')?'Ayam crispy + es teh dingin':(str_contains($n,'air mineral')?'Ayam crispy + air mineral':'Ayam crispy + minuman');
 elseif(str_contains($n,'geprek bakar')) $base='Ayam geprek bakar';
 elseif(str_contains($n,'clbk')) $base='Ayam CLBK';
 elseif(str_contains($n,'nasi')) $base='Nasi hangat + ayam crispy';
 else $base='Ayam crispy renyah';
 $extra=str_contains($n,'saus siram')?' dengan saus siram':(str_contains($n,'sambal')?' dengan sambal':(str_contains($n,'saus sachet')?' dengan saus sachet':''));
 $porsi=str_contains($n,'jumbo')?' Porsi jumbo.':(str_contains($n,'hemat')?' Porsi hemat, harga bersahabat.':'');
 return $base.$extra.'.'.$porsi;
}
?>
<main>
<section class="hero-home">
 <div class="hero-copy"><span class="eyebrow">ENAK • HALAL • BERSAHABAT</span><h1>Renyahnya bikin <em>nagih.</em></h1>
 <p class="hero-tagline">Fried chicken renyah yang <b>enak dan halal</b>, dengan harga yang tetap bersahabat.</p>
 <?php if(defined('HALAL_NUMBER') && HALAL_NUMBER!==''): ?><p class="halal-chip"><img src="assets/images/logo-halal.png" alt="" width="203" height="360"><span>Bersertifikat Halal<b>No. <?= htmlspecialchars(HALAL_NUMBER) ?></b></span></p><?php endif; ?>
 <?php if($minPrice): ?><p class="hero-price">Mulai dari <b><?= rupiahHome($minPrice) ?></b></p><?php endif; ?>
 <div class="hero-actions"><a class="button" href="menu.php">Jelajahi Menu <span>→</span></a><a class="text-link" href="https://wa.me/6287770067640" target="_blank" rel="noopener">Pesan via WhatsApp ↗</a></div>
 <div class="hero-note"><span>✦</span> Dibuat untuk menemani waktu makanmu</div></div>
 <div class="hero-visual"><div class="hero-photo"><img src="assets/images/fried chicken jumbo + sambal.jpeg" alt="Fried chicken jumbo dengan sambal"></div><div class="photo-tag"><b>GOOD FOOD</b><span>GOOD MOOD!</span></div><div class="hero-sticker">CRISPY<br>EVERY DAY</div></div>
</section>
<section class="section container"><div class="section-heading"><div><span class="eyebrow">FAVORIT PELANGGAN</span><h2>Menu pilihan</h2></div><a class="text-link" href="menu.php">Lihat semua menu →</a></div>
<div class="menu-grid featured-grid">
<?php if ($featured): foreach($featured as $m): ?>
<article class="menu-card"><div class="menu-card-image"><?php if(!empty($m['image']) && is_file(__DIR__.'/'.$m['image'])): ?><img src="<?= htmlspecialchars($m['image']) ?>" alt="<?= htmlspecialchars($m['name']) ?>"><?php else: ?><img src="assets/images/fried chicken jumbo + sambal.jpeg" alt="Fried chicken"><?php endif; ?><span class="category-pill"><?= htmlspecialchars($m['category']) ?></span><?php if($b=badgeHome($m)): ?><span class="menu-badge <?= $b[1] ?>"><?= $b[0] ?></span><?php endif; ?></div><div class="menu-card-body"><h3><?= htmlspecialchars($m['name']) ?></h3><p><?= htmlspecialchars($m['description'] ?: deskripsiHome($m)) ?></p><strong><?= rupiahHome($m['price']) ?></strong></div></article>
<?php endforeach; else: ?><p class="empty-state">Menu sedang disiapkan. Silakan cek kembali nanti.</p><?php endif; ?>
</div></section>
<section class="benefit-band"><div class="container benefit-grid"><div><span>01</span><h3>Enak dan halal</h3><p>Menu ayam dengan pilihan saus dan sambal, dijamin halal.</p></div><div><span>02</span><h3>Harga bersahabat</h3><p>Pilihan menu untuk menemani aktivitasmu.</p></div><div><span>03</span><h3>Mudah dipesan</h3><p>Hubungi kami melalui WhatsApp untuk pemesanan.</p></div></div></section>
<section class="voices-band" id="home-reviews" hidden><div class="container"><div class="section-heading"><div><h2>Kata mereka yang sudah mampir</h2></div><a class="text-link" href="kontak.php">Tulis ulasanmu →</a></div><div id="home-reviews-list" class="voices-grid"></div></div></section>
<section class="cta-section container"><div><span class="eyebrow">LAPAR? SADIDA AJA</span><h2>Sudah tahu mau makan apa hari ini?</h2><p>Lihat pilihan menu kami dan pesan dengan mudah.</p><?= linkPesan() ?></div><a class="button" href="menu.php">Lihat Menu Sekarang →</a></section>
</main><?php require __DIR__.'/includes/footer.php'; ?>
