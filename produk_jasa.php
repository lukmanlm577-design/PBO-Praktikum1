<?php
require_once('./Jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

Use PBO\MarketPlace\Jasa;
use PBO\MarketPlace\VirtualAccount;
use PBO\MarketPlace\Qris;
$produk1 = new Jasa();

$produk1->setKodeProduk('P001')
        ->setNamaProduk('Laptop')
        ->setHargaProduk(1000000)
        ->setStokProduk(5);


echo "Nama Produk: " . $produk1->getNamaProduk() . "<br>";

echo "Harga Produk: Rp " . number_format($produk1->getHargaProduk(), 0, ',', '.') . "<br>";

echo "Stok Produk: " . $produk1->getStokProduk() . " Pcs" . "<br>";

echo "Total pajak:" . number_format($produk1->pajak(), 2, ',', '.') ."%"."<br>";

echo "Total Harga: Rp " . number_format($produk1->total(), 0, ',', '.') . "<br>";



echo "Metode Pembayaran: " . $produk1->payment(new Qris()) . "<br>";
echo "Metode Pembayaran: " . $produk1->payment(new VirtualAccount()) . "<br>";
?>