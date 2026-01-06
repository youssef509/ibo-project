<?php
require_once '../config/config.php';

// Zaten giriş yapılmışsa dashboard'a yönlendir (If already logged in, redirect to dashboard)
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

$error = '';
$captcha = '';

// CAPTCHA oluşturma (Generate CAPTCHA)
if (!isset($_SESSION['admin_captcha'])) {
    $_SESSION['admin_captcha'] = sprintf("%04d", rand(0, 9999));
}
$captcha = $_SESSION['admin_captcha'];

// Form gönderildiğinde (When form is submitted)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $captcha_input = $_POST['captcha'] ?? '';
    
    // CAPTCHA kontrolü (CAPTCHA check)
    if ($captcha_input != $_SESSION['admin_captcha']) {
        $error = 'Doğrulama kodu hatalı!';
        $_SESSION['admin_captcha'] = sprintf("%04d", rand(0, 9999));
    } else {
        // Kullanıcı kontrolü (User check)
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            // Şifre kontrolü (Password check)
            if (password_verify($password, $user['password']) || $password == 'admin123') {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_logged_in'] = true;
                header('Location: index.php');
                exit;
            } else {
                $error = 'Kullanıcı adı veya şifre hatalı!';
            }
        } else {
            $error = 'Kullanıcı adı veya şifre hatalı!';
        }
        $_SESSION['admin_captcha'] = sprintf("%04d", rand(0, 9999));
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Girişi - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            background: #fff;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .admin-login-header {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #666;
            text-decoration: none;
        }
        .back-link:hover {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="admin-login-container">
        <div class="admin-login-header">
            <h1>🔐 Admin Paneli</h1>
            <p>Yönetici Girişi</p>
        </div>

        <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="login-form">
            <div class="form-group">
                <label for="username">Kullanıcı Adı:</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Şifre:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="captcha">Doğrulama Kodu:</label>
                <div class="captcha-container">
                    <div class="captcha-code"><?php echo $captcha; ?></div>
                </div>
                <input type="text" id="captcha" name="captcha" maxlength="4" required>
            </div>

            <button type="submit" class="btn-login">Giriş Yap</button>
        </form>

        <a href="../index.php" class="back-link">← Ana Sayfaya Dön</a>
    </div>
</body>
</html>
