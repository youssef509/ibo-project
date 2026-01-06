<?php
// Giriş sayfası admin paneline taşındı (Login page moved to admin panel)
// Redirect to admin login
header('Location: admin/login.php');
exit;
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Paneli - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <h2>Giriş Paneli</h2>
            <?php if ($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Kullanıcı Adı:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Şifre:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="captcha">Doğrulama Kodu:</label>
                    <div class="captcha-display"><?php echo $_SESSION['captcha']; ?></div>
                    <input type="text" id="captcha" name="captcha" placeholder="4 haneli kodu girin" required maxlength="4">
                </div>
                <button type="submit" class="btn-login">Giriş Yap</button>
            </form>
            <div class="login-info">
                <p><small>Varsayılan kullanıcı: admin / admin123</small></p>
            </div>
        </div>
    </div>
</body>
</html>
