
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | Sapplay Store</title>

    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 12px;
        }

        .register-card {
            width: 100%;
            max-width: 440px;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.07);
        }

        .brand {
            color: #101b35;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand span {
            color: #3678f5;
        }

        .form-control {
            padding: 11px 13px;
        }

        .form-control:focus {
            border-color: #3678f5;
            box-shadow: 0 0 0 0.2rem rgba(54,120,245,0.15);
        }

        .btn-register {
            background: #3678f5;
            color: white;
            padding: 11px;
            font-weight: 600;
        }

        .btn-register:hover {
            background: #245fd0;
            color: white;
        }
    </style>
</head>
<body>

    <div class="register-card">

        <div class="text-center mb-4">
            <div class="brand">SAPPLAY<span>.</span></div>
            <h5 class="fw-bold mt-3 mb-1">Buat Akun Baru</h5>
            <p class="text-muted small">
                Daftar untuk mulai menjelajahi Sapplay Store.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                    autofocus
                    autocomplete="name"
                >
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                    autocomplete="username"
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimal 8 karakter"
                    required
                    autocomplete="new-password"
                >
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">
                    Konfirmasi Kata Sandi
                </label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi kata sandi"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="btn btn-register w-100">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-4">
            <span class="text-muted small">Sudah punya akun?</span>
            <a href="{{ route('login') }}"
               class="text-primary text-decoration-none small fw-semibold">
                Masuk di sini
            </a>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}"
               class="text-muted small text-decoration-none">
                ← Kembali ke halaman toko
            </a>
        </div>

    </div>

</body>
</html>
