<?php
// File: app/controllers/UserController.php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../views/auth/login.php");
    exit();
}

// 1. Tambah User
if (isset($_POST['btn_simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];
    $role = $_POST['role'];

    $query = "INSERT INTO tb_user (nama_lengkap, username, password, role) VALUES ('$nama', '$user', '$pass', '$role')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: ../../views/admin/kelola_user.php?msg=simpan_sukses");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}

// 2. Hapus User
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Cegah admin menghapus dirinya sendiri
    if($id != $_SESSION['id_user']) {
        mysqli_query($conn, "DELETE FROM tb_user WHERE id_user = '$id'");
        header("Location: ../../views/admin/kelola_user.php?msg=hapus_sukses");
    } else {
        header("Location: ../../views/admin/kelola_user.php");
    }
    exit();
}

// Tambahkan blok ini di app/controllers/UserController.php

// 3. Edit User
if (isset($_POST['btn_edit'])) {
    $id    = $_POST['id_user'];
    $nama  = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $user  = mysqli_real_escape_string($conn, $_POST['username']);
    $role  = $_POST['role'];
    
    // Cek Password
    if (!empty($_POST['password'])) {
        $pass = $_POST['password'];
    } else {
        $pass = $_POST['password_lama'];
    }

    $query = "UPDATE tb_user SET 
              nama_lengkap = '$nama', 
              username = '$user', 
              password = '$pass', 
              role = '$role' 
              WHERE id_user = '$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: ../../views/admin/kelola_user.php?msg=edit_sukses");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}