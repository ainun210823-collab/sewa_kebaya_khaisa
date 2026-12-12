CREATE DATABASE IF NOT EXISTS khaisa_rent CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE khaisa_rent;

CREATE TABLE admins (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 level ENUM('owner','staff') DEFAULT 'owner'
);

CREATE TABLE kategori (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama_kategori VARCHAR(80) NOT NULL
);

CREATE TABLE baju (
 id INT AUTO_INCREMENT PRIMARY KEY,
 kategori_id INT NULL,
 nama VARCHAR(120) NOT NULL,
 ukuran VARCHAR(50) DEFAULT '-',
 warna VARCHAR(50) DEFAULT '-',
 harga_sewa DECIMAL(12,2) NOT NULL DEFAULT 0,
 stok INT NOT NULL DEFAULT 1,
 kondisi ENUM('baik','laundry','rusak') DEFAULT 'baik',
 deskripsi TEXT,
 foto VARCHAR(255),
 status ENUM('aktif','nonaktif') DEFAULT 'aktif',
 FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

CREATE TABLE pelanggan (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(120) NOT NULL,
 no_hp VARCHAR(25) NOT NULL,
 alamat TEXT,
 tgl_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE sewa (
 id INT AUTO_INCREMENT PRIMARY KEY,
 kode_sewa VARCHAR(30) NOT NULL UNIQUE,
 pelanggan_id INT NOT NULL,
 admin_id INT NULL,
 tgl_sewa DATE NOT NULL,
 tgl_kembali DATE NOT NULL,
 total DECIMAL(12,2) NOT NULL DEFAULT 0,
 dp DECIMAL(12,2) NOT NULL DEFAULT 0,
 status ENUM('booking','disewa','dikembalikan','selesai','batal') DEFAULT 'booking',
 catatan TEXT,
 dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id),
 FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
);

CREATE TABLE detail_sewa (
 id INT AUTO_INCREMENT PRIMARY KEY,
 sewa_id INT NOT NULL,
 baju_id INT NOT NULL,
 jumlah INT NOT NULL DEFAULT 1,
 harga DECIMAL(12,2) NOT NULL,
 subtotal DECIMAL(12,2) NOT NULL,
 FOREIGN KEY (sewa_id) REFERENCES sewa(id) ON DELETE CASCADE,
 FOREIGN KEY (baju_id) REFERENCES baju(id)
);

CREATE TABLE pengembalian (
 id INT AUTO_INCREMENT PRIMARY KEY,
 sewa_id INT NOT NULL UNIQUE,
 tgl_dikembalikan DATE NOT NULL,
 denda DECIMAL(12,2) DEFAULT 0,
 catatan TEXT,
 FOREIGN KEY (sewa_id) REFERENCES sewa(id) ON DELETE CASCADE
);

INSERT INTO admins(nama,username,password,level) VALUES
('Administrator','admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','owner');
INSERT INTO kategori(nama_kategori) VALUES
('Dress Pesta'),('Kebaya'),('Wisuda'),('Baju Adat'),('Jas & Setelan'),('Prewedding');

INSERT INTO baju(kategori_id,nama,ukuran,warna,harga_sewa,stok,kondisi,deskripsi,foto) VALUES
(1,'The Amelia Gown','M','Champagne',150000,1,'baik','Gaun elegan untuk pesta dan acara formal.','https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=900&q=85'),
(2,'Classic Lace Kebaya','S-M','Ivory',120000,2,'baik','Kebaya lace dengan detail feminin.','https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=900&q=85'),
(3,'Aurelia Dress','M-L','Dusty Rose',135000,1,'baik','Pilihan manis untuk momen wisuda.','https://images.unsplash.com/photo-1594552072238-b8a33785b261?auto=format&fit=crop&w=900&q=85'),
(5,'Modern Suit Set','L','Black',175000,1,'baik','Setelan formal untuk acara spesial.','https://images.unsplash.com/photo-1592878904946-b3cd8ae243d0?auto=format&fit=crop&w=900&q=85');
