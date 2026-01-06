<?php
require_once 'config/config.php';

// Sayfa parametresi (Page parameter)
$page = $_GET['page'] ?? 'home';

// Menüleri veritabanından çekme (Fetch menus from database)
$menus = [];
$menu_query = "SELECT * FROM menus WHERE is_active = 1 ORDER BY order_number";
$menu_result = $conn->query($menu_query);
if ($menu_result) {
    while ($row = $menu_result->fetch_assoc()) {
        $menus[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><?php echo SITE_NAME; ?></h1>
            <nav>
                <ul class="menu">
                    <?php foreach ($menus as $menu): ?>
                        <li>
                            <a href="?page=<?php echo $menu['slug']; ?>" 
                               class="<?php echo ($page == $menu['slug']) ? 'active' : ''; ?>">
                                <?php echo $menu['menu_name']; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li><a href="admin/login.php" class="admin-link">Admin Girişi</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php
        // Sayfa içeriğini yükleme (Load page content)
        switch ($page) {
            case 'home':
                include 'pages/home.php';
                break;
            case 'about':
                include 'pages/about.php';
                break;
            case 'gallery':
                include 'pages/gallery.php';
                break;
            case 'contact':
                include 'pages/contact.php';
                break;
            default:
                include 'pages/home.php';
        }
        ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. Tüm hakları saklıdır.</p>
        </div>
    </footer>
</body>
</html>
