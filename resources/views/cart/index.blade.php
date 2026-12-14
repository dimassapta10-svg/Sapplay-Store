
@extends('layouts.store')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-2">Keranjang Belanja</h2>
    <p class="text-muted mb-4">Periksa kembali produk pilihanmu sebelum checkout.</p>

    @if(count($cart) > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        @foreach($cart as $id => $quantity)
                            @if(isset($products[$id]))
                                @php
                                    $product = $products[$id];
                                    $subtotal = $product->price * $quantity;
                                @endphp

                                <div class="row align-items-center mb-4 pb-4 border-bottom">
                                    <div class="col-md-3">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 class="img-fluid rounded"
                                                 alt="{{ $product->name }}"
                                                 style="height: 120px; width: 100%; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="height: 120px;">
                                                <span class="text-muted">Tidak ada gambar</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-md-5">
                                        <h5 class="fw-bold">{{ $product->name }}</h5>
                                        <p class="text-muted mb-1">
                                            Rp{{ number_format($product->price, 0, ',', '.') }}
                                        </p>
                                        <small class="text-muted">
                                            Stok tersedia: {{ $product->stock }}
                                        </small>
                                    </div>

                                    <div class="col-md-4">
                                        <form action="{{ route('cart.update', $id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <label class="form-label">Jumlah</label>

                                            <input type="number"
                                                   name="quantity"
                                                   class="form-control mb-2"
                                                   value="{{ $quantity }}"
                                                   min="1"
                                                   max="{{ $product->stock }}"
                                                   required
                                                   onchange="this.form.submit()">
                                        </form>

                                        <p class="fw-bold text-primary mb-2">
                                            Subtotal:
                                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                                        </p>

                                        <form action="{{ route('cart.remove', $id) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                Hapus produk
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Total belanja</span>
                            <strong>
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold">Total pembayaran</span>
                            <strong class="text-primary">
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </strong>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                           class="btn btn-primary w-100">
                            Lanjut Checkout
                        </a>

                        <a href="{{ route('products.index') }}"
                           class="btn btn-outline-secondary w-100 mt-2">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <h4 class="fw-bold">Keranjang masih kosong</h4>
                <p class="text-muted">
                    Yuk, temukan perlengkapan gaming favoritmu di Sapplay Store.
                </p>

                <a href="{{ route('products.index') }}"
                   class="btn btn-primary">
                    Mulai Belanja
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
