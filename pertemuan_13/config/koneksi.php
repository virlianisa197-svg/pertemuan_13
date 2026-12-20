<?php
// config/koneksi.php
// Koneksi database + fungsi helper (session, proteksi, CSRF, escape output)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db_server = "localhost";
$db_user   = "root";
$db_pass   = "";
$db_name   = "database_baru";

$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
if (!$conn) {
    die("<script>alert('Gagal tersambung dengan database.')</script>");
}
mysqli_set_charset($conn, 'utf8mb4');

/** Wajib login. Panggil di bagian atas halaman yang dilindungi (folder users/). */
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../auth/login.php');
        exit; // wajib: hentikan eksekusi setelah redirect
    }
}

/** Escape output (anti XSS) */
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Buat / ambil token CSRF */
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Verifikasi token CSRF yang dikirim form */
function csrfVerify($token) {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}