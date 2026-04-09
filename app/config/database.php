<?php
// File: app/config/database.php

// 1. Konfigurasi Database
$host     = "localhost";
$username = "root";       // Default bawaan XAMPP/Laragon
$password = "";           // Kosongkan jika tidak ada password di komputer lab
$database = "ukk_parkir_db"; // Sesuaikan dengan nama database yang dibuat di phpMyAdmin

// 2. Membuat Koneksi (Menggunakan MySQLi)
$conn = mysqli_connect($host, $username, $password, $database);

// 3. Pengecekan Koneksi
if (!$conn) {
    // Jika gagal terhubung, tampilkan pesan error dan hentikan proses
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// Opsional: Untuk pengujian awal siswa, hapus tanda // pada baris echo di bawah ini.
// Jika di layar browser tampil "Koneksi Berhasil", berarti koneksi sudah aman.
// Setelah itu, WAJIB dihapus atau diberi // lagi agar tidak merusak tampilan web.

// echo "Koneksi Berhasil!";
?>