<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sapplay Store') | Gaming Accessories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #101b35;
            --navy-light: #1b2b4b;
            --blue: #3678f5;
            --light: #f5f7fb;
            --text: #202b3c;
        }

        body {
            background: var(--light);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .top-bar {
            background: var(--navy);
            color: #dce5f5;
            font-size: 13px;
            padding: 9px 0;
        }

        .main-navbar {
            background: white;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .navbar-brand {
            color: var(--navy) !important;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-accent {
            color: var(--blue);
        }

        .nav-link {
            color: #46536a;
            font-weight: 600;
            margin: 0 7px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--blue);
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
        }

        .btn-primary:hover {
            background: #245fd0;
            border-color: #245fd0;
        }

        .btn-dark-custom {
            background: var(--navy);
            color: white;
            border: none;
        }

        .btn-dark-custom:hover {
            background: var(--navy-light);
            color: white;
        }

        .page-content {
            min-height: 65vh;
        }

        .section-title {
            color: var(--navy);
            font-weight: 800;
        }

        .product-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            transition: 0.25s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(16,27,53,0.09);
        }

        .product-image {
            height: 190px;
            background: #edf1f8;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-placeholder {
            color: #8794aa;
            font-size: 14px;
        }

        .category-card {
            display: block;
            background: white;
            border: 1px solid #edf0f5;
            padding: 22px 12px;
            border-radius: 13px;
            text-align: center;
            text-decoration: none;
            color: var(--navy);
            font-weight: 700;
            transition: 0.2s;
            height: 100%;
        }

        .category-card:hover {
            border-color: var(--blue);
            color: var(--blue);
            transform: translateY(-3px);
        }

        .category-icon {
            font-size: 27px;
            margin-bottom: 10px;
            color: var(--blue);
        }

        .site-footer {
            background: var(--navy);
            color: #d5deed;
            margin-top: 65px;
        }

        .site-footer a {
            color: #d5deed;
            text-decoration: none;
        }

        .site-footer a:hover {
            color: white;
        }

        .footer-title {
            color: white;
            font-weight: 800;
        }

        @media (max-width: 768px) {
            .product-image {
                height: 155px;
            }

            .navbar-brand {
                font-size: 21px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <div class="top-bar">
        <div class="container d-flex justify-content-between">
            <span><i class="bi bi-controller me-1"></i> Level Up Your Gaming Setup</span>
            <span class="d-none d-md-inline">Gaming Accessories for PC & Laptop</span>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg main-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                SAPPLAY<span class="brand-accent">.</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3"></i> Keranjang
                            <span class="badge bg-primary">{{ array_sum(session('cart', [])) }}</span>
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-dark-custom btn-sm">Dashboard Admin</a>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-primary btn-sm">Akun Saya</a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="page-content">
        <div class="container pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="site-footer py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5">
                    <h4 class="footer-title">SAPPLAY<span class="text-primary">.</span></h4>
                    <p class="mb-0">
                        Temukan berbagai perlengkapan gaming untuk mendukung pengalaman bermain dan produktivitasmu.
                    </p>
                </div>

                <div class="col-md-3">
                    <h6 class="footer-title">Navigasi</h6>
                    <p class="mb-2"><a href="{{ route('home') }}">Beranda</a></p>
                    <p class="mb-2"><a href="{{ route('products.index') }}">Semua Produk</a></p>
                    <p class="mb-2"><a href="{{ route('cart.index') }}">Keranjang</a></p>
                </div>

                <div class="col-md-4">
                    <h6 class="footer-title">Sapplay Store</h6>
                    <p class="mb-2">Gaming Accessories for PC & Laptop</p>
                    <p class="mb-0">Level Up Your Gaming Setup.</p>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <div class="text-center small">
                &copy; {{ date('Y') }} Sapplay Store. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
