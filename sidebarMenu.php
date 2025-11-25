<?php
  session_start();
  if (!isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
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
  <title>Document</title>
  <style>
    .sidebar {
      height: 100vh;
      width: 250px;
      background-color: #D07E7E;
      position: fixed;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      text-decoration: none;
      padding: 10px 20px;
      color: white;
      font-size: 15px;
    }

    .sidebar a:hover {
      background-color: #EABCBC;
    }

    .sidebar i {
      margin-right: 10px;
      font-size: 18px;
    }

    .content {
      padding-top: 20px;
      padding: 30px;
      margin-left: 250px;
    }

    .content iframe {
      width: 100%;
      height: 100vh;
      border: none;
      overflow: hidden;
    }
    .card-box {
      padding: 20px;
      color: white;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
  </style>
</head>

<body>
  <div class="sidebar">
    <h4 class="text-center text-white py-3">Admin</h4>
    <a href="konten/Dashboard/index.php" target="kontenFrame">
      <i class="bi bi-house"></i> Dashboard
    </a>
    <a
      data-bs-toggle="collapse"
      href="#menuPegawai"
      role="button"
      aria-expanded="false"
      aria-controls="menuPegawai">
      <i class="bi bi-suitcase-lg-fill"></i>Pegawai
    </a>
    <div class="collapse submenu ms-4" id="menuPegawai">
      <a href="konten/DataPegawai/index.php" target="kontenFrame">
        <i class="bi bi-person-plus"></i> Input Data Pegawai
      </a>
      <a href="konten/DataPegawai/dataPegawai.php" target="kontenFrame">
        <i class="bi bi-people"></i> Data Pegawai
      </a>
    </div>

    <a
      data-bs-toggle="collapse"
      href="#menuPengaturan"
      role="button"
      aria-expanded="false"
      aria-controls="menuPengaturan">
      <i class="bi bi-book"></i>Absensi
    </a>
    <div class="collapse submenu ms-4" id="menuPengaturan">
      <a href="konten/Absensi/absenMasuk.php" target="kontenFrame">
        <i class="bi bi-person-plus"></i> Absen Masuk
        
      </a>
      <a href="konten/Absensi/absenPulang.php" target="kontenFrame">
        <i class="bi bi-person-plus"></i> Absen Pulang
      </a>
    </div>

    <a href="konten/RekapAbsen/index.php" target="kontenFrame">
  <i class="bi bi-clipboard-data"></i> Rekap Absen
</a>

<a href="konten/Laporan/index.php" target="kontenFrame">
  <i class="bi bi-clipboard-data"></i> Laporan
</a>


    <a href="backend/querySql/logout.php">
      <i class="bi bi-box-arrow-right"></i> Logout
    </a>

  </div>
  
  <div class="content">
    <iframe src="konten/Dashboard/" name="kontenFrame"></iframe>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>