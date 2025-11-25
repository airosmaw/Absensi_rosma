<?php
session_start();
include "/../database/database.php";

if (!isset($_GET['id'])) {
    header("Location: ../../konten/Absensi/absenPulang.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM absen_pulang WHERE id = '$id'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    header("Location: ../../konten/Absensi/absenPulang.php");
    exit;
}

if (isset($_POST['update'])) {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $jamPulang = mysqli_real_escape_string($conn, $_POST['jam_pulang']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $upd = mysqli_query($conn, "
        UPDATE absen_pulang 
        SET tanggal='$tanggal', jam_pulang='$jamPulang', keterangan='$keterangan' 
        WHERE id='$id'
    ");

    if ($upd) {
        header("Location: ../../konten/Absensi/absenPulang.php");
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
  <title>Edit Absen Pulang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h3 class="fw-bold mb-4 text-center">Edit Absen Pulang Pegawai</h3>
  <form method="POST" class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Tanggal</label>
      <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Jam Pulang</label>
      <input type="time" name="jam_pulang" class="form-control" value="<?= $data['jam_pulang'] ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Status</label>
      <select name="keterangan" class="form-select" required>
        <option value="Tepat Waktu" <?= $data['keterangan']=='Tepat Waktu'?'selected':'' ?>>Tepat Waktu</option>
        <option value="Izin Pulang Cepat" <?= $data['keterangan']=='Izin Pulang Cepat'?'selected':'' ?>>Izin Pulang Cepat</option>
        <option value="Lembur" <?= $data['keterangan']=='Lembur'?'selected':'' ?>>Lembur</option>
        <option value="Dinas Luar" <?= $data['keterangan']=='Dinas Luar'?'selected':'' ?>>Dinas Luar</option>
        <option value="Alpha Pulang" <?= $data['keterangan']=='Alpha Pulang'?'selected':'' ?>>Alpha Pulang</option>
        <option value="Sakit" <?= $data['keterangan']=='Sakit'?'selected':'' ?>>Sakit</option>
        <option value="Cuti" <?= $data['keterangan']=='Cuti'?'selected':'' ?>>Cuti</option>
      </select>
    </div>
    <div class="col-12 d-flex justify-content-end gap-2">
      <a href="../../konten/Absensi/absenPulang.php" class="btn btn-secondary">Batal</a>
      <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
    </div>
  </form>
</div>
</body>
</html>
