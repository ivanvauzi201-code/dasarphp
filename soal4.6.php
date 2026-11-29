<?php
$nilaiSiswa = [85, 92, 78, 64, 90, 75, 88, 79, 70, 96];

// Urutkan nilai dari terkecil ke terbesar
sort($nilaiSiswa);

// Buang 2 nilai terendah dan 2 nilai tertinggi
$nilaiTerpakai = array_slice($nilaiSiswa, 2, -2);

// Hitung total dan rata-rata nilai yang digunakan
$totalNilai = array_sum($nilaiTerpakai);
$rataRata = $totalNilai / count($nilaiTerpakai);

echo "Daftar nilai awal: " . implode(", ", [85, 92, 78, 64, 90, 75, 88, 79, 70, 96]) . "<br>";
echo "Nilai yang diabaikan (2 terendah & 2 tertinggi): 64, 70, 92, 96<br>";
echo "Nilai yang digunakan: " . implode(", ", $nilaiTerpakai) . "<br>";
echo "Total nilai: $totalNilai<br>";
echo "Rata-rata nilai: $rataRata";
?>