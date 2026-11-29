<?php
// Data awal dari soal cerita
$totalKursi = 45;
$kursiTerisi = 28;

// Hitung jumlah kursi kosong
$kursiKosong = $totalKursi - $kursiTerisi;

// Hitung persentase kursi kosong
$persenKosong = ($kursiKosong / $totalKursi) * 100;

// Tampilkan hasil
echo "Total kursi: " . $totalKursi . "<br>";
echo "Kursi terisi: " . $kursiTerisi . "<br>";
echo "Kursi kosong: " . $kursiKosong . "<br>";
echo "Persentase kursi kosong: " . number_format($persenKosong, 2, ',', '.') . "%";
?>