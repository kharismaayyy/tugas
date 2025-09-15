<?php

$upahH = 125000 * 8;
$upahL = 35000 * 3 * 2;
$upahM = ($upahH * 7) + $upahL;
$totalUpah = $upahM * 4;

echo "Upah harian adalah : Rp. " . $upahH . "<br>";
echo "Upah mingguan adalah : Rp. " . $upahM . "<br>";
echo "Total upah perkerja diterima adalah Rp. " . $totalUpah;

?>