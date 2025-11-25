<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Daftar Akun</title>
  <style>
    body {
      background: linear-gradient(135deg, #ffffff, #D07E7E);
      min-height: 100vh;
      font-family: "Poppins", sans-serif;
      color: #333;
    }
    h2, h3 {
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
      background-color: #fff;
    }
    .btn-success {
      background: linear-gradient(90deg, #28a745, #34d058);
      border: none;
    }
    .btn-success:hover {
      background: linear-gradient(90deg, #34d058, #28a745);
      transform: translateY(-2px);
    }
  </style>
</head>

<body>
  <div class="container vh-100 d-flex flex-column justify-content-center align-items-center text-center">
    <div class="mb-4">
      <h2 class="fw-bold text-dark">SELAMAT DATANG DI</h2>
      <h3 class="text-danger fw-semibold">WEB APLIKASI ABSENSI PEGAWAI DESA</h3>
    </div>

    <div class="card shadow-sm" style="width: 400px;">
      <div class="card-body">
        <h4 class="card-title text-center mb-4">Daftar Akun</h4>

        <form action="backend/querySql/proses_daftar.php" method="POST">
          <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan alamat email" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required>
          </div>

          <div class="mb-3">
            <label for="konfirmasi_password" class="form-label">Konfirmasi Kata Sandi</label>
            <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi kata sandi" required>
          </div>

          <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-success w-100" name="daftar">Daftar</button>
          </div>

          <p class="text-center mt-3">
            Sudah punya akun? <a href="index.php" class="text-decoration-none text-primary">Login di sini</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
