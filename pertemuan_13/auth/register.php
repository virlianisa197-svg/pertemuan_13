<?php
// auth/register.php  (CREATE)
require_once '../config/koneksi.php';

if (isset($_SESSION['user_id'])) { header('Location: ../users/index.php'); exit; }

$error = '';
$name = $email = $address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirm  = $_POST['konfirm_password'] ?? '';
    $address  = trim($_POST['address'] ?? '');

    if ($name === '' || $email === '' || $password === '' || $address === '') {
        $error = 'Semua field wajib diisi!';
    } elseif (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
        $error = 'Nama harus 3–100 karakter!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
        $error = 'Format email tidak valid!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $konfirm) {
        $error = 'Konfirmasi password tidak cocok!';
    } elseif (mb_strlen($address) < 10) {
        $error = 'Alamat minimal 10 karakter!';
    } else {
        // Cek email (termasuk akun yang sudah diarsip, karena kolom email UNIQUE)
        $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) > 0) {
            $error = 'Email sudah terdaftar!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, address) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hash, $address);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_stmt_close($cek);
                $_SESSION['flash_message'] = 'Registrasi berhasil! Silakan login.';
                header('Location: login.php');
                exit;
            } else {
                $error = 'Registrasi gagal: ' . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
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
  <title>Registrasi - PWeb Akademik</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="../index.php" class="brand">PWeb Akademik</a>
  <div><a href="login.php">Login</a><a href="register.php">Daftar</a></div>
</nav>

<div class="form-card">
  <h2>Daftar Akun</h2>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

  <form action="register.php" method="POST" onsubmit="return validasiRegister()">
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
      <label for="password">Password</label>
      <div class="pwd-wrap">
        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter">
        <span class="toggle" id="togglePwd" onclick="togglePassword('password','togglePwd')">👁️</span>
      </div>
      <small class="field-error" id="passwordError"></small>
    </div>
    <div class="form-group">
      <label for="konfirm_password">Konfirmasi Password</label>
      <div class="pwd-wrap">
        <input type="password" id="konfirm_password" name="konfirm_password" placeholder="Ulangi password">
        <span class="toggle" id="togglePwdKonf" onclick="togglePassword('konfirm_password','togglePwdKonf')">👁️</span>
      </div>
      <small class="field-error" id="konfirmError"></small>
    </div>
    <div class="form-group">
      <label for="address">Alamat Lengkap</label>
      <textarea id="address" name="address" rows="3" placeholder="Jl. Contoh No.1, Kota"><?= e($address) ?></textarea>
      <small class="field-error" id="addressError"></small>
    </div>
    <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
  </form>

  <p class="text-center" style="margin-top:20px">
    Sudah punya akun? <a href="login.php" class="link-secondary">Login di sini</a>
  </p>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>