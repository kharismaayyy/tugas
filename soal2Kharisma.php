<?php
    $saldo = $_POST["saldo"];
    $bunga = $_POST["bunga"];
    $biayaAdministrasi = $_POST["biayaadministrasi"];

    $bungaBulanan = $saldo * ($bunga / 100);
    $saldoAkhir = ($saldo + $bungaBulanan) - $biayaAdministrasi;

    echo "<p>Hasil Perhitungan</p>";
    echo "<p>Saldo Awal: <b>$saldo</b></p>";
    echo "<p>Bunga: <b>$bungaBulanan</b></p>";
    echo "<p>Biaya Administrasi: <b>$biayaAdministrasi</b></p>";
    echo "<p>Saldo Akhir: <b>$saldoAkhir</b></p>";
?>