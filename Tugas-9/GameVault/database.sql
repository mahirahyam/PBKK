CREATE DATABASE IF NOT EXISTS gamevault;
USE gamevault;
CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY,email VARCHAR(255) UNIQUE,password VARCHAR(255),role VARCHAR(20));
INSERT IGNORE INTO users(email,password,role) VALUES ('admin@example.com','$2y$12$GpxXyfm4xJ.rgMxyXAlBrezgaB0LVm95EKSkgJYd18bUJpM2huUA6','admin');
CREATE TABLE IF NOT EXISTS games (id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(255) NOT NULL,genre VARCHAR(255) NOT NULL,platform VARCHAR(255) NOT NULL,status VARCHAR(255) NOT NULL,photo VARCHAR(255) NULL);
INSERT INTO games(title,genre,platform,status) VALUES ('Hollow Knight','Metroidvania','PC','Playing'),('Celeste','Platformer','PC','Completed');
