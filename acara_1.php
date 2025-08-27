<?php
// Identitas
$nama = "Ahmad Maulana Febri Hananto";
$nim  = "E41240465";

// 1) Deret kelipatan 2: 2, 4, 6, ..., (10 suku)
$deret1 = [];
$total1 = 0;
for ($i = 1; $i <= 10; $i++) {
    $nilai = 2 * $i;
    $deret1[] = $nilai;
    $total1 += $nilai;
}

// 2) Deret: kali 2 lalu kurang 1, mulai 12 (10 suku)
// Hasil: 12, 24, 23, 46, 45, 90, 89, 178, 177, 354
$deret2 = [];
$total2 = 0;
$nilai = 12;
for ($i = 1; $i <= 10; $i++) {
    $deret2[] = $nilai;
    $total2 += $nilai;

    // transform untuk nilai berikutnya
    if ($i % 2 === 1) {
        $nilai *= 2;   // posisi ganjil → kali 2
    } else {
        $nilai -= 1;   // posisi genap → kurang 1
    }
}
