<?php
// ====== KONFIGURASI DATABASE ======
$H='localhost'; $U='root'; $P=''; $N='db_kontrakan';
session_start();
$pdo = new PDO("mysql:host=$H;charset=utf8mb4",$U,$P,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `$N` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `$N`");
$pdo->exec("CREATE TABLE IF NOT EXISTS units(
 id INT AUTO_INCREMENT PRIMARY KEY, nama_unit VARCHAR(100) NOT NULL, alamat VARCHAR(255) NOT NULL,
 harga INT NOT NULL DEFAULT 0, fasilitas TEXT, foto VARCHAR(100), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("CREATE TABLE IF NOT EXISTS users(
 id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, username VARCHAR(50) UNIQUE NOT NULL,
 password VARCHAR(255) NOT NULL, role ENUM('admin','penyewa') NOT NULL DEFAULT 'penyewa',
 telepon VARCHAR(20), unit_id INT NULL UNIQUE, tgl_masuk DATE NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (unit_id) REFERENCES units(id) ON DELETE SET NULL)");
// Akun admin otomatis saat pertama kali dijalankan
if(!$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn()){
  $pdo->prepare("INSERT INTO users(nama,username,password,role) VALUES('Administrator','admin',?,'admin')")
      ->execute([password_hash('admin123',PASSWORD_DEFAULT)]);
}
