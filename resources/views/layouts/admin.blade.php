
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | Sapplay Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">

    <style>
        .admin-sidebar {
            background: linear-gradient(180deg, #101b35, #172b50);
            border-right: 1px solid #263c63;
        }

        .admin-sidebar p {
            color: #91a9d2;
        }

        .admin-sidebar .nav-link {
            color: #dce7ff;
            border-radius: 8px;
            padding: 10px 12px;
        }

        .admin-sidebar .nav-link:hover {
            background: #263f6b;
            color: #ffffff;
        }

        .admin-sidebar .nav-link i {
            color: #6da1ff;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark" style="background:#101b35;">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                SAPPLAY ADMIN
            </a>

            <div class="d-flex align-items-center gap-3 text-white">
                <span class="small d-none d-md-inline">{{ auth()->user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <aside class="col-md-2 admin-sidebar min-vh-100 p-3">
                <p class="small fw-bold">MENU ADMIN</p>

                <div class="nav flex-column gap-1">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>

                    <a class="nav-link" href="{{ route('admin.products.index') }}">
                        <i class="bi bi-box-seam me-2"></i>Data Produk
                    </a>

                    <a class="nav-link" href="{{ route('admin.categories.index') }}">
                        <i class="bi bi-grid me-2"></i>Data Kategori
                    </a>

                    <a class="nav-link" href="{{ route('admin.orders.index') }}">
                        <i class="bi bi-receipt me-2"></i>Transaksi
                    </a>

                    <a class="nav-link" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person me-2"></i>Profil
                    </a>

                    <a class="nav-link" href="{{ route('home') }}">
                        <i class="bi bi-shop me-2"></i>Lihat Toko
                    </a>
                </div>
            </aside>

            <main class="col-md-10 p-3 p-md-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
