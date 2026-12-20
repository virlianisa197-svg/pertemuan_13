<?php
// users/hapus.php : DELETE (versi SOFT DELETE - Latihan 2)
// Controller murni: tanpa HTML, selalu berakhir dengan redirect.
require_once '../config/koneksi.php';
requireLogin();

// Hanya menerima POST (dikirim dari form tersembunyi di dataUser.php)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dataUser.php');
    exit;
}

// Cek token CSRF
if (!csrfVerify($_POST['csrf_token'] ?? '')) {
    header('Location: dataUser.php?msg=csrf');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) { header('Location: dataUser.php?msg=id_invalid'); exit; }

// Latihan 4: hanya boleh menghapus data milik sendiri
if ($id !== (int)$_SESSION['user_id']) {
    header('Location: dataUser.php?msg=denied');
    exit;
}

// Pastikan data ada dan belum diarsipkan
$cek = mysqli_prepare($conn, 'SELECT id FROM users WHERE id = ? AND is_deleted = 0 LIMIT 1');
if (!$cek) { die('Query gagal: ' . mysqli_error($conn)); }
mysqli_stmt_bind_param($cek, 'i', $id);
mysqli_stmt_execute($cek);
$cekResult = mysqli_stmt_get_result($cek);
$ada = mysqli_num_rows($cekResult) > 0;
mysqli_stmt_close($cek);

if (!$ada) { header('Location: dataUser.php?msg=not_found'); exit; }

// ── SOFT DELETE: tandai saja, bukan hapus sungguhan ──
// (Hard delete versi lama:  DELETE FROM users WHERE id = ?)
$stmt = mysqli_prepare($conn, 'UPDATE users SET is_deleted = 1, deleted_at = NOW() WHERE id = ?');
if (!$stmt) { die('Query gagal: ' . mysqli_error($conn)); }
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    // Karena yang dihapus adalah akun milik sendiri, akhiri session
    session_unset();
    session_destroy();
    header('Location: ../auth/login.php?msg=account_deleted');
    exit;
} else {
    mysqli_stmt_close($stmt);
    header('Location: dataUser.php?msg=error');
    exit;
}