<?php
session_start();
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../../index.php");
    exit();
}

include "../../database/database.php";


$filterTanggal = $_GET['filter'] ?? date('Y-m-d');


$queryRekap = mysqli_query($conn, "
    SELECT 
        p.nama_lengkap,
        p.nip,
        COALESCE(am.jam_masuk, '-') AS jam_masuk,
        COALESCE(am.keterangan_masuk, '-') AS ket_masuk,
        COALESCE(ap.jam_pulang, '-') AS jam_pulang,
        COALESCE(ap.keterangan_pulang, '-') AS ket_pulang
    FROM pegawai p
    LEFT JOIN absen_masuk am ON am.id_pegawai = p.id AND am.tanggal = '$filterTanggal'
    LEFT JOIN absen_pulang ap ON ap.id_pegawai = p.id AND ap.tanggal = '$filterTanggal'
    ORDER BY p.nama_lengkap ASC
") or die("Gagal ambil data rekap: " . mysqli_error($conn));

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absen Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        thead.custom-header th {
            background-color: #D07E7E;
            color: white;
        }
        tbody tr:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="text-center mb-4">
        <h3 class="fw-bold">
            <i class="bi bi-clipboard-data me-2"></i> Rekap Absen Pegawai
        </h3>
        <p class="text-secondary">Tanggal: <strong><?= htmlspecialchars($filterTanggal) ?></strong></p>
    </div>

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

    
    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead class="custom-header">
                <tr>
                    <th>No</th>
                    <th>Nama Pegawai</th>
                    <th>NIP</th>
                    <th>Jam Masuk</th>
                    <th>Keterangan Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Keterangan Pulang</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($queryRekap) > 0) {
                    $no = 1;
                    while ($r = mysqli_fetch_assoc($queryRekap)) {
                        echo "
                            <tr>
                                <td>$no</td>
                                <td class='text-start ps-3'>" . htmlspecialchars($r['nama_lengkap']) . "</td>
                                <td>" . htmlspecialchars($r['nip']) . "</td>
                                <td>" . htmlspecialchars($r['jam_masuk']) . "</td>
                                <td>" . htmlspecialchars($r['ket_masuk']) . "</td>
                                <td>" . htmlspecialchars($r['jam_pulang']) . "</td>
                                <td>" . htmlspecialchars($r['ket_pulang']) . "</td>
                            </tr>
                        ";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>Tidak ada data absensi untuk tanggal ini.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
