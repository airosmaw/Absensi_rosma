<?php
include __DIR__ . '/../../database/database.php';

if (isset($_POST['daftar'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $konfirmasi = mysqli_real_escape_string($conn, $_POST['konfirmasi_password']);

    if ($password !== $konfirmasi) {
        echo "<script>alert('Konfirmasi password tidak cocok!'); window.location='../../daftar.php';</script>";
        exit;
    }

    $cek = mysqli_query($conn, "SELECT * FROM pengguna WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Email sudah terdaftar! Silakan login.'); window.location='../../index.php';</script>";
        exit;
    }

    $query = mysqli_query($conn, "INSERT INTO pengguna (nama, email, password, konfirmasi_password) 
                                  VALUES ('$nama', '$email', '$password', '$konfirmasi')");

    if ($query) {
        echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='../../index.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan saat menyimpan data.'); window.location='../../daftar.php';</script>";
    }
}
?>
