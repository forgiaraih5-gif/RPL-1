<?php
require 'koneksi.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $db->prepare('SELECT * FROM users WHERE username = ?');
    $q->execute([$_POST['username']]);
    $u = $q->fetch(PDO::FETCH_ASSOC);
    if ($u && password_verify($_POST['password'], $u['password'])) {
        $_SESSION['user'] = $u;
        header('Location: dashboard.php');
        exit;
    }
    $pesan = 'Login gagal';
}
?>
<!doctype html><meta charset="utf-8"><title>Lapor Kampus</title>
<h2>Lapor Kampus</h2><p><?= e($pesan) ?></p>
<form method="post">Username <input name="username"><br>Password <input type="password" name="password"><br><button>Masuk</button></form>
