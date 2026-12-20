<?php
// users/dataUser.php : READ + tombol Edit/Hapus (hanya untuk data milik sendiri)
require_once '../config/koneksi.php';
requireLogin();

$myId = (int)$_SESSION['user_id'];

// ── Pesan notifikasi dari redirect (?msg=...) ──
$daftarPesan = [
    'deleted'    => ['Data berhasil dihapus (dipindahkan ke arsip).', 'success'],
    'updated'    => ['Data berhasil diperbarui.', 'success'],
    'not_found'  => ['Data tidak ditemukan.', 'error'],
    'id_invalid' => ['ID tidak valid.', 'error'],
    'denied'     => ['Akses ditolak! Anda hanya boleh mengedit dan menghapus data milik sendiri.', 'error'],
    'csrf'       => ['Permintaan tidak valid (token keamanan salah). Silakan coba lagi.', 'error'],
    'error'      => ['Terjadi kesalahan sistem.', 'error'],
];
$msg       = $_GET['msg'] ?? '';
$notif     = $daftarPesan[$msg][0] ?? '';
$notifType = $daftarPesan[$msg][1] ?? '';

// ── Ambil data user yang belum di-soft delete ──
$result = mysqli_query($conn, "SELECT id, name, email, address FROM users WHERE is_deleted = 0 ORDER BY id DESC");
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
  <title>Data Users - PWeb Akademik</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="index.php" class="brand">PWeb Akademik</a>
  <div>
    <a href="index.php">Dashboard</a>
    <a href="arsip.php">Arsip</a>
    <a href="../auth/logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <div class="table-wrapper">
    <h2>Daftar Pengguna <span class="badge"><?= count($users) ?></span></h2>

    <?php if ($notif): ?>
      <div class="alert alert-<?= e($notifType) ?>"><?= e($notif) ?></div>
    <?php endif; ?>

    <?php if (empty($users)): ?>
      <p class="text-center text-muted">Belum ada data pengguna.</p>
    <?php else: ?>
    <div class="table-responsive">
      <table>
        <thead>
          <tr><th>No</th><th>Nama</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($users as $user): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td>
              <?= e($user['name']) ?>
              <?php if ((int)$user['id'] === $myId): ?><span class="badge badge-me">Anda</span><?php endif; ?>
            </td>
            <td><?= e($user['email']) ?></td>
            <td><?= e($user['address']) ?></td>
            <td class="actions">
              <a href="detail.php?id=<?= (int)$user['id'] ?>" class="btn btn-primary btn-sm">Detail</a>
              <?php if ((int)$user['id'] === $myId): // Latihan 4: hanya data sendiri ?>
                <a href="edit.php?id=<?= (int)$user['id'] ?>" class="btn btn-success btn-sm">Edit</a>
                <a href="javascript:void(0)" onclick="konfirmasiHapus(<?= (int)$user['id'] ?>)" class="btn btn-danger btn-sm">Hapus</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Form tersembunyi: penghapusan dikirim via POST + token CSRF -->
<form id="formHapus" action="hapus.php" method="POST" style="display:none">
  <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
  <input type="hidden" name="id" id="hapusId" value="">
</form>

<script src="../assets/js/script.js"></script>
</body>
</html>