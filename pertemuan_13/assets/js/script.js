// assets/js/script.js

// ===== HELPER ERROR =====
function tampilkanError(idElemen, pesan) {
  const el = document.getElementById(idElemen);
  if (el) { el.textContent = pesan; el.style.display = 'block'; }
}
function bersihkanError() {
  document.querySelectorAll('.field-error').forEach(function (el) {
    el.textContent = ''; el.style.display = 'none';
  });
}
function validEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

// ===== VALIDASI FORM REGISTER =====
function validasiRegister() {
  bersihkanError();
  let ok = true;
  const nama    = document.getElementById('name').value.trim();
  const email   = document.getElementById('email').value.trim();
  const pass    = document.getElementById('password').value;
  const konfirm = document.getElementById('konfirm_password').value;
  const alamat  = document.getElementById('address').value.trim();

  if (nama.length < 3 || nama.length > 100) { tampilkanError('nameError', 'Nama harus 3–100 karakter!'); ok = false; }
  if (!validEmail(email))                   { tampilkanError('emailError', 'Format email tidak valid!'); ok = false; }
  if (pass.length < 6)                      { tampilkanError('passwordError', 'Password minimal 6 karakter!'); ok = false; }
  if (pass !== konfirm)                     { tampilkanError('konfirmError', 'Konfirmasi password tidak cocok!'); ok = false; }
  if (alamat.length < 10)                   { tampilkanError('addressError', 'Alamat minimal 10 karakter!'); ok = false; }
  return ok;
}

// ===== VALIDASI FORM EDIT (Latihan 3 + Latihan 1) =====
function validasiEdit() {
  bersihkanError();
  let ok = true;
  const nama   = document.getElementById('name').value.trim();
  const email  = document.getElementById('email').value.trim();
  const alamat = document.getElementById('address').value.trim();
  const passBaru = document.getElementById('new_password').value;

  if (nama.length < 3 || nama.length > 100) { tampilkanError('nameError', 'Nama harus 3–100 karakter!'); ok = false; }
  if (!validEmail(email))                   { tampilkanError('emailError', 'Format email tidak valid!'); ok = false; }
  if (alamat.length < 10)                   { tampilkanError('addressError', 'Alamat minimal 10 karakter!'); ok = false; }
  if (passBaru !== '' && passBaru.length < 6) {
    tampilkanError('newPasswordError', 'Password baru minimal 6 karakter!'); ok = false;
  }
  return ok;
}

// ===== KONFIRMASI HAPUS (kirim via form POST + token CSRF) =====
function konfirmasiHapus(id) {
  if (confirm('Yakin ingin menghapus data pengguna ini?\nData akan dipindahkan ke arsip dan akun Anda akan logout.')) {
    document.getElementById('hapusId').value = id;
    document.getElementById('formHapus').submit();
  }
}

// ===== KONFIRMASI PULIHKAN =====
function konfirmasiPulihkan(id) {
  if (confirm('Pulihkan data pengguna ini?')) {
    document.getElementById('pulihkanId').value = id;
    document.getElementById('formPulihkan').submit();
  }
}

// ===== TOGGLE PASSWORD VISIBILITY =====
function togglePassword(idInput, idIcon) {
  const input = document.getElementById(idInput);
  const icon  = document.getElementById(idIcon);
  if (input.type === 'password') { input.type = 'text';     icon.textContent = '🙈'; }
  else                           { input.type = 'password'; icon.textContent = '👁️'; }
}

document.addEventListener('DOMContentLoaded', function () {
  // Auto hilangkan alert setelah 4 detik
  document.querySelectorAll('.alert').forEach(function (alertEl) {
    setTimeout(function () {
      alertEl.style.transition = 'opacity 0.5s';
      alertEl.style.opacity = '0';
      setTimeout(function () { alertEl.remove(); }, 500);
    }, 4000);
  });

  // Highlight baris tabel saat hover
  document.querySelectorAll('table tbody tr').forEach(function (row) {
    row.addEventListener('mouseenter', function () { this.style.backgroundColor = '#e8f4fd'; });
    row.addEventListener('mouseleave', function () { this.style.backgroundColor = ''; });
  });
});