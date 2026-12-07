# Sadida Fried Chicken — Website Kelompok 9

Website informasi Sadida Fried Chicken untuk Final Project Pemrograman Web.

## Fitur pelanggan
- Beranda dengan banner/foto dan menu pilihan.
- Profil singkat dan perjalanan usaha.
- Daftar menu, harga, pencarian, dan filter kategori.
- Informasi lokasi dengan peta.
- Kontak WhatsApp.
- Formulir ulasan pelanggan. Ulasan baru menunggu persetujuan admin.

## Fitur admin
- Login admin.
- Dashboard ringkasan.
- Menambah dan menonaktifkan menu.
- Mengatur menu pilihan beranda (maksimal 3).
- Menampilkan, menyembunyikan, dan menghapus ulasan.
- Menambahkan lokasi.

## Teknologi
PHP 8.2+, SQLite (PDO SQLite), HTML, CSS, JavaScript.

## Menjalankan di XAMPP (Windows)
1. Pastikan ekstensi `pdo_sqlite` aktif di `C:\xampp\php\php.ini`.
2. Buka terminal di folder utama `Pweb-Kelompok9`.
3. Siapkan database dan akun admin:
   ```powershell
   C:\xampp\php\php.exe database/setup.php admin passwordku123
   ```
   Ganti `passwordku123` dengan password pribadi minimal 8 karakter.
4. Jalankan server dari folder utama project:
   ```powershell
   C:\xampp\php\php.exe -S localhost:8000
   ```
5. Buka `http://localhost:8000`.
6. Halaman admin: `http://localhost:8000/admin/login.php`.

Jika database sudah berisi data, setup tidak akan mengisi ulang seed. Untuk database baru, tabel dan data menu awal akan dibuat otomatis.

## Catatan konten
- Harga dan nama menu mengikuti data yang tersedia di database project. Konfirmasi kembali ke mitra sebelum website dipublikasikan.
- Foto yang tersedia di `assets/images` digunakan sebagai foto menu dan hero. Pastikan foto tersebut memang disetujui mitra untuk publikasi.
- Informasi profil yang belum dikonfirmasi tidak ditambahkan sebagai fakta baru.
