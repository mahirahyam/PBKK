CREATE DATABASE IF NOT EXISTS shopease11 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopease11;
CREATE TABLE IF NOT EXISTS products (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 category VARCHAR(40) NOT NULL,
 price INT UNSIGNED NOT NULL,
 icon VARCHAR(20) NOT NULL,
 description TEXT NOT NULL,
 stock INT UNSIGNED NOT NULL DEFAULT 0,
 INDEX idx_category(category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO products (id,name,category,price,icon,description,stock) VALUES
(1,'Orbit 65 Mechanical Keyboard','keyboard',549000,'⌨','Keyboard mekanikal layout 65% dengan switch linear.',12),
(2,'Glide Wireless Mouse','mouse',289000,'🖱','Mouse ringan dengan koneksi wireless.',18),
(3,'Echo Studio Headset','audio',399000,'🎧','Headset dengan bantalan lembut dan mikrofon.',8),
(4,'Terrain XL Deskmat','desk',129000,'▰','Alas meja ukuran XL dengan permukaan halus.',24),
(5,'Nova TKL Keyboard','keyboard',459000,'⌨','Keyboard tenkeyless untuk meja yang ringkas.',10),
(6,'Arc Monitor Stand','desk',219000,'▣','Penyangga monitor dengan ruang penyimpanan.',6);
CREATE TABLE IF NOT EXISTS employees (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 email VARCHAR(150) NOT NULL,
 position VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO employees (id,name,email,position) VALUES
(1,'Raka Pratama','raka@example.com','Gudang'),(2,'Nadia Putri','nadia@example.com','Kasir');
