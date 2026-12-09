CREATE DATABASE IF NOT EXISTS pixelgear;
USE pixelgear;
CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY,email VARCHAR(255) UNIQUE,password VARCHAR(255),role VARCHAR(20));
INSERT IGNORE INTO users(email,password,role) VALUES ('admin@example.com','$2y$12$NFyLNceJAsEm98LJg3KJNuW6ylG/36/Ppfn59Z1pAb.11ktyfpWK2','admin');
CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(255) NOT NULL,price INT NOT NULL,stock INT NOT NULL,description VARCHAR(255) NOT NULL,photo VARCHAR(255) NULL);
CREATE TABLE IF NOT EXISTS orders (id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,total INT,status VARCHAR(30),payment VARCHAR(30));
CREATE TABLE IF NOT EXISTS order_items (id INT AUTO_INCREMENT PRIMARY KEY,order_id INT,product_id INT,quantity INT,price INT);
INSERT INTO products(name,price,stock,description) VALUES ('Mechanical Keyboard',450000,10,'Switch tactile'),('Gaming Mouse',220000,15,'Sensor optik');
