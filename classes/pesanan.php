<?php
// =============================================
// Tahap 5: class Pesanan
// Aturan diskon dari pertemuan 6 kembali dipakai:
// belanja 50.000 ke atas dapat diskon 10%
// =============================================
class Pesanan
{
    const BATAS_DISKON = 50000;
    const PERSEN_DISKON = 10;

    private $nama;
    private $catatan;
    private $isi = [];

    public function __construct($nama, $catatan)
    {
        $this->nama = $nama;
        $this->catatan = $catatan;
    }

    // Produk $produk: boleh diisi Makanan atau Minuman (polimorfisme)
    public function tambah(Produk $produk, $jumlah)
    {
        $this->isi[] = ["produk" => $produk, "jumlah" => $jumlah];
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getCatatan()
    {
        return $this->catatan;
    }

    public function getIsi()
    {
        return $this->isi;
    }

    public function subtotal()
    {
        $jumlahUang = 0;
        foreach ($this->isi as $baris) {
            $jumlahUang = $jumlahUang + $baris["produk"]->getHarga() * $baris["jumlah"];
        }
        return $jumlahUang;
    }

    public function diskon()
    {
        if ($this->subtotal() >= self::BATAS_DISKON) {
            return $this->subtotal() * self::PERSEN_DISKON / 100;
        }
        return 0;
    }

    public function total()
    {
        return $this->subtotal() - $this->diskon();
    }
}