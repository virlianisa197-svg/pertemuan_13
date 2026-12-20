<?php
// users/arsip.php : daftar data yang sudah di-soft delete + tombol Pulihkan
require_once '../config/koneksi.php';
requireLogin();

$daftarPesan = [
    'restored'   => ['Data pengguna berhasil dipulihkan.', 'success'],
    'not_found'  => ['Data arsip tidak ditemukan.', 'error'],
    'id_invalid' => ['ID tidak valid.', 'error'],
    'csrf'       => ['Permintaan tidak valid (token keamanan salah).', 'error'],
    'error'      => ['Terjadi kesalahan sistem.', 'error'],
];
$msg       = $_GET['msg'] ?? '';
$notif     = $daftarPesan[$msg][0] ?? '';
$notifType = $daftarPesan[$msg][1] ?? '';

$result = mysqli_query($conn, "SELECT id, name, email, address, deleted_at FROM users WHERE is_deleted = 1 ORDER BY deleted_at DESC");
$users = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) { $users[] = $row; }
} else {
    die('Query gagal: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Arsip Users - PWeb Akademik</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="index.php" class="brand">PWeb Akademik</a>
  <div>
    <a href="index.php">Dashboard</a>
    <a href="dataUser.php">Data Users</a>
    <a href="../auth/logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <div class="table-wrapper">
    <h2>Arsip Pengguna <span class="badge"><?= count($users) ?></span></h2>

    <?php if ($notif): ?><div class="alert alert-<?= e($notifType) ?>"><?= e($notif) ?></div><?php endif; ?>

    <?php if (empty($users)): ?>
      <p class="text-center text-muted">Arsip kosong. Belum ada data yang dihapus.</p>
    <?php else: ?>
    <div class="table-responsive">
      <table>
        <thead>
          <tr><th>No</th><th>Nama</th><th>Email</th><th>Alamat</th><th>Dihapus Pada</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($users as $user): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= e($user['name']) ?></td>
            <td><?= e($user['email']) ?></td>
            <td><?= e($user['address']) ?></td>
            <td><?= e($user['deleted_at']) ?></td>
            <td class="actions">
              <a href="javascript:void(0)" onclick="konfirmasiPulihkan(<?= (int)$user['id'] ?>)" class="btn btn-warning btn-sm">Pulihkan</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<form id="formPulihkan" action="pulihkan.php" method="POST" style="display:none">
  <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
  <input type="hidden" name="id" id="pulihkanId" value="">
</form>
<script src="../assets/js/script.js"></script>
</body>
</html>