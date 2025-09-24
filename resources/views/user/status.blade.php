<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Bansos Pendidikan</title>
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #0056b3, #007bff);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand,
        .nav-link {
            color: #fff !important;
            font-weight: 600;
        }

        .nav-link:hover {
            color: #ffd700 !important;
        }

        /* Jumbotron */
        .jumbotron {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('https://img.freepik.com/free-photo/education-day-arrangement-table-with-copy-space_23-2148721265.jpg') no-repeat center center;
            background-size: cover;
            color: #fff;
            padding: 100px 25px;
            text-align: center;
            border-radius: 0;
            animation: fadeIn 1.5s ease-in-out;
        }

        .jumbotron h1 {
            font-weight: 800;
            font-size: 2.5rem;
            text-transform: uppercase;
            text-shadow: 3px 3px 12px rgba(0, 0, 0, 0.8);
        }

        .jumbotron p {
            font-size: 1.2rem;
            margin-top: 15px;
        }

        /* Form Section */
        .form-section {
            padding: 60px 0;
        }

        .form-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            padding: 40px;
            transition: all 0.3s ease;
        }

        .form-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
        }

        .form-card h4 {
            font-weight: 700;
            margin-bottom: 25px;
            color: #0056b3;
            text-align: center;
        }

        .input-group-text {
            background: #007bff;
            color: #fff;
            border: none;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
        }

        .btn-primary {
            background: linear-gradient(90deg, #0056b3, #007bff);
            border: none;
            border-radius: 30px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #007bff, #0056b3);
            transform: scale(1.05);
        }

        /* Animasi */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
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
            <h1>Status Pengajuan Bansos Pendidikan</h1>
            {{-- <p>Isi data dengan benar untuk mendapatkan bantuan pendidikan</p> --}}
        </div>
    </div>

    <!-- Form Pengajuan -->
    <section class="form-section">
        <div class="container">
            <div class="form-card">
                <h4>Status Pengajuan</h4>
                @if (session('success'))
                    <div class="alert alert-success">{{session('success')}}</div>
                @endif
                <div class="mt-5 text-center">
                    @if ($pengajuan == true)
                         <h4>Data Pengajuan Bansos Pendidikan anda sudah diajukan <br><button class="{{$p->status == 0 ? 'btn btn-danger' : 'btn btn-success'}}">{{$p->status == 0 ? 'Belum': 'Sudah'}}
                            Disetujui</button></h4>

                        @if ($rek == true)
                            <div class="text-success text-center">Nomor rekening anda sudah tersedia</div>
                        @else
                            <div class="text-danger text-center">Nomor rekening anda belum tersedia</div>
                            <a href="#" data-toggle="modal" data-target="#exampleModal">Masuakn nomor rekening anda</a>

                            
                        @endif
                    @else
                        
                      <h4>Data Pengajuan Bansos Pendidikan anda belum di ajukan<br><a href="/user/pengajuan" class="btn btn-primary">Ajukan sekarang</a></h4>

                    @endif
                   
                </div>
            </div>
        </div>
    </section>


    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Rekening</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('create.rekening')}}" method="post">
                    @csrf
                    <div class="form-group">
                        <label for="">Nama Bank</label>
                        <input type="text" class="form-control" name="nama_bank" required>
                    </div>

                    <div class="form-group">
                        <label for="">Nomor Rekening</label>
                        <input type="number" class="form-control" name="nomor_rekening" required>
                    </div>
                    <div class="form-group">
                        <label for="">Rekening Atas Nama</label>
                        <input type="text" class="form-control" name="atas_nama" required>
                    </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
               
            </div>
             </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
