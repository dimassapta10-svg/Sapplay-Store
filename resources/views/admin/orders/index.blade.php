
@extends('layouts.admin')

@section('title', 'Data Transaksi')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Data Transaksi</h3>
    <p class="text-muted mb-0">
        Pantau seluruh pesanan pelanggan Sapplay Store.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Transaksi</p>
                <h3 class="fw-bold mb-0">{{ $orders->count() }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Pendapatan</p>
                <h3 class="fw-bold text-success mb-0">
                    Rp{{ number_format($orders->sum('total_price'), 0, ',', '.') }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Transaksi Terbaru</p>
                <h5 class="fw-bold mb-0">
                    @if($orders->count() > 0)
                        {{ $orders->first()->created_at->format('d M Y') }}
                    @else
                        -
                    @endif
                </h5>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm">

    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Pesanan</h5>
                <p class="text-muted small mb-0">
                    Informasi transaksi pelanggan.
                </p>
            </div>
        </div>

        <form action="{{ route('admin.orders.index') }}"
              method="GET"
              class="mb-4">

            <div class="input-group">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari berdasarkan kode transaksi..."
                       value="{{ $search }}">

                <button class="btn btn-primary" type="submit">
                    Cari
                </button>

                @if($search)
                    <a href="{{ route('admin.orders.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Informasi Penerima</th>
                        <th>Produk</th>
                        <th>Total Pembayaran</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="fw-bold text-primary">
                                    {{ $order->order_code }}
                                </span>
                            </td>

                            <td>
                                {{ $order->user->name ?? '-' }}
                            </td>

                            <td>
                                <strong>{{ $order->recipient_name }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $order->phone }}
                                </small>
                                <br>
                                <small class="text-muted">
                                    {{ $order->address }}
                                </small>
                            </td>

                            <td>
                                @foreach($order->orderDetails as $detail)
                                    <div class="mb-2">
                                        <span class="fw-semibold">
                                            {{ $detail->product->name ?? 'Produk tidak tersedia' }}
                                        </span>

                                        <br>

                                        <small class="text-muted">
                                            {{ $detail->quantity }} x
                                            Rp{{ number_format($detail->price, 0, ',', '.') }}
                                        </small>
                                    </div>
                                @endforeach
                            </td>

                            <td>
                                <span class="fw-bold">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <small>
                                    {{ $order->created_at->format('d-m-Y') }}
                                    <br>
                                    {{ $order->created_at->format('H:i') }}
                                </small>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <h5 class="fw-bold">Belum Ada Transaksi</h5>
                                <p class="text-muted mb-0">
                                    @if($search)
                                        Tidak ditemukan transaksi dengan kode tersebut.
                                    @else
                                        Belum ada pelanggan yang melakukan pemesanan.
                                    @endif
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>

@endsection
