<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <title>Update Data Pegawai</title>
</head>

<body>
    <?php
    session_start();
    if (!isset($_SESSION['id_pengguna'])) {
        header("Location: ../../index.php");
        exit();
    }
    include __DIR__ . '/../../database/database.php';
    $id = $_GET['id_pegawai'];
    $sql = "SELECT * FROM pegawai WHERE id = $id";
    $tampil = $conn->query($sql);
    $data = mysqli_fetch_assoc($tampil);
    ?>
    <div class="container mt-5">
        <h3 class="fw-bold mb-4 text-center">
            <i class="bi bi-people me-2"></i>Update Data Pegawai
        </h3>
        <div class="row justify-content-center">
            <div class="col-sm-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="../../backend/querySql/updatePegawai.php" method="POST">
                            <input type="hidden" name="id" value="<?= $data['id'] ?>">

                            <div class="mb-3 row align-items-center">
                                <label for="nama_lengkap" class="col-sm-3 col-form-label">Nama Lengkap</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                                        value="<?= $data['nama_lengkap'] ?>" required>
                                </div>
                            </div>

                            <div class="mb-3 row align-items-center">
                                <label for="nip" class="col-sm-3 col-form-label">NIP</label>
                                <div class="col-sm-8">
                                    <input type="number" class="form-control" id="nip" name="nip"
                                        value="<?= $data['nip'] ?>" required>
                                </div>
                            </div>

                            <div class="mb-3 row align-items-center">
                                <label for="no_tlpn" class="col-sm-3 col-form-label">No Telepon</label>
                                <div class="col-sm-8">
                                    <input type="tel" class="form-control" id="no_tlpn" name="no_tlpn"
                                        value="<?= $data['no_tlpn'] ?>" required>
                                </div>
                            </div>

                            <div class="mb-3 row align-items-center">
                                <label for="tanggal_masuk" class="col-sm-3 col-form-label">Tanggal Masuk</label>
                                <div class="col-sm-8">
                                    <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk"
                                        value="<?= $data['tanggal_masuk'] ?>" readonly>
                                </div>
                            </div>

                            <div class="mb-3 row align-items-center">
                                <label for="jenis_kelamin" class="col-sm-3 col-form-label">Jenis Kelamin</label>
                                <div class="col-sm-8">
                                    <select class="form-select" name="jenis_kelamin" required>
                                        <option disabled>Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                        <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3 row align-items-center">
                                <label for="jabatan" class="col-sm-3 col-form-label">Jabatan</label>
                                <div class="col-sm-8">
                                    <select class="form-select" name="jabatan" required>
                                       <option disabled>Pilih Jabatan</option>
                                        <option value="Kepala Desa" <?= $data['jabatan'] == 'Kepala Desa' ? 'selected' : '' ?>>Kepala Desa</option>
                                        <option value="Sekretaris Desa" <?= $data['jabatan'] == 'Sekretaris Desa' ? 'selected' : '' ?>>Sekretaris Desa</option>
                                        <option value="Staf Administrasi Desa" <?= $data['jabatan'] == 'Staf Administrasi Desa' ? 'selected' : '' ?>>Staf Administrasi Desa</option>
                                        <option value="Kepala Dusun" <?= $data['jabatan'] == 'Kepala Dusun' ? 'selected' : '' ?>>Kepala Dusun</option>
                                        <option value="Staf Keuangan Desa" <?= $data['jabatan'] == 'Staf Keuangan Desa' ? 'selected' : '' ?>>Staf Keuangan Desa</option>
                                        <option value="Kepala Sekretaris" <?= $data['jabatan'] == 'Kepala Sekretaris' ? 'selected' : '' ?>>Kepala Sekretaris</option>
                                        <option value="Kepala Urusan Umum" <?= $data['jabatan'] == 'Kepala Urusan Umum' ? 'selected' : '' ?>>Kepala Urusan Umum</option>
                                        <option value="Staf Pengelola Barang dan Inventaris Desa" <?= $data['jabatan'] == 'Staf Pengelola Barang dan Inventaris Desa' ? 'selected' : '' ?>>Staf Pengelola Barang dan Inventaris Desa</option>
                                        <option value="Staf Pengelola Administrasi Pegawai" <?= $data['jabatan'] == 'Staf Pengelola Administrasi Pegawai' ? 'selected' : '' ?>>Staf Pengelola Administrasi Pegawai</option>
                                        <option value="Staf Layanan Masyarakat" <?= $data['jabatan'] == 'Staf Layanan Masyarakat' ? 'selected' : '' ?>>Staf Layanan Masyarakat</option>
                                        <option value="Kepala Urusan Perencanaan" <?= $data['jabatan'] == 'Kepala Urusan Perencanaan' ? 'selected' : '' ?>>Kepala Urusan Perencanaan</option>
                                        <option value="Staf Pengelola Data dan Statistik" <?= $data['jabatan'] == 'Staf Pengelola Data dan Statistik' ? 'selected' : '' ?>>Staf Pengelola Data dan Statistik</option>
                                        <option value="Staf Penyusun Rencana Pembangunan Desa" <?= $data['jabatan'] == 'Staf Penyusun Rencana Pembangunan Desa' ? 'selected' : '' ?>>Staf Penyusun Rencana Pembangunan Desa</option>
                                        <option value="Staf Pengelola Program dan Kegiatan Pembangunan" <?= $data['jabatan'] == 'Staf Pengelola Program dan Kegiatan Pembangunan' ? 'selected' : '' ?>>Staf Pengelola Program dan Kegiatan Pembangunan</option>
                                        <option value="Staf Pengelola Proposal dan Pengajuan Dana" <?= $data['jabatan'] == 'Staf Pengelola Proposal dan Pengajuan Dana' ? 'selected' : '' ?>>Staf Pengelola Proposal dan Pengajuan Dana</option>
                                        <option value="Staf Monitoring dan Evaluasi Pembangunan" <?= $data['jabatan'] == 'Staf Monitoring dan Evaluasi Pembangunan' ? 'selected' : '' ?>>Staf Monitoring dan Evaluasi Pembangunan</option>
                                        <option value="Staf Penyuluhan dan Sosialisasi Pembangunan" <?= $data['jabatan'] == 'Staf Penyuluhan dan Sosialisasi Pembangunan' ? 'selected' : '' ?>>Staf Penyuluhan dan Sosialisasi Pembangunan</option>
                                        <option value="Staf Pengelola Infrastruktur Desa" <?= $data['jabatan'] == 'Staf Pengelola Infrastruktur Desa' ? 'selected' : '' ?>>Staf Pengelola Infrastruktur Desa</option>
                                        <option value="Staf Pengelola Sumber Daya Alam dan Lingkungan" <?= $data['jabatan'] == 'Staf Pengelola Sumber Daya Alam dan Lingkungan' ? 'selected' : '' ?>>Staf Pengelola Sumber Daya Alam dan Lingkungan</option>
                                        <option value="Staf Administrasi Perencanaan" <?= $data['jabatan'] == 'Staf Administrasi Perencanaan' ? 'selected' : '' ?>>Staf Administrasi Perencanaan</option>
                                        <option value="Staf Pengelola Dana Desa" <?= $data['jabatan'] == 'Staf Pengelola Dana Desa' ? 'selected' : '' ?>>Staf Pengelola Dana Desa</option>
                                        <option value="Kepala Urusan Keuangan" <?= $data['jabatan'] == 'Kepala Urusan Keuangan' ? 'selected' : '' ?>>Kepala Urusan Keuangan</option>
                                        <option value="Staf Pembukuan Keuangan Desa" <?= $data['jabatan'] == 'Staf Pembukuan Keuangan Desa' ? 'selected' : '' ?>>Staf Pembukuan Keuangan Desa</option>
                                        <option value="Staf Laporan Keuangan" <?= $data['jabatan'] == 'Staf Laporan Keuangan' ? 'selected' : '' ?>>Staf Laporan Keuangan</option>
                                        <option value="Kepala Seksi Pemerintahan" <?= $data['jabatan'] == 'Kepala Seksi Pemerintahan' ? 'selected' : '' ?>>Kepala Seksi Pemerintahan</option>
                                        <option value="Staf Administrasi Kependudukan" <?= $data['jabatan'] == 'Staf Administrasi Kependudukan' ? 'selected' : '' ?>>Staf Administrasi Kependudukan</option>
                                        <option value="Staf Pengurusan Izin" <?= $data['jabatan'] == 'Staf Pengurusan Izin' ? 'selected' : '' ?>>Staf Pengurusan Izin</option>
                                        <option value="Staf Layanan Hukum" <?= $data['jabatan'] == 'Staf Layanan Hukum' ? 'selected' : '' ?>>Staf Layanan Hukum</option>
                                        <option value="Kepala Seksi Kesejahteraan" <?= $data['jabatan'] == 'Kepala Seksi Kesejahteraan' ? 'selected' : '' ?>>Kepala Seksi Kesejahteraan</option>
                                        <option value="Staf Pengelola Bantuan Sosial" <?= $data['jabatan'] == 'Staf Pengelola Bantuan Sosial' ? 'selected' : '' ?>>Staf Pengelola Bantuan Sosial</option>
                                        <option value="Staf Penyuluhan Kesejahteraan" <?= $data['jabatan'] == 'Staf Penyuluhan Kesejahteraan' ? 'selected' : '' ?>>Staf Penyuluhan Kesejahteraan</option>
                                        <option value="Staf Pengelola Kegiatan Sosial" <?= $data['jabatan'] == 'Staf Pengelola Kegiatan Sosial' ? 'selected' : '' ?>>Staf Pengelola Kegiatan Sosial</option>
                                        <option value="Kepala Seksi Pelayanan" <?= $data['jabatan'] == 'Kepala Seksi Pelayanan' ? 'selected' : '' ?>>Kepala Seksi Pelayanan</option>
                                        <option value="Staf Pengelola Layanan Administrasi" <?= $data['jabatan'] == 'Staf Pengelola Layanan Administrasi' ? 'selected' : '' ?>>Staf Pengelola Layanan Administrasi</option>
                                        <option value="Staf Pengelola Permohonan Layanan" <?= $data['jabatan'] == 'Staf Pengelola Permohonan Layanan' ? 'selected' : '' ?>>Staf Pengelola Permohonan Layanan</option>
                                        <option value="Staf Sistem Informasi Layanan" <?= $data['jabatan'] == 'Staf Sistem Informasi Layanan' ? 'selected' : '' ?>>Staf Sistem Informasi Layanan</option>
                                        <option value="Staf Pelayanan Umum" <?= $data['jabatan'] == 'Staf Pelayanan Umum' ? 'selected' : '' ?>>Staf Pelayanan Umum</option>
                                        <option value="Staf Pelayanan Khusus" <?= $data['jabatan'] == 'Staf Pelayanan Khusus' ? 'selected' : '' ?>>Staf Pelayanan Khusus</option>
                                        <option value="Staf IT atau Teknologi Pelayanan" <?= $data['jabatan'] == 'Staf IT atau Teknologi Pelayanan' ? 'selected' : '' ?>>Staf IT atau Teknologi Pelayanan</option>
                                        <option value="Staf Pengembangan Layanan" <?= $data['jabatan'] == 'Staf Pengembangan Layanan' ? 'selected' : '' ?>>Staf Pengembangan Layanan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex justify-content-center mt-4">
                                <button type="submit" class="btn btn-primary" name="update">
                                    <i class="bi bi-save-fill"></i> UPDATE
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
