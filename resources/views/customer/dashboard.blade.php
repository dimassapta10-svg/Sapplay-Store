
@extends('layouts.store')

@section('content')

<div class="container py-5">

    <div class="p-4 p-md-5 mb-4 rounded-4 text-white"
         style="background: linear-gradient(120deg, #151b2e, #263d68);">

        <p class="text-info fw-semibold mb-2">SAPPLAY STORE</p>

        <h2 class="fw-bold">
            Halo, {{ auth()->user()->name }} tercinta!
        </h2>

        <p class="text-white-50 mb-4">
            Selamat datang kembali di Sapplay Store.
            Saatnya meningkatkan pengalaman gaming kamu!
        </p>

        <a href="{{ route('products.index') }}"
           class="btn btn-primary px-4">
            Mulai Belanja
        </a>

    </div>

    <h4 class="fw-bold mb-3">Menu Pelanggan</h4>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column">

                    <div class="mb-3">
                        <span class="fs-1">🛒</span>
                    </div>

                    <h5 class="fw-bold">Kunjungi Toko</h5>

                    <p class="text-muted flex-grow-1">
                        Temukan keyboard, mouse, headset,
                        dan perlengkapan gaming lainnya.
                    </p>

                    <a href="{{ route('products.index') }}"
                       class="btn btn-outline-primary w-100 customer-menu-btn">
                        Lihat Produk
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column">

                    <div class="mb-3">
                        <span class="fs-1">📦</span>
                    </div>

                    <h5 class="fw-bold">Riwayat Pesanan</h5>

                    <p class="text-muted flex-grow-1">
                        Lihat daftar transaksi dan produk
                        yang pernah kamu beli.
                    </p>

                    <a href="{{ route('customer.orders.index') }}"
                       class="btn btn-outline-primary w-100 customer-menu-btn">
                        Lihat Pesanan
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column">

                    <div class="mb-3">
                        <span class="fs-1">👤</span>
                    </div>

                    <h5 class="fw-bold">Profil Saya</h5>

                    <p class="text-muted flex-grow-1">
                        Periksa dan perbarui informasi
                        akun pelanggan kamu.
                    </p>

                    <a href="{{ route('profile.edit') }}"
                       class="btn btn-outline-primary w-100 customer-menu-btn">
                        Kelola Profil
                    </a>

                </div>
            </div>
        </div>

    </div>

    <div class="mt-5 text-center">
        <h5 class="fw-bold">Level Up Your Gaming Setup.</h5>
        <p class="text-muted">
            Temukan perlengkapan gaming favoritmu hanya di Sapplay Store.
        </p>
    </div>

</div>

<style>
    .customer-menu-btn {
        transition: all 0.3s ease;
    }

    .customer-menu-btn:hover {
        background-color: #0d6efd;
        color: #fff;
        border-color: #0d6efd;
    }
</style>

@endsection
