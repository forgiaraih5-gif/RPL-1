<?php
require 'bootstrap.php';
$user = wajibLogin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $db->prepare('SELECT password FROM users WHERE id = ?');
    $q->execute([$user['id']]);
    $baru = input($_POST, 'baru');
    $error = !password_verify(input($_POST, 'lama'), (string) $q->fetchColumn()) ? ['Password lama salah.']
           : (strlen($baru) < 6 ? ['Password baru minimal 6 karakter.'] : []);
    if (!$error) {
        $db->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($baru, PASSWORD_DEFAULT), $user['id']]);
    }
    flash($error, 'Password diganti.');
    ke('profil.php');
}
atas('Profil', $user, $notif, 'profil');
?>
<div class="dua">
  <div class="kartu"><h2><?= e($user['nama']) ?></h2><p class="redup">Peran: <?= e(ucfirst($user['role'])) ?></p></div>
  <form method="post" class="kartu"><h2>Ganti password</h2><?= csrf() ?>
    <label>Password lama <input type="password" name="lama" required></label>
    <label>Password baru <input type="password" name="baru" required minlength="6"></label><button>Simpan</button></form>
</div>
<?php bawah();
