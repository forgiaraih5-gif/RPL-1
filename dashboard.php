<?php
require 'koneksi.php';
if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
$user = $_SESSION['user'];
$admin = $user['role'] === 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['judul'])) {
        $db->prepare('INSERT INTO pengaduan (user_id,kategori_id,judul,lokasi,deskripsi,dibuat) VALUES (?,?,?,?,?,?)')
           ->execute([$user['id'], $_POST['kategori_id'], $_POST['judul'], $_POST['lokasi'], $_POST['deskripsi'], date('Y-m-d H:i:s')]);
    } elseif ($admin) {
        $db->prepare('UPDATE pengaduan SET status = ? WHERE id = ?')->execute([$_POST['status'], $_POST['id']]);
    }
    header('Location: dashboard.php');
    exit;
}
$kategori = $db->query('SELECT * FROM kategori')->fetchAll(PDO::FETCH_ASSOC);
$sql = 'SELECT p.*, u.nama FROM pengaduan p JOIN users u ON u.id = p.user_id';
if (!$admin) { $sql .= ' WHERE p.user_id = ' . (int) $user['id']; }
$data = $db->query($sql . ' ORDER BY p.id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><meta charset="utf-8"><title>Dashboard</title>
<h2>Halo, <?= e($user['nama']) ?></h2><a href="logout.php">Keluar</a>
<?php if (!$admin): ?>
<h3>Buat Pengaduan</h3>
<form method="post">
Judul <input name="judul"><br>
Kategori <select name="kategori_id"><?php foreach ($kategori as $k): ?><option value="<?= e($k['id']) ?>"><?= e($k['nama']) ?></option><?php endforeach ?></select><br>
Lokasi <input name="lokasi"><br>
Deskripsi <textarea name="deskripsi"></textarea><br>
<button>Kirim</button></form>
<?php endif ?>
<h3>Daftar Pengaduan</h3>
<table border="1" cellpadding="5"><tr><th>Pelapor</th><th>Judul</th><th>Lokasi</th><th>Status</th><?php if ($admin): ?><th>Ubah</th><?php endif ?></tr>
<?php foreach ($data as $p): ?>
<tr><td><?= e($p['nama']) ?></td><td><?= e($p['judul']) ?></td><td><?= e($p['lokasi']) ?></td><td><?= e($p['status']) ?></td>
<?php if ($admin): ?><td><form method="post"><input type="hidden" name="id" value="<?= e($p['id']) ?>">
<select name="status"><option>dikirim</option><option>diproses</option><option>selesai</option><option>ditolak</option></select>
<button>Simpan</button></form></td><?php endif ?></tr>
<?php endforeach ?></table>
