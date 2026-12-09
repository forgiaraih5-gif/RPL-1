<?php
require 'bootstrap.php';
$user = wajibAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim(input($_POST, 'nama'));
    $q = $db->prepare('SELECT COUNT(*) FROM kategori WHERE LOWER(nama) = LOWER(?)');
    $q->execute([$nama]);
    $error = strlen($nama) < 3 || strlen($nama) > 60 ? ['Nama kategori 3-60 karakter.'] : ($q->fetchColumn() ? ['Kategori sudah ada.'] : []);
    if (!$error) { $db->prepare('INSERT INTO kategori (nama) VALUES (?)')->execute([$nama]); }
    flash($error, 'Kategori ditambahkan.');
    ke('kategori.php');
}
atas('Kategori', $user, $notif, 'kategori');
?>
<div class="dua">
  <form method="post" class="kartu"><h2>Tambah kategori</h2><?= csrf() ?>
    <label>Nama <input name="nama" required minlength="3" maxlength="60"></label><button>Tambah</button></form>
  <div class="kartu"><table class="tabel"><tr><th>Kategori</th><th>Jumlah laporan</th></tr>
    <?php foreach ($repo->statistikKategori() as $k): ?><tr><td><?= e($k['nama']) ?></td><td><?= (int) $k['n'] ?></td></tr><?php endforeach ?>
  </table></div>
</div>
<?php bawah();
