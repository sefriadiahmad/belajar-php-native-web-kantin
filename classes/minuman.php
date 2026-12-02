<?php
// =============================================
// Tahap 3: inheritance, Minuman juga turunan Produk,
// ditambah satu properti sendiri: $dingin
// =============================================
class Minuman extends Produk
{
    protected $dingin;

    public function __construct($nama, $harga, $stok, $dingin)
    {
        // jalankan constructor milik Produk dulu
        parent::__construct($nama, $harga, $stok);
        $this->dingin = $dingin;
    }

    public function getKategori()
    {
        return "minuman";
    }

    public function getSatuan()
    {
        return "gelas";
    }

    // Tahap 4: polimorfisme, method yang sama ditulis ulang (override)
    // sehingga hasilnya berbeda untuk minuman
    public function keterangan()
    {
        $teks = parent::keterangan();

        if ($this->dingin && !$this->isHabis()) {
            $teks = $teks . ", bisa dingin";
        }

        return $teks;
    }
}