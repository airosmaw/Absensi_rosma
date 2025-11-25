<?php
session_start();
include "../../database/database.php";

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $nip = $_POST['nip'];
    $no_tlpn = $_POST['no_tlpn'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $jabatan = $_POST['jabatan'];

    $stmt = $conn->prepare("UPDATE pegawai SET nama_lengkap = ?, nip = ?, no_tlpn = ?, tanggal_masuk = ?, jenis_kelamin = ?, jabatan = ? WHERE id = ?");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssssssi", 
        $nama_lengkap, 
        $nip, 
        $no_tlpn, 
        $tanggal_masuk, 
        $jenis_kelamin, 
        $jabatan, 
        $id
    );

    if ($stmt->execute()) {
        header("Location: ../../konten/DataPegawai/dataPegawai.php");
        exit;
    } else {
        echo "Gagal Update Data Pegawai: " . $stmt->error;
    }

    $stmt->close();
}
?>
