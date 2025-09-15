<?php

$hari =$_POST['hari'];
$sewaperhari = 350000;
$sopirperhari = 150000;
$asuransiperdana = 30000;
$totalsewaperhari = $sewaperhari + $sopirperhari + $asuransiperdana;
$totalbayar = $totalsewaperhari * $hari;

        echo "Biaya Sewa Mobil Perhari: <b>Rp350.000</b></p>";
        echo "Biaya Sopir Perhari: <b>Rp150.000</b></p>";
        echo "Biaya Asuransi Perhari: <b>Rp30.000</b></p>";
        echo "Total hari: <b>$hari</b></p>";
        echo "Total Biaya Sewa Perhari: <b>Rp$totalbayar</b></p>";
?>