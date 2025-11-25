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

$namaBulanAwal = date('F', mktime(0, 0, 0, $bulan_awal, 1));
$namaBulanAkhir = date('F', mktime(0, 0, 0, $bulan_akhir, 1));
$filename = "Rekap_Absensi_{$namaBulanAwal}_s_d_{$namaBulanAkhir}_{$tahun}.xls";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");
?>

<table border="1" cellspacing="0" cellpadding="5">
  <thead style="background-color:#D07E7E; color:white; text-align:center;">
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
          <td><?= htmlspecialchars($r['nama']) ?></td>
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
      <tr><td colspan="12" style="text-align:center;">Tidak ada data absensi pada rentang bulan ini.</td></tr>
    <?php endif; ?>
  </tbody>
  <tfoot style="font-weight:bold; background-color:#f9dcdc;">
    <tr>
      <td colspan="3" align="right">Total</td>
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
