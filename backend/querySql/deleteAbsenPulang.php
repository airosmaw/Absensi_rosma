<?php
session_start();
include "/../database/database.php";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $hapus = mysqli_query($conn, "DELETE FROM absen_pulang WHERE id = '$id'");

    if ($hapus) {
        header("Location: ../../konten/Absensi/absenPulang.php");
        exit;
    } else {
        die("Gagal menghapus data: " . mysqli_error($conn));
    }
} else {
    header("Location: ../../konten/Absensi/absenPulang.php");
    exit;
}
