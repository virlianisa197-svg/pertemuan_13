<?php
// users/detail.php : READ satu user
require_once '../config/koneksi.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: dataUser.php?msg=id_invalid'); exit; }

$stmt = mysqli_prepare($conn, "SELECT id, name, email, address FROM users WHERE id = ? AND is_deleted = 0 LIMIT 1");
if (!$stmt) { die("Query gagal: " . mysqli_error($conn)); }
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) { header('Location: dataUser.php?msg=not_found'); exit; }
$isMine = ((int)$user['id'] === (int)$_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail User - <?= e($user['name']) ?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="index.php" class="brand">PWeb Akademik</a>
  <div><a href="dataUser.php">← Kembali ke Daftar</a><a href="../auth/logout.php">Logout</a></div>
</nav>

<div class="form-card">
  <h2>Detail Pengguna</h2>
  <div class="form-group"><label>ID Pengguna</label><p><strong>#<?= (int)$user['id'] ?></strong></p></div>
  <div class="form-group"><label>Nama Lengkap</label><p><?= e($user['name']) ?></p></div>
  <div class="form-group"><label>Alamat Email</label><p><?= e($user['email']) ?></p></div>
  <div class="form-group"><label>Alamat Lengkap</label><p><?= e($user['address']) ?></p></div>

  <div class="form-actions">
    <?php if ($isMine): ?>
      <a href="edit.php?id=<?= (int)$user['id'] ?>" class="btn btn-success">Edit</a>
    <?php endif; ?>
    <a href="dataUser.php" class="btn btn-primary">Kembali ke Daftar</a>
  </div>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>