<?php
session_start();
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <title>Dashboard</title>
</head>

<body>
  <?php
    include __DIR__ . '/../../database/database.php';
    include __DIR__ . '/../../backend/querySql/readPegawai.php';

    $tanggalFilter = isset($_GET['tanggal_filter']) ? $_GET['tanggal_filter'] : date('Y-m-d');

    $queryMasuk = "SELECT COUNT(*) AS jumlah_absenMasuk 
                   FROM absen_masuk 
                   WHERE tanggal = '$tanggalFilter'";
    $hasilMasuk = $conn->query($queryMasuk);
    $rowMasuk = $hasilMasuk->fetch_assoc();
    $keterangan_masuk = $rowMasuk['jumlah_absenMasuk'] ?? 0;

    $queryPulang = "SELECT COUNT(*) AS jumlah_absenPulang 
                    FROM absen_pulang 
                    WHERE tanggal = '$tanggalFilter'";
    $hasilPulang = $conn->query($queryPulang);
    $rowPulang = $hasilPulang->fetch_assoc();
    $keterangan_pulang = $rowPulang['jumlah_absenPulang'] ?? 0;
  ?>

  <div class="container-fluid p-3">
    <h4 class="mb-4">Selamat datang, ini adalah halaman dashboard!</h4>

    <form method="GET" class="row g-2 mb-4">
      <div class="col-md-3">
        <label class="form-label fw-semibold">Pilih Tanggal:</label>
        <input type="date" name="tanggal_filter" class="form-control"
               value="<?= htmlspecialchars($tanggalFilter) ?>">
      </div>
      <div class="col-md-3 align-self-end">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search"></i> Tampilkan
        </button>
      </div>
    </form>

    <div class="row">
      <div class="col-sm-4 mb-3">
        <div class="card shadow-sm border-0">
          <div class="card-body text-center">
            <h5 class="text-muted">Jumlah Pegawai</h5>
            <h4><i class="bi bi-people-fill text-primary"></i> <?= $sqlJumlahPegawai ?></h4>
          </div>
        </div>
      </div>

      <div class="col-sm-4 mb-3">
        <div class="card shadow-sm border-0">
          <div class="card-body text-center">
            <h5 class="text-muted">Absen Masuk (<?= htmlspecialchars($tanggalFilter) ?>)</h5>
            <h4><i class="bi bi-person-check-fill text-success"></i> <?= $keterangan_masuk ?></h4>
          </div>
        </div>
      </div>

      <div class="col-sm-4 mb-3">
        <div class="card shadow-sm border-0">
          <div class="card-body text-center">
            <h5 class="text-muted">Absen Pulang (<?= htmlspecialchars($tanggalFilter) ?>)</h5>
            <h4><i class="bi bi-person-dash-fill text-danger"></i> <?= $keterangan_pulang ?></h4>
          </div>
        </div>
      </div>
    </div>

  </div>
</body>
</html>
