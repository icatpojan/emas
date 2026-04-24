<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tokomas Mumtaza</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logotokomas.png') }}" type="image/png">
    <style>
        .carousel-img {
            border-radius: 1rem;
        }

        .navbar-brand img {
            height: 50px;
            margin-right: 10px;
        }

        .nav-link {
            font-size: 1.1rem;
        }

    </style>
    <style>
        /* body {
            font-family: 'Times New Roman', serif;
            font-weight: 300;
            background-color: #fffaf0;
        } */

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
            loader.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            loader.style.opacity = '0';
            loader.style.transform = 'scale(0.9)';
            setTimeout(() => loader.style.display = 'none', 500);
        });

    </script>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-white py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('welcome') }}">
                <img src="{{ asset('logotokomas.png') }}" alt="Logo">
                <span class="fw-bold text-dark">Tokomas Mumtaza</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-dark" href="#">Category</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="#">Event</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" data-bs-toggle="modal" data-bs-target="#authModal">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

<div class="container my-4">
    <h2 class="mb-4 text-center fw-semibold" style="letter-spacing: 1px;">
        Kategori: {{ ucfirst($kategori) }}
    </h2>

    <hr class="mx-auto mb-4" style="width: 80px; border-top: 3px solid gold; border-radius: 2px;">

    
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
        <style>
            .modal {
            backdrop-filter: blur(6px);
            background-color: rgba(0, 0, 0, 0.3); /* Optional untuk efek gelap */
            }


            .item-card {
                cursor: pointer;
                position: relative;
                overflow: hidden;
            }

            .item-card .card-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.4);
                backdrop-filter: blur(3px);
                opacity: 0;
                transition: 0.3s ease;
            }

            .item-card:hover .card-overlay {
                opacity: 1;
            }

        </style>            
        @foreach ($data as $item)
        <div class="col">
            <div class="card h-100 shadow-sm item-card position-relative" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                <img src="{{ $item->image ? asset('img/'.$item->image) : asset('placeholder.png') }}" class="card-img-top item-image" alt="{{ $item->name }}" style="width: 100%; height: 200px; object-fit: cover;">

                <div class="card-overlay d-flex justify-content-center align-items-center">
                    <h5 class="text-white m-0">{{ $item->code }}</h5>
                </div>
            </div>
        </div>

        <!-- Modal Detail -->
        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4" style="overflow: hidden;">
                    <div class="row g-0">
                        <div class="col-md-6 bg-light d-flex align-items-center justify-content-center p-3">
                            <img src="{{ $item->image ? asset('img/'.$item->image) : asset('placeholder.png') }}" class="img-fluid rounded" alt="{{ $item->name }}" style="max-height: 300px; object-fit: contain;">
                        </div>
                        <div class="col-md-6 p-4">
                            <h4 class="mb-3 fw-bold text-uppercase" style="color: #b08a32;">{{ $item->code }}</h4>
                            <p class="text-muted mb-1"><strong>Nama:</strong> {{ $item->name }}</p>
                            <p class="text-muted mb-1"><strong>Berat:</strong> {{ $item->berat }} gram</p>
                            <p class="text-muted mb-1"><strong>Karat:</strong> {{ $item->karat }}</p>
                            <p class="text-muted mb-1"><strong>Status:</strong> {{ $item->status }}</p>
                            <p class="text-muted mb-1"><strong>Vendor:</strong> {{ $item->vendor }}</p>
                            <p class="text-muted"><strong>Persen:</strong> {{ $item->persen }}%</p>
                            <div class="text-end mt-4">
                                <button type="button" class="btn btn-sm" style="background: #b08a32; color: white;" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        @endforeach
    </div>
</div>
<!-- Footer -->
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
                <a href="https://instagram.com/mumtaza" target="_blank" class="text-danger me-3" style="text-decoration:none">
                    <i class="fa fa-instagram fa-lg"></i>
                </a>
                <a href="https://wa.me/6282310072036" target="_blank" class="text-success" style="text-decoration:none">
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


