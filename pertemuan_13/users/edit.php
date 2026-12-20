<?php
// users/edit.php : UPDATE
// Latihan 1: ganti password (opsional)  | Latihan 3: validasi panjang (server + client)
// Latihan 4: hanya boleh mengedit data milik sendiri
require_once '../config/koneksi.php';
requireLogin();

// ── Ambil & validasi ID ──
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: dataUser.php?msg=id_invalid'); exit; }

// ── Latihan 4: bandingkan $_SESSION['user_id'] dengan $id ──
if ($id !== (int)$_SESSION['user_id']) {
    header('Location: dataUser.php?msg=denied');
    exit;
}

// ── Ambil data lama ──
$stmt = mysqli_prepare($conn, 'SELECT id, name, email, address FROM users WHERE id = ? AND is_deleted = 0 LIMIT 1');
if (!$stmt) { die('Query gagal: ' . mysqli_error($conn)); }
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) { header('Location: dataUser.php?msg=not_found'); exit; }

// ── Isi awal form dengan data lama ──
$error   = '';
$name    = $user['name'];
$email   = $user['email'];
$address = $user['address'];

// ── Proses form ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $address     = trim($_POST['address'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';   // Latihan 1

    $lenName = mb_strlen($name);
    $lenAddr = mb_strlen($address);

    if (!csrfVerify($_POST['csrf_token'] ?? '')) {
        $error = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($name === '' || $email === '' || $address === '') {
        $error = 'Semua field wajib diisi!';
    } elseif ($lenName < 3 || $lenName > 100) {                       // Latihan 3
        $error = 'Nama harus 3–100 karakter!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
        $error = 'Format email tidak valid!';
    } elseif ($lenAddr < 10) {                                        // Latihan 3
        $error = 'Alamat minimal 10 karakter!';
    } elseif ($newPassword !== '' && strlen($newPassword) < 6) {      // Latihan 1
        $error = 'Password baru minimal 6 karakter!';
    } else {
        // Cek email dipakai user LAIN (termasuk akun terarsip karena email UNIQUE)
        $cek = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
        mysqli_stmt_bind_param($cek, 'si', $email, $id);
        mysqli_stmt_execute($cek);
        $cekResult = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($cekResult) > 0) {
            $error = 'Email sudah digunakan oleh pengguna lain!';
        } else {
            if ($newPassword !== '') {
                // Latihan 1: password diubah HANYA jika field diisi
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $updt = mysqli_prepare($conn,
                    'UPDATE users SET name = ?, email = ?, address = ?, password = ? WHERE id = ? AND is_deleted = 0');
                mysqli_stmt_bind_param($updt, 'ssssi', $name, $email, $address, $hash, $id);
            } else {
                // Password lama tidak disentuh
                $updt = mysqli_prepare($conn,
                    'UPDATE users SET name = ?, email = ?, address = ? WHERE id = ? AND is_deleted = 0');
                mysqli_stmt_bind_param($updt, 'sssi', $name, $email, $address, $id);
            }

            if (mysqli_stmt_execute($updt)) {
                mysqli_stmt_close($updt);
                mysqli_stmt_close($cek);
                // Sinkronkan data di session (nama/email tampil di navbar & dashboard)
                $_SESSION['user_name']  = $name;
                $_SESSION['user_email'] = $email;
                header('Location: dataUser.php?msg=updated');
                exit;
            } else {
                $error = 'Gagal memperbarui data: ' . mysqli_error($conn);
            }
            mysqli_stmt_close($updt);
        }
        mysqli_stmt_close($cek);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User - <?= e($user['name']) ?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="index.php" class="brand">PWeb Akademik</a>
  <div><a href="dataUser.php">← Kembali</a><a href="../auth/logout.php">Logout</a></div>
</nav>

<div class="form-card">
  <h2>Edit Data Pengguna</h2>
  <p class="text-center" style="color:#666;font-size:13px;margin-bottom:20px">
    ID Pengguna: <strong>#<?= (int)$user['id'] ?></strong>
  </p>

  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

  <form action="edit.php?id=<?= (int)$user['id'] ?>" method="POST" onsubmit="return validasiEdit()">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

    <div class="form-group">
      <label for="name">Nama Lengkap</label>
      <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap" value="<?= e($name) ?>">
      <small class="field-error" id="nameError"></small>
    </div>
    <div class="form-group">
      <label for="email">Alamat Email</label>
      <input type="email" id="email" name="email" placeholder="contoh@email.com" value="<?= e($email) ?>">
      <small class="field-error" id="emailError"></small>
    </div>
    <div class="form-group">
      <label for="address">Alamat Lengkap</label>
      <textarea id="address" name="address" rows="3" placeholder="Jl. Contoh No.1, Kota"><?= e($address) ?></textarea>
      <small class="field-error" id="addressError"></small>
    </div>
    <div class="form-group">
      <label for="new_password">Password Baru (kosongkan jika tidak diubah)</label>
      <div class="pwd-wrap">
        <input type="password" id="new_password" name="new_password" placeholder="Isi jika ingin mengganti password" autocomplete="new-password">
        <span class="toggle" id="togglePwdBaru" onclick="togglePassword('new_password','togglePwdBaru')">👁️</span>
      </div>
      <small class="field-error" id="newPasswordError"></small>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      <a href="dataUser.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>