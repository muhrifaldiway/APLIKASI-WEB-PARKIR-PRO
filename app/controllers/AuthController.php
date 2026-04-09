<?php
// File: app/controllers/AuthController.php
session_start();

// Hubungkan dengan file database.php
require_once '../config/database.php';


// ==========================================
// 1. LOGIKA REGISTRASI AKUN BARU
// ==========================================
if (isset($_POST['btn_register'])) {
    // Tangkap data dari form registrasi
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username     = mysqli_real_escape_string($conn, $_POST['username']);
    $password     = $_POST['password'];
    $role         = 'petugas'; // Semua yang daftar melalui form ini otomatis jadi petugas

    // Cek apakah username sudah ada di database (mencegah duplikat)
    $cek_username = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_username) > 0) {
        header("Location: ../../views/auth/register.php?error=username_ada");
    } else {
        $query_insert = "INSERT INTO tb_user (nama_lengkap, username, password, role) 
                         VALUES ('$nama_lengkap', '$username', '$password', '$role')";
        
        if (mysqli_query($conn, $query_insert)) {
            header("Location: ../../views/auth/login.php?msg=register_sukses");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    exit();
}


// ==========================================
// 2. LOGIKA LOGIN
// ==========================================
else if (isset($_POST['btn_login'])) {
    // Tangkap inputan dari form login
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Query untuk mencari user berdasarkan username
    $query = "SELECT * FROM tb_user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    // Cek apakah username ditemukan di database
    if (mysqli_num_rows($result) > 0) {
        $data_user = mysqli_fetch_assoc($result);

        // Cek kecocokan password
        if ($password === $data_user['password']) {
            
            // Jika cocok, daftarkan data ke Session
            $_SESSION['id_user']      = $data_user['id_user'];
            $_SESSION['nama_lengkap'] = $data_user['nama_lengkap'];
            $_SESSION['role']         = $data_user['role'];
            $_SESSION['status_login'] = true;

            // Redirect (Arahkan) sesuai hak akses / role dengan membawa pesan sukses
            if ($data_user['role'] == 'admin') {
                header("Location: ../../views/admin/dashboard.php?msg=login_sukses");
            } else if ($data_user['role'] == 'petugas') {
                header("Location: ../../views/petugas/kasir_masuk.php?msg=login_sukses");
            }
            exit();

        } else {
            // Jika password salah, lempar pesan error password
            header("Location: ../../views/auth/login.php?error=password");
            exit();
        }
    } else {
        // Jika username tidak ditemukan, lempar pesan error username
        header("Location: ../../views/auth/login.php?error=username");
        exit();
    }
} 


// ==========================================
// 3. JIKA FILE DIAKSES LANGSUNG TANPA FORM
// ==========================================
else {
    // Tendang kembali ke halaman login
    header("Location: ../../views/auth/login.php");
    exit();
}
?>