# Panduan Pengelolaan Konten Website Sadida Fried Chicken

Panduan ini disusun untuk pemilik/pengelola **Sadida Fried Chicken** agar dapat memperbarui daftar menu, harga, foto produk, ulasan pelanggan, lokasi cabang, dan kata sandi admin secara mandiri melalui **Panel Admin** tanpa perlu mengubah kode website.

> **Catatan Keamanan:** Kata sandi akun admin tidak dicantumkan di dalam dokumen ini dan diserahkan secara langsung kepada pihak mitra pada saat serah terima.

---

## 1. Masuk (Login) ke Panel Admin

1. Buka browser di HP atau laptop, lalu kunjungi alamat:
   `https://sadidafriedchicken.infinityfree.io/admin/login.php`
2. Masukkan **Username** dan **Password** admin yang telah diberikan.
3. Klik tombol **Login**.
4. Setelah berhasil masuk, Anda akan diarahkan ke halaman **Dashboard Admin** yang menampilkan:
   - Ringkasan kartu *Menu aktif*, *Total ulasan*, *Ulasan menunggu*, dan *Lokasi aktif*
   - Notifikasi jika ada ulasan baru yang menunggu persetujuan
   - Daftar *Ulasan terbaru*, *Menu per kategori*, *Lokasi aktif*, serta tombol *Aksi cepat*
   - Menu navigasi atas: **Dashboard**, **Kelola Menu**, **Kelola Ulasan**, **Kelola Lokasi**, **Lihat situs ↗**, **Ganti Password**, dan **Keluar**.

---

## 2. Mengelola Menu, Harga, dan Foto Produk

Buka menu **Kelola Menu** dari Dashboard atau bar navigasi atas (`admin/kelola-menu.php`).

### A. Menambah Menu Baru
1. Pada bagian **Tambah menu**, isi kolom berikut:
   - **Nama menu**: maksimal 100 karakter (contoh: `Paket Hemat + Es Teh`).
   - **Kategori**: pilih salah satu (`Ayam`, `Paket`, `Minuman`, atau `Tambahan`).
   - **Harga (angka)**: masukkan angka saja tanpa titik atau tulisan `Rp` (contoh: `15000`).
   - **Foto menu**: pilih file gambar berformat **JPG, PNG, atau WEBP** dengan ukuran **maksimal 2 MB**.
   - **Deskripsi**: keterangan singkat menu (opsional, maksimal 300 karakter).
2. Centang **Aktif** agar menu langsung tampil di halaman *Menu & Harga*.
3. Centang **Tampilkan di beranda (maks. 3)** apabila menu ingin ditampilkan di bagian *Menu Pilihan* pada halaman depan.
   > **Catatan:** Sistem membatasi maksimal **3 menu aktif** untuk *Menu Pilihan* di beranda. Jika sudah ada 3 menu pilihan, hilangkan centang salah satu menu lama terlebih dahulu.
4. Klik tombol **Tambah Menu**.

### B. Mengubah Harga, Nama, atau Foto Menu
1. Pada tabel **Daftar menu**, cari menu yang ingin diubah lalu klik **Edit**.
2. Ubah data yang diperlukan (misalnya memperbarui **Harga** atau memilih foto baru pada **Ganti foto**; biarkan kosong jika foto tidak diganti).
3. Klik **Simpan perubahan**. Perubahan akan langsung terlihat di halaman publik **Menu & Harga**.

### C. Menonaktifkan Menu (Jika Stok Kosong / Tidak Dijual)
1. Pada baris menu di **Daftar menu**, klik tombol **Nonaktifkan** dan konfirmasi.
2. Menu yang dinonaktifkan tidak akan muncul di halaman publik (dan otomatis dilepas dari *Menu Pilihan* beranda), tetapi datanya tetap tersimpan jika sewaktu-waktu ingin diaktifkan kembali melalui menu **Edit** → centang **Aktif**.

---

## 3. Memoderasi Ulasan Pelanggan

Ulasan yang dikirim pengunjung melalui halaman **Kontak & Ulasan** (termasuk foto opsional berformat JPG/PNG/WEBP) tidak langsung tampil ke publik sebelum disetujui oleh admin.

1. Buka **Kelola Ulasan** (`admin/kelola-ulasan.php`).
2. Periksa daftar ulasan yang berstatus *Menunggu persetujuan*:
   - Klik **Tampilkan** agar ulasan (beserta fotonya, jika ada) muncul di halaman publik dan Beranda.
   - Klik **Sembunyikan** jika ingin menyembunyikan kembali ulasan yang sudah tampil.
   - Klik **Hapus foto** (bila ulasan memiliki foto) untuk menghapus lampiran foto saja sambil tetap mempertahankan teks ulasan.
   - Klik **Hapus** untuk menghapus ulasan secara permanen (misalnya spam atau kata-kata tidak pantas).

---

## 4. Mengelola Lokasi & Nomor WhatsApp Cabang

Buka **Kelola Lokasi** (`admin/kelola-lokasi.php`).

- **Menambah lokasi cabang baru**: isi formulir *Tambah lokasi* (Nama lokasi, Nomor telepon, Alamat lengkap, WhatsApp dengan angka saja diawali `62` seperti `6287770067640`, serta URL Google Maps jika ada), centang **Aktif**, lalu klik **Simpan Lokasi**.
- **Mengubah lokasi yang ada**: pada bagian *Lokasi terdaftar*, klik nama lokasi untuk membuka formulir edit, perbarui data, lalu klik **Simpan perubahan**.
- **Menghapus lokasi**: klik **Hapus** pada lokasi yang sudah tidak beroperasi.

> **Info Tambahan:** Perubahan pada *Kelola Lokasi* otomatis memperbarui halaman **Lokasi**. Untuk mengubah tautan GoFood, GrabFood, media sosial, atau nomor sertifikat Halal, pembaruan dilakukan pada berkas `includes/config.php`.

---

## 5. Mengganti Kata Sandi (Password) Admin

Buka menu **Ganti Password** di bar navigasi atas (`admin/ganti-password.php`).

1. Masukkan **Password sekarang**.
2. Masukkan **Password baru** (minimal 8 karakter) dan ulangi pada kolom **Ulangi password baru**.
3. Klik **Simpan password**.

---

## 6. Keluar (Logout) dari Panel Admin

Setelah selesai memperbarui konten, selalu klik tombol **Keluar** di pojok kanan atas bar navigasi Panel Admin agar akun admin tidak tetap terbuka di perangkat yang digunakan bersama.