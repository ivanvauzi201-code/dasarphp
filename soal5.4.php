<?php
$daftarNilai = [
    ['Alice', 85],
    ['Bob', 92],
    ['Charlie', 78],
    ['David', 64],
    ['Eva', 90],
];

// Hitung total nilai untuk mencari rata-rata kelas
$totalNilai = 0;
foreach ($daftarNilai as $siswa) {
    $totalNilai += $siswa[1];
}

$rataRata = $totalNilai / count($daftarNilai);

echo "Rata-rata nilai kelas: $rataRata <br>";
echo "Daftar siswa yang mencapai nilai di atas rata-rata kelas:<br>";

// Tampilkan siswa dengan nilai di atas rata-rata
foreach ($daftarNilai as $siswa) {
    if ($siswa[1] > $rataRata) {
        echo "Nama: {$siswa[0]}, Nilai: {$siswa[1]} <br>";
    }
}
?>