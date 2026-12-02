<?php
// =============================================
// Tahap 3: inheritance, Makanan mewarisi semua isi Produk
// =============================================
class Makanan extends Produk
{
    public function getKategori()
    {
        return "makanan";
    }

    public function getSatuan()
    {
        return "porsi";
    }
}