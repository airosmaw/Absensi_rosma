<?php
session_start();
include "../../database/database.php";

if (!isset($_GET['id'])) {
    header("Location: ../../konten/Absensi/absenMasuk.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM absen_masuk WHERE id = '$id'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    header("Location: ../../konten/Absensi/absenMasuk.php");
    exit;
}

if (isset($_POST['update'])) {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $jamMasuk = mysqli_real_escape_string($conn, $_POST['jam_masuk']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $upd = mysqli_query($conn, "
        UPDATE absen_masuk 
        SET tanggal='$tanggal', jam_masuk='$jamMasuk', keterangan='$keterangan' 
        WHERE id='$id'
    ");

    if ($upd) {
        header("Location: ../../konten/Absensi/absenMasuk.php");
        exit;
    } else {
        die("Gagal update: " . mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Absen Masuk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="fw-bold mb-4 text-center">Edit Absen Masuk</h3>
  <form method="POST" class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Tanggal</label>
      <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Jam Masuk</label>
      <input type="time" name="jam_masuk" class="form-control" value="<?= $data['jam_masuk'] ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Status</label>
      <select name="keterangan" class="form-select" required>
        <option value="Hadir" <?= $data['keterangan'] == 'Hadir' ? 'selected' : '' ?>>Hadir</option>
        <option value="Izin" <?= $data['keterangan'] == 'Izin' ? 'selected' : '' ?>>Izin</option>
        <option value="Sakit" <?= $data['keterangan'] == 'Sakit' ? 'selected' : '' ?>>Sakit</option>
        <option value="Alpha" <?= $data['keterangan'] == 'Alpha' ? 'selected' : '' ?>>Alpha</option>
      </select>
    </div>
    <div class="col-12 d-flex justify-content-end gap-2">
      <a href="../../konten/Absensi/absenMasuk.php" class="btn btn-secondary">Batal</a>
      <button type="submit" name="update" class="btn btn-primary">Simpan </button>
    </div>
  </form>
</div>
</body>
</html>
