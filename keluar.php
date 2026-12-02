<?php
// Pertemuan 10: hapus session dan cookie, lalu kembali ke menu
session_start();
session_destroy();
setcookie("nama_terakhir", "", time() - 3600);
header("Location: kantin.php");
exit;