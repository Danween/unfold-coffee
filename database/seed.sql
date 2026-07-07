-- =========================================================
-- Unfold Coffee - Sistem Informasi Penjualan Kopi Berbasis Web
-- seed.sql
-- Data awal untuk testing & demo
-- =========================================================

USE unfold_coffee;

-- =========================================================
-- Data: admin
-- Username : admin
-- Password : admin123
-- (hash dibuat dengan bcrypt, kompatibel dengan password_verify() di PHP)
-- =========================================================
INSERT INTO admin (username, password, nama_lengkap) VALUES
('admin', '$2b$12$CSeeTwvrK73n.Hdlhdyz..uB/n8lXBVHMvA/ZRm8tH9vwn.EaHMqW', 'Admin Unfold Coffee');

-- =========================================================
-- Data: menu
-- =========================================================
INSERT INTO menu (nama_menu, kategori, deskripsi, harga, stok, status) VALUES
('Espresso', 'Coffee', 'Kopi hitam pekat dengan crema khas, disajikan dalam shot kecil.', 18000, 50, 'aktif'),
('Americano', 'Coffee', 'Espresso yang diseduh dengan air panas, rasa ringan dan bold.', 20000, 50, 'aktif'),
('Cappuccino', 'Coffee', 'Perpaduan espresso, susu steamed, dan busa susu lembut.', 25000, 40, 'aktif'),
('Cafe Latte', 'Coffee', 'Espresso dengan susu steamed lebih banyak, tekstur creamy.', 25000, 40, 'aktif'),
('Kopi Susu Gula Aren', 'Coffee', 'Kopi susu khas nusantara dengan manis gula aren asli.', 22000, 60, 'aktif'),
('Matcha Latte', 'Non-Coffee', 'Matcha premium dipadukan dengan susu segar.', 27000, 30, 'aktif'),
('Chocolate Latte', 'Non-Coffee', 'Cokelat premium dengan susu steamed.', 26000, 30, 'aktif'),
('Croissant Butter', 'Snack', 'Croissant renyah dengan aroma butter yang khas.', 18000, 20, 'aktif'),
('Banana Cake', 'Snack', 'Cake pisang lembut, cocok jadi teman ngopi.', 15000, 20, 'aktif'),
('Cold Brew', 'Coffee', 'Kopi hasil seduhan dingin selama 12 jam, rasa smooth.', 24000, 25, 'aktif');

-- =========================================================
-- Data: pelanggan
-- =========================================================
INSERT INTO pelanggan (nama_pelanggan, no_hp, email, alamat) VALUES
('Ahmad Fauzi', '081234567890', '[email protected]', 'Jl. Merdeka No. 10, Bandung'),
('Siti Nurhaliza', '081298765432', '[email protected]', 'Jl. Asia Afrika No. 5, Bandung'),
('Budi Santoso', '081312345678', '[email protected]', 'Jl. Dago No. 22, Bandung'),
('Dewi Lestari', '081345678901', '[email protected]', 'Jl. Braga No. 8, Bandung');

-- =========================================================
-- Data: transaksi + detail_transaksi (contoh transaksi)
-- =========================================================

-- Transaksi 1: Ahmad Fauzi beli Cappuccino x2 dan Croissant Butter x1
INSERT INTO transaksi (kode_transaksi, id_pelanggan, id_admin, total_harga, status) VALUES
('TRX-0001', 1, 1, 68000, 'selesai');

INSERT INTO detail_transaksi (id_transaksi, id_menu, harga_satuan, jumlah, subtotal) VALUES
(1, 3, 25000, 2, 50000),
(1, 8, 18000, 1, 18000);

-- Transaksi 2: Siti Nurhaliza beli Kopi Susu Gula Aren x1 dan Banana Cake x1
INSERT INTO transaksi (kode_transaksi, id_pelanggan, id_admin, total_harga, status) VALUES
('TRX-0002', 2, 1, 37000, 'selesai');

INSERT INTO detail_transaksi (id_transaksi, id_menu, harga_satuan, jumlah, subtotal) VALUES
(2, 5, 22000, 1, 22000),
(2, 9, 15000, 1, 15000);

-- Kurangi stok menu sesuai transaksi di atas (simulasi trigger manual)
UPDATE menu SET stok = stok - 2 WHERE id_menu = 3; -- Cappuccino
UPDATE menu SET stok = stok - 1 WHERE id_menu = 8; -- Croissant Butter
UPDATE menu SET stok = stok - 1 WHERE id_menu = 5; -- Kopi Susu Gula Aren
UPDATE menu SET stok = stok - 1 WHERE id_menu = 9; -- Banana Cake