
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Sapplay Store</title>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: transparent;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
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

        .btn-login {
            background: #3678f5;
            color: white;
            padding: 11px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #245fd0;
            color: white;
        }
    </style>
</head>
<body>

    <div class="login-card">

        <div class="text-center mb-4">
            <div class="brand">SAPPLAY<span>.</span></div>
            <h5 class="fw-bold mt-3 mb-1">Selamat Datang!</h5>
            <p class="text-muted small">Silakan masuk ke akun Sapplay Store.</p>
        </div>

        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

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
                    autofocus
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
                    placeholder="Masukkan kata sandi"
                    required
                    autocomplete="current-password">
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                Masuk
            </button>

            <div class="text-center mt-3">
                <p class="mb-2">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">
                        Daftar sekarang
                    </a>
                </p>

                <a href="{{ route('home') }}" class="text-secondary text-decoration-none small">
                    ← Kembali ke halaman toko
                </a>
            </div>
        </form>
    </div>

</body>
</html>
