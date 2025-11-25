<?php
session_start();
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../../index.php");
    exit();
}

include "../../database/database.php";

$filterTanggal = $_GET['filter'] ?? date('Y-m-d');

$query = "
    SELECT p.id, p.nama_lengkap, p.nip, p.jenis_kelamin, p.jabatan, a.keterangan_pulang, a.jam_pulang
    FROM pegawai p
    LEFT JOIN absen_pulang a 
        ON a.id_pegawai = p.id AND a.tanggal = '$filterTanggal'
    ORDER BY p.nama_lengkap ASC
";
$absensi = mysqli_query($conn, $query) or die("Gagal load data absensi: " . mysqli_error($conn));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_semua'])) {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $keteranganList = $_POST['keterangan_pulang'] ?? [];
    $jamPulangList = $_POST['jam_pulang'] ?? [];

    $isSuccess = true;

    foreach ($keteranganList as $idPegawai => $status) {
        $idPegawai = mysqli_real_escape_string($conn, $idPegawai);
        $status = mysqli_real_escape_string($conn, $status);
        $jamPulang = mysqli_real_escape_string($conn, $jamPulangList[$idPegawai] ?? '');

        if (empty($jamPulang)) {
            $jamPulang = '15:00'; 
        }

        if (empty($status)) {
            $status = 'pulang tepat waktu'; 
        }

        $querySimpan = "
            INSERT INTO absen_pulang (id_pegawai, tanggal, jam_pulang, keterangan_pulang)
            VALUES ('$idPegawai', '$tanggal', '$jamPulang', '$status')
            ON DUPLICATE KEY UPDATE
                jam_pulang = VALUES(jam_pulang),
                keterangan_pulang = VALUES(keterangan_pulang)
        ";
        if (!mysqli_query($conn, $querySimpan)) {
            $isSuccess = false;
            break;
        }
    }

    $message = $isSuccess ? "Data absensi pulang berhasil disimpan!" : "Gagal simpan absensi pulang. Coba lagi!";

    header("Location: " . $_SERVER['PHP_SELF'] . "?filter=" . urlencode($tanggal) . "&message=" . urlencode($message));
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rekap Kehadiran Pegawai</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
    thead.custom-header th {
        background-color: #D07E7E;
        color: white;
    }
</style>
</head>
<body>
<div class="container py-5">
    <h3 class="fw-bold mb-4 text-center">
        <i class="bi bi-calendar-check me-2"></i> Absen Pulang Pegawai
    </h3>

    <form method="GET" class="mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Pilih Tanggal</label>
                <input type="date" name="filter" class="form-control" value="<?= htmlspecialchars($filterTanggal) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i> Tampilkan
                </button>
            </div>
        </div>
    </form>

    <form method="POST">
        <input type="hidden" name="tanggal" value="<?= htmlspecialchars($filterTanggal) ?>">
        <table class="table table-bordered table-striped align-middle">
            <thead class="custom-header text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Pegawai</th>
                    <th>NIP</th>
                    <th>Jenis Kelamin</th>
                    <th>Jabatan</th>
                    <th>Jam Pulang</th>
                    <th>Status Pulang</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($absensi) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($absensi)): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($row['nip']) ?></td>
                            <td><?= htmlspecialchars($row['jenis_kelamin'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['jabatan'] ?? '-') ?></td>
                            <td class="text-center" style="width: 130px;">
                                <input type="time" name="jam_pulang[<?= htmlspecialchars($row['id']) ?>]" 
                                       class="form-control text-center"
                                       value="<?= htmlspecialchars($row['jam_pulang'] ?? '15:00') ?>">
                            </td>
                            <td class="text-center" style="width: 150px;">
                                <select name="keterangan_pulang[<?= htmlspecialchars($row['id']) ?>]" class="form-select">
                                    <?php
                                    $opsi = ['pulang tepat waktu', 'lembur', 'tanpa keterangan', 'izin','sakit pulang'];
                                    $selected = $row['keterangan_pulang'] ?? 'pulang tepat waktu'; 
                                    echo "<option value=''>-- Pilih --</option>";
                                    foreach ($opsi as $o) {
                                        $sel = ($selected == $o) ? 'selected' : '';
                                        echo "<option value='$o' $sel>$o</option>";
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">Belum ada data pegawai.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="text-end mt-3 mb-4">
            <button type="submit" name="simpan_semua" class="btn btn-success">
                <i class="bi bi-save"></i> Simpan Semua
            </button>
        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.0/dist/sweetalert2.all.min.js"></script>

<script>

    const urlParams = new URLSearchParams(window.location.search);
    const message = urlParams.get('message');

    if (message) {
        Swal.fire({
            icon: message.includes("berhasil") ? 'success' : 'error',
            title: message.includes("berhasil") ? 'Sukses!' : 'Error!',
            text: message,
            confirmButtonText: 'OK'
        });
    }
</script>

</body>
</html>
