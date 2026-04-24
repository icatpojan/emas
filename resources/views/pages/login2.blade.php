<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Emas Mumtaza</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logotokomas.png') }}" type="image/png">

    <style>
        body {
            font-family: 'Times New Roman', serif;
            font-weight: 300;
            background-color: #fffaf0;
        }

        .gold-text {
            color: #c29745;
        }

        .hero-btn {
            background-color: #c29745;
            color: white;
        }

        .hero-btn:hover {
            background-color: #c29745;
            color: white;
        }

        .img-hover {
            transition: transform 0.3s ease;
        }

        .img-hover:hover {
            transform: scale(1.05);
        }

        .benefit-icon {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
        }

        .loader-circle {
            padding: 8px;
            border: 4px solid #c29745;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 1.2s linear infinite;
            display: inline-block;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        #loadingScreen,
        .gambar-depan {
            animation: zoomIn 0.6s ease;
        }

        @keyframes zoomIn {
            0% {
                opacity: 0;
                transform: scale(1.1);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

    </style>
    <style>
        @keyframes kedut {

            0%,
            100% {
                transform: translateX(0);
            }

            20% {
                transform: translateX(-4px);
            }

            40% {
                transform: translateX(4px);
            }

            60% {
                transform: translateX(-3px);
            }

            80% {
                transform: translateX(3px);
            }
        }

        .shake-animation {
            animation: kedut 0.6s ease;
        }

    </style>

</head>

<body>
    @include('sweetalert::alert')
    <!-- Loading screen -->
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
            loader.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            loader.style.opacity = '0';
            loader.style.transform = 'scale(0.9)';
            setTimeout(() => loader.style.display = 'none', 500);
        });

    </script>


    <!-- <nav class="navbar navbar-light px-3" style="background-color: #fffaf0;">
        <a class="navbar-brand gold-text fw-bold" href="#">MUMTAZA</a>
        <div>
            <a class="text-decoration-none text-dark fw-semibold me-3" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
            <a class="text-decoration-none text-dark fw-semibold" data-bs-toggle="modal" data-bs-target="#registerModal">Register</a>
        </div>
    </nav> -->

    <div class="container py-5 text-center">
        <div class="mx-5">
            <img class="logo-goyang" src="{{  asset('logotokomas.png') }}" alt="">
            <br>
            <h3 class="navbar-brand gold-text fw-bold logo-goyang">MUMTAZA</h3>
            <h1 class="display-4 fw-bold">BECOME A MEMBER NOW</h1>
            <p class="lead text-muted">Join and enjoy exclusive benefits when shopping for gold jewelry.</p>
            <button class="btn hero-btn btn-lg mt-3" data-bs-toggle="modal" data-bs-target="#authModal">Join Now</button>
            <script>
                const joinBtn = document.querySelector('[data-bs-target="#authModal"]');
                setInterval(() => {
                    joinBtn.classList.add('shake-animation');
                    setTimeout(() => joinBtn.classList.remove('shake-animation'), 700);
                }, 1000); // berkedut tiap 4 detik

                const joinBtn2 = document.querySelector('.logo-goyang');
                setInterval(() => {
                    joinBtn2.classList.add('shake-animation');
                    setTimeout(() => joinBtn2.classList.remove('shake-animation'), 700);
                }, 1000); // berkedut tiap 4 detik

            </script>

        </div>

        <div class="row mt-5 mx-3">
            <div class="col-md-4 mb-4">
                <img src="{{ asset('kalung.png') }}" class="img-fluid rounded img-hover shadow-sm gambar-depan" alt="gambar" loading="lazy">
            </div>
            <div class="col-md-4 mb-4">
                <img src="{{ asset('gelang.png') }}" class="img-fluid rounded img-hover shadow-sm gambar-depan" alt="gambar" loading="lazy">
            </div>
            <div class="col-md-4 mb-4">
                <img src="{{ asset('cincin.png') }}" class="img-fluid rounded img-hover shadow-sm gambar-depan" alt="gambar" loading="lazy">
            </div>
        </div>


        <h3 class="mt-5 gold-text">DISCOVER BEAUTIFUL JEWELRY</h3>
        <style>
            .scroll-row {
                flex-wrap: nowrap;
                overflow-x: auto;
            }

            .scroll-row .col-item {
                flex: 0 0 auto;
                width: 100px;
                /* atur sesuai kebutuhan */
            }

            .gambar-depan {
                transition: transform 0.3s ease;
            }

            .gambar-depan:hover {
                transform: scale(1.05);
            }

        </style>
        <center>

            <div class="row mt-5 mx-3 scroll-row d-flex justify-content-center text-center">
                <div class="col-item me-3">
                    <img src="{{ asset('kalung-v.png') }}" class="img-fluid gambar-depan" alt="gambar" loading="lazy">
                </div>
                <div class="col-item me-3">
                    <img src="{{ asset('gelang-v.png') }}" class="img-fluid gambar-depan" alt="gambar" loading="lazy">
                </div>
                <div class="col-item me-3">
                    <img src="{{ asset('anting-v.png') }}" class="img-fluid gambar-depan" alt="gambar" loading="lazy">
                </div>
                {{-- <div class="col-item me-3">
            <img src="{{ asset('cincin-v.jpg') }}" class="img-fluid gambar-depan" alt="gambar" loading="lazy">
            </div> --}}
            {{-- <div class="col-item me-3">
            <img src="{{ asset('lm-v.png') }}" class="img-fluid gambar-depan" alt="gambar" loading="lazy">
    </div> --}}
    </div>

    </center>


    <style>
        .gold-menu {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
            flex-wrap: nowrap;
            /* tidak melipat */
            overflow-x: auto;
            /* biar bisa scroll kalau benar-benar kecil */
            white-space: nowrap;
        }

        .gold-menu button {
            background: none;
            border: none;
            font-weight: 600;
            font-size: clamp(0.7rem, 1vw + 0.5rem, 1.1rem);
            /* mengecil otomatis */
            color: #bfa76f;
            cursor: pointer;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }

        .gold-menu button:hover,
        .gold-menu button.active {
            color: #d4af37;
            border-bottom: 2px solid #d4af37;
        }


        .gold-card {
            max-width: 720px;
            margin: 2rem auto;
            padding: 2rem;
            background: linear-gradient(135deg, #fffaf3, #f9f6ef);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.15);
            border: 1px solid #f3e8c9;
            color: #3e3e3e;
            display: none;
            animation: fadeIn 0.6s ease forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        .gold-card.active {
            display: block;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        ul {
            padding-left: 1.2rem;
            margin-top: 0.5rem;
        }

    </style>

    <div class="gold-menu">
        <button onclick="showContent('about', this)" class="active">ABOUT US</button>
        <button onclick="showContent('benefit', this)">BENEFIT MEMBER</button>
        <button onclick="showContent('event', this)">EVENT</button>
        {{-- <button onclick="showContent('menu', this)">OUR COLLECTION</button> --}}
    </div>

    <div class="container">
        <div id="about" class="gold-card active">
            <h3 style="margin-bottom: 0.5rem; color: #bfa76f;">Tentang Kami</h3>
            <p>Toko Emas Mumtaza pertama kali didirikan di Pasar Reni pada tahun 2022 dengan visi untuk menyediakan perhiasan emas berkualitas tinggi dengan harga yang terjangkau. Seiring dengan meningkatnya permintaan dan kepercayaan pelanggan, kami memutuskan untuk berkembang dan memindahkan toko kami ke lokasi yang lebih strategis di Villa Dago. Sejak pindah ke Villa Dago, Toko Emas Mumtaza terus berkembang dan memperluas jangkauan pasar kami, menyediakan berbagai macam perhiasan, mulai dari cincin, kalung, gelang, hingga perhiasan khusus dengan desain eksklusif yang hanya bisa didapatkan di sini.</p>

            <p>Kami berkomitmen untuk memberikan harga terbaik di kawasan Pamulang dan sekitarnya tanpa mengorbankan kualitas. Dengan pengalaman bertahun-tahun dalam industri perhiasan, kami memahami pentingnya kepercayaan dan kepuasan pelanggan. Di Toko Emas Mumtaza, setiap perhiasan yang kami jual tidak hanya memancarkan keindahan, tetapi juga memiliki nilai yang dapat diwariskan. Kami percaya bahwa setiap perhiasan yang Anda beli di sini adalah simbol dari momen spesial dalam hidup Anda, dan kami berusaha memberikan pengalaman belanja yang menyenangkan dan memuaskan bagi setiap pelanggan yang datang.</p>
        </div>

    </div>


    <style>
        .cta-buttons a {
            display: inline-block;
            margin: 10px;
            padding: 12px 20px;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.3s ease;
            font-size: 16px;
        }

        .cta-buttons a:hover {
            transform: translateY(-5px);
        }

        .btn-instagram {
            background-color: #E4405F;
        }

        .btn-tiktok {
            background-color: #010101;
        }

        .btn-whatsapp {
            background-color: #25D366;
        }

        .fab {
            margin-right: 10px;
            font-size: 18px;
        }

        /* Optional: Add hover effects for the buttons */
        .btn-instagram:hover {
            background-color: #d63446;
        }

        .btn-tiktok:hover {
            background-color: #010101;
        }

        .btn-whatsapp:hover {
            background-color: #128C7E;
        }

        /* Style untuk tombol utama */
        .floating-buttons {
            position: fixed;
            bottom: 40px;
            right: 20px;
            z-index: 1000;
        }

        .btn-float {
            background-color: #d36a25;
            /* Warna hijau WhatsApp */
            color: white;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            font-size: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .floating-icons {
            display: none;
            position: absolute;
            bottom: 80px;
            right: 0;
            z-index: -1;
        }

        .floating-icons a {
            display: block;
            margin: 10px;
            width: 50px;
            height: 50px;
            background-color: #E4405F;
            /* Instagram */
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 50px;
            font-size: 24px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .floating-icons a:nth-child(2) {
            background-color: #010101;
            /* TikTok */
        }

        .floating-icons a:nth-child(3) {
            background-color: #25D366;
            /* WhatsApp */
        }

        .floating-icons a:hover {
            transform: scale(1.1);
        }

        /* Animasi untuk tombol saat diklik */
        .floating-buttons.open .floating-icons {
            display: block;
            transform: translateY(-10px);
        }

        .floating-buttons.open .btn-float {
            transform: rotate(45deg);
        }

    </style>
    <div id="event" class="gold-card">
        <h3 style="margin-bottom: 0.5rem; color: #bfa76f;">Event & Promo</h3>
        <p>Promo Ramadhan: Diskon hingga 20%! Cicilan 0% untuk item pilihan. Jangan lewatkan kesempatan eksklusif ini!</p>
        <p>Ikuti kami di media sosial untuk mendapatkan update event dan promo menarik lainnya:</p>

        <div class="cta-buttons">
            <a href="https://www.instagram.com/tokoemasmumtaza?igsh=MTg2M250eDJkcTNzNQ==" target="_blank" class="btn btn-instagram">
                <i class="fa fa-instagram"></i> Ikuti Instagram Kami
            </a>
            <a href="https://www.tiktok.com/@gold.shopingmumtaza?_t=ZS-8vbcxbstjV9&_r=1" target="_blank" class="btn btn-tiktok">
                <i class="fa fa-music"></i> Ikuti TikTok Kami
            </a>
            <a href="https://wa.me/6282310072036" target="_blank" class="btn btn-whatsapp">
                <i class="fa fa-whatsapp"></i> Hubungi Kami di WhatsApp
            </a>
        </div>
    </div>
    {{-- <div class="floating-buttons">
            <button class="btn-float" id="btn-float">
                <i class="fa fa-fire"></i>
            </button>
            <div class="floating-icons">
                <a href="https://www.instagram.com/tokoemasmumtaza?igsh=MTg2M250eDJkcTNzNQ==" target="_blank" class="btn btn-instagram">
                    <i class="fa fa-instagram"></i>
                </a>
                <a href="https://www.tiktok.com/@gold.shopingmumtaza?_t=ZS-8vbcxbstjV9&_r=1" target="_blank" class="btn btn-tiktok">
                    <i class="fa fa-music"></i>
                </a>
                <a href="https://wa.me/6282310072036" target="_blank" class="btn btn-whatsapp">
                    <i class="fa fa-whatsapp"></i>
                </a>
            </div>
        </div> --}}



    <script>
        document.getElementById('btn-float').addEventListener('click', function() {
            const floatingButtons = document.querySelector('.floating-buttons');
            floatingButtons.classList.toggle('open');
        });

    </script>



    <div id="menu" class="gold-card">
        <h3 style="margin-bottom: 0.5rem; color: #bfa76f;">Koleksi Perhiasan</h3>
        <style>
            .jewel-card {
                border: 1px solid #d4af37;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                background-color: #fff;
            }

            .jewel-card:hover {
                transform: scale(1.03);
                box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.1);
                border-color: #bfa76f;
            }

        </style>
        <div class="container my-4">
            <div class="row">
                {{-- @foreach ($data as $item)
                     <div class="col-12 col-sm-2 col-md-2 mb-4">
                         <div class="jewel-card shadow-sm p-3 rounded text-center h-100">
                             <img width="50" src="{{ asset('img/' .  $item->image ?? 'kalung.png') }}" alt="Gambar" class="img-fluid rounded mb-2 card-img-top">
            </div>
        </div>
        @endforeach --}}
    </div>
    </div>

    </div>

    <div id="benefit" class="gold-card">
        <h3 style="margin-bottom: 0.5rem; color: #bfa76f; font-weight: bold;">BENEFIT MEMBER MUMTAZA</h3>
        <ul style="list-style: none; padding-left: 0; color: #555;">
            <li>✔️ Akses Eksklusif Cincin Emas 24K Desain Premium</li>
            <li>✔️ Koleksi Kalung Berlian & Emas Putih Elegan</li>
            <li>✔️ Anting Giwang Istimewa untuk Gaya Mewah</li>
            <li>✔️ Gelang Custom Nama & Ukiran Personal</li>
            <li>✔️ Koleksi Perhiasan untuk Pria & Anak</li>
            <li>✔️ Promo Khusus & Cashback Tiap Bulan</li>
            <li>✔️ Prioritas Servis & Garansi Perhiasan</li>
        </ul>
    </div>





    <script>
        function showContent(id, btn) {
            document.querySelectorAll('.gold-card').forEach(el => {
                el.classList.remove('active');
                el.style.animation = 'none';
                void el.offsetWidth; // trigger reflow
                el.style.animation = null;
            });
            document.getElementById(id).classList.add('active');

            document.querySelectorAll('.gold-menu button').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }

    </script>



    </div>

    <!-- Login Modal -->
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
    <style>
        .map-container {
            position: relative;
            width: 100%;
            max-width: 300px;
            margin: auto;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .map-logo {
            position: absolute;
            bottom: 15px;
            left: 15px;
            z-index: 100;
            background: rgba(255, 255, 255, 0.9);
            padding: 8px 12px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            transition: 0.3s;
        }

        .map-logo img {
            height: 24px;
            width: 24px;
        }

        .map-logo:hover {
            background: gold;
            color: white;
        }

        @media (max-width: 768px) {
            .map-container iframe {
                height: 250px;
            }
        }

    </style>
    <center>
        <div class="map-container mx-5">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4060560.848041814!2d101.8410970125!3d-6.343322299999974!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e5007b42a7a9%3A0xefd29e36083a4193!2sToko%20Emas%20Dinar%20Mumtaza!5e0!3m2!1sid!2ssg!4v1744627178334!5m2!1sid!2ssg" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </center>

    <footer class="bg-dark text-white pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row text-center text-md-start">
                <!-- Logo & Nama -->
                <div class="col-md-4 mb-4">
                    <img src="{{ asset('logotokomas.png') }}" alt="Mumtaza Logo" style="height: 50px;">
                    <h5 class="mt-3 fw-bold">Toko Emas DINAR MUMTAZA</h5>
                    <p class="small">Emas berkualitas, harga bersahabat</p>
                </div>

                <!-- Alamat -->
                <div class="col-md-4 mb-4">
                    <h6 class="fw-bold">Alamat Toko Offline :</h6>
                    <p class="mb-2">blok a no 8A, Jl. Vila Dago Raya ruko vila dago raya, Benda Baru, Kec. Pamulang, Kota Tangerang Selatan, Banten 15415, Indonesia</p>
                </div>

                <!-- Sosial Media -->
                <div class="col-md-4 mb-4">
                    <h6 class="fw-bold">Temukan Kami :</h6>
                    <a href="https://www.tiktok.com/@mumtaza" target="_blank" class="text-white me-3" style="text-decoration:none">
                        <i class="fa fa-music fa-lg"></i>
                    </a>
                    <a href="https://instagram.com/mumtaza" target="_blank" class="text-white me-3" style="text-decoration:none">
                        <i class="fa fa-instagram fa-lg"></i>
                    </a>
                    <a href="https://wa.me/6282310072036" target="_blank" class="text-white" style="text-decoration:none">
                        <i class="fa fa-whatsapp fa-lg"></i>
                    </a>
                </div>
            </div>

            <hr class="border-secondary">
            <div class="text-center small">
                &copy; <strong>tokomumtaza</strong> 2025. All rights reserved.
            </div>
        </div>
    </footer>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function switchToRegister() {
            document.getElementById('loginForm').classList.add('d-none');
            document.getElementById('registerForm').classList.remove('d-none');
        }

        function switchToLogin() {
            document.getElementById('registerForm').classList.add('d-none');
            document.getElementById('loginForm').classList.remove('d-none');
        }

    </script>

</body>

</html>
