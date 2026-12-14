
@extends('layouts.store')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Riwayat Pesanan</h2>
        <p class="text-muted mb-0">
            Berikut daftar pesanan yang pernah kamu lakukan di Sapplay Store.
        </p>
    </div>

    @if($orders->count() > 0)

        @foreach($orders as $order)
            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white p-4 border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <small class="text-muted">Kode Pesanan</small>
                            <h6 class="fw-bold mb-1">
                                {{ $order->order_code }}
                            </h6>
                            <small class="text-muted">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </small>
                        </div>

                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <span class="badge bg-success-subtle text-success px-3 py-2">
                                Berhasil Dibuat
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">

                    <h6 class="fw-bold mb-3">Detail Produk</h6>

                    @foreach($order->orderDetails as $detail)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                            <div>
                                <h6 class="fw-semibold mb-1">
                                    {{ $detail->product->name ?? 'Produk tidak tersedia' }}
                                </h6>
                                <small class="text-muted">
                                    {{ $detail->quantity }} barang
                                    × Rp{{ number_format($detail->price, 0, ',', '.') }}
                                </small>
                            </div>

                            <div class="fw-semibold text-end">
                                Rp{{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}
                            </div>

                        </div>
                    @endforeach

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <small class="text-muted">Nama Penerima</small>
                            <p class="fw-semibold mb-2">
                                {{ $order->recipient_name }}
                            </p>

                            <small class="text-muted">Nomor Telepon</small>
                            <p class="fw-semibold mb-2">
                                {{ $order->phone }}
                            </p>

                            <small class="text-muted">Alamat</small>
                            <p class="fw-semibold mb-0">
                                {{ $order->address }}
                            </p>
                        </div>

                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <small class="text-muted">Total Pembayaran</small>
                            <h4 class="fw-bold text-primary">
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>

                </div>
            </div>
        @endforeach

    @else

        <div class="card border-0 shadow-sm rounded-4 text-center p-5">
            <h5 class="fw-bold">Belum Ada Pesanan</h5>
            <p class="text-muted">
                Kamu belum melakukan transaksi di Sapplay Store.
            </p>
            <a href="{{ route('products.index') }}" class="btn btn-primary px-4">
                Mulai Belanja
            </a>
        </div>

    @endif

    <div class="mt-4">
        <a href="{{ route('customer.dashboard') }}"
           class="btn btn-outline-secondary">
            Kembali ke Dashboard
        </a>
    </div>

</div>
@endsection
