<?php
require 'bootstrap.php';
$user = wajibLogin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notif->tandaiDibaca($user['id']);
    ke('notifikasi.php');
}
$data = $notif->daftar($user['id']);
atas('Notifikasi', $user, $notif, 'notifikasi');
?>
<div class="kartu">
  <form method="post"><?= csrf() ?><button class="sekunder">Tandai semua dibaca</button></form><br>
  <?php foreach ($data as $n): ?>
    <p style="padding:12px 0;border-bottom:1px solid var(--garis)"><?= $n['dibaca'] ? '' : '<span class="badge diproses">Baru</span> ' ?>
    <a href="detail.php?id=<?= (int) $n['pengaduan_id'] ?>"><?= e($n['pesan']) ?></a><br><small class="redup"><?= waktu($n['dibuat']) ?></small></p>
  <?php endforeach ?>
  <?php if (!$data): ?><p class="kosong">Belum ada notifikasi.</p><?php endif ?>
</div>
<?php bawah();
