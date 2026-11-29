<?php
$poin = 550; // Contoh total poin yang dikumpulkan pemain

// Menggunakan operator ternary untuk menentukan hadiah tambahan
$hadiahTambahan = ($poin > 500) ? "YA" : "TIDAK";

echo "Total skor pemain adalah: $poin<br>";
echo "Apakah pemain mendapatkan hadiah tambahan? $hadiahTambahan";
?>