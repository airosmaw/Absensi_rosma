<?php
session_start();
include __DIR__ . '/../../database/database.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_lengkap'];
    $nip = $_POST['nip'];
    $no_tlpn = $_POST['no_tlpn'];
    $tanggal = $_POST['tanggal_masuk'];
    $jk = $_POST['jenis_kelamin'];
    $jabatan = $_POST['jabatan'];

    $sql = "INSERT INTO pegawai (nama_lengkap, nip, no_tlpn, tanggal_masuk, jenis_kelamin, jabatan)
            VALUES ('$nama', '$nip', '$no_tlpn', '$tanggal', '$jk', '$jabatan')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_message'] = "Data pegawai berhasil ditambahkan!";
        header("Location: ../../konten/DataPegawai/index.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Gagal menambahkan data pegawai: " . $conn->error;
        header("Location: ../../konten/DataPegawai/index.php");
        exit();
    }
}
?>
