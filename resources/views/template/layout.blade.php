<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>{{ $data['title'] }}</title>

    <!-- General CSS Files -->

    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets') }}/modules/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/modules/fontawesome/css/all.min.css">

    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('assets') }}/modules/prism/prism.css">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets') }}/css/style.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/css/components.css">
    <!-- Start GA -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-94034622-3"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-94034622-3');
    </script>
    <!-- /END GA -->
</head>

<body>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>
            <nav class="navbar navbar-expand-lg main-navbar">
                <form class="form-inline mr-auto">
                    <ul class="navbar-nav mr-3">
                        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i
                                    class="fas fa-bars"></i></a></li>
                        <li><a href="#" data-toggle="search" class="nav-link nav-link-lg d-sm-none"><i
                                    class="fas fa-search"></i></a></li>
                    </ul>

                </form>
                <ul class="navbar-nav navbar-right">


                    <li class="dropdown"><a href="#" data-toggle="dropdown"
                            class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                            <img alt="image" src="{{ asset('assets') }}/img/avatar/avatar-1.png"
                                class="rounded-circle mr-1">
                            <div class="d-sm-none d-lg-inline-block">Hi, {{session('username')}}</div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">

                            {{-- <a href="features-profile.html" class="dropdown-item has-icon">
                                <i class="far fa-user"></i> Profile
                            </a> --}}

                            <div class="dropdown-divider"></div>
                            <a href="/keluar" class="dropdown-item has-icon text-danger">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>
            <div class="main-sidebar sidebar-style-2">
                <aside id="sidebar-wrapper">
                    <div class="sidebar-brand">
                        <a href="/dashboard">BANSOS</a>
                    </div>
                    <div class="sidebar-brand sidebar-brand-sm">
                        <a href="index.html">St</a>
                    </div>
                    <ul class="sidebar-menu">



                        <li class="menu-header">Starter</li>

                        <li><a class="nav-link" href="/dashboard"><i class="fas fa-home"></i> <span>Dashboard</span></a>
                        </li>


                        @if (session('level') == 'Admin')
                             <li><a class="nav-link" href="/pengguna"><i class="fas fa-user"></i> <span>Pengguna</span></a>
                        </li>

                        <li><a class="nav-link" href="/pengajuan"><i class="fas fa-file"></i> <span>Pengajuan
                                    Bansos</span></a>
                        </li>

                        <li><a class="nav-link" href="/bansos"><i class="fas fa-users"></i> <span>
                                    Data Bansos</span></a>
                        </li>

                        <li><a class="nav-link" href="/kategori"><i class="fas fa-table"></i> <span>
                                    Kategori Bansos</span></a>
                        </li>

                        <li><a class="nav-link" href="/syarat"><i class="fas fa-pen"></i> <span>
                                    Syarat Penerima</span></a>
                        </li>

                        <li><a class="nav-link" href="/level"><i class="fas fa-table"></i> <span>
                                    Level</span></a>
                        </li>

                        <li><a class="nav-link" href="/admin"><i class="fas fa-user-circle"></i> <span>
                                    Admin</span></a>
                        </li>
                        @else
                         <li><a class="nav-link" href="/pengajuan"><i class="fas fa-file"></i> <span>Pengajuan
                                    Bansos</span></a>
                        </li>

                        <li><a class="nav-link" href="/bansos"><i class="fas fa-users"></i> <span>
                                    Data Bansos</span></a>
                        </li>
                        @endif

                       

                </aside>
            </div>

            <!-- Main Content -->

            @yield('content')



            <footer class="main-footer">
                <div class="footer-left">
                    Copyright &copy; 2018 <div class="bullet"></div> Design By <a href="https://nauval.in/">Muhamad
                        Nauval Azhar</a>
                </div>
                <div class="footer-right">

                </div>
            </footer>
        </div>
    </div>

    <!-- General JS Scripts -->
    <script src="{{ asset('assets') }}/modules/jquery.min.js"></script>
    <script src="{{ asset('assets') }}/modules/popper.js"></script>
    <script src="{{ asset('assets') }}/modules/tooltip.js"></script>
    <script src="{{ asset('assets') }}/modules/bootstrap/js/bootstrap.min.js"></script>
    <script src="{{ asset('assets') }}/modules/nicescroll/jquery.nicescroll.min.js"></script>
    <script src="{{ asset('assets') }}/modules/moment.min.js"></script>
    <script src="{{ asset('assets') }}/js/stisla.js"></script>

    <!-- JS Libraies -->
    <script src="{{ asset('assets') }}/modules/prism/prism.js"></script>

    <!-- Page Specific JS File -->
    <script src="{{ asset('assets') }}/js/page/bootstrap-modal.js"></script>

    <!-- Template JS File -->
    <script src="{{ asset('assets') }}/js/scripts.js"></script>
    <script src="{{ asset('assets') }}/js/custom.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    @if (session('success'))
        <script>
            Swal.fire({
                title: "Yess",
                text: "{{ session('success') }}",
                icon: "success",
                showConfirmButton: false,
                timer: 1000 // otomatis hilang setelah 2 detik

            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: "Opps",
                text: "{{ session('error') }}",
                icon: "error",
                showConfirmButton: false,
                timer: 1000 // otomatis hilang setelah

            });
        </script>
    @endif

</body>

</html>
