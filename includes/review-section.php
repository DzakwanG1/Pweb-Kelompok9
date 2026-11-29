<section class="panel review-section"><h2>Berikan Ulasan Anda</h2><p>Ulasan ditampilkan setelah disetujui admin.</p>
<form id="review-form" method="post" action="backend/reviews/submit-review.php"><label for="review-name">Nama</label><input id="review-name" name="name" maxlength="100" required>
<label for="review-rating">Rating</label><select id="review-rating" name="rating" required><option value="">Pilih bintang</option><?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= $i ?> bintang</option><?php endfor; ?></select>
<label for="review-message">Ulasan</label><textarea id="review-message" name="message" maxlength="1000" required></textarea><div id="review-error" class="form-error" role="alert"></div><button class="button" type="submit">Kirim Ulasan</button></form><div id="review-success" class="form-success" hidden>Terima kasih! Ulasan Anda akan tampil setelah disetujui admin.</div>
<h2>Ulasan Pelanggan</h2><p>Ulasan ditampilkan setelah disetujui admin.</p><div id="reviews-list">TODO: tampilkan hasil get-reviews.php</div></section>
<script src="assets/js/reviews.js"></script>
