<?php if (!empty($inAdmin)): ?>
<footer class="site-footer admin-footer"><div class="copyright">Panel admin Sadida Fried Chicken</div></footer>
<?php else: ?>
<footer class="site-footer">
 <div class="footer-inner"><div><a class="brand footer-brand" href="index.php"><img class="brand-logo" src="assets/images/logo-sadida.png" alt="Sadida Fried Chicken" width="640" height="289"></a><p>Enak dan halal, harga bersahabat.</p></div>
 <div><strong>Jelajahi</strong><a href="tentang.php">Tentang Kami</a><a href="menu.php">Menu & Harga</a><a href="lokasi.php">Lokasi</a></div>
 <div><strong>Hubungi Kami</strong><a href="https://wa.me/6287770067640" target="_blank" rel="noopener">WhatsApp 0877-7006-7640</a><span>Jl. Merbabu 194, Dermo, Kediri</span><?= linkSosmed() ?></div></div>
 <div class="copyright">© <?= date('Y') ?> Sadida Fried Chicken. All rights reserved.</div>
</footer>
<?php endif; ?><script src="<?= $base ?>assets/js/main.js"></script></body></html>
