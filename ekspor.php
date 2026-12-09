<?php
require 'bootstrap.php';
wajibAdmin();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="pengaduan.csv"');
$out = fopen('php://output', 'w');
// awalan petik mencegah teks dibaca sebagai rumus oleh Excel
$aman = fn($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'$v" : $v;
fputcsv($out, ['ID', 'Judul', 'Kategori', 'Lokasi', 'Prioritas', 'Status', 'Pelapor', 'Dibuat', 'Rating'], ',', '"', '');
foreach ($repo->daftar([], 1, 10000) as $p) {
    fputcsv($out, array_map($aman, [$p['id'], $p['judul'], $p['kategori'], $p['lokasi'], $p['prioritas'], $p['status'], $p['pelapor'], $p['dibuat'], $p['rating']]), ',', '"', '');
}
