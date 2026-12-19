
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="mb-4">
    <p class="text-primary fw-semibold mb-1">SAPPLAY STORE ADMIN</p>
    <h3 class="fw-bold">Dashboard Adminnya sapplay!</h3>
    <p class="text-muted">
        Selamat datang, {{ auth()->user()->name }}.
        Kelola toko dan pantau aktivitas transaksi di sini.
    </p>
</div>

<div class="row g-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Produk</p>
                        <h2 class="fw-bold mb-0">{{ $totalProducts }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                        <span class="fs-2">🎮</span>
                    </div>
                </div>
                <hr>
                <a href="{{ route('admin.products.index') }}"
                   class="text-decoration-none">
                    Kelola produk →
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Kategori</p>
                        <h2 class="fw-bold mb-0">{{ $totalCategories }}</h2>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-3 p-3">
                        <span class="fs-2">📂</span>
                    </div>
                </div>
                <hr>
                <a href="{{ route('admin.categories.index') }}"
                   class="text-decoration-none text-success">
                    Kelola kategori →
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Transaksi</p>
                        <h2 class="fw-bold mb-0">{{ $totalOrders }}</h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                        <span class="fs-2">📦</span>
                    </div>
                </div>
                <hr>
                <a href="{{ route('admin.orders.index') }}"
                   class="text-decoration-none text-warning">
                    Lihat transaksi →
                </a>
            </div>
        </div>
    </div>

</div>


<div class="mt-4 text-center">
    <p class="text-muted small">
        Sapplay Store — Level Up Your Gaming Setup.
    </p>
</div>

@endsection
