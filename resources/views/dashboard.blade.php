
@extends('layouts.store')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h2>Dashboard Pelanggan</h2>
        <p class="text-muted">Selamat datang di Sapplay Store!</p>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h5>Halo, {{ Auth::user()->name }} tercinta!</h5>
            <p class="text-muted mb-0">
                Selamat berbelanja dan lengkapi kebutuhan gaming setup kamu.
            </p>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Lihat Produk</h5>
                    <p class="card-text">
                        Temukan berbagai perlengkapan gaming untuk PC dan laptop.
                    </p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">
                        Lihat Produk
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Keranjang</h5>
                    <p class="card-text">
                        Periksa produk yang sudah kamu masukkan ke keranjang.
                    </p>
                    <a href="{{ route('cart.index') }}" class="btn btn-primary">
                        Buka Keranjang
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Profil Saya</h5>
                    <p class="card-text">
                        Periksa dan perbarui informasi akun kamu.
                    </p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                        Kelola Profil
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
