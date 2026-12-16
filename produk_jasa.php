<?php
use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\qris;
use Pbo\Marketplace\virtualaccount;

require('./jasa.php');
require_once('./virtualaccount.php');
require_once('./qris.php');
$produk = new Jasa();
$produk->setKode('P0001')
       ->setNama('LAPTOP')
       ->setHarga('1000000')
       ->setStock(5);

echo "Produk: ". $produk->getNama() . "<br>";
echo "Produk: ". $produk->getHarga() . "<br>";
echo "Produk: ". $produk->getStock() . "<br>";
echo "Produk: ". $produk->pajak() . "%";
echo "<br>";
echo "<br>";
echo "Total harga setelah pajak Rp." . $produk->total();

echo "<br>";
echo "metode pembayaran: ". $produk->payment(new VirtualAccount());
echo "<br>";
echo "metode pembayaran: ". $produk->payment(new Qris());
?>