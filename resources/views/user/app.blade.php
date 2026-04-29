<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kekayaan Intelektual Sulawesi Selatan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #005792;
            --secondary-color: #00bbf0;
            --accent-color: #fdb44b;
            --dark-color: #274c77;
            --light-color: #f8f9fa;
            --footer-color: #1a1b4b; /* Warna biru gelap untuk footer */
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .navbar {
            position: fixed;
            width: 100%;
            z-index: 1000;
            background: linear-gradient(90deg, var(--primary-color), var(--dark-color));
            padding: 12px 0;
            box-shadow: 0 2px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .main-content {
            flex: 1 0 auto;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }

        .nav-link {
            font-weight: 500;
            margin: 0 5px;
            padding: 8px 15px !important;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        .dropdown-item {
            padding: 10px 20px;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: var(--secondary-color);
            color: white;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            padding-bottom: 20px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        .footer {
            background: linear-gradient(135deg, var(--primary-color), var(--footer-color));
            color: white;
            padding: 50px 0 20px;
            flex-shrink: 0;
            margin-top: auto;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--accent-color), var(--secondary-color), var(--accent-color));
        }

        .footer h5 {
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--accent-color);
            position: relative;
            display: inline-block;
        }

        .footer h5::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        .footer p {
            color: rgba(255,255,255,0.8);
            line-height: 1.6;
        }

        .footer .nav-link {
            color: rgba(255,255,255,0.8) !important;
            padding: 5px 0 !important;
            margin: 0;
            border-radius: 0;
            transition: all 0.3s ease;
        }

        .footer .nav-link:hover {
            color: white !important;
            background: transparent;
            transform: translateX(5px);
        }
        
        .footer a:hover {
            color: #fdb44b !important;
            text-decoration: underline;
            transition: all 0.3s ease;
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            color: white;
            margin-right: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .social-icons a:hover {
            background: var(--accent-color);
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .copyright {
            padding-top: 20px;
            margin-top: 15px;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            color: rgba(255,255,255,0.7);
        }

        @media (max-width: 768px) {
            .hero-text {
                padding: 2rem;
                margin: 0 20px;
            }
            
            .hero-text h1 {
                font-size: 2rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('storage/pic/logo kemenhum.png') }}" alt="Logo" height="50" class="me-2">
                <div class="d-flex flex-column">
                    <span style="font-family: 'Roboto', sans-serif; font-size: 1.35rem; line-height: 1.2;">Kementerian Hukum Republik Indonesia</span>
                    <span style="font-family: 'Roboto', sans-serif; font-size: 1.15rem; font-weight: normal; line-height: 1.5;">Kantor Wilayah Sulawesi Selatan</span>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white active" href="{{  route('user.app') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                            Kekayaan Intelektual Komunal
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('list.ebtlist') }}">Ekspresi Budaya Tradisional</a></li>
                            <li><a class="dropdown-item" href="{{ route('list.ptlist') }}">Pengetahuan Tradisional</a></li>
                            <li><a class="dropdown-item" href="{{ route('list.piglist') }}">Potensi Indikasi Geografis</a></li>
                            <li><a class="dropdown-item" href="{{ route('list.sdglist') }}">Sumber Daya Genetik</a></li>
                            <li><a class="dropdown-item" href="{{ route('list.ialist') }}">Indikasi Asal</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white active" href="{{ route('list.iglist') }}">Indikasi Geografis</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content Section -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4">
                    <h5 class="text-uppercase fw-bold mb-3">KISulsel</h5>
                    <p>Platform resmi Kekayaan Intelektual Sulawesi Selatan yang mendukung perlindungan dan pengembangan inovasi dan karya anak bangsa.</p>
                    <div class="social-icons mt-4">
                        <a href="https://www.facebook.com/share/192Wms2XVE/" class="me-2" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/sulsel.kekayaanintelektual?igsh=bnQ0enZwZHRwNzRl" class="me-2" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.tiktok.com/@ki_sulsel?_t=ZS-8xqipLoAyHA&_r=1" class="me-2" target="_blank"><i class="fab fa-tiktok"></i></a>
                        <a href="https://youtube.com/@kemenkumsulsel?si=VtkpDDDcFNpTVyVQ" target="_blank"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-2">
                    <h5 class="text-uppercase mb-3">Layanan</h5>
                    <ul class="list-unstyled">
                        <li><a href="https://www.dgip.go.id/menu-utama/hak-cipta/pengenalan" class="text-decoration-none text-light d-block mb-2" target="_blank">Hak Cipta</a></li>
                        <li><a href="https://www.dgip.go.id/menu-utama/merek/pengenalan" class="text-decoration-none text-light d-block mb-2" target="_blank">Merek</a></li>
                        <li><a href="https://www.dgip.go.id/menu-utama/paten/pengenalan" class="text-decoration-none text-light d-block mb-2" target="_blank">Paten</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h5 class="text-uppercase mb-3">Informasi</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-decoration-none text-light d-block mb-2">FAQ</a></li>
                        <li><a href="#" class="text-decoration-none text-light d-block">Regulasi</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="text-uppercase mb-3">Hubungi Kami</h5>
                    <ul class="list-unstyled text-light">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>Jl. Sultan Alauddin No.191a, Gn. Sari, Kec. Rappocini, Kota Makassar</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i>0853-9774-3220</li>
                        <li><i class="fas fa-envelope me-2"></i>kekayaanintelektual.sulsel@gmail.com</li>
                    </ul>
                </div>
            </div>

            <div class="text-center mt-5 copyright">
                © 2025 Kekayaan Intelektual Sulawesi Selatan. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.padding = '8px 0';
                navbar.style.backgroundColor = 'rgba(0,87,146,0.95)';
            } else {
                navbar.style.padding = '12px 0';
                navbar.style.backgroundColor = '';
            }
        });
    </script>
    @yield('scripts')
</body>
</html>