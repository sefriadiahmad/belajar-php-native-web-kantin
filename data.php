<?php
// =============================================
// data.php: dipakai kantin.php dan pesan.php
// Pertemuan 11: setiap menu sekarang sebuah object
// =============================================
// nama file harus sama persis dengan file di folder classes/ (huruf besar-kecil)
// kalau tidak, nanti error di hosting Linux
require_once "classes/produk.php";
require_once "classes/makanan.php";
require_once "classes/minuman.php";
require_once "classes/pesanan.php";

$judul = "Kantin Kampus B";

// Tahap 1: isi sama dengan pertemuan 9 dan 10, sekarang memakai new.
// Dulu: ["nama" => "Nasi Goreng", "harga" => 15000, "stok" => 10, "kategori" => "makanan"]
$menu = [
    new Makanan("Nasi Goreng", 15000, 10),
    new Makanan("Mie Ayam", 12000, 0),
    new Minuman("Es Teh", 4000, 25, true),
    new Makanan("Gorengan", 2000, 3),
    new Minuman("Kopi Susu", 8000, 12, true)
];

// format rupiah dipakai di beberapa tempat, jadi dibuat function
function rupiah($angka)
{
    return "Rp" . number_format($angka, 0, ",", ".");
}