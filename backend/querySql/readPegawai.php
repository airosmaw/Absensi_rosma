<?php
include __DIR__ . '/../../database/database.php';
$sql = 'SELECT * FROM pegawai';
$tampil = $conn->query($sql);


$sqlJumlahPegawai = "SELECT COUNT(*) AS jumlah_pegawai FROM pegawai";
$hasil=$conn->query($sqlJumlahPegawai);
$baris= $hasil->fetch_assoc();
$sqlJumlahPegawai = $baris['jumlah_pegawai'];
?>
