<?php

// Jualan Produk
// Komik dan Game
class Produk {
    public  $judul = "judul", 
            $penulis = "penulis",
            $penerbit = "penerbit",
            $harga = 0;

    public function getLabel() {
        return "$this->penulis, $this->penerbit";
    }

    public function __construct($judul, $harga) {
        $this->judul = $judul;
        $this->harga = $harga;
    }
}

$produk1 = new Produk("Buku", 50000);
$produk2 = new Produk("Pulpen", 10000);
$produk3 = new Produk("Penggaris", 15000);

echo "Produk 1: " . $produk1->judul . " - Harga: " . $produk1->harga . "\n";
var_dump($produk1);
var_dump($produk2);
var_dump($produk3);