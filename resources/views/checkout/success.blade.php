
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Sapplay Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('products.index') }}">
            Sapplay Store
        </a>
        <span class="text-white small">Level Up Your Gaming Setup.</span>
    </div>
</nav>

<div class="container py-5">
    <div class="card border-0 shadow-sm mx-auto text-center"
         style="max-width: 600px; border-radius: 15px;">

        <div class="card-body p-4 p-md-5">

            <div class="mb-4">
                <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center"
                     style="width: 90px; height: 90px;">
                    <span class="text-success fw-bold" style="font-size: 50px;">✓</span>
                </div>
            </div>

            <h2 class="fw-bold text-success">Pesanan Berhasil!</h2>

            <p class="text-muted mt-3">
                Terima kasih telah berbelanja di Sapplay Store.
                Pesanan kamu berhasil dibuat dan telah tercatat di sistem kami.
            </p>

            <hr class="my-4">

            <div class="bg-light rounded-3 p-4">
                <p class="text-muted mb-2">Kode Pesanan Kamu</p>

                <h4 class="fw-bold text-primary mb-0">
                    {{ session('order_code') }}
                </h4>
            </div>

            <div class="mt-4 text-start">
                <p class="fw-bold mb-3">Informasi Pesanan</p>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Status</span>
                    <span class="text-success fw-semibold">Berhasil dibuat</span>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Toko</span>
                    <span class="fw-semibold">Sapplay Store</span>
                </div>

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Ketersediaan stok</span>
                    <span class="fw-semibold">Telah diperbarui</span>
                </div>
            </div>

            <hr class="my-4">

            <p class="text-muted small">
                Simpan kode pesanan ini sebagai referensi transaksi kamu.
            </p>

            <a href="{{ route('products.index') }}"
               class="btn btn-primary w-100 py-2 fw-semibold">
                Kembali Belanja
            </a>

            <a href="{{ route('home') }}"
               class="btn btn-outline-secondary w-100 mt-2 py-2">
                Kembali ke Beranda
            </a>

        </div>
    </div>
</div>

<footer class="text-center py-4">
    <p class="text-muted small mb-0">
        &copy; {{ date('Y') }} Sapplay Store. All Rights Reserved.
    </p>
</footer>

</body>
</html>
