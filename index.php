<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <title>Login - Aplikasi Absensi Pegawai Desa</title>
</head>

<body>
  <div class="container vh-100 d-flex flex-column justify-content-center align-items-center text-center">

    <div class="mb-4">
      <h2 class="fw-bold text-dark">SELAMAT DATANG DI</h2>
      <h3 class="text-danger fw-semibold">WEB APLIKASI ABSENSI PEGAWAI DESA</h3>
    </div>

    <div class="card shadow-sm" style="width: 400px;">
      <div class="card-body">
        <h4 class="card-title text-center mb-4">Login</h4>

        <form action="backend/querySql/proses_login.php" method="POST">
          <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>

          <div class="mb-3 form-check text-start">
            <input type="checkbox" class="form-check-input" id="showPassword">
            <label class="form-check-label" for="showPassword">Tampilkan Password</label>
          </div>

          <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-primary w-100" name="login">Login</button>
          </div>

          <p class="text-center mt-3">
            Belum punya akun? <a href="daftar.php" class="text-decoration-none text-success">Daftar di sini</a>
          </p>
        </form>
      </div>
    </div>
  </div>

  <style>
    body {
      background: linear-gradient(135deg, #ffffff, #D07E7E);
      min-height: 100vh;
      font-family: "Poppins", sans-serif;
      color: #333;
    }

    h2,
    h3 {
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
    }

    .card {
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
      background-color: #fff;
    }

    .btn-primary {
      background: linear-gradient(90deg, #007bff, #3399ff);
      border: none;
    }

    .btn-primary:hover {
      background: linear-gradient(90deg, #3399ff, #007bff);
      transform: translateY(-2px);
    }
  </style>

  <script>
    const showPassword = document.getElementById('showPassword');
    const passwordInput = document.getElementById('password');
    showPassword.addEventListener('change', function() {
      passwordInput.type = this.checked ? 'text' : 'password';
    });
  </script>
</body>

</html>
