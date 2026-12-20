<?php
// users/pulihkan.php : memulihkan data soft-deleted
require_once '../config/koneksi.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: arsip.php'); exit; }
if (!csrfVerify($_POST['csrf_token'] ?? '')) { header('Location: arsip.php?msg=csrf'); exit; }

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) { header('Location: arsip.php?msg=id_invalid'); exit; }

$stmt = mysqli_prepare($conn, 'UPDATE users SET is_deleted = 0, deleted_at = NULL WHERE id = ? AND is_deleted = 1');
if (!$stmt) { die('Query gagal: ' . mysqli_error($conn)); }
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    $berhasil = mysqli_stmt_affected_rows($stmt) > 0;
    mysqli_stmt_close($stmt);
    header('Location: arsip.php?msg=' . ($berhasil ? 'restored' : 'not_found'));
} else {
    mysqli_stmt_close($stmt);
    header('Location: arsip.php?msg=error');
}
exit;