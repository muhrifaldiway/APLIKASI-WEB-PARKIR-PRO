<?php
// File: views/petugas/cetak_struk.php
session_start();
require_once '../../app/config/database.php';

if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'petugas') {
    header("Location: ../auth/login.php");
    exit();
}

// Cek apakah ada ID transaksi yang dilempar dari controller
if (!isset($_GET['id'])) {
    echo "ID Transaksi tidak ditemukan!";
    exit();
}

$id_transaksi = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data transaksi secara utuh menggunakan JOIN
$query = "SELECT t.*, k.plat_nomor, tr.jenis_kendaraan, a.nama_area, u.nama_lengkap AS nama_petugas
          FROM tb_transaksi t
          JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
          JOIN tb_tarif tr ON t.id_tarif = tr.id_tarif
          JOIN tb_area_parkir a ON t.id_area = a.id_area
          JOIN tb_user u ON t.id_user = u.id_user
          WHERE t.id_transaksi = '$id_transaksi'";
          
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data transaksi tidak valid!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Parkir - <?= $data['plat_nomor']; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; background: #eee; }
        .struk-container {
            background: #fff; width: 300px; margin: 20px auto; padding: 20px;
            box-shadow: 0 0 5px rgba(0,0,0,0.2); color: #000;
        }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px dashed #000; padding-bottom: 10px; }
        .header h3 { margin: 0 0 5px 0; font-size: 18px; }
        .header p { margin: 0; font-size: 12px; }
        .content { font-size: 14px; margin-bottom: 15px; }
        .content table { width: 100%; }
        .content table td { padding: 3px 0; }
        .total { border-top: 2px dashed #000; padding-top: 10px; font-weight: bold; font-size: 16px; }
        .footer { text-align: center; font-size: 12px; margin-top: 20px; }
        
        /* Menyembunyikan elemen lain saat diprint */
        @media print {
            body { background: #fff; margin: 0; padding: 0; }
            .struk-container { box-shadow: none; margin: 0; width: 100%; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()"> <div class="struk-container">
        <div class="header">
            <h3>PARKIR MANDIRI</h3>
            <p>Jl. Pendidikan No. 1</p>
            <p>Telp: 08123456789</p>
        </div>

        <div class="content">
            <table>
                <tr><td>No. Transaksi</td><td>: #TRX-<?= $data['id_transaksi']; ?></td></tr>
                <tr><td>Petugas</td><td>: <?= $data['nama_petugas']; ?></td></tr>
                <tr><td>Waktu Masuk</td><td>: <br><?= date('d/m/Y H:i', strtotime($data['waktu_masuk'])); ?></td></tr>
                <tr><td>Waktu Keluar</td><td>: <br><?= date('d/m/Y H:i', strtotime($data['waktu_keluar'])); ?></td></tr>
                <tr><td colspan="2"><hr style="border-top: 1px dashed #ccc;"></td></tr>
                <tr><td>Plat Nomor</td><td>: <strong><?= $data['plat_nomor']; ?></strong></td></tr>
                <tr><td>Kendaraan</td><td>: <?= ucfirst($data['jenis_kendaraan']); ?></td></tr>
                <tr><td>Area</td><td>: <?= $data['nama_area']; ?></td></tr>
                <tr><td>Durasi</td><td>: <?= $data['durasi_jam']; ?> Jam</td></tr>
            </table>
        </div>

        <div class="total">
            <table>
                <tr>
                    <td>TOTAL BAYAR</td>
                    <td style="text-align: right;">Rp <?= number_format($data['biaya_total'], 0, ',', '.'); ?></td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>Terima kasih atas kunjungan Anda.<br>Barang hilang di luar tanggung jawab kami.</p>
            <button class="no-print" onclick="window.history.back()" style="padding: 8px; margin-top: 10px; cursor: pointer;">Kembali</button>
        </div>
    </div>

</body>
</html>