<?php
require 'bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$nama, $username, $password] = [trim(input($_POST, 'nama')), trim(input($_POST, 'username')), input($_POST, 'password')];
    $error = Validator::akun($nama, $username, $password);
    $q = $db->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
    $q->execute([$username]);
    if ($q->fetchColumn() > 0) { $error[] = 'Username sudah dipakai.'; }
    if (!$error) {
        $db->prepare('INSERT INTO users (nama, username, password, role) VALUES (?,?,?,?)')
           ->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT), 'mahasiswa']);
        flash([], 'Akun dibuat. Silakan masuk.');
        ke('index.php');
    }
    flash($error);
    ke('register.php');
}
kepala('Daftar');
tampilFlash();
?>
<main style="max-width:440px;margin:40px auto"><form method="post" class="kartu">
  <h2>Buat akun mahasiswa</h2><?= csrf() ?>
  <label>Nama lengkap <input name="nama" required></label>
  <label>Username <input name="username" required></label>
  <label>Password <input type="password" name="password" required minlength="6"></label>
  <button>Daftar</button> <a href="index.php">Sudah punya akun</a>
</form></main></body></html>
