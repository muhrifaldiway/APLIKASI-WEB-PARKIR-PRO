<?php
// File: app/controllers/logout.php
session_start();

// Menghapus semua data session
session_unset();
session_destroy();

// Mengarahkan kembali ke halaman login dengan mengirim pesan sukses
header("Location: ../../views/auth/login.php?msg=logout");
exit();
?>