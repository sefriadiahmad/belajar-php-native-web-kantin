<?php
// =============================================
// Tahap 1 dan 2: class Produk
// abstract = abstraksi. Produk hanya konsep umum,
// tidak bisa dibuat langsung dengan new Produk(...)
// =============================================
abstract class Produk
{
    // Tahap 2: enkapsulasi, properti protected
    // tidak bisa diakses dari luar class, hanya lewat method.
    // protected (bukan private) supaya tetap bisa dipakai class turunan
    protected $nama;
    protected $harga;
    protected $stok;

    // constructor dijalankan otomatis saat new
    public function __construct($nama, $harga, $stok)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    // getter: cara membaca properti dari luar class
    public function getNama()
    {
        return $this->nama;
    }

    public function getHarga()
    {
        return $this->harga;
    }

    public function getStok()
    {
        return $this->stok;
    }

    public function isHabis()
    {
        return $this->stok == 0;
    }

    // dipakai pesan.php: apakah stok cukup untuk jumlah ini
    public function cukup($jumlah)
    {
        return $jumlah <= $this->stok;
    }

    public function hargaRupiah()
    {
        return "Rp" . number_format($this->harga, 0, ",", ".");
    }

    // Tahap 3: setiap class turunan WAJIB menulis isi method ini
    abstract public function getKategori();

    abstract public function getSatuan();

    // aturan stok sama dengan pertemuan 9, sekarang tinggal di dalam class
    public function keterangan()
    {
        if ($this->stok == 0) {
            return "HABIS";
        } elseif ($this->stok <= 5) {
            return "Sisa " . $this->stok . " " . $this->getSatuan() . ", buruan!";
        } else {
            return "Stok " . $this->stok . " " . $this->getSatuan();
        }
    }
}