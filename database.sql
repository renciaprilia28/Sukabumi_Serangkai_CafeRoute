CREATE DATABASE IF NOT EXISTS sukabumi_serangkai_cafferoute CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sukabumi_serangkai_cafferoute;
CREATE TABLE IF NOT EXISTS cafes (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 address VARCHAR(255) NOT NULL,
 category VARCHAR(80) DEFAULT 'Coffee Shop',
 description TEXT,
 price_range VARCHAR(40) DEFAULT 'Rp20–50 ribu',
 opening_hours VARCHAR(100),
 lat DECIMAL(10,7) NOT NULL,
 lng DECIMAL(10,7) NOT NULL,
 wifi TINYINT(1) DEFAULT 0,
 power_outlet TINYINT(1) DEFAULT 0,
 quiet TINYINT(1) DEFAULT 0,
 is_active TINYINT(1) DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO cafes(name,address,category,description,price_range,opening_hours,lat,lng,wifi,power_outlet,quiet) VALUES
('Kopi Demo Cikole','Area Cikole, Kota Sukabumi','Coffee Shop','Data contoh cafe untuk demonstrasi aplikasi. Ganti dengan data tempat yang sudah diverifikasi.','Rp20–50 ribu','09.00–22.00',-6.9188,106.9287,1,1,1),
('Ruang Seduh Demo','Area Selabatu, Kota Sukabumi','WFC Friendly','Data contoh cafe untuk demonstrasi aplikasi. Ganti dengan data tempat yang sudah diverifikasi.','Rp25–50 ribu','10.00–23.00',-6.9215,106.9299,1,1,1),
('Sudut Kopi Demo','Area Gunungparang, Kota Sukabumi','Cafe & Eatery','Data contoh cafe untuk demonstrasi aplikasi. Ganti dengan data tempat yang sudah diverifikasi.','Rp15–35 ribu','08.00–21.00',-6.9195,106.9255,1,0,0),
('Teras Senja Demo','Area Warudoyong, Kota Sukabumi','Outdoor Cafe','Data contoh cafe untuk demonstrasi aplikasi. Ganti dengan data tempat yang sudah diverifikasi.','Rp20–45 ribu','12.00–23.00',-6.9340,106.9220,0,1,1),
('Kedai Pagi Demo','Area Cibeureum, Kota Sukabumi','Coffee Shop','Data contoh cafe untuk demonstrasi aplikasi. Ganti dengan data tempat yang sudah diverifikasi.','Rp15–30 ribu','07.00–20.00',-6.9360,106.9410,1,1,0);
