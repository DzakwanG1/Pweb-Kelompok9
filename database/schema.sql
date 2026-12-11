-- Schema SQLite Sadida Fried Chicken (T03)
-- Mengikuti tab "Kontrak Field": menus, admins, reviews, locations.
-- Aman dijalankan berulang (IF NOT EXISTS). Kalau struktur tabel berubah,
-- hapus database/sadida.db lalu jalankan: php database/setup.php

CREATE TABLE IF NOT EXISTS menus (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    name        TEXT    NOT NULL,
    category    TEXT    NOT NULL,                     -- Ayam / Paket / Minuman / Tambahan (isi dari data, bukan kode)
    price       INTEGER NOT NULL CHECK (price >= 0),  -- rupiah, tanpa titik (15000)
    image       TEXT,                                 -- path gambar, boleh kosong
    description TEXT,
    is_active   INTEGER NOT NULL DEFAULT 1 CHECK (is_active IN (0, 1)),    -- 0 = dinonaktifkan (hilang dari publik)
    is_featured INTEGER NOT NULL DEFAULT 0 CHECK (is_featured IN (0, 1))   -- 1 = tampil di Menu Pilihan Beranda (maks. 3)
);

CREATE TABLE IF NOT EXISTS admins (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    username      TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL                       -- hasil password_hash(), bukan teks biasa
);

CREATE TABLE IF NOT EXISTS reviews (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    name       TEXT    NOT NULL,
    rating     INTEGER NOT NULL CHECK (rating BETWEEN 1 AND 5),
    message    TEXT    NOT NULL,
    photo      TEXT,                                                    -- path foto ulasan (uploads/reviews/...), boleh kosong
    is_visible INTEGER NOT NULL DEFAULT 0 CHECK (is_visible IN (0, 1)),    -- 0 = menunggu persetujuan admin
    created_at TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS locations (
    id        INTEGER PRIMARY KEY AUTOINCREMENT,
    name      TEXT NOT NULL,
    address   TEXT NOT NULL,
    phone     TEXT,
    whatsapp  TEXT,                                   -- format wa.me, contoh 6282232640637
    maps_url  TEXT,
    is_active INTEGER NOT NULL DEFAULT 1 CHECK (is_active IN (0, 1))
);
