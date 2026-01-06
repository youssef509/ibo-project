<?php
require_once '../config/config.php';

// Admin giriş kontrolü (Admin login check)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Sayfa parametresi (Page parameter)
$admin_page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .admin-header h1 {
            margin: 0;
            font-size: 24px;
        }
        .admin-welcome {
            font-size: 14px;
            margin-top: 5px;
            opacity: 0.9;
        }
        .admin-nav {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            padding: 15px 0;
        }
        .admin-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .admin-nav a {
            padding: 10px 20px;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            text-decoration: none;
            color: #495057;
            transition: all 0.3s;
            display: inline-block;
        }
        .admin-nav a:hover, .admin-nav a.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .admin-main {
            padding: 30px 0;
            min-height: 500px;
        }
        .admin-footer {
            background: #343a40;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 50px;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
        }
        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>🎛️ Admin Yönetim Paneli</h1>
            <div class="admin-welcome">
                Hoş geldiniz, <strong><?php echo $_SESSION['admin_username']; ?></strong>
            </div>
        </div>
    </header>

    <nav class="admin-nav">
        <div class="container">
            <ul>
                <li><a href="?page=dashboard" class="<?php echo ($admin_page == 'dashboard') ? 'active' : ''; ?>">📊 Dashboard</a></li>
                <li><a href="?page=menus" class="<?php echo ($admin_page == 'menus') ? 'active' : ''; ?>">📋 Menüler</a></li>
                <li><a href="?page=contents" class="<?php echo ($admin_page == 'contents') ? 'active' : ''; ?>">📝 İçerikler</a></li>
                <li><a href="?page=gallery" class="<?php echo ($admin_page == 'gallery') ? 'active' : ''; ?>">🖼️ Galeri</a></li>
                <li><a href="?page=messages" class="<?php echo ($admin_page == 'messages') ? 'active' : ''; ?>">✉️ Mesajlar</a></li>
                <li><a href="../index.php" target="_blank">🌐 Siteyi Görüntüle</a></li>
                <li style="margin-left: auto;"><a href="logout.php" class="logout-btn">🚪 Çıkış</a></li>
            </ul>
        </div>
    </nav>

    <main class="admin-main container">
        <?php
        // Sayfa içeriğini yükleme (Load page content)
        switch ($admin_page) {
            case 'dashboard':
                include 'pages/dashboard.php';
                break;
            case 'menus':
                include 'pages/menus.php';
                break;
            case 'contents':
                include 'pages/contents.php';
                break;
            case 'gallery':
                include 'pages/gallery.php';
                break;
            case 'messages':
                include 'pages/messages.php';
                break;
            default:
                include 'pages/dashboard.php';
        }
        ?>
    </main>

    <footer class="admin-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?> - Admin Panel</p>
        </div>
    </footer>
</body>
</html>
