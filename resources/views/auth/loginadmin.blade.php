<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #87CEFA, #6777ef); /* biru langit */
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 1.5rem;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .btn-sky {
      background-color: #00BFFF;
      border: none;
      color: white;
      transition: 0.3s;
    }
    .btn-sky:hover {
      background-color: #1E90FF;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card p-4">
          <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: #6777ef">Login</h3>
            <p class="text-success">SISTEM INFORMASI PENERIMA BANSOS PENDIDIKAN DESA TANJUNG BARUS</p>
          </div>

          <!-- Pesan error -->
          @if(session('error'))
            <div class="alert alert-danger">
              {{ session('error') }}
            </div>
          @endif

          <form action="{{route('auth.loginadmin')}}" method="POST">
            @csrf
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username" required>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <div class="d-grid mb-3">
              <button type="submit" class="btn btn-sky btn-lg">Login</button>
            </div>

            {{-- <p class="text-center text-muted small">Belum punya akun? <a href="#" class="text-primary">Daftar</a></p> --}}
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
