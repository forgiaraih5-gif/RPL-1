<?php
require 'bootstrap.php';
$user = wajibLogin();
if ($user['role'] === 'admin') { ke('dashboard.php'); }
$lama = ['judul' => '', 'lokasi' => '', 'deskripsi' => '', 'prioritas' => 'sedang', 'kategori_id' => ''];
$error = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($lama as $k => $v) { $lama[$k] = input($_POST, $k); }
    $foto = null;
    $file = $_FILES['foto'] ?? null;
    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $info = $file['error'] === UPLOAD_ERR_OK ? @getimagesize($file['tmp_name']) : false;
        $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'][$info[2] ?? 0] ?? null;
        if (!$ext || $file['size'] > 2 * 1024 * 1024) {
            $error[] = 'Foto harus JPG/PNG maksimal 2 MB.';
        } else {
            $foto = bin2hex(random_bytes(12)) . ".$ext";
        }
    }
    // foto dipindahkan hanya jika data lain sudah valid
    if (!$error) {
        $hasil = $layanan->buat($user['id'], (int) $lama['kategori_id'], $lama['judul'], $lama['lokasi'], $lama['deskripsi'], $lama['prioritas'], $foto);
        $error = $hasil['error'];
        if (!$error) {
            if ($foto) { move_uploaded_file($file['tmp_name'], __DIR__ . "/uploads/$foto"); }
            flash([], 'Laporan berhasil dikirim.');
            ke("detail.php?id={$hasil['id']}");
        }
    }
}
atas('Buat Laporan', $user, $notif, 'buat');
?>
<?php if ($error): ?><div class="kartu ditolak"><?= e(implode(' ', $error)) ?></div><?php endif ?>
<form method="post" enctype="multipart/form-data" class="kartu" style="max-width:720px">
  <?= csrf() ?>
  <label>Judul laporan <input name="judul" value="<?= e($lama['judul']) ?>" required minlength="5" maxlength="120" placeholder="Contoh: AC ruang kelas tidak dingin"></label>
  <div class="dua">
    <label>Kategori <select name="kategori_id" required><?php foreach ($repo->kategori() as $k): ?>
      <option value="<?= (int) $k['id'] ?>" <?= $lama['kategori_id'] == $k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option><?php endforeach ?></select></label>
    <label>Prioritas <select name="prioritas"><?php foreach (Validator::PRIORITAS as $s): ?>
      <option value="<?= $s ?>" <?= $lama['prioritas'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach ?></select></label>
  </div>
  <label>Lokasi <input name="lokasi" value="<?= e($lama['lokasi']) ?>" required minlength="3" maxlength="100" placeholder="Gedung / ruang"></label>
  <label>Deskripsi <textarea name="deskripsi" rows="5" required minlength="20" maxlength="2000" data-hitung placeholder="Jelaskan masalahnya (minimal 20 karakter)"><?= e($lama['deskripsi']) ?></textarea>
    <small id="hitung" class="redup">Maksimal 2000 karakter</small></label>
  <label>Foto bukti (opsional, JPG/PNG maks. 2 MB) <input type="file" name="foto" accept="image/jpeg,image/png"></label>
  <button>Kirim laporan</button>
</form>
<?php bawah();
