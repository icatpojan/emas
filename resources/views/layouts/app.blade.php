<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GOLD MUMTAZA</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <link rel="icon" href="{{ asset('logotokomas.png') }}" type="image/png">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold-primary: #D4AF37;
            --gold-secondary: #C5A028;
            --gold-gradient: linear-gradient(135deg, #FFD700 0%, #D4AF37 50%, #B8860B 100%);
            --dark-bg: #0f172a;
            --card-bg: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            color: #334155;
        }

        .navbar {
            background: var(--dark-bg);
            padding: 0.8rem 1.5rem;
            border-bottom: 3px solid var(--gold-primary);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--gold-primary) !important;
            letter-spacing: 1px;
        }

        .navbar-brand span {
            color: #fff;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            font-weight: 400;
            margin-left: 5px;
        }

        .nav-link {
            color: #cbd5e1 !important;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            text-align: center;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--gold-primary) !important;
            transform: translateY(-2px);
        }

        .nav-link i {
            font-size: 1.25rem;
            margin-bottom: 4px;
            display: block;
            color: var(--gold-primary);
            width: 100%; /* Ensure icon takes full width for centering */
            text-align: center;
        }

        .dropdown-toggle {
            color: #fff !important;
            border: 1px solid var(--gold-primary);
            border-radius: 20px;
            padding: 5px 15px;
            background: transparent;
            transition: all 0.3s ease;
        }

        .dropdown-toggle:hover {
            background: var(--gold-primary);
            color: var(--dark-bg) !important;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-top: 3px solid var(--gold-primary);
        }

        @media (max-width: 991px) {
            .navbar-collapse {
                background: var(--dark-bg);
                margin: 0 -1.5rem;
                padding: 1.5rem;
                text-align: center;
            }
            .navbar-nav {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
                margin-bottom: 1.5rem;
            }
            .nav-item {
                width: 100%;
            }
            .nav-link {
                background: rgba(255, 255, 255, 0.05);
                border-radius: 12px;
                padding: 1rem 0.5rem !important;
                height: 100%;
            }
            .dropdown {
                width: 100%;
                display: flex;
                justify-content: center;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                padding-top: 1.5rem !important;
            }
        }
    </style>
    @yield('style')
</head>

<body style="background-color: #dbeafe;"    >
    @include('sweetalert::alert')

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                GOLD<span style="color:var(--gold-primary)">MUMTAZA</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                @if (Auth::user()->role !== 'member')
                <ul class="navbar-nav mx-auto gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><i class="fa fa-th-large"></i>Dashboard</a></li>

                    @if (Auth::user()->role == 'admin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('absen') }}"><i class="fa fa-calendar-alt"></i>Absensi</a></li>
                    @endif

                    <li class="nav-item"><a class="nav-link" href="{{ route('user') }}"><i class="fa fa-users"></i>User</a></li>

                    <li class="nav-item"><a class="nav-link" href="{{ route('config') }}"><i class="fa fa-cog"></i>Config</a></li>

                    <li class="nav-item"><a class="nav-link" href="{{ route('mutasi') }}"><i class="fa fa-gem"></i>{{ Auth::user()->role == 'admin' ? 'Dinar' : 'Emas' }}</a></li>

                    @if (Auth::user()->role == 'admin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('report') }}"><i class="fa fa-chart-line"></i>Laporan</a></li>
                    @endif

                    <li class="nav-item"><a class="nav-link" href="{{ route('kulakan') }}"><i class="fas fa-shopping-cart"></i>Kulakan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('cashier') }}"><i class="fas fa-cash-register"></i>Penjualan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('cashier2') }}"><i class="fas fa-hand-holding-usd"></i>Pembelian</a></li>
                </ul>
                @endif
                <div class="dropdown ms-lg-auto py-2 py-lg-0">
                    <button class="btn dropdown-toggle fw-semibold" type="button" data-bs-toggle="dropdown">
                        <i class="fa fa-user-circle me-1"></i> {{ Auth::user()->username }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end mt-2 animate slideIn">
                        <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#passwordModal"><i class="fa fa-key me-2 text-warning"></i> Ubah Password</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2 text-danger" href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="fa fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    {{-- Modal Logout --}}
   <div class="modal fade" id="exampleModal" tabindex="-1">
       <div class="modal-dialog modal-dialog-centered">
           <div class="modal-content text-center p-4">
               <h5 class="mb-3">Are you sure you want to log out?</h5>
               <div class="d-flex justify-content-center gap-3">
                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                   <form action="{{ route('logout') }}" method="POST">
                       @csrf
                       <button type="submit" class="btn btn-danger">Logout</button>
                   </form>
               </div>
           </div>
       </div>
   </div>



    {{-- Modal Password --}}
    <div class="modal fade" id="passwordModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3 text-center">
                <form action="{{ route('change.password') }}" method="post">
                    @csrf
                    <input required type="password" class="form-control mb-2" name="password" placeholder="Password baru">
                    <button class="btn btn-warning w-100">SUBMIT</button>
                </form>
            </div>
        </div>
    </div>


    {{-- Content Section --}}
    <main class="container px-3" style="margin-top: 80px;background-color: #dbeafe;">
        @yield('content')
    </main>

    {{-- JS --}}
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @yield('script')

</body>

</html>
