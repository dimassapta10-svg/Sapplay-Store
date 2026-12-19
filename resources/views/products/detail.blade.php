
@extends('layouts.store')

@section('title', $product->name)

@section('content')

<div class="container py-5">

    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}" class="text-decoration-none">Beranda</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('products.index') }}" class="text-decoration-none">Produk</a>
            </li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="row g-0">

            <div class="col-md-6">
                <div class="h-100 d-flex align-items-center justify-content-center p-4"
                    style="background: #edf1f8; min-height: 350px;">

                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="img-fluid rounded-3"
                            style="max-height: 400px; object-fit: contain;">
                    @else
                        <div class="text-center text-secondary">
                            <i class="bi bi-image" style="font-size: 100px;"></i>
                            <p class="mb-0">Foto produk belum tersedia</p>
                        </div>
                    @endif

                </div>
            </div>

            <div class="col-md-6">
                <div class="p-4 p-lg-5">

                    <span class="badge bg-primary mb-3">
                        {{ $product->category->name ?? 'Produk' }}
                    </span>

                    <h2 class="fw-bold mb-3">{{ $product->name }}</h2>

                    <h3 class="text-primary fw-bold mb-3">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </h3>

                    <div class="border-top border-bottom py-3 mb-4">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Ketersediaan Stok</span>

                            @if($product->stock > 0)
                                <span class="text-success fw-semibold">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Tersedia ({{ $product->stock }})
                                </span>
                            @else
                                <span class="text-danger fw-semibold">
                                    Stok Habis
                                </span>
                            @endif
                        </div>
                    </div>

                    <h6 class="fw-bold">Deskripsi Produk</h6>

                    <p class="text-muted mb-4">
                        {{ $product->description ?: 'Belum ada deskripsi untuk produk ini.' }}
                    </p>

                    @unless(auth()->check() && auth()->user()->role === 'admin')
                    @if($product->stock > 0)

                        <label for="quantity" class="form-label fw-semibold">
                            Jumlah Pembelian
                        </label>

                        <input type="number"
                            id="quantity"
                            class="form-control mb-3"
                            value="1"
                            min="1"
                            max="{{ $product->stock }}"
                            required>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="quantity" id="cart_quantity" value="1">

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-cart-plus me-2"></i>
                                Tambahkan ke Keranjang
                            </button>
                        </form>

                        @auth
                            @if(auth()->user()->role == 'customer')
                                <form action="{{ route('products.buyNow', $product->id) }}"
                                    method="POST" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="quantity" id="buy_quantity" value="1">

                                    <button type="submit" class="btn btn-warning btn-lg w-100">
                                        Beli Sekarang
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                            class="btn btn-warning btn-lg w-100 mt-3">
                            Login untuk Beli Sekarang
                        </a>
                        @endauth

                    @else
                        <button class="btn btn-secondary btn-lg w-100" disabled>
                            Produk Sedang Habis
                        </button>
                    @endif
                    @endunless

                    <a href="{{ route('products.index') }}"
                        class="btn btn-outline-secondary w-100 mt-3">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali ke Produk
                    </a>

                </div>
            </div>

        </div>
    </div>

</div>

<script>
    document.getElementById('quantity')?.addEventListener('input', function () {
        const cartQuantity = document.getElementById('cart_quantity');
        const buyQuantity = document.getElementById('buy_quantity');

        if (cartQuantity) {
            cartQuantity.value = this.value;
        }

        if (buyQuantity) {
            buyQuantity.value = this.value;
        }
    });
</script>

@endsection
