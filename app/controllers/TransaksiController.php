<?php
// File: app/controllers/TransaksiController.php
session_start();
require_once '../config/database.php';

// Proteksi: Hanya petugas yang boleh memproses transaksi
if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'petugas') {
    header("Location: ../../views/auth/login.php");
    exit();
}

// ==========================================
// LOGIKA 1: KENDARAAN MASUK
// ==========================================
if (isset($_POST['btn_masuk'])) {
    // Tangkap data dari form dan ubah plat nomor jadi huruf besar semua (Uppercase)
    $plat_nomor = strtoupper(mysqli_real_escape_string($conn, $_POST['plat_nomor']));
    $id_tarif   = $_POST['id_tarif'];
    $id_area    = $_POST['id_area'];
    $id_user    = $_SESSION['id_user']; // ID Petugas yang sedang login
    $waktu_masuk = date('Y-m-d H:i:s'); // Waktu saat tombol ditekan

    // TAHAP 1: Cek apakah kendaraan sudah terdaftar di tb_kendaraan
    $cek_kendaraan = mysqli_query($conn, "SELECT id_kendaraan FROM tb_kendaraan WHERE plat_nomor = '$plat_nomor'");
    
    if (mysqli_num_rows($cek_kendaraan) > 0) {
        // Jika sudah ada, ambil id_kendaraan-nya
        $data_kendaraan = mysqli_fetch_assoc($cek_kendaraan);
        $id_kendaraan = $data_kendaraan['id_kendaraan'];
    } else {
        // Jika belum ada, simpan plat nomor baru ke tb_kendaraan
        mysqli_query($conn, "INSERT INTO tb_kendaraan (plat_nomor) VALUES ('$plat_nomor')");
        // Ambil id yang baru saja dibuat
        $id_kendaraan = mysqli_insert_id($conn); 
    }

    // TAHAP 2: Validasi agar kendaraan yang sama tidak masuk 2 kali tanpa keluar
    $cek_parkir = mysqli_query($conn, "SELECT * FROM tb_transaksi WHERE id_kendaraan = '$id_kendaraan' AND status = 'masuk'");
    if (mysqli_num_rows($cek_parkir) > 0) {
        // Jika kendaraan masih berstatus 'masuk', tolak pendaftaran
        header("Location: ../../views/petugas/kasir_masuk.php?error=sudah_masuk");
        exit();
    }

    // TAHAP 3: Simpan data ke tb_transaksi
    $query_transaksi = "INSERT INTO tb_transaksi (id_kendaraan, id_area, id_user, id_tarif, waktu_masuk, status) 
                        VALUES ('$id_kendaraan', '$id_area', '$id_user', '$id_tarif', '$waktu_masuk', 'masuk')";
    
    if (mysqli_query($conn, $query_transaksi)) {
        header("Location: ../../views/petugas/kasir_masuk.php?msg=masuk_sukses");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}

// ==========================================
// LOGIKA 2: KENDARAAN KELUAR & BAYAR
// ==========================================
if (isset($_POST['btn_keluar'])) {
    $id_transaksi = $_POST['id_transaksi'];
    $durasi_jam   = $_POST['durasi_jam'];
    $biaya_total  = $_POST['biaya_total'];
    $waktu_keluar = date('Y-m-d H:i:s'); // Waktu saat ini

    // Update data transaksi di database
    $query_update = "UPDATE tb_transaksi 
                     SET waktu_keluar = '$waktu_keluar', 
                         durasi_jam = '$durasi_jam', 
                         biaya_total = '$biaya_total', 
                         status = 'keluar' 
                     WHERE id_transaksi = '$id_transaksi'";

    if (mysqli_query($conn, $query_update)) {
        // Jika berhasil di-update, langsung arahkan ke halaman cetak struk
        header("Location: ../../views/petugas/cetak_struk.php?id=$id_transaksi");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}
?>