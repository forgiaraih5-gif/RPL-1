<?php
require 'bootstrap.php';
wajibLogin();
$p = $repo->cariId((int) input($_GET, 'id'));
$file = $p && $p['foto'] ? __DIR__ . '/uploads/' . basename($p['foto']) : '';
if (!is_file($file)) { http_response_code(404); exit; }
header('Content-Type: ' . (str_ends_with($file, '.png') ? 'image/png' : 'image/jpeg'));
header('X-Content-Type-Options: nosniff');
readfile($file);
