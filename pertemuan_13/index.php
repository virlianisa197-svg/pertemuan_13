<?php
// index.php (root) : arahkan sesuai status login
require_once 'config/koneksi.php';
header('Location: ' . (isset($_SESSION['user_id']) ? 'users/index.php' : 'auth/login.php'));
exit;