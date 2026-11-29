-- DATA UJI: harus diganti dengan data resmi mitra; ulasan dummy wajib dibersihkan sebelum deploy.
INSERT INTO menus(name,category,price,description,is_active,is_featured) VALUES
('Ayam Geprek Original','Ayam',12000,'Menu contoh untuk pengujian',1,1),
('Ayam Geprek Keju','Ayam',15000,'Menu contoh untuk pengujian',1,1),
('Ayam Crispy','Ayam',11000,'Menu contoh untuk pengujian',1,1),
('Paket Nasi + Ayam','Paket',15000,'Menu contoh untuk pengujian',1,0),
('Es Teh','Minuman',4000,'Menu contoh untuk pengujian',1,0),
('Es Jeruk','Minuman',5000,'Menu contoh untuk pengujian',1,0),
('Sambal Matah','Tambahan',3000,'Menu contoh untuk pengujian',1,0);
INSERT INTO locations(name,address,phone,whatsapp,maps_url,is_active) VALUES
('Sadida Dermo','Jl. Merbabu 194, Kel. Dermo, Kec. Mojoroto, Kota Kediri 64111','0822-3264-0637','6282232640637','https://maps.google.com/?q=Jl+Merbabu+194+Dermo+Kediri',1);
-- Admin credential harus dibuat dengan password_hash; jangan gunakan password contoh/plaintext.
-- Ulasan seed ditambahkan manual sesuai wireframe untuk pengujian dan dibersihkan sebelum deploy.
