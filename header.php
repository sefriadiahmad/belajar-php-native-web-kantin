<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Bagian atas dipakai bersama semua halaman (sejak pertemuan 9) -->
    <header class="atas">
        <span class="logo"><?= $judul ?></span>
        <button type="button" id="tombol-menu" class="tombol-menu">Menu</button>
        <nav id="nav" class="nav">
            <a href="kantin.php#daftar">Daftar Menu</a>
            <a href="kantin.php#pesan">Pesan</a>
        </nav>
    </header>