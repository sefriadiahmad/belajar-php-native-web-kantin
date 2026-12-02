<?php
session_start();
include "data.php";

// =============================================
// Pertemuan 10: membaca kiriman form dengan $_POST
// Tahap 5: menu dikirim sebagai jumlah[nomor menu] => porsi
// =============================================
// isian POST bisa berupa array kalau orang sengaja mengirim nama[]=x
$nama = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
$jumlah = $_POST["jumlah"] ?? [];
$catatan = is_string($_POST["catatan"] ?? null) ? trim($_POST["catatan"]) : "";

// jumlah harus berupa array, isian bisa diakali lewat curl
if (!is_array($jumlah)) {
    $jumlah = [];
}

// =============================================
// Pertemuan 10: validasi di server (JavaScript bisa dimatikan)
// =============================================
$error = [];

if ($nama == "") {
    $error[] = "Nama wajib diisi.";
} elseif (strlen($nama) > 50) {
    $error[] = "Nama paling panjang 50 huruf.";
}

if (strlen($catatan) < 20) {
    $error[] = "Catatan minimal 20 huruf.";
}

// =============================================
// Tahap 5: isi object Pesanan, hanya menu yang porsinya lebih dari 0.
// Pengecekan stok memakai method milik object menu.
// =============================================
$pesanan = new Pesanan($nama, $catatan);
$menuBermasalah = false;

foreach ($jumlah as $i => $porsi) {
    // isian yang bukan angka dianggap 0 porsi
    $porsi = is_numeric($porsi) ? (int) $porsi : 0;

    if ($porsi <= 0) {
        continue;
    }

    if (!isset($menu[$i]) || $menu[$i]->isHabis()) {
        $error[] = "Ada menu yang tidak tersedia.";
        $menuBermasalah = true;
        break;
    }

    if (!$menu[$i]->cukup($porsi)) {
        $error[] = $menu[$i]->getNama() . " hanya tersisa " . $menu[$i]->getStok() . " " . $menu[$i]->getSatuan() . ".";
        $menuBermasalah = true;
        continue;
    }

    $pesanan->tambah($menu[$i], $porsi);
}

// tidak ada satu pun menu yang diisi porsinya
if (count($pesanan->getIsi()) == 0 && !$menuBermasalah) {
    $error[] = "Pilih minimal satu menu.";
}

// =============================================
// Pertemuan 10: kalau ada error, kembali ke form di kantin.php.
// Error dan isian lama dititipkan di session (flash message).
// =============================================
if (count($error) > 0) {
    $_SESSION["error"] = $error;
    $_SESSION["lama"] = ["nama" => $nama, "jumlah" => $jumlah, "catatan" => $catatan];
    header("Location: kantin.php#pesan");
    exit;
}

// =============================================
// Pertemuan 10: session (ingat selama browser dibuka)
// dan cookie (ingat 7 hari)
// =============================================
$_SESSION["nama"] = $nama;
$_SESSION["jumlah_pesanan"] = ($_SESSION["jumlah_pesanan"] ?? 0) + 1;
setcookie("nama_terakhir", $nama, time() + 7 * 24 * 60 * 60);
?>
<?php include "header.php"; ?>

    <main>
        <section>
            <h2>Pesanan Diterima</h2>
            <!-- Pertemuan 10: semua isian pengguna dicetak lewat htmlspecialchars -->
            <p>Terima kasih, <b><?= htmlspecialchars($pesanan->getNama()) ?></b>.</p>
            <!-- Tahap 5: rincian dibaca dari object Pesanan -->
            <table class="tabel">
                <tr>
                    <th>Menu</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
                <?php foreach ($pesanan->getIsi() as $baris) { ?>
                    <tr>
                        <td><?= $baris["produk"]->getNama() ?></td>
                        <td><?= $baris["jumlah"] ?> <?= $baris["produk"]->getSatuan() ?></td>
                        <td><?= $baris["produk"]->hargaRupiah() ?></td>
                        <td><?= rupiah($baris["produk"]->getHarga() * $baris["jumlah"]) ?></td>
                    </tr>
                <?php } ?>
            </table>
            <p>Subtotal: <?= rupiah($pesanan->subtotal()) ?></p>
            <?php if ($pesanan->diskon() > 0) { ?>
                <p>Diskon <?= Pesanan::PERSEN_DISKON ?>%: -<?= rupiah($pesanan->diskon()) ?></p>
            <?php } ?>
            <p>Total bayar: <b><?= rupiah($pesanan->total()) ?></b></p>
            <p>Diantar ke: <?= htmlspecialchars($pesanan->getCatatan()) ?></p>
            <p><a href="kantin.php">Kembali ke menu</a></p>
        </section>
    </main>

<?php include "footer.php"; ?>