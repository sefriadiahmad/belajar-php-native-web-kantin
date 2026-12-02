<?php
// Pertemuan 10: session dimulai paling atas, sebelum ada HTML apa pun
session_start();

// Pertemuan 11: data.php sekarang memanggil semua class dan membuat object menu
include "data.php";

// =============================================
// Pertemuan 9: jam buka dengan switch
// =============================================
$hari = date("N"); // 1 = Senin, 2 = Selasa, ... 7 = Minggu

switch ($hari) {
    case 6:
        $jamBuka = "Sabtu: buka 07.00 sampai 12.00";
        break;
    case 7:
        $jamBuka = "Minggu: kantin tutup";
        break;
    default:
        $jamBuka = "Hari kuliah: buka 07.00 sampai 16.00";
}

// Pertemuan 9: hitung menu yang habis (Tahap 1: sekarang lewat method isHabis)
$jumlahHabis = 0;
foreach ($menu as $item) {
    if ($item->isHabis()) {
        $jumlahHabis++;
    }
}

// Pertemuan 9: cari menu termurah (Tahap 1: sekarang lewat method getHarga)
$termurah = $menu[0];
for ($i = 1; $i < count($menu); $i++) {
    if ($menu[$i]->getHarga() < $termurah->getHarga()) {
        $termurah = $menu[$i];
    }
}

// Pertemuan 10: filter kategori lewat alamat, contoh kantin.php?kategori=minuman
$pilihan = is_string($_GET["kategori"] ?? null) ? $_GET["kategori"] : "semua";

// Pertemuan 10: cookie nama terakhir, untuk mengisi form otomatis
// cookie bisa diminta sebagai array lewat nama_terakhir[]=x
$namaTerakhir = is_string($_COOKIE["nama_terakhir"] ?? null) ? $_COOKIE["nama_terakhir"] : "";

// =============================================
// Pertemuan 10: ambil titipan dari pesan.php (flash message), lalu hapus.
// Tahap 5: isian menu sekarang berupa jumlah porsi per nomor menu
// =============================================
$errorForm = $_SESSION["error"] ?? [];
$lama = $_SESSION["lama"] ?? ["nama" => $namaTerakhir, "jumlah" => [], "catatan" => ""];
unset($_SESSION["error"]);
unset($_SESSION["lama"]);
?>
<?php include "header.php"; ?>

    <main>
        <!-- Pertemuan 10: sapaan dari session -->
        <?php if (isset($_SESSION["jumlah_pesanan"])) { ?>
            <p class="sapaan">
                Halo, <?= htmlspecialchars($_SESSION["nama"]) ?>.
                Kamu sudah memesan <?= $_SESSION["jumlah_pesanan"] ?> kali hari ini.
                <a href="keluar.php">Bukan kamu?</a>
            </p>
        <?php } ?>

        <section id="daftar">
            <h2>Daftar Menu</h2>
            <p class="info"><?= $jamBuka ?></p>
            <p class="info"><?= count($menu) ?> menu, <?= $jumlahHabis ?> habis. Paling murah: <?= $termurah->getNama() ?>.</p>
            <p class="info">Menampilkan: <?= htmlspecialchars($pilihan) ?></p>

            <!-- Pertemuan 10: tombol filter berupa tautan -->
            <div class="filter">
                <a class="tombol-filter <?= $pilihan == "semua" ? "aktif" : "" ?>" href="kantin.php">Semua</a>
                <a class="tombol-filter <?= $pilihan == "makanan" ? "aktif" : "" ?>" href="kantin.php?kategori=makanan">Makanan</a>
                <a class="tombol-filter <?= $pilihan == "minuman" ? "aktif" : "" ?>" href="kantin.php?kategori=minuman">Minuman</a>
            </div>

            <!-- Tahap 1 sampai 4: kartu memakai method object, aturan stok ada di dalam class -->
            <div id="wadah-menu" class="wadah-menu">
                <?php foreach ($menu as $item) {
                    // lewati kartu yang kategorinya tidak dipilih
                    if ($pilihan != "semua" && $item->getKategori() != $pilihan) {
                        continue;
                    }

                    $kelas = "kartu";
                    if ($item->isHabis()) {
                        $kelas = "kartu habis";
                    }
                ?>
                    <article class="<?= $kelas ?>">
                        <h3><?= $item->getNama() ?></h3>
                        <p><?= $item->hargaRupiah() ?></p>
                        <!-- Tahap 4: satu baris kode, hasil berbeda untuk Makanan dan Minuman -->
                        <p><?= $item->keterangan() ?></p>
                    </article>
                <?php } ?>
            </div>
        </section>

        <!-- Pertemuan 10: form dikirim ke pesan.php dengan method post -->
        <section id="pesan">
            <h2>Pesan Antar ke Kelas</h2>
            <!-- Tahap 5: konstanta class dibaca dengan NamaClass::NAMA -->
            <p class="info">Belanja <?= rupiah(Pesanan::BATAS_DISKON) ?> ke atas dapat diskon <?= Pesanan::PERSEN_DISKON ?>%.</p>

            <!-- Pertemuan 10: error dari server tampil di atas form -->
            <?php if (count($errorForm) > 0) { ?>
                <ul class="daftar-error">
                    <?php foreach ($errorForm as $e) { ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php } ?>
                </ul>
            <?php } ?>

            <form id="form-pesan" action="pesan.php" method="post">
                <fieldset>
                    <legend>Data pemesan</legend>
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($lama["nama"]) ?>">
                    <p class="pesan-error" id="error-nama"></p>
                </fieldset>
                <fieldset>
                    <!-- Tahap 5: checkbox diganti jumlah porsi, seperti kasir pertemuan 6 -->
                    <legend>Menu yang dipesan (isi jumlahnya)</legend>
                    <?php foreach ($menu as $i => $item) { ?>
                        <?php if (!$item->isHabis()) { ?>
                            <div class="baris-porsi">
                                <label for="m<?= $i ?>"><?= $item->getNama() ?>, <?= $item->hargaRupiah() ?></label>
                                <input type="number" class="porsi" id="m<?= $i ?>" name="jumlah[<?= $i ?>]" value="<?= (int) ($lama["jumlah"][$i] ?? 0) ?>" min="0" max="<?= $item->getStok() ?>">
                            </div>
                        <?php } ?>
                    <?php } ?>
                    <p class="pesan-error" id="error-menu"></p>
                </fieldset>
                <fieldset>
                    <legend>Catatan untuk kurir</legend>
                    <label for="catatan">Ruang kelas dan patokan</label>
                    <textarea id="catatan" name="catatan" rows="3"><?= htmlspecialchars($lama["catatan"]) ?></textarea>
                    <p class="pesan-error" id="error-catatan"></p>
                </fieldset>
                <button type="submit" class="tombol">Kirim Pesanan</button>
            </form>
        </section>
    </main>

<?php include "footer.php"; ?>