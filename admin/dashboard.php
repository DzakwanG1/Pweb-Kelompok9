<?php
require __DIR__.'/../backend/auth/cek-session.php';
require __DIR__.'/../backend/config/database.php';

date_default_timezone_set('Asia/Jakarta');
$pdo = getDB();

$stats = [
    'menu'    => (int)$pdo->query('SELECT COUNT(*) FROM menus WHERE is_active=1')->fetchColumn(),
    'tanpa_foto' => (int)$pdo->query("SELECT COUNT(*) FROM menus WHERE is_active=1 AND (image IS NULL OR image='')")->fetchColumn(),
    'pilihan' => (int)$pdo->query('SELECT COUNT(*) FROM menus WHERE is_active=1 AND is_featured=1')->fetchColumn(),
    'review'  => (int)$pdo->query('SELECT COUNT(*) FROM reviews')->fetchColumn(),
    'pending' => (int)$pdo->query('SELECT COUNT(*) FROM reviews WHERE is_visible=0')->fetchColumn(),
    'lokasi'  => (int)$pdo->query('SELECT COUNT(*) FROM locations WHERE is_active=1')->fetchColumn(),
];
$kategori = $pdo->query('SELECT category, COUNT(*) AS jumlah FROM menus WHERE is_active=1 GROUP BY category ORDER BY jumlah DESC, category')->fetchAll();
$maksKategori = $kategori ? max(array_column($kategori, 'jumlah')) : 1;
$ulasanBaru = $pdo->query('SELECT id,name,rating,message,photo,is_visible,created_at FROM reviews ORDER BY datetime(created_at) DESC, id DESC LIMIT 5')->fetchAll();
$lokasi = $pdo->query('SELECT name,address FROM locations WHERE is_active=1 ORDER BY id')->fetchAll();

$h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$hari  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$tanggal = $hari[(int)date('w')].', '.date('j').' '.$bulan[(int)date('n')].' '.date('Y');
$potong = fn($t, $n = 90) => (function_exists('mb_strlen') ? (mb_strlen($t) > $n ? mb_substr($t, 0, $n - 1).'…' : $t) : (strlen($t) > $n ? substr($t, 0, $n - 1).'…' : $t));

$pageTitle = 'Dashboard Admin';
require __DIR__.'/../includes/header.php';
?>
<main class="container admin-wrap">
  <div class="dash-head">
    <div>
      <span class="eyebrow">PANEL PENGELOLAAN</span>
      <h1>Dashboard</h1>
      <p>Halo, <?= $h($_SESSION['admin_username'] ?? 'Admin') ?>. Hari ini <?= $h($tanggal) ?>.</p>
    </div>
    <a class="button button-outline" href="../index.php" target="_blank" rel="noopener">Lihat situs ↗</a>
  </div>

  <?php if ($stats['pending'] > 0): ?>
  <div class="dash-alert" role="status">
    <p><strong><?= $stats['pending'] ?> ulasan menunggu persetujuan.</strong> Ulasan baru belum tampil di website sampai kamu menyetujuinya.</p>
    <a class="button button-small" href="kelola-ulasan.php">Tinjau ulasan</a>
  </div>
  <?php endif; ?>

  <div class="dash-stats">
    <a class="dash-stat" href="kelola-menu.php">
      <span class="dash-stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16a8 8 0 0 1-16 0z"/><path d="M8 8c0-1.6 1-1.6 1-3.2M12 8c0-1.6 1-1.6 1-3.2M16 8c0-1.6 1-1.6 1-3.2"/></svg></span>
      <b><?= $stats['menu'] ?></b><span>Menu aktif</span>
      <small><?= $stats['tanpa_foto'] > 0 ? $stats['tanpa_foto'].' belum punya foto' : 'Semua menu sudah berfoto' ?></small>
    </a>
    <a class="dash-stat" href="kelola-ulasan.php">
      <span class="dash-stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z"/></svg></span>
      <b><?= $stats['review'] ?></b><span>Total ulasan</span>
      <small><?= $stats['review'] - $stats['pending'] ?> sedang tampil</small>
    </a>
    <a class="dash-stat <?= $stats['pending'] > 0 ? 'is-warn' : '' ?>" href="kelola-ulasan.php">
      <span class="dash-stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4.5l3 1.5"/></svg></span>
      <b><?= $stats['pending'] ?></b><span>Ulasan menunggu</span>
      <small><?= $stats['pending'] > 0 ? 'Perlu ditinjau' : 'Semua sudah ditinjau' ?></small>
    </a>
    <a class="dash-stat" href="kelola-lokasi.php">
      <span class="dash-stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-6-5.4-6-10a6 6 0 0 1 12 0c0 4.6-6 10-6 10z"/><circle cx="12" cy="11" r="2"/></svg></span>
      <b><?= $stats['lokasi'] ?></b><span>Lokasi aktif</span>
      <small>Cabang yang tampil di situs</small>
    </a>
  </div>

  <div class="dash-grid">
    <section class="dash-panel" aria-labelledby="dash-ulasan">
      <div class="dash-panel-head"><h2 id="dash-ulasan">Ulasan terbaru</h2><a class="text-link" href="kelola-ulasan.php">Lihat semua</a></div>
      <?php if (!$ulasanBaru): ?>
        <p class="dash-empty">Belum ada ulasan. Bagikan halaman Kontak &amp; Ulasan ke pelanggan supaya mereka bisa menulis.</p>
      <?php else: ?>
      <ul class="dash-reviews">
        <?php foreach ($ulasanBaru as $r): ?>
        <li>
          <?php if (!empty($r['photo'])): ?><img class="dash-review-thumb" src="../<?= $h($r['photo']) ?>" alt="" loading="lazy"><?php else: ?><span class="dash-review-thumb is-empty" aria-hidden="true"><?= $h(strtoupper(substr($r['name'], 0, 1))) ?></span><?php endif; ?>
          <div class="dash-review-body">
            <div class="dash-review-top"><strong><?= $h($r['name']) ?></strong><span class="stars" aria-label="Rating <?= (int)$r['rating'] ?> dari 5"><?= str_repeat('★', (int)$r['rating']) ?><?= str_repeat('☆', 5 - (int)$r['rating']) ?></span></div>
            <p><?= $h($potong($r['message'])) ?></p>
          </div>
          <span class="pill <?= $r['is_visible'] ? 'pill-ok' : 'pill-wait' ?>"><?= $r['is_visible'] ? 'Tampil' : 'Menunggu' ?></span>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </section>

    <div class="dash-side">
      <section class="dash-panel" aria-labelledby="dash-menu">
        <div class="dash-panel-head"><h2 id="dash-menu">Menu per kategori</h2><span class="muted"><?= $stats['pilihan'] ?>/3 pilihan beranda</span></div>
        <?php if (!$kategori): ?><p class="dash-empty">Belum ada menu aktif.</p><?php endif; ?>
        <?php foreach ($kategori as $k): ?>
        <div class="dash-bar"><div class="dash-bar-label"><span><?= $h($k['category']) ?></span><b><?= (int)$k['jumlah'] ?></b></div><div class="dash-bar-track"><div class="dash-bar-fill" style="width:<?= max(6, round($k['jumlah'] / $maksKategori * 100)) ?>%"></div></div></div>
        <?php endforeach; ?>
      </section>

      <section class="dash-panel" aria-labelledby="dash-lokasi">
        <div class="dash-panel-head"><h2 id="dash-lokasi">Lokasi aktif</h2><a class="text-link" href="kelola-lokasi.php">Kelola</a></div>
        <?php if (!$lokasi): ?><p class="dash-empty">Belum ada lokasi aktif.</p><?php endif; ?>
        <?php foreach ($lokasi as $l): ?>
        <div class="dash-loc"><strong><?= $h($l['name']) ?></strong><span><?= $h($l['address']) ?></span></div>
        <?php endforeach; ?>
      </section>
    </div>
  </div>

  <h2 class="dash-section-title">Aksi cepat</h2>
  <div class="dash-actions">
    <a href="kelola-menu.php#tambah-menu"><strong>Tambah menu</strong><span>Menu baru lengkap dengan harga dan foto.</span></a>
    <a href="kelola-ulasan.php"><strong>Tinjau ulasan</strong><span>Setujui, sembunyikan, atau hapus ulasan pelanggan.</span></a>
    <a href="kelola-lokasi.php#tambah-lokasi"><strong>Tambah lokasi</strong><span>Daftarkan cabang baru beserta kontaknya.</span></a>
  </div>
</main>
<?php require __DIR__.'/../includes/footer.php'; ?>
