<?php
session_start();
include __DIR__ . '/../database/database.php';

$sql = 'SELECT * FROM absen_pulang';
$tampil = $conn->query($sql);

$keterangan_pulang = "SELECT COUNT(*) AS jumlah_absenPulang FROM absen_pulang";
$hasil = $conn->query($keterangan_pulang);
$baris = $hasil->fetch_assoc();
$keterangan_pulang = $baris['jumlah_absenPulang'];
?>
