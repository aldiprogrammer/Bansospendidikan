<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $data['title'] }}</title>
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Navbar */
        .navbar {
            background-color: #0069d9 !important;
        }

        .navbar-brand,
        .nav-link {
            color: #fff !important;
            font-weight: 600;
        }

        .nav-link:hover {
            color: #ffc107 !important;
        }

        /* Jumbotron */
        .jumbotron {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('https://img.freepik.com/free-photo/school-supplies_23-2148162559.jpg') no-repeat center center;
            background-size: cover;
            color: #fff;
            padding: 120px 25px;
            text-align: center;
            border-radius: 0;
        }

        .jumbotron h1 {
            font-weight: 900;
            font-size: 2.8rem;
            text-transform: uppercase;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
            animation: fadeInDown 1.5s ease-in-out;
        }

        .jumbotron p {
            font-size: 1.3rem;
            margin-top: 15px;
            animation: fadeInUp 2s ease-in-out;
        }

        /* Section Syarat */
        .section-syarat {
            padding: 60px 0;
            background: #f8f9fa;
        }

        .section-syarat h2 {
            font-weight: 800;
            text-align: center;
            margin-bottom: 40px;
            color: #333;
            animation: fadeInDown 1.5s ease-in-out;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-body {
            animation: fadeInUp 1.5s ease-in-out;
        }

        /* Animasi */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">SIBANSOS</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="/user/dashboard">Home</a></li>
                    <li class="nav-item active"><a class="nav-link" href="/user/pengajuan">Pengajuan</a></li>
                    <li class="nav-item"><a class="nav-link" href="/user/status">Status Bansos</a></li>
                    <li class="nav-item"><a class="nav-link" href="/user/databansos">Data Bansos</a></li>
                    <li class="nav-item"><a class="nav-link" href="/user/keluar">Keluar</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Jumbotron -->
    <div class="jumbotron">
        <div class="container">
            <h1>Sistem Informasi<br>PENERIMAAN BANSOS PENDIDIKAN</h1>
            <p>DESA TANJUNG BARUS</p>
        </div>
    </div>

    <!-- Section Syarat -->
    <section class="section-syarat">
        <div class="container">
            <h2>Syarat Mendapatkan Bansos Pendidikan</h2>
            <div class="row">
                @foreach ($data['syarat'] as $item)
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">📘 {{ $item->syarat }}</h5>
                                <p class="card-text">{{ $item->keterangan }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
        <div class="text-center">
            <center>
                <a href="/user/pengajuan" class="btn btn-primary text-center">Ajukan Sekarang Juga</a>
            </center>
        </div>

    </section>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
