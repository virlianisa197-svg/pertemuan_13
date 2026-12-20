<?php
// users/index.php : Dashboard (dilindungi session)
require_once '../config/koneksi.php';
requireLogin();

$user_name  = $_SESSION['user_name']  ?? 'Pengguna';
$user_email = $_SESSION['user_email'] ?? '-';

$total = 0;
$r = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE is_deleted = 0");
if ($r) { $total = (int)mysqli_fetch_assoc($r)['total']; }
$arsip = 0;
$r = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE is_deleted = 1");
if ($r) { $arsip = (int)mysqli_fetch_assoc($r)['total']; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - PWeb Akademik</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="index.php" class="brand">PWeb Akademik</a>
  <div>
    <span style="color:#cce0f5;font-size:14px">Halo, <?= e($user_name) ?></span>
    <a href="dataUser.php">Data Users</a>
    <a href="arsip.php">Arsip</a>
    <a href="../auth/logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <div class="table-wrapper">
    <h2>Selamat Datang, <?= e($user_name) ?>!</h2>
    <p>Anda telah berhasil login sebagai: <strong><?= e($user_email) ?></strong></p>

    <div class="stats">
      <div class="stat-box"><div class="num"><?= $total ?></div>Pengguna aktif</div>
      <div class="stat-box"><div class="num"><?= $arsip ?></div>Pengguna diarsipkan</div>
    </div>

    <a href="dataUser.php" class="btn btn-primary btn-sm" style="padding:10px 20px;font-size:14px">Lihat Data Users</a>
    <a href="edit.php?id=<?= (int)$_SESSION['user_id'] ?>" class="btn btn-success" style="margin-left:5px">Edit Profil Saya</a>
  </div>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>