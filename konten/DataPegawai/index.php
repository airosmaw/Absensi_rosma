<?php
session_start();
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <title>Input Data Pegawai</title>
</head>

<body>
    <div class="container mt-5">
        <h3 class="text-center mb-4">Input Data Pegawai</h3>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= $_SESSION['success_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php elseif (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= $_SESSION['error_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="../../backend/querySql/addPegawai.php" method="POST">

                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                                        placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="nip" class="form-label">NIP</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                    <input type="text" class="form-control" id="nip" name="nip"
                                        placeholder="Masukkan NIP" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="no_tlpn" class="form-label">No Telepon</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                    <input type="tel" class="form-control" id="no_tlpn" name="no_tlpn"
                                        placeholder="Masukkan nomor telepon" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-date-fill"></i></span>
                                    <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk"
                                        required readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-gender-ambiguous"></i></span>
                                    <select class="form-select" name="jenis_kelamin" required>
                                        <option selected disabled>Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="jabatan" class="form-label">Jabatan</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-briefcase-fill"></i></span>
                                    <select class="form-select" name="jabatan" required>
                                        <option selected disabled>Pilih Jabatan</option>
                                        <option value="Kepala Desa">Kepala Desa</option>
                                        <option value="Sekretaris Desa">Sekretaris Desa</option>
                                        <option value="Staf Administrasi Desa">Staf Administrasi Desa</option>
                                        <option value="Kepala Dusun">Kepala Dusun</option>
                                        <option value="Staf Keuangan Desa">Staf Keuangan Desa</option>
                                        <option value="Kepala Sekretaris">Kepala Sekretaris</option>
                                        <option value="Kepala Urusan Umum">Kepala Urusan Umum</option>
                                        <option value="Staf Pengelola Barang dan Inventaris Desa">Staf Pengelola Barang dan Inventaris Desa</option>
                                        <option value="Staf Pengelola Administrasi Pegawai">Staf Pengelola Administrasi Pegawai</option>
                                        <option value="Staf Layanan Masyarakat">Staf Layanan Masyarakat</option>
                                        <option value="Kepala Urusan Perencanaan">Kepala Urusan Perencanaan</option>
                                        <option value="Staf Pengelola Data dan Statistik">Staf Pengelola Data dan Statistik</option>
                                        <option value="Staf Penyusun Rencana Pembangunan Desa">Staf Penyusun Rencana Pembangunan Desa</option>
                                        <option value="Staf Pengelola Program dan Kegiatan Pembangunan">Staf Pengelola Program dan Kegiatan Pembangunan</option>
                                        <option value="Staf Pengelola Proposal dan Pengajuan Dana">Staf Pengelola Proposal dan Pengajuan Dana</option>
                                        <option value="Staf Monitoring dan Evaluasi Pembangunan">Staf Monitoring dan Evaluasi Pembangunan</option>
                                        <option value="Staf Penyuluhan dan Sosialisasi Pembangunan">Staf Penyuluhan dan Sosialisasi Pembangunan</option>
                                        <option value="Staf Pengelola Infrastruktur Desa">Staf Pengelola Infrastruktur Desa</option>
                                        <option value="Staf Pengelola Sumber Daya Alam dan Lingkungan">Staf Pengelola Sumber Daya Alam dan Lingkungan</option>
                                        <option value="Staf Administrasi Perencanaan">Staf Administrasi Perencanaan</option>
                                        <option value="Staf Pengelola Dana Desa">Staf Pengelola Dana Desa</option>
                                        <option value="Kepala Urusan Keuangan">Kepala Urusan Keuangan</option>
                                        <option value="Staf Pembukuan Keuangan Desa">Staf Pembukuan Keuangan Desa</option>
                                        <option value="Staf Laporan Keuangan">Staf Laporan Keuangan</option>
                                        <option value="Kepala Seksi Pemerintahan">Kepala Seksi Pemerintahan</option>
                                        <option value="Staf Administrasi Kependudukan">Staf Administrasi Kependudukan</option>
                                        <option value="Staf Pengurusan Izin">Staf Pengurusan Izin</option>
                                        <option value="Staf Layanan Hukum">Staf Layanan Hukum</option>
                                        <option value="Kepala Seksi Kesejahteraan">Kepala Seksi Kesejahteraan</option>
                                        <option value="Staf Pengelola Bantuan Sosial">Staf Pengelola Bantuan Sosial</option>
                                        <option value="Staf Penyuluhan Kesejahteraan">Staf Penyuluhan Kesejahteraan</option>
                                        <option value="Staf Pengelola Kegiatan Sosial">Staf Pengelola Kegiatan Sosial</option>
                                        <option value="Kepala Seksi Pelayanan">Kepala Seksi Pelayanan</option>
                                        <option value="Staf Pengelola Layanan Administrasi">Staf Pengelola Layanan Administrasi</option>
                                        <option value="Staf Pengelola Permohonan Layanan">Staf Pengelola Permohonan Layanan</option>
                                        <option value="Staf Sistem Informasi Layanan">Staf Sistem Informasi Layanan</option>
                                        <option value="Staf Pelayanan Umum">Staf Pelayanan Umum</option>
                                        <option value="Staf Pelayanan Khusus">Staf Pelayanan Khusus</option>
                                        <option value="Staf IT atau Teknologi Pelayanan">Staf IT atau Teknologi Pelayanan</option>
                                        <option value="Staf Pengembangan Layanan">Staf Pengembangan Layanan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary" name="simpan">
                                    <i class="bi bi-save-fill"></i> SIMPAN
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const today = new Date().toISOString().split("T")[0];
            document.getElementById("tanggal_masuk").value = today;
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
