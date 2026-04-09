<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Parkir</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="custom-alert-overlay" id="alertOverlay">
    <div class="custom-alert-box" id="alertBox">
        <div class="custom-alert-icon">✖</div>
        <div class="custom-alert-title" id="alertTitle">Info</div>
        <div class="custom-alert-text" id="alertMessage">Pesan.</div>
        <button class="custom-alert-btn" onclick="closeAlert()">Mengerti</button>
    </div>
</div>

<div class="custom-alert-overlay" id="confirmOverlay">
    <div class="custom-alert-box" id="confirmBox">
        <div class="custom-alert-icon" style="color: #ffc107;">❓</div>
        <div class="custom-alert-title">Konfirmasi Hapus</div>
        <div class="custom-alert-text" id="confirmMessage">Apakah Anda yakin?</div>
        <div class="confirm-btn-group">
            <button class="btn-cancel" onclick="closeConfirm()">Batal</button>
            <a href="#" id="confirmActionBtn" class="btn-danger-confirm">Hapus</a>
        </div>
    </div>
</div>