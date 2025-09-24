<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Pengguna</title>
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;800&display=swap" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            background: url('https://img.freepik.com/free-photo/school-children-uniform-back-school_23-2148199826.jpg') no-repeat center center;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
        }

        .overlay {
            background: rgba(0, 0, 0, 0.6);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Tulisan Kiri */
        .left-side {
            color: #fff;
            text-align: center;
            animation: fadeInLeft 1.5s ease-in-out;
        }

        .left-side h2 {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1.3;
            text-transform: uppercase;
            text-shadow: 3px 3px 8px rgba(0, 0, 0, 0.7);
            letter-spacing: 1px;
        }

        .left-side h2 span {
            color: #ffc107;
            /* warna kuning emas */
        }

        /* Animasi */
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Card Login */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            animation: slideInRight 1.5s ease-in-out;
        }

        .login-card h3 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            color: #333;
        }

        .btn-primary {
            background: #007bff;
            border: none;
            border-radius: 20px;
        }

        .form-control {
            border-radius: 20px;
        }

        .login-footer {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="overlay">
        <div class="container">
            <div class="row align-items-center">
                <!-- Sisi Kiri -->
                <div class="col-md-6 left-side">
                    <h2>
                        Sistem Informasi PENERIMAAN<br>
                        <span>BANSOS PENDIDIKAN</span><br>
                        Desa TANJUNG BARUS
                    </h2>
                    <a href="/user/databansos" class="btn btn-primary">Lihat Data Bansos Pendidikan</a>
                </div>

                <!-- Sisi Kanan (Form Login) -->
                <div class="col-md-6">
                    <div class="login-card">
                        @if (session('success'))
                            <div class="text-center">
                                <h3 class="text-success">Selamat !!!</h3>
                                <h4>Registrasi anda berhasil dilakukan</h4>
                                <p>Anda dapat login sekarang juga</p>
                                <a href="/loginuser" class="btn btn-primary">Login sekarang</a>
                            </div>
                        @endif
                        <div style="display:{{ session('success') ? 'none' : '' }}">
                            <h3>Register</h3>
                            <form method="post" action="{{ route('create.register') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="username">Nama</label>
                                    <input type="text" class="form-control" id="nama"
                                        placeholder="Masukkan Nama Anda" required name="nama">
                                </div>

                                <div class="form-group">
                                    <label for="username">Email</label>
                                    <input type="text" class="form-control" id="email" name="email" required
                                        placeholder="Masukkan Email Anda">
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="username">NIK</label>
                                    <input type="text" class="form-control" id="username"
                                        placeholder="Masukkan Nik Anda" name="nik" required>
                                    @error('nik')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" class="form-control" id="password"
                                        placeholder="Masukkan Password Anda" name="password" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Login</button>
                            </form>
                            <div class="login-footer">
                                <p>Suda punya akun? <a href="/loginuser">Login Sekarang</a></p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
