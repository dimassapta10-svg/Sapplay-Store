
@extends('layouts.store')

@section('title', 'Beranda')

@section('content')

<div class="container py-4">

@unless(auth()->check() && auth()->user()->role === 'admin')
    <section class="rounded-4 overflow-hidden mb-5" style="background: linear-gradient(120deg, #101b35, #263f6d);">
        <div class="row align-items-center p-4 p-md-5">
            <div class="col-lg-7 text-white py-3">
                <span class="badge bg-primary mb-3">SAPPLAY GAMING STORE</span>

                <h1 class="display-5 fw-bold mb-3">
                    Level Up Your<br>
                    Gaming Setup.
                </h1>

                <p class="text-light mb-4" style="max-width: 480px;">
                    Temukan berbagai perlengkapan gaming untuk PC dan laptop.
                    Mulai dari keyboard, mouse, headset, hingga aksesoris gaming lainnya.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-primary px-4 py-2">
                        Belanja Sekarang <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                    <a href="#kategori" class="btn btn-outline-light px-4 py-2">
                        Lihat Kategori
                    </a>
                </div>
            </div>

            <div class="col-lg-5 text-center py-4">
                <div class="rounded-4 p-4" style="background: rgba(255,255,255,0.08);">
                    <i class="bi bi-controller text-white" style="font-size: 115px;"></i>
                    <h5 class="text-white fw-bold mt-3">Gaming Starts Here</h5>
                    <p class="text-light small mb-0">Upgrade your setup with Sapplay.</p>
                </div>
            </div>
        </div>
    </section>@endunless

    <section id="kategori" class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="section-title mb-1">Kategori Produk</h3>
                <p class="text-muted mb-0">Temukan perlengkapan sesuai kebutuhanmu.</p>
            </div>
        </div>

        <div class="row g-3">
            @forelse($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('products.index', ['category' => $category->id]) }}" class="category-card">
                        <div class="category-icon">
                            @if(strtolower($category->name) == 'keyboard')
                                <i class="bi bi-keyboard"></i>
                            @elseif(strtolower($category->name) == 'mouse')
                                <i class="bi bi-mouse"></i>
                            @elseif(strtolower($category->name) == 'headset')
                                <i class="bi bi-headphones"></i>
                            @elseif(strtolower($category->name) == 'mousepad')
                                <i class="bi bi-square"></i>
                            @elseif(strtolower($category->name) == 'controller')
                                <i class="bi bi-controller"></i>
                            @else
                                <i class="bi bi-grid"></i>
                            @endif
                        </div>

                        <div>{{ $category->name }}</div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border">
                        Belum ada kategori produk.
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="section-title mb-1">Produk Pilihan</h3>
                <p class="text-muted mb-0">Perlengkapan gaming untuk setup terbaikmu.</p>
            </div>

            <a href="{{ route('products.index') }}" class="text-primary fw-semibold text-decoration-none">
                Lihat Semua <i class="bi bi-arrow-right"></i>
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
                            <span class="text-primary small fw-semibold">
                                {{ $product->category->name ?? 'Produk' }}
                            </span>

                            <h6 class="fw-bold mt-2 mb-2">
                                <a href="{{ route('products.show', $product->id) }}" class="text-dark text-decoration-none">
                                    {{ $product->name }}
                                </a>
                            </h6>

                            <h5 class="fw-bold text-primary mb-2">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </h5>

                            <p class="small text-muted mb-3">
                                Stok: {{ $product->stock }}
                            </p>

                            <div class="d-grid">
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary btn-sm">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5">
                        <i class="bi bi-box-seam fs-1 text-muted"></i>
                        <h5 class="mt-3">Belum Ada Produk</h5>
                        <p class="text-muted mb-0">Produk akan ditampilkan setelah admin menambahkannya.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    @unless(auth()->check() && auth()->user()->role === 'admin')
    <section class="rounded-4 p-4 p-md-5 text-white" style="background: #1b2b4b;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="fw-bold">Siap Upgrade Setup Gaming-mu?</h3>
                <p class="text-light mb-md-0">
                    Jelajahi koleksi perlengkapan gaming dan temukan produk yang sesuai dengan kebutuhanmu.
                </p>
            </div>

            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('products.index') }}" class="btn btn-primary px-4">
                    Jelajahi Produk
                </a>
            </div>
        </div>
    </section>@endunless

</div>

@endsection
