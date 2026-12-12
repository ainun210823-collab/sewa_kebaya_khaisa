<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$host = 'localhost'; $db = 'khaisa_rent'; $user = 'root'; $pass = '';
try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]);
} catch (PDOException $e) {
  die('Koneksi database gagal. Periksa database.sql dan config.php. Detail: ' . htmlspecialchars($e->getMessage()));
}
define('BASE_URL', '/khaisa-rent-attire');
