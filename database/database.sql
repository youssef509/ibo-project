-- BTE3003 Web Tabanlı Programlama Veritabanı
-- Database creation script

CREATE DATABASE IF NOT EXISTS ibo_project CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ibo_project;

-- Kullanıcılar tablosu (Users table)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Menüler tablosu (Menus table)
CREATE TABLE IF NOT EXISTS menus (
    id INT PRIMARY KEY AUTO_INCREMENT,
    menu_name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    order_number INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1
);

-- Sayfa içerikleri tablosu (Page contents table)
CREATE TABLE IF NOT EXISTS page_contents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    menu_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE CASCADE
);

-- Fotoğraf galerisi tablosu (Photo gallery table)
CREATE TABLE IF NOT EXISTS gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    image_name VARCHAR(255) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    description TEXT,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- İletişim mesajları tablosu (Contact messages table)
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Varsayılan kullanıcı ekleme (Default user: admin/admin123)
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Menüleri ekleme (Adding menus)
INSERT INTO menus (menu_name, slug, order_number) VALUES 
('Ana Sayfa', 'home', 1),
('Hakkımda', 'about', 2),
('Foto Galerisi', 'gallery', 3),
('İletişim', 'contact', 4);

-- Sayfa içeriklerini ekleme (Adding page contents)
INSERT INTO page_contents (menu_id, title, content) VALUES 
(1, 'Hoş Geldiniz', 'Bu web sitesine hoş geldiniz. BTE3003 Web Tabanlı Programlama dersi projesidir.'),
(2, 'Hakkımda', 'Bu proje, web tabanlı programlama dersi kapsamında geliştirilmiştir. Dinamik menü sistemi, fotoğraf galerisi ve iletişim formu içermektedir.');

-- Örnek galeri fotoğrafları (Sample gallery photos)
INSERT INTO gallery (image_name, image_path, description) VALUES 
('Fotoğraf 1', 'assets/images/photo1.jpg', 'Birinci fotoğraf'),
('Fotoğraf 2', 'assets/images/photo2.jpg', 'İkinci fotoğraf'),
('Fotoğraf 3', 'assets/images/photo3.jpg', 'Üçüncü fotoğraf');
