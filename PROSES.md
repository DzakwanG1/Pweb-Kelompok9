# PROSES — Website Katalog Menu dan Informasi Pemesanan Sadida Fried Chicken

**Mata Kuliah:** ER4302 Pemrograman Web  
**Kelas:** M  
**Kelompok:** 9  
**Mitra:** Sadida Fried Chicken  
**Lokasi Mitra:** Jl. Merbabu 194, Kel. Dermo, Kec. Mojoroto, Kota Kediri  
**Website:** https://sadidafriedchicken.infinityfree.io/  
**Repository:** https://github.com/DzakwanG1/Pweb-Kelompok9

---

## 1. Mitra dan Permasalahan

Sadida Fried Chicken merupakan UMKM kuliner yang menjual fried chicken dan ayam geprek di Kota Kediri dengan layanan makan di tempat (*dine-in*), bawa pulang (*take away*), dan pesan antar. Usaha ini mulai berjalan pada tahun 2023 dengan nama Geprekrispi, lalu menggunakan nama Sadida Fried Chicken sejak tahun 2024.

Berdasarkan hasil wawancara awal dengan pemilik usaha (Ibu Titik Poejiati), promosi selama ini masih banyak mengandalkan rekomendasi dari mulut ke mulut, sementara informasi usaha tersebar di beberapa kanal seperti Instagram, Google Maps, GoFood, dan GrabFood. Kondisi tersebut membuat calon pelanggan kesulitan melihat seluruh daftar menu, harga terbaru, dan lokasi dalam satu media terpusat. Di sisi lain, pemilik juga membutuhkan cara yang sederhana untuk memperbarui harga dan menu tanpa harus mengubah kode website.

Berdasarkan kebutuhan tersebut, kelompok membangun website profil usaha dan katalog menu dinamis Sadida Fried Chicken yang terhubung ke pemesanan WhatsApp serta dilengkapi panel admin.

**Permasalahan yang ingin diselesaikan:**

1. Informasi profil usaha, daftar menu, harga, foto makanan, dan lokasi cabang belum tersedia dalam satu media terpusat.
2. Promosi usaha masih mengandalkan rekomendasi dari mulut ke mulut sehingga calon pelanggan memerlukan media informasi online yang lebih terstruktur.
3. Calon pelanggan membutuhkan cara cepat untuk mencari menu berdasarkan nama atau kategori serta langsung menghubungi usaha via WhatsApp.
4. Mitra membutuhkan panel admin sederhana untuk memperbarui menu, harga, foto, lokasi, dan memoderasi ulasan pelanggan secara mandiri.
5. Mitra memerlukan kode sumber dan panduan pengelolaan website yang mudah dipahami setelah serah terima.

---

## 2. Rancangan Struktur Data

Website dibangun menggunakan **PHP** dengan basis data **SQLite** (`database/sadida.db`) yang diakses melalui ekstensi **PDO** (`backend/config/database.php`). Penyimpanan file gambar dikelola secara lokal pada direktori terpisah dengan validasi isi file dan ekstensi yang ketat (`assets/images/uploads/` untuk foto menu dan `uploads/reviews/` untuk foto ulasan pelanggan).

Pada implementasi akhir, struktur basis data terdiri dari empat tabel utama, yaitu `menus`, `admins`, `reviews`, dan `locations` (`database/schema.sql`).

### 2.1 Struktur Tabel

| Tabel | Kolom | Fungsi |
|---|---|---|
| `menus` | `id`, `name`, `category`, `price`, `image`, `description`, `is_active`, `is_featured` | Menyimpan daftar menu, kategori (*Ayam / Paket / Minuman / Tambahan*), harga dalam rupiah, path foto, deskripsi, status aktif (*soft delete*), dan penanda *Menu Pilihan* beranda (maks. 3). |
| `admins` | `id`, `username`, `password_hash` | Menyimpan akun administrator dengan kata sandi ter-hash (`password_hash()`). |
| `reviews` | `id`, `name`, `rating`, `message`, `photo`, `is_visible`, `created_at` | Menyimpan ulasan pelanggan, rating (1–5), foto opsional, dan status moderasi admin (`is_visible`: `0` menunggu persetujuan, `1` tampil publik). |
| `locations` | `id`, `name`, `address`, `phone`, `whatsapp`, `maps_url`, `is_active` | Menyimpan data lokasi/cabang mitra beserta nomor telepon, WhatsApp format `wa.me`, tautan Google Maps, dan status aktif. |

### 2.2 Relasi dan Aturan Integritas Data

Keempat tabel bersifat independen (tidak saling bergantung melalui *foreign key*), sehingga pembaruan pada menu, lokasi, maupun ulasan tidak saling mengganggu. Integritas data dijaga melalui constraint SQLite (`CHECK (price >= 0)`, `CHECK (rating BETWEEN 1 AND 5)`, `CHECK (... IN (0, 1))`, serta `UNIQUE` pada `admins.username`) dan validasi sisi server di PHP (`backend/menu/menu-validasi.php`, `backend/reviews/submit-review.php`, `backend/locations/save-location.php`).

Selain itu, fungsi `getDB()` di `backend/config/database.php` menyertakan pengecekan skema otomatis (`PRAGMA table_info(reviews)`) untuk menambahkan kolom `photo` apabila basis data lama belum memilikinya.

### 2.3 Gambaran Struktur Data

```text
                         SQLite (database/sadida.db)
                                      |
        +----------------+------------+------------+----------------+
        |                |                         |                |
     admins            menus                    reviews         locations
  (autentikasi)   (katalog & pilihan)       (moderasi & foto)  (cabang & maps)
```

---

## 3. Keputusan Desain dan Alasannya

### 3.1 Menggunakan SQLite Berbasis Berkas Tanpa Server Database Terpisah

Meskipun pada catatan awal sempat tercantum MySQL di `README.md`, implementasi penuh menggunakan **SQLite** (`database/sadida.db`) dengan PDO serta script inisialisasi `database/setup.php` dan `database/seed.sql` (berisi 40 menu awal dan 1 lokasi cabang).

**Alasan:**

1. Ringan, portabel, dan langsung berjalan di layanan hosting gratis (InfinityFree) tanpa konfigurasi server database terpisah.
2. Skema dan data awal mudah diuji ulang secara lokal melalui satu perintah CLI (`php database/setup.php`).
3. Keamanan file database di web hosting dijaga dengan menambahkan `database/.htaccess` agar file `.db` tidak dapat diunduh langsung lewat browser.

### 3.2 Pemesanan Langsung via WhatsApp dan Tautan Layanan Pesan Antar

Pada rancangan awal, halaman pemesanan direncanakan berupa formulir yang menyusun detail pesanan lewat JavaScript sebelum menuju WhatsApp. Pada implementasi akhir, setiap kartu menu di `menu.php` dilengkapi tautan langsung **Pesan ↗** menuju `wa.me` dengan teks pesan berisi nama menu yang dipilih, ditambah tautan terpusat ke **GoFood** dan **GrabFood** dari `includes/config.php`.

**Alasan:**

1. Memangkas langkah pemesanan bagi pengunjung ponsel agar langsung terhubung ke admin WhatsApp mitra.
2. Sesuai batasan ruang lingkup proyek (tanpa transaksi keranjang atau pembayaran online di dalam website).
3. Tetap menghubungkan pelanggan yang terbiasa memakai GoFood atau GrabFood.

### 3.3 Moderasi Ulasan (`is_visible = 0`) dan Pembersihan Metadata Foto

Setiap ulasan baru yang dikirim pengunjung melalui `kontak.php` disimpan dengan status `is_visible = 0` sehingga tidak langsung muncul ke halaman publik sebelum disetujui admin di `admin/kelola-ulasan.php`. Foto opsional pada ulasan juga divalidasi dengan `getimagesize()` dan diproses ulang menggunakan ekstensi GD (`backend/reviews/submit-review.php`).

**Alasan:**

1. Mencegah ulasan spam atau konten tidak pantas tampil otomatis di situs resmi mitra.
2. Memproses ulang gambar lewat GD membuang metadata EXIF (seperti koordinat GPS perangkat pengirim) dan memastikan file benar-benar gambar valid.

### 3.4 *Soft Delete* Menu dan Batas Maksimal 3 Menu Pilihan Beranda

Menonaktifkan menu pada `admin/kelola-menu.php` mengubah `is_active = 0` (tidak menghapus baris dari database), sementara penanda `is_featured = 1` dibatasi maksimal 3 item aktif.

**Alasan:**

1. Mitra dapat menyembunyikan menu yang stoknya sedang kosong sementara dan mengaktifkannya kembali kapan saja tanpa menginput ulang data dan foto.
2. Tata letak 3 kolom pada bagian *Menu Pilihan* di halaman Beranda (`index.php`) tetap rapi di desktop maupun mobile.

---

## 4. Bug dan Kendala yang Ditemui

### 4.1 Kesalahan Penulisan Nomor WhatsApp pada Tautan Pemesanan

**Kendala:**

Pada halaman Beranda (`index.php`) dan script katalog (`assets/js/main.js`), nomor WhatsApp tujuan pemesanan sempat tertulis `62877770067640` (kelebihan satu angka `7`), sehingga tautan `wa.me` berisiko mengarah ke nomor yang keliru.

**Penyelesaian:**

Nomor diperbaiki menjadi `6287770067640` pada tautan pemesanan di `index.php` dan `assets/js/main.js`.

**Hasil:**

Tombol pesan via WhatsApp di Beranda dan katalog menu mengarah ke nomor WhatsApp Sadida Fried Chicken yang benar.

**Bukti perubahan:** [Commit b664520 – revisi no wa](https://github.com/DzakwanG1/Pweb-Kelompok9/commit/b664520)

### 4.2 Ketidaklengkapan Fitur Hapus Lokasi dan Unggah Gambar Menu di Panel Admin

**Kendala:**

Setelah penggabungan modul awal, pengelolaan lokasi di `admin/kelola-lokasi.php` dan tampilan `lokasi.php` belum berfungsi penuh termasuk penghapusan cabang, dan form tambah/ubah menu belum mendukung unggah foto langsung dari perangkat admin.

**Penyelesaian:**

1. Ditambahkan endpoint `backend/locations/delete-location.php` serta pembaruan logika pada `admin/kelola-lokasi.php` dan `lokasi.php` (commit `b984169`).
2. Ditambahkan fungsi `simpanGambarMenu()` dan `hapusGambarUpload()` pada `backend/menu/menu-validasi.php` (validasi format JPG/PNG/WEBP dan batas 2 MB) yang dihubungkan ke `add-menu.php`, `update-menu.php`, dan `admin/kelola-menu.php` (commit `8650eae`).

**Hasil:**

Admin dapat menambah, mengubah, dan menghapus lokasi cabang secara penuh, serta mengunggah dan mengganti foto menu langsung melalui panel admin.

**Bukti perubahan:** [Commit b984169 – fix-in lokasi](https://github.com/DzakwanG1/Pweb-Kelompok9/commit/b984169) dan [Commit 8650eae – bisa nambah gambar menu](https://github.com/DzakwanG1/Pweb-Kelompok9/commit/8650eae)

### 4.3 Penyempurnaan Fitur Setelah Umpan Balik Mitra dan Pengamanan Hosting

**Kendala:**

Sebelum serah terima, ditemukan beberapa kebutuhan tambahan: admin perlu mengubah kata sandi tanpa akses CLI server, file database `.db` dan folder upload perlu dilindungi dari akses tidak sah di hosting, serta mitra meminta pencantuman logo resmi, sertifikat Halal, dan tautan GoFood/GrabFood/media sosial.

**Penyelesaian:**

1. Ditambahkan halaman `admin/ganti-password.php`, `backend/auth/ganti-password-process.php`, `database/.htaccess`, `uploads/reviews/.htaccess`, serta fitur unggah foto ulasan (`76d4a8e`).
2. Ditambahkan konfigurasi tautan GoFood, GrabFood, Instagram, TikTok (`e3aab6a`), serta aset logo Sadida, sertifikat Halal, dan penyesuaian tampilan beranda dan tentang kami (`e12b409`).

**Bukti perubahan:** [Commit 76d4a8e – revisi final](https://github.com/DzakwanG1/Pweb-Kelompok9/commit/76d4a8e), [Commit e3aab6a – gofood, grabfood, sosmed](https://github.com/DzakwanG1/Pweb-Kelompok9/commit/e3aab6a), dan [Commit e12b409 – revisi dari mitra](https://github.com/DzakwanG1/Pweb-Kelompok9/commit/e12b409)

---

## 5. Proses Pengembangan

Tahapan pengembangan website Sadida Fried Chicken yang telah dilakukan meliputi:

1. **Identifikasi Kebutuhan (13 November 2026):** Menghubungi pemilik usaha (Ibu Titik Poejiati) via WhatsApp untuk wawancara kebutuhan, mengumpulkan profil usaha, dan menandatangani kesediaan mitra.
2. **Perancangan & Demo Wireframe (27 November 2026):** Menyusun wireframe dan melakukan demo awal secara daring melalui Zoom kepada pemilik usaha; rancangan disetujui untuk dilanjutkan ke implementasi.
3. **Pembuatan Prototipe Statis (`html/`):** Membangun struktur awal halaman HTML dan CSS (`html/index.html`, `tentang.html`, `menu.html`, `lokasi.html`, `kontak.html`) sebagai acuan tata letak.
4. **Pengembangan Backend & Basis Data (`feature/db-schema`, `feature/admin-auth`, `feature/read-menu`, `feature/update-menu`):** Menyiapkan skema SQLite (`schema.sql`), data awal 40 menu dan 1 lokasi (`seed.sql`), autentikasi admin ber-session, serta endpoint JSON dan CRUD PHP.
5. **Integrasi Antarmuka & Fitur Dinamis:** Menghubungkan halaman publik PHP dengan endpoint `get-menu.php`, `get-reviews.php`, `submit-review.php`, serta menerapkan desain responsif hingga lebar 360 px (`assets/css/style.css`).
6. **Pengujian, Revisi Mitra, dan Deployment:** Melakukan perbaikan fitur admin (unggah gambar menu, kelola lokasi, ganti password), penyesuaian nomor WhatsApp, penambahan sertifikat Halal dan tautan pesan antar, serta deploy ke `https://sadidafriedchicken.infinityfree.io/`.
7. **Penyusunan Dokumentasi & Panduan:** Menyusun `README.md`, `AI-LOG.md`, `PROSES.md`, dan panduan pengelola (`docs/PANDUAN-MITRA.md`) untuk persiapan serah terima.

---

## 6. Rencana Validasi dan Serah Terima

Validasi akhir bersama mitra dilakukan pada tahap serah terima website mengacu pada kriteria keberhasilan Proposal Bagian D5. Aspek yang diuji meliputi:

1. Kesesuaian tampilan profil usaha, daftar 40 menu, harga, nomor sertifikat Halal, dan foto produk dengan data dari mitra.
2. Kemudahan pencarian dan filter kategori menu pada halaman `menu.php`.
3. Kebenaran tautan pemesanan WhatsApp, GoFood, GrabFood, dan media sosial yang terpasang.
4. Akurasi tampilan alamat cabang dan peta Google Maps pada halaman `lokasi.php`.
5. Kerapian tampilan website pada perangkat desktop dan ponsel dengan lebar layar 360 px tanpa gulir mendatar.
6. Fungsi formulir pengiriman ulasan pelanggan serta moderasi (tampilkan/sembunyikan/hapus) di panel admin.
7. Kemampuan pemilik untuk login ke panel admin, mengubah harga/foto menu, mengganti password, dan melihat perubahannya langsung di halaman publik menggunakan panduan `PANDUAN-MITRA`.

Hasil pengujian dan umpan balik mitra akan dicatat pada Berita Acara Serah Terima sebelum akun hosting InfinityFree dan hak admin repositori diserahkan sepenuhnya kepada mitra.
