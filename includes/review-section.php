<section class="review-layout">
<div class="review-intro"><span class="eyebrow">KATA PELANGGAN</span><h2>Pendapatmu berarti bagi kami.</h2><p>Punya pengalaman menikmati menu Sadida? Bagikan ulasanmu di sini. Ulasan akan ditampilkan setelah diperiksa oleh admin.</p>
<div id="reviews-list" class="reviews-list" aria-live="polite"><p class="muted">Memuat ulasan...</p></div></div>
<div class="review-form-card"><h2>Tulis ulasan</h2><form id="review-form" method="post" action="backend/reviews/submit-review.php" novalidate>
<label for="review-name">Nama</label><input id="review-name" name="name" type="text" maxlength="100" placeholder="Nama kamu" required>
<label for="review-rating">Rating</label><select id="review-rating" name="rating" required><option value="">Pilih rating</option><option value="5">★★★★★ — Sangat puas</option><option value="4">★★★★ — Puas</option><option value="3">★★★ — Cukup</option><option value="2">★★ — Kurang</option><option value="1">★ — Tidak puas</option></select>
<label for="review-message">Ulasan</label><textarea id="review-message" name="message" rows="5" maxlength="1000" placeholder="Ceritakan pengalamanmu..." required></textarea>
<p id="review-error" class="form-error" role="alert"></p><button class="button button-full" type="submit">Kirim Ulasan</button><p id="review-success" class="form-success" role="status" hidden>Terima kasih! Ulasanmu sudah dikirim dan menunggu persetujuan admin.</p></form></div>
</section>
<script src="assets/js/reviews.js"></script>
