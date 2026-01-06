<?php
require_once '../config/config.php';

// Admin oturumunu sonlandır (End admin session)
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);

header('Location: login.php');
exit;
