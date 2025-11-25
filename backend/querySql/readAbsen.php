<?php
session_start();
include __DIR__ . '/../database/database.php';

$sql = 'SELECT * FROM absen_masuk';
$tampil = $conn->query($sql);

$keterangan_masuk = "SELECT COUNT(*) AS jumlah_absenMasuk FROM absen_masuk";
$hasil = $conn->query($keterangan_masuk);
$baris = $hasil->fetch_assoc();
$keterangan_masuk = $baris['jumlah_absenMasuk'];
?>
