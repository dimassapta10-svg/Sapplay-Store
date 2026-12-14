
@extends('layouts.store')

@section('title', 'Semua Produk')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h2 class="section-title">Semua Produk</h2>
        <p class="text-muted">Temukan perlengkapan gaming yang sesuai dengan kebutuhanmu.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('products.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label fw-semibold">Cari Produk</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" name="search" class="form-control"
                                placeholder="Cari keyboard, mouse, headset..."
                                value="{{ $search ?? '' }}">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="category" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ ($categoryId ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            Cari Produk
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">
            Menampilkan {{ $products->count() }} produk
        </p>

        <a href="{{ route('products.index') }}" class="text-decoration-none">
            Reset Filter
        </a>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
                        <div class="product-image">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="product-placeholder text-center">
                                    <i class="bi bi-image fs-1 d-block mb-2"></i>
                                    Foto Produk
                                </div>
                            @endif
                        </div>
                    </a>

                    <div class="p-3">
                        <span class="small text-primary fw-semibold">
                            {{ $product->category->name ?? 'Produk' }}
                        </span>

                        <h6 class="fw-bold mt-2">
                            <a href="{{ route('products.show', $product->id) }}" class="text-dark text-decoration-none">
                                {{ $product->name }}
                            </a>
                        </h6>

                        <h5 class="text-primary fw-bold">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </h5>

                        <p class="small text-muted mb-3">
                            Stok tersedia: {{ $product->stock }}
                        </p>

                        <div class="d-grid">
                            <a href="{{ route('products.show', $product->id) }}"
                                class="btn btn-outline-primary btn-sm">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center bg-white rounded-4 p-5 border">
                    <i class="bi bi-search fs-1 text-muted"></i>
                    <h5 class="mt-3">Produk Tidak Ditemukan</h5>
                    <p class="text-muted">Coba gunakan kata kunci atau kategori yang berbeda.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">
                        Tampilkan Semua Produk
                    </a>
                </div>
            </div>
        @endforelse
    </div>

</div>

@endsection
