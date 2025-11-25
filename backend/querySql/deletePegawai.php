<?php
session_start();
include "../../database/database.php";

if (isset($_GET['id_pegawai'])) {
    $id = $_GET['id_pegawai'];

    $queryHapusAbsensiPulang = "DELETE FROM absen_pulang WHERE id_pegawai = '$id'";
    mysqli_query($conn, $queryHapusAbsensiPulang) or die("Gagal menghapus data absensi pulang: " . mysqli_error($conn));

    $queryHapusAbsensiMasuk = "DELETE FROM absen_masuk WHERE id_pegawai = '$id'";
    mysqli_query($conn, $queryHapusAbsensiMasuk) or die("Gagal menghapus data absensi masuk: " . mysqli_error($conn));

    $queryHapusPegawai = "DELETE FROM pegawai WHERE id = '$id'";
    mysqli_query($conn, $queryHapusPegawai) or die("Gagal menghapus data pegawai: " . mysqli_error($conn));

    header("Location: ../../konten/DataPegawai/dataPegawai.php");
    exit();
} else {
    echo "ID tidak ditemukan";
}
?>
