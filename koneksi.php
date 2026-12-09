<?php
session_start();
$db = new PDO(getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=lapor_kampus;charset=utf8mb4', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
function e($s) { return htmlspecialchars((string) $s); }
