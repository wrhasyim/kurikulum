<?php
// config/database.php

$host = 'localhost';
$user = 'root'; // Ganti dengan username database Anda
$pass = '';     // Ganti dengan password database Anda
$dbname = 'db_kurikulum'; // Nama database yang akan kita gunakan

// Membuat koneksi menggunakan MySQLi (Object-Oriented)
$conn = new mysqli($host, $user, $pass, $dbname);

// Memeriksa apakah koneksi berhasil
if ($conn->connect_error) {
    die("Koneksi Database Gagal: " . $conn->connect_error);
}
?>