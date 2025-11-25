<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    />
    <title>Data Pegawai</title>

    <style>
      thead.custom-header th {
        background-color: #D07E7E;  
        color: white;
        text-align: center;
      }
      table.table {
        border: 1px solid #dee2e6;
      }
      tbody tr:hover {
        background-color: #fceaea;
      }
      .aksi a {
        margin: 0 5px;
        font-size: 1.2rem;
      }
    </style>
  </head>
  <body>
    <?php
      session_start();
      if (!isset($_SESSION['id_pengguna'])) {
          header("Location: ../../index.php");
          exit();
      }
      include '../../backend/querySql/readPegawai.php';
    ?>

    <div class="container py-4">
      <h3 class="fw-bold mb-4 text-center"><i class="bi bi-people me-2"></i>Data Pegawai</h3>
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <thead class="custom-header">
            <tr>
              <th scope="col">No</th>
              <th scope="col">Nama Lengkap</th>
              <th scope="col">NIP</th>
              <th scope="col">No Telepon</th>
              <th scope="col">Tanggal Masuk</th>
              <th scope="col">Jenis Kelamin</th>
              <th scope="col">Jabatan</th>
              <th scope="col" colspan="2">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $no = 1;
              while ($data = mysqli_fetch_assoc($tampil)) {
            ?> 
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($data['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($data['nip']) ?></td>
                <td><?= htmlspecialchars($data['no_tlpn']) ?></td>
                <td><?= htmlspecialchars($data['tanggal_masuk']) ?></td>
                <td><?= htmlspecialchars($data['jenis_kelamin']) ?></td>
                <td><?= htmlspecialchars($data['jabatan']) ?></td>
                <td class="text-center aksi">
                  <a href="formEditPegawai.php?id_pegawai=<?= $data['id'] ?>" class="text-warning">
                    <i class="bi bi-pencil-square"></i>
                  </a>
                </td>
                <td class="text-center aksi">
                  <a href="../../backend/querySql/deletePegawai.php?id_pegawai=<?= $data['id'] ?>"
                     onclick="return confirm('Yakin mau hapus data pegawai ini?')" 
                     class="text-danger">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </body>
</html>
