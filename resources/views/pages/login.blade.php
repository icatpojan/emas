<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tokomas Mumtaza</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logotokomas.png') }}" type="image/png">
    <style>
        :root {
            --gold: #c29745;
            --gold-dark: #a67c37;
            --dark: #1a1a1a;
            --light: #fdfbf7;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            overflow-x: hidden;
        }

        .navbar {
            transition: all 0.4s ease;
            padding: 1.5rem 0;
            z-index: 1000;
        }

        .navbar.scrolled {
            background: rgba(26, 26, 26, 0.95) !important;
            backdrop-filter: blur(10px);
            padding: 0.8rem 0;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand img {
            height: 45px;
            filter: brightness(0) invert(1);
            transition: transform 0.3s ease;
        }

        .navbar.scrolled .navbar-brand img {
            height: 40px;
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
            margin: 0 1rem;
            position: relative;
            transition: color 0.3s ease;
            cursor: pointer;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: white;
            text-align: left;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 120%; /* For parallax */
            background: linear-gradient(to right, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 100%), 
                        url('{{ asset('img/hero_gold_luxury.png') }}');
            background-size: cover;
            background-position: center;
            z-index: -1;
            will-change: transform;
        }

        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.1;
        }

        .hero-content p {
            font-size: 1.25rem;
            max-width: 600px;
            margin-bottom: 2.5rem;
            opacity: 0.9;
        }

        .btn-gold {
            background: var(--gold);
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 0;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            background: var(--gold-dark);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        /* Section Title */
        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            position: relative;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--gold);
        }

        /* Category System */
        .category-item {
            position: relative;
            height: 400px;
            overflow: hidden;
            display: block;
            border-radius: 0;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-decoration: none;
        }

        .category-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1.2s cubic-bezier(0.2, 1, 0.3, 1);
        }

        .category-info {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 2.5rem;
            background: linear-gradient(transparent, rgba(0,0,0,0.9));
            color: white;
            transform: translateY(30px);
            transition: all 0.5s ease;
        }

        .category-item:hover img {
            transform: scale(1.1);
        }

        .category-item:hover .category-info {
            transform: translateY(0);
        }

        .category-name {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            text-transform: capitalize;
        }

        .category-link {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--gold);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .category-item:hover .category-link {
            opacity: 1;
        }

        .modal-content {
            border-radius: 0;
            border: none;
        }

        .form-control {
            border-radius: 0;
            border-color: #eee;
            padding: 0.8rem 1rem;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: none;
        }

        .animate-up {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.2, 1, 0.3, 1);
        }

        .animate-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 3rem;
            }
            .navbar {
                background: var(--dark) !important;
                padding: 1rem 0;
            }
        }
    </style>
</head>

<body>
    <div id="loadingScreen" style="position: fixed; inset: 0; background-color: #fffaf0; z-index: 9999; display: flex; flex-direction: column; justify-content: center; align-items: center;">
        <div class="loader-circle mb-3">
            <img src="{{ asset('logotokomas.png') }}" alt="logo" style="width: 80px; border-radius: 50%;">
        </div>
        <br>
        <a class="navbar-brand gold-text fw-bold" style="color:#c29745;" href="#" style="font-size: 1.5rem;">MUMTAZA</a>
    </div>
    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('loadingScreen');
            loader.style.transition = 'opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.style.display = 'none';
                document.querySelectorAll('.animate-up').forEach((el, i) => {
                    setTimeout(() => el.classList.add('visible'), i * 200);
                });
            }, 800);
        });

        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }

            // Parallax effect
            const heroBg = document.querySelector('.hero-bg');
            if (heroBg) {
                let scroll = window.pageYOffset;
                heroBg.style.transform = `translateY(${scroll * 0.4}px)`;
            }
        });
    </script>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('logotokomas.png') }}" alt="Logo">
                <span class="fw-bold text-white ms-2" style="letter-spacing: 2px;">MUMTAZA</span>
            </a>
            <button class="navbar-toggler border-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="fa fa-bars text-white"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#collections">Collections</a></li>
                    <li class="nav-item"><a class="nav-link" href="#location">Location</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-gold ms-lg-4 px-4 py-2" data-bs-toggle="modal" data-bs-target="#authModal">Member Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-bg"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 hero-content">
                    <h1 class="animate-up">The Essence of <br><span style="color: var(--gold);">Pure Elegance</span></h1>
                    <p class="animate-up">Discover our exclusive collection of fine gold jewelry, crafted with passion and precision. Join the Mumtaza family and shine with every moment.</p>
                    <div class="animate-up">
                        <button class="btn btn-gold btn-lg" data-bs-toggle="modal" data-bs-target="#authModal">Become a Member</button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Collections -->
    <section id="collections" class="py-5" style="background: white;">
        <div class="container my-5">
            <div class="section-title">
                <h2>Our Collections</h2>
                <p class="text-muted">Explore our diverse gallery of exquisite jewelry</p>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach (['cincin', 'kalung', 'gelang', 'anting', 'liontin', 'lm'] as $kategori)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('detail.search', ['kategori' => strtolower($kategori)]) }}" class="category-item">
                        <img src="{{ asset($kategori . '.png') }}" alt="{{ $kategori }}">
                        <div class="category-info">
                            <div class="category-name">{{ $kategori == 'lm' ? 'Logam Mulia' : $kategori }}</div>
                            <div class="category-link">View Collection <i class="fa fa-arrow-right ms-2"></i></div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <div id="location" class="py-5" style="background: var(--light);">
        <div class="container">
            <div class="section-title">
                <h2>Visit Our Store</h2>
                <p class="text-muted">Experience elegance in person</p>
            </div>
        </div>

    <div class="container-fluid px-0">
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4060560.848041814!2d101.8410970125!3d-6.343322299999974!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e5007b42a7a9%3A0xefd29e36083a4193!2sToko%20Emas%20Dinar%20Mumtaza!5e0!3m2!1sid!2ssg!4v1744627178334!5m2!1sid!2ssg" width="100%" height="450" style="border:0; filter: grayscale(100%) invert(90%) contrast(90%);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-4">
        <div class="container py-4">
            <div class="row text-center text-md-start g-4">
                <!-- Logo & Nama -->
                <div class="col-md-4">
                    <img src="{{ asset('logotokomas.png') }}" alt="Mumtaza Logo" style="height: 60px; filter: brightness(0) invert(1);">
                    <h4 class="mt-4 fw-bold" style="font-family: 'Playfair Display', serif; letter-spacing: 2px;">MUMTAZA</h4>
                    <p class="text-muted small">The essence of pure elegance. Providing high-quality gold jewelry with exceptional craftsmanship since 2025.</p>
                </div>

                <!-- Alamat -->
                <div class="col-md-4">
                    <h6 class="fw-bold text-uppercase mb-4" style="color: var(--gold); letter-spacing: 1px;">Offline Store</h6>
                    <p class="text-muted mb-2">Blok A No 8A, Jl. Vila Dago Raya<br>Kec. Pamulang, Kota Tangerang Selatan<br>Banten 15415, Indonesia</p>
                </div>

                <!-- Sosial Media -->
                <div class="col-md-4">
                    <h6 class="fw-bold text-uppercase mb-4" style="color: var(--gold); letter-spacing: 1px;">Follow Us</h6>
                    <div class="d-flex justify-content-center justify-content-md-start">
                        <a href="https://www.tiktok.com/@mumtaza" target="_blank" class="text-white me-4 transition-hover">
                            <i class="fa fa-music fa-lg"></i>
                        </a>
                        <a href="https://instagram.com/mumtaza" target="_blank" class="text-white me-4 transition-hover">
                            <i class="fa fa-instagram fa-lg"></i>
                        </a>
                        <a href="https://wa.me/6282310072036" target="_blank" class="text-white transition-hover">
                            <i class="fa fa-whatsapp fa-lg"></i>
                        </a>
                    </div>
                </div>
            </div>

            <hr class="mt-5 mb-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center text-muted small">
                &copy; {{ date('Y') }} <strong>MUMTAZA</strong>. All rights reserved.
            </div>
        </div>
    </footer>
    <div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-body px-4 pb-4">
                    <center>
                        <img src="{{ asset('logotokomas.png') }}" alt="" class="mb-2" style="max-height: 60px;">
                        <br>
                        <a class="navbar-brand gold-text fw-bold fs-4" href="#">MUMTAZA</a>
                    </center>
                    <div id="loginForm" class="auth-form">
                        <form action="{{ route('login') }}" method="POST" autocomplete="off">
                            @csrf
                            <div class="form-floating mb-3">
                                <input type="text" name="username" class="form-control form-control-sm border-warning" id="floatingUsername" placeholder="Username" required>
                                <label for="floatingUsername"><i class="fa fa-user text-warning me-2"></i>Username</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="password" name="password" class="form-control form-control-sm border-warning" id="floatingPassword" placeholder="Password" required>
                                <label for="floatingPassword"><i class="fa fa-lock text-warning me-2"></i>Password</label>
                            </div>
                            <button style="background-color: #c29745;" class="btn btn-warning text-white fw-bold w-100 mb-2 rounded" type="submit">LOGIN</button>
                        </form>
                        <div class="text-center">
                            <small>Belum punya akun? <a href="javascript:void(0)" onclick="switchToRegister()">Daftar</a></small>
                        </div>
                    </div>

                    <div id="registerForm" class="auth-form d-none">
                        <form action="{{ route('user.Membercreate') }}" method="POST">
                            @csrf
                            <div class="form-floating mb-3">
                                <input type="text" name="name" class="form-control form-control-sm border-warning" id="registerName" placeholder="Nama Lengkap" required>
                                <label for="registerName"><i class="fa fa-user text-warning me-2"></i>Nama Lengkap</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="telp" class="form-control form-control-sm border-warning" id="registertelp" placeholder="Nama Lengkap" required>
                                <label for="registertelp"><i class="fa fa-user text-warning me-2"></i>Telp</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="password" name="password" class="form-control form-control-sm border-warning" id="registerPassword" placeholder="Password" required>
                                <label for="registerPassword"><i class="fa fa-lock text-warning me-2"></i>Password</label>
                            </div>
                            <button style="background-color: #c29745;" class="btn btn-warning text-white fw-bold w-100 mb-2 rounded border-0" type="submit">DAFTAR</button>
                        </form>
                        <div class="text-center">
                            <small>Sudah punya akun? <a href="javascript:void(0)" onclick="switchToLogin()">Login</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
