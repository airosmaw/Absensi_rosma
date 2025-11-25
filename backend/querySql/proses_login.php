<?php
session_start();
include __DIR__ . '/../../database/database.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM pengguna WHERE email='$email' AND password='$password' LIMIT 1";
    $hasil = $conn->query($sql);

    if ($hasil->num_rows > 0) {
        $row = $hasil->fetch_assoc();

        $_SESSION['id_pengguna'] = $row['id_pengguna'];
        $_SESSION['nama'] = $row['nama'];
        $_SESSION['email'] = $row['email'];

        header("Location: ../../sidebarMenu.php");
        exit;
    } else {
        echo "<script>alert('Email atau Password salah!'); window.location='../../index.php';</script>";
    }
}
?>
