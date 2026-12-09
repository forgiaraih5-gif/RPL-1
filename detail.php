<?php
require 'bootstrap.php';
$user = wajibLogin();
$admin = $user['role'] === 'admin';
$id = (int) input($_GET, 'id');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = input($_POST, 'aksi');
    if ($aksi === 'status' && $admin) {
        flash($layanan->ubahStatus($id, $user['id'], input($_POST, 'status'), input($_POST, 'catatan')), 'Status diperbarui.');
    } elseif ($aksi === 'tanggapi') {
        flash($layanan->tanggapi($id, $user['id'], input($_POST, 'isi')), 'Tanggapan terkirim.');
    } elseif ($aksi === 'dukung' && !$admin) {
        flash($layanan->dukung($id, $user['id']), 'Dukungan diperbarui.');
    } elseif ($aksi === 'nilai') {
        flash($layanan->nilai($id, $user['id'], (int) input($_POST, 'rating')), 'Terima kasih atas penilaiannya.');
    } elseif ($aksi === 'hapus') {
        $foto = $repo->cariId($id)['foto'] ?? null;
        $error = $layanan->hapus($id, $user['id']);
        flash($error, 'Laporan dihapus.');
        if (!$error) {
            if ($foto) { @unlink(__DIR__ . '/uploads/' . basename($foto)); }
            ke('pengaduan.php');
        }
    }
    ke("detail.php?id=$id");
}
$p = $repo->cariId($id);
if (!$p) { flash(['Pengaduan tidak ditemukan.']); ke('pengaduan.php'); }
$milik = (int) $p['user_id'] === $user['id'];
atas('Detail Laporan', $user, $notif, 'pengaduan');
?>
<div class="dua">
<div>
  <article class="kartu">
    <div class="meta"><?= badge($p['status']) ?><span class="prio <?= e($p['prioritas']) ?>">Prioritas <?= e($p['prioritas']) ?></span></div>
    <h2 style="font-size:22px;margin-top:12px"><?= e($p['judul']) ?></h2>
    <p class="redup">#<?= $id ?> &middot; <?= e($p['kategori']) ?> &middot; <?= e($p['lokasi']) ?><br><?= e($p['pelapor']) ?> &middot; <?= waktu($p['dibuat']) ?></p><br>
    <p><?= nl2br(e($p['deskripsi'])) ?></p>
    <?php if ($p['foto']): ?><img class="foto" src="foto.php?id=<?= $id ?>" alt="Foto bukti"><?php endif ?>
    <br><br><div class="baris">
      <?php if (!$admin && !$milik): ?><form method="post"><?= csrf() ?><button name="aksi" value="dukung">&#9650; Saya juga mengalami (<?= (int) $p['dukungan'] ?>)</button></form>
      <?php else: ?><span class="redup">&#9650; <?= (int) $p['dukungan'] ?> dukungan</span><?php endif ?>
      <button class="sekunder" type="button" onclick="window.print()">Cetak</button>
      <?php if ($milik && $p['status'] === 'dikirim'): ?><form method="post" data-konfirmasi="Hapus laporan ini?"><?= csrf() ?><button class="bahaya" name="aksi" value="hapus">Hapus</button></form><?php endif ?>
    </div>
  </article>
  <?php if ($admin && PengaduanService::tujuan($p['status'])): ?>
  <form method="post" class="kartu"><h2>Tindak lanjut</h2><?= csrf() ?><input type="hidden" name="aksi" value="status">
    <label>Catatan (wajib jika ditolak) <textarea name="catatan" rows="3" maxlength="1000"></textarea></label>
    <div class="baris"><?php foreach (PengaduanService::tujuan($p['status']) as $s): ?>
      <button name="status" value="<?= $s ?>" class="<?= $s === 'ditolak' ? 'bahaya' : '' ?>">Tandai <?= $s ?></button><?php endforeach ?></div>
  </form>
  <?php endif ?>
  <?php if ($milik && $p['status'] === 'selesai'): ?>
  <form method="post" class="kartu"><h2>Nilai penanganan</h2><?= csrf() ?><input type="hidden" name="aksi" value="nilai">
    <div class="baris"><?php for ($i = 1; $i <= 5; $i++): ?>
      <button name="rating" value="<?= $i ?>" class="<?= (int) $p['rating'] >= $i ? '' : 'sekunder' ?>">&#9733; <?= $i ?></button><?php endfor ?></div>
  </form>
  <?php endif ?>
</div>
<div class="kartu">
  <h2>Riwayat &amp; tanggapan</h2>
  <div class="garis-waktu">
    <div><b>Laporan dikirim</b><br><small class="redup"><?= waktu($p['dibuat']) ?></small></div>
    <?php foreach ($repo->tanggapan($id) as $t): ?>
    <div><b><?= e($t['nama']) ?></b> <?= $t['status'] ? badge($t['status']) : '' ?><br><?= nl2br(e($t['isi'])) ?><br><small class="redup"><?= waktu($t['dibuat']) ?></small></div>
    <?php endforeach ?>
  </div>
  <form method="post"><?= csrf() ?><input type="hidden" name="aksi" value="tanggapi">
    <label>Tulis tanggapan <textarea name="isi" rows="3" required maxlength="1000"></textarea></label><button>Kirim</button></form>
</div>
</div>
<?php bawah();
