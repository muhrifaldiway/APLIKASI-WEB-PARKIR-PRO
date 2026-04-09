<?php
// File: app/controllers/AreaController.php
session_start();
require_once '../config/database.php';

// Proteksi akses admin
if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../views/auth/login.php");
    exit();
}

// 1. Logika untuk MENAMBAH Data (Create)
if (isset($_POST['btn_simpan'])) {
    $nama_area = mysqli_real_escape_string($conn, $_POST['nama_area']);

    // Cek apakah nama area sudah ada (mencegah duplikat)
    $cek = mysqli_query($conn, "SELECT * FROM tb_area_parkir WHERE nama_area = '$nama_area'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: ../../views/admin/kelola_area.php?error=duplikat");
    } else {
        $query = "INSERT INTO tb_area_parkir (nama_area) VALUES ('$nama_area')";
        if (mysqli_query($conn, $query)) {
            header("Location: ../../views/admin/kelola_area.php?msg=simpan_sukses");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    exit();
}

// 2. Logika untuk MENGHAPUS Data (Delete)
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    
    $query = "DELETE FROM tb_area_parkir WHERE id_area = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: ../../views/admin/kelola_area.php?msg=hapus_sukses");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}
?>