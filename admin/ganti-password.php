<?php
require __DIR__.'/../backend/auth/cek-session.php';
$pageTitle='Ganti Password';
require __DIR__.'/../includes/header.php';
?>
<main class="container admin-wrap">
  <section class="review-form-card">
    <span class="eyebrow">AREA ADMIN</span>
    <h1>Ganti password</h1>
    <?php foreach(['success','error'] as $t): if(!empty($_SESSION['flash_'.$t])): ?>
    <p class="<?= $t==='error'?'form-error':'form-success' ?>"><?= htmlspecialchars($_SESSION['flash_'.$t]) ?></p>
    <?php unset($_SESSION['flash_'.$t]); endif; endforeach; ?>
    <form method="post" action="../backend/auth/ganti-password-process.php">
      <label for="lama">Password sekarang</label>
      <input id="lama" name="password_lama" type="password" required autocomplete="current-password">
      <label for="baru">Password baru (minimal 8 karakter)</label>
      <input id="baru" name="password_baru" type="password" required minlength="8" autocomplete="new-password">
      <label for="ulang">Ulangi password baru</label>
      <input id="ulang" name="password_ulang" type="password" required minlength="8" autocomplete="new-password">
      <button class="button">Simpan password</button>
    </form>
  </section>
</main>
<?php require __DIR__.'/../includes/footer.php'; ?>
