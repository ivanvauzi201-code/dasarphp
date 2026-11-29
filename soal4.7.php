<?php
$hargaProduk = 120000;
$batasDiskon = 100000;
$persenDiskon = 20;

if ($hargaProduk > $batasDiskon) {
    $nominalDiskon = ($persenDiskon / 100) * $hargaProduk;
} else {
    $nominalDiskon = 0;
}

$hargaBayar = $hargaProduk - $nominalDiskon;

echo "Harga produk: Rp " . number_format($hargaProduk, 0, ',', '.') . "<br>";
echo "Diskon (" . $persenDiskon . "%): Rp " . number_format($nominalDiskon, 0, ',', '.') . "<br>";
echo "Harga yang harus dibayar: Rp " . number_format($hargaBayar, 0, ',', '.');
?>