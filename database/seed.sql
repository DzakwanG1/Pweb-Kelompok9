PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

DELETE FROM menus;

-- 1. FRIED CHICKEN

INSERT INTO menus
(name, category, price, image, description, is_active, is_featured)
VALUES
('Fried Chicken Hemat + Saus Sachet', 'Ayam', 8000, 'assets/images/ffried chicken hemat + saus sachet.jpeg', NULL, 1, 1),
('Fried Chicken Jumbo + Saus Sachet', 'Ayam', 10000, 'assets/images/fried chicken jumbo + saus sachet.jpeg', NULL, 1, 0),
('Fried Chicken Hemat + Sambal', 'Ayam', 10000, 'assets/images/fried chicken hemat + sambal.jpeg', NULL, 1, 0),
('Fried Chicken Jumbo + Sambal', 'Ayam', 12000, 'assets/images/fried chicken jumbo + sambal.jpeg', NULL, 1, 0),

('Nasi Fried Chicken Hemat + Saus Sachet', 'Ayam', 10000, 'assets/images/nasi fried chicken hemat + saus sachet.jpeg', NULL, 1, 0),
('Nasi Fried Chicken Hemat + Sambal', 'Ayam', 12000, 'assets/images/nasi fried chicken hemat + sambal.jpeg', NULL, 1, 0),
('Nasi Fried Chicken Jumbo + Saus Sachet', 'Ayam', 13000, 'assets/images/nasi fried chicken jumbo + saus sachet.jpeg', NULL, 1, 0),
('Nasi Fried Chicken Jumbo + Sambal', 'Ayam', 14000, 'assets/images/nasi fried chicken jumbo + sambal.jpeg', NULL, 1, 0),

('Fried Chicken Hemat Saus Siram', 'Ayam', 11000, NULL, NULL, 1, 0),
('Fried Chicken Jumbo Saus Siram', 'Ayam', 13000, NULL, NULL, 1, 0),
('Nasi Fried Chicken Hemat Saus Siram', 'Ayam', 13000, NULL, NULL, 1, 0),
('Nasi Fried Chicken Jumbo Saus Siram', 'Ayam', 16000, NULL, NULL, 1, 0);

-- 2. AYAM GEPREK BAKAR

INSERT INTO menus
(name, category, price, image, description, is_active, is_featured)
VALUES
('Ayam Geprek Bakar Hemat', 'Ayam', 12000, NULL, NULL, 1, 0),
('Nasi Ayam Geprek Bakar Hemat', 'Ayam', 14000, NULL, NULL, 1, 0),
('Ayam Geprek Bakar Jumbo', 'Ayam', 14000, NULL, NULL, 1, 0),
('Nasi Ayam Geprek Bakar Jumbo', 'Ayam', 16000, NULL, NULL, 1, 0);

-- 3. PAKET + AIR MINERAL

INSERT INTO menus
(name, category, price, image, description, is_active, is_featured)
VALUES
('Paket Hemat + Air Mineral', 'Paket', 11000, NULL, NULL, 1, 0),
('Paket Hemat Sambal + Air Mineral', 'Paket', 13000, 'assets/images/paket hemat sambal + air mineral.jpeg', NULL, 1, 0),
('Paket Jumbo + Air Mineral', 'Paket', 14000, NULL, NULL, 1, 0),
('Paket Jumbo Sambal + Air Mineral', 'Paket', 15000, NULL, NULL, 1, 0);

-- 4. PAKET + ES TEH

INSERT INTO menus
(name, category, price, image, description, is_active, is_featured)
VALUES
('Paket Hemat + Es Teh', 'Paket', 13000, 'assets/images/paket hemat sambal + es teh.jpeg', NULL, 1, 0),
('Paket Hemat Sambal + Es Teh', 'Paket', 15000, NULL, NULL, 1, 0),
('Paket Jumbo + Es Teh', 'Paket', 16000, 'assets/images/paket jumbo saus sachet + es teh.jpeg', NULL, 1, 0),
('Paket Jumbo Sambal + Es Teh', 'Paket', 17000, 'assets/images/paket jumbo sambal + es teh.jpeg', NULL, 1, 0);

-- 5. MENU CLBK

INSERT INTO menus
(name, category, price, image, description, is_active, is_featured)
VALUES
('Ayam Hemat CLBK', 'Ayam', 12000, NULL, NULL, 1, 0),
('Nasi Ayam Hemat CLBK', 'Ayam', 14000, NULL, NULL, 1, 0),
('Ayam Jumbo CLBK', 'Ayam', 14000, NULL, NULL, 1, 0),
('Nasi Ayam Jumbo CLBK', 'Ayam', 17000, NULL, NULL, 1, 0);

-- 6. MINUMAN

INSERT INTO menus
(name, category, price, image, description, is_active, is_featured)
VALUES
('Es Teh Jumbo', 'Minuman', 3000, NULL, NULL, 1, 1),
('Es Jeruk', 'Minuman', 4000, NULL, NULL, 1, 0),
('Es Cokelat', 'Minuman', 6000, NULL, NULL, 1, 0),
('Yakult Tea', 'Minuman', 6000, NULL, NULL, 1, 0),
('Milk Tea', 'Minuman', 6000, NULL, NULL, 1, 0);

-- 7. TAMBAHAN / ADD-ONS

INSERT INTO menus
(name, category, price, image, description, is_active, is_featured)
VALUES
('Nasi Putih', 'Tambahan', 3000, NULL, NULL, 1, 0),
('Sambal', 'Tambahan', 2000, NULL, NULL, 1, 0),
('Saus Keju', 'Tambahan', 3000, NULL, NULL, 1, 0),
('Saus Mentai', 'Tambahan', 3000, NULL, NULL, 1, 0),
('Saus Hot Lava', 'Tambahan', 3000, NULL, NULL, 1, 0),
('Saus Siram Keju', 'Tambahan', 3000, NULL, NULL, 1, 0),
('Saus Siram Hot Lava', 'Tambahan', 3000, NULL, NULL, 1, 0);

-- 8. LOKASI MITRA

INSERT INTO locations
(name, address, phone, whatsapp, maps_url, is_active)
SELECT
    'Sadida Dermo',
    'Jl. Merbabu 194, Kel. Dermo, Kec. Mojoroto, Kota Kediri 64111',
    '0877770067640',
    '62877770067640',
    'https://maps.google.com/?q=Jl+Merbabu+194+Dermo+Kediri',
    1
WHERE NOT EXISTS (
    SELECT 1
    FROM locations
    WHERE name = 'Sadida Dermo'
);


COMMIT;
