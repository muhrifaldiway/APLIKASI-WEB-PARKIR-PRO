<?php
// File: app/controllers/TarifController.php
session_start();
require_once '../config/database.php';

// Pastikan hanya admin yang bisa melakukan aksi ini
if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../views/auth/login.php");
    exit();
}

// 1. Logika untuk MENAMBAH Data (Create)
if (isset($_POST['btn_simpan'])) {
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan']);
    $tarif = mysqli_real_escape_string($conn, $_POST['tarif_per_jam']);

    // Cek apakah jenis kendaraan tersebut sudah ada harganya
    $cek = mysqli_query($conn, "SELECT * FROM tb_tarif WHERE jenis_kendaraan = '$jenis'");
    if (mysqli_num_rows($cek) > 0) {
        // Jika sudah ada, kembalikan dengan pesan error (bisa ditangkap dengan alert nanti)
        header("Location: ../../views/admin/kelola_tarif.php?error=duplikat");
    } else {
        // Jika belum ada, simpan ke database
        $query = "INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam) VALUES ('$jenis', '$tarif')";
        if (mysqli_query($conn, $query)) {
            header("Location: ../../views/admin/kelola_tarif.php?msg=simpan_sukses");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    exit();
}

// 2. Logika untuk MENGHAPUS Data (Delete)
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    
    $query = "DELETE FROM tb_tarif WHERE id_tarif = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: ../../views/admin/kelola_tarif.php?msg=hapus_sukses");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}
?>