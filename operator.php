<?php
$a = 10;
$b = 5;

$hasilTambah = $a + $b;
$hasilKurang = $a - $b;
$hasilKali   = $a * $b;
$hasilBagi   = $a / $b;
$sisaBagi    = $a % $b;
$pangkat     = $a ** $b;

echo "Hasil Tambah: $hasilTambah <br>";
echo "Hasil Kurang: $hasilKurang <br>";
echo "Hasil Kali: $hasilKali <br>";
echo "Hasil Bagi: $hasilBagi <br>";
echo "Sisa Bagi: $sisaBagi <br>";
echo "Pangkat: $pangkat <br>";

$hasilSama           = $a == $b;
$hasilTidakSama      = $a != $b;
$hasilLebihKecil     = $a < $b;
$hasilLebihBesar     = $a > $b;
$hasilLebihKecilSama = $a <= $b;
$hasilLebihBesarSama = $a >= $b;

echo "Sama: $hasilSama <br>";
echo "Tidak Sama: $hasilTidakSama <br>";
echo "Lebih Kecil: $hasilLebihKecil <br>";
echo "Lebih Besar: $hasilLebihBesar <br>";
echo "Lebih Kecil Sama: $hasilLebihKecilSama <br>";
echo "Lebih Besar Sama: $hasilLebihBesarSama <br>";

$hasilAnd  = $a && $b;
$hasilOr   = $a || $b;
$hasilNotA = !$a;
$hasilNotB = !$b;

echo "AND: $hasilAnd <br>";
echo "OR: $hasilOr <br>";
echo "NOT A: $hasilNotA <br>";
echo "NOT B: $hasilNotB <br>";

$a += $b;
echo "Setelah += : $a <br>";

$a -= $b;
echo "Setelah -= : $a <br>";

$a *= $b;
echo "Setelah *= : $a <br>";

$a /= $b;
echo "Setelah /= : $a <br>";

$a %= $b;
echo "Setelah %= : $a <br>";

$hasilIdentik      = $a === $b;
$hasilTidakIdentik = $a !== $b;

echo "Identik: $hasilIdentik <br>";
echo "Tidak Identik: $hasilTidakIdentik <br>";
?>