<?php
require 'bootstrap.php';
$user = wajibLogin();
$f = [];
foreach (['cari', 'status', 'kategori_id', 'prioritas', 'urut'] as $k) { $f[$k] = trim(input($_GET, $k)); }
$saya = input($_GET, 'saya') === '1';
if ($saya) { $f['user_id'] = $user['id']; }
$jumlah = $repo->jumlah($f);
$totalHal = max(1, (int) ceil($jumlah / 6));
$hal = min($totalHal, max(1, (int) input($_GET, 'hal')));
$data = $repo->daftar($f, $hal);
function opsi(string $nilai, string $teks, string $dipilih): string
{
    return '<option value="' . e($nilai) . '"' . ($nilai === $dipilih ? ' selected' : '') . '>' . e($teks) . '</option>';
}
atas('Pengaduan', $user, $notif, 'pengaduan');
?>
<form class="filter" method="get">
  <input name="cari" value="<?= e($f['cari']) ?>" placeholder="Cari judul atau lokasi...">
  <select name="status" aria-label="Status"><?= opsi('', 'Semua status', $f['status']) ?><?php foreach (['dikirim','diproses','selesai','ditolak'] as $s) echo opsi($s, ucfirst($s), $f['status']); ?></select>
  <select name="kategori_id" aria-label="Kategori"><?= opsi('', 'Semua kategori', $f['kategori_id']) ?><?php foreach ($repo->kategori() as $k) echo opsi((string) $k['id'], $k['nama'], $f['kategori_id']); ?></select>
  <select name="prioritas" aria-label="Prioritas"><?= opsi('', 'Semua prioritas', $f['prioritas']) ?><?php foreach (Validator::PRIORITAS as $s) echo opsi($s, ucfirst($s), $f['prioritas']); ?></select>
  <select name="urut" aria-label="Urutan"><?= opsi('', 'Terbaru', $f['urut']) ?><?= opsi('dukungan', 'Paling didukung', $f['urut']) ?></select>
  <?php if ($saya): ?><input type="hidden" name="saya" value="1"><?php endif ?>
  <button>Terapkan</button>
</form>
<p class="baris redup"><span><?= $jumlah ?> laporan ditemukan.</span>
  <a href="pengaduan.php<?= $saya ? '' : '?saya=1' ?>"><?= $saya ? 'Lihat semua' : ($user['role'] === 'admin' ? '' : 'Laporan saya saja') ?></a>
  <a href="pengaduan.php">Reset filter</a></p><br>
<div class="grid"><?php foreach ($data as $p) { kartuPengaduan($p); } ?></div>
<?php if (!$data): ?><div class="kartu kosong">Tidak ada laporan yang cocok.</div><?php endif ?>
<div class="halaman"><?php for ($i = 1; $totalHal > 1 && $i <= $totalHal; $i++): ?>
  <a class="<?= $i === $hal ? 'aktif' : '' ?>" href="?<?= e(http_build_query(['hal' => $i] + $_GET)) ?>"><?= $i ?></a>
<?php endfor ?></div>
<?php bawah();
