<?php
// Veritabanı bağlantı ayarları (Database connection settings)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ibo_project');

// Veritabanı bağlantısı (Database connection)
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset("utf8mb4");
    
    if ($conn->connect_error) {
        die("Bağlantı hatası: " . $conn->connect_error);
    }
} catch (Exception $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

// Oturum başlatma (Start session)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Site ayarları (Site settings)
define('SITE_URL', 'http://localhost/ibo');
define('SITE_NAME', 'BTE3003 Proje');