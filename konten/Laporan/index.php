<?php
session_start();
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../../index.php");
    exit();
}

include "../../database/database.php";

$bulan_awal = isset($_GET['bulan_awal']) ? $_GET['bulan_awal'] : 1;
$bulan_akhir = isset($_GET['bulan_akhir']) ? $_GET['bulan_akhir'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

$pegawaiQuery = mysqli_query($conn, "SELECT id, nama_lengkap, nip FROM pegawai ORDER BY nama_lengkap ASC");
$rekap = [];

while ($p = mysqli_fetch_assoc($pegawaiQuery)) {
    $id = $p['id'];

    $masuk = mysqli_query($conn, "
        SELECT tanggal, keterangan_masuk FROM absen_masuk
        WHERE id_pegawai='$id' AND MONTH(tanggal) BETWEEN '$bulan_awal' AND '$bulan_akhir' AND YEAR(tanggal)='$tahun'
    ");
    $hadir = $izin = $sakit = $alpha = 0;
    while ($m = mysqli_fetch_assoc($masuk)) {
        $ket = strtolower($m['keterangan_masuk']);
        if ($ket == 'hadir') $hadir++;
        elseif ($ket == 'izin') $izin++;
        elseif ($ket == 'sakit') $sakit++;
        elseif ($ket == 'alpha') $alpha++;
    }

    $pulang = mysqli_query($conn, "
        SELECT tanggal, keterangan_pulang FROM absen_pulang
        WHERE id_pegawai='$id' AND MONTH(tanggal) BETWEEN '$bulan_awal' AND '$bulan_akhir' AND YEAR(tanggal)='$tahun'
    ");
    $tepat = $lembur = $tanpa = $izinPulang = $sakitPulang = 0;
    while ($pRow = mysqli_fetch_assoc($pulang)) {
        $ketP = strtolower($pRow['keterangan_pulang']);
        if ($ketP == 'pulang tepat waktu') $tepat++;
        elseif ($ketP == 'lembur') $lembur++;
        elseif ($ketP == 'tanpa keterangan') $tanpa++;
        elseif ($ketP == 'izin') $izinPulang++;
        elseif ($ketP == 'sakit pulang') $sakitPulang++;
    }

    $rekap[] = [
        'nama' => $p['nama_lengkap'],
        'nip' => $p['nip'],
        'hadir' => $hadir,
        'izin' => $izin,
        'sakit' => $sakit,
        'alpha' => $alpha,
        'tepat' => $tepat,
        'lembur' => $lembur,
        'tanpa' => $tanpa,
        'izinPulang' => $izinPulang,
        'sakitPulang' => $sakitPulang
    ];
}

$totalHadir = array_sum(array_column($rekap, 'hadir'));
$totalIzin = array_sum(array_column($rekap, 'izin'));
$totalSakit = array_sum(array_column($rekap, 'sakit'));
$totalAlpha = array_sum(array_column($rekap, 'alpha'));
$totalTepat = array_sum(array_column($rekap, 'tepat'));
$totalLembur = array_sum(array_column($rekap, 'lembur'));
$totalTanpa = array_sum(array_column($rekap, 'tanpa'));
$totalIzinPulang = array_sum(array_column($rekap, 'izinPulang'));
$totalSakitPulang = array_sum(array_column($rekap, 'sakitPulang'));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Rekap Absensi Pegawai</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body { 
        background-color:#fff; 
        font-family:"Poppins", sans-serif; 
        color:#333; 
        padding:30px 0; 
    }

    thead.custom-header th { 
        background-color:#D07E7E; 
        color:white; 
        text-align:center; 
        vertical-align:middle; 
    }

    tbody tr:hover { background-color:#f8f9fa; }
    tfoot { background-color:#f9dcdc; font-weight:bold; }

    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        width: 100%;
        display: flex;
        justify-content: center;
    }

    table {
        width: 100%;
        max-width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
        font-size: 12px;
        margin: 0 auto;
    }

    th, td {
        text-align: center;
        vertical-align: middle;
        padding: 6px 4px;
    }

    .text-start { text-align: left !important; }

@media print {
    @page { 
        size: A4 landscape;
        margin: 8mm;
    }

    html, body {
        width: 297mm;
        height: auto !important;
        margin: 0;
        padding: 0;
        overflow: hidden !important;
    }

    body {
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
        line-height: 1.2;
    }

    .container {
        width: 100%;
        margin: 0 auto;
        padding: 0 !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
        width: 100%;
        margin: 0;
        padding: 0;
        page-break-after: avoid !important;
    }

    .card-body {
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }

    .card-header h4 {
        text-align: center;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .table-responsive {
        overflow: visible !important;
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }

    table {
        width: 100% !important;
        max-width: 100%;
        font-size: 9.5px;
        border-collapse: collapse;
        margin: 0 auto;
        transform: scale(0.92);
        transform-origin: top center;
        page-break-inside: avoid;
    }

    th, td {
        padding: 2px 3px !important;
        text-align: center;
        vertical-align: middle;
        word-wrap: break-word;
    }

    form, .btn, .d-flex {
        display: none !important;
    }

    footer, 
    .page-break, 
    .pagination, 
    [style*="page-break"], 
    [style*="height:100%"] {
        display: none !important;
    }
}

</style>
</head>

<body>
<div class="container">
  <div class="card">
    <div class="card-header text-center">
      <h4><i class="bi bi-clipboard-data"></i> Laporanitulasi Absensi Pegawai
        - Bulan <?= date('F', mktime(0, 0, 0, $bulan_awal, 1)) ?> s/d <?= date('F', mktime(0, 0, 0, $bulan_akhir, 1)) ?> <?= $tahun ?>
      </h4>
    </div>
    <div class="card-body">

      <form method="GET" class="d-flex gap-2 mb-3 flex-wrap">
        <select name="bulan_awal" class="form-select form-select-sm" style="width:150px;">
          <?php for ($i=1; $i<=12; $i++): $sel = ($i == $bulan_awal) ? 'selected' : ''; ?>
            <option value='<?= $i ?>' <?= $sel ?>><?= date('F', mktime(0,0,0,$i,1)) ?></option>
          <?php endfor; ?>
        </select>
        <span>s/d</span>
        <select name="bulan_akhir" class="form-select form-select-sm" style="width:150px;">
          <?php for ($i=1; $i<=12; $i++): $sel = ($i == $bulan_akhir) ? 'selected' : ''; ?>
            <option value='<?= $i ?>' <?= $sel ?>><?= date('F', mktime(0,0,0,$i,1)) ?></option>
          <?php endfor; ?>
        </select>
        <select name="tahun" class="form-select form-select-sm" style="width:100px;">
          <?php $tahunSekarang = date('Y'); 
          for ($t = $tahunSekarang-5; $t <= $tahunSekarang; $t++): $sel = ($t == $tahun) ? 'selected' : ''; ?>
            <option value='<?= $t ?>' <?= $sel ?>><?= $t ?></option>
          <?php endfor; ?>
        </select>
        <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Tampilkan</button>
      </form>

      <div class="d-flex justify-content-end mb-3 gap-2 flex-wrap">
        <button onclick="window.print()" class="btn btn-success btn-sm"><i class="bi bi-printer"></i> Cetak Laporan</button>
        <a href="export_excel.php?bulan_awal=<?= $bulan_awal ?>&bulan_akhir=<?= $bulan_akhir ?>&tahun=<?= $tahun ?>" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead class="custom-header">
            <tr>
              <th rowspan="2">No</th>
              <th rowspan="2">Nama Pegawai</th>
              <th rowspan="2">NIP</th>
              <th colspan="4">Keterangan Masuk</th>
              <th colspan="5">Keterangan Pulang</th>
            </tr>
            <tr>
              <th>Hadir</th>
              <th>Izin</th>
              <th>Sakit</th>
              <th>Alpha</th>
              <th>Pulang Tepat Waktu</th>
              <th>Lembur</th>
              <th>Tanpa Keterangan</th>
              <th>Izin</th>
              <th>Sakit Pulang</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($rekap) > 0): $no=1; ?>
              <?php foreach ($rekap as $r): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td class="text-start ps-3"><?= htmlspecialchars($r['nama']) ?></td>
                  <td><?= $r['nip'] ?></td>
                  <td><?= $r['hadir'] ?></td>
                  <td><?= $r['izin'] ?></td>
                  <td><?= $r['sakit'] ?></td>
                  <td><?= $r['alpha'] ?></td>
                  <td><?= $r['tepat'] ?></td>
                  <td><?= $r['lembur'] ?></td>
                  <td><?= $r['tanpa'] ?></td>
                  <td><?= $r['izinPulang'] ?></td>
                  <td><?= $r['sakitPulang'] ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="12">Tidak ada data absensi pada rentang bulan ini.</td></tr>
            <?php endif; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="3" class="text-end">Total</td>
              <td><?= $totalHadir ?></td>
              <td><?= $totalIzin ?></td>
              <td><?= $totalSakit ?></td>
              <td><?= $totalAlpha ?></td>
              <td><?= $totalTepat ?></td>
              <td><?= $totalLembur ?></td>
              <td><?= $totalTanpa ?></td>
              <td><?= $totalIzinPulang ?></td>
              <td><?= $totalSakitPulang ?></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
</body>
</html>
