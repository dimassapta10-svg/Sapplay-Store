<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Sapplay Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Sapplay Store</a>
        <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-sm">Kembali ke Keranjang</a>
    </div>
</nav>

<div class="container py-5">
    <h2>Checkout</h2>
    <p class="text-muted">Lengkapi informasi penerima pesanan.</p>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang kamu masukkan.
        </div>
    @endif

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">Informasi Penerima</h5>

                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="checkout_type"
                        value="{{ $isBuyNow ? 'buy_now' : 'cart' }}">
                        <div class="mb-3">
                            <label class="form-label">Nama Penerima</label>
                            <input type="text" name="recipient_name" class="form-control" value="{{ old('recipient_name') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="4" required>{{ old('address') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Buat Pesanan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <h5>Ringkasan Pesanan</h5>

                    @foreach($cart as $id => $quantity)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                                {{ $products[$id]->name }}
                                <div class="text-muted small">{{ $quantity }} produk</div>
                            </div>

                            <strong>
                                Rp{{ number_format($products[$id]->price * $quantity, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-between mt-3">
                        <strong>Total</strong>
                        <strong class="text-primary">
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
