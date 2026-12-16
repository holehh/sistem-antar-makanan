@extends('landing.layouts.app')

@section('content')

    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url('{{ asset('landing/img/hero/breadcrumb-banner.jpg') }}');">

        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Riwayat Pesanan
                </h2>

                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>Riwayat Pesanan</li>
                </ul>
            </div>
        </div>

        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img"
            class="bread-shape-start position-absolute">

        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>


    {{-- Riwayat Pesanan --}}
    <section class="shop-section position-relative z-1 fix section-padding checkout-modern">

        <div class="container">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="alert alert-success rounded-3 mb-4">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger rounded-3 mb-4">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validasi Error --}}
            @if ($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <strong>
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        Terjadi kesalahan:
                    </strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- Judul Halaman --}}
            <div class="mb-4">
                <h4 class="text-black fw-semibold mb-1">
                    Pesanan Saya
                </h4>

                <p class="text-muted mb-0">
                    Lihat riwayat, detail, dan status seluruh pesanan kamu.
                </p>
            </div>


            {{-- Daftar Pesanan --}}
            @forelse ($orders as $order)

                @php
                    // Status Pesanan
                    $orderStatuses = [
                        'pending' => 'Menunggu Konfirmasi',
                        'confirmed' => 'Dikonfirmasi',
                        'processing' => 'Sedang Diproses',
                        'ready_for_pickup' => 'Siap Diantar',
                        'on_delivery' => 'Dalam Pengiriman',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ];

                    $orderStatus = $orderStatuses[$order->status]
                        ?? ucfirst($order->status);

                    // Warna Status Pesanan
                    $orderStatusColors = [
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'processing' => 'primary',
                        'ready_for_pickup' => 'info',
                        'on_delivery' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                    ];

                    $orderStatusColor = $orderStatusColors[$order->status]
                        ?? 'secondary';


                    // Status Pembayaran
                    $paymentStatusValue = $order->payment->payment_status ?? null;

                    $paymentStatuses = [
                        'unpaid' => 'Belum Dibayar',
                        'pending' => 'Menunggu Pembayaran',
                        'paid' => 'Sudah Dibayar',
                        'failed' => 'Pembayaran Gagal',
                        'expired' => 'Kedaluwarsa',
                    ];

                    $paymentStatus = $paymentStatuses[$paymentStatusValue]
                        ?? 'Belum Tersedia';

                    // Warna Status Pembayaran
                    $paymentStatusColors = [
                        'unpaid' => 'danger',
                        'pending' => 'warning',
                        'paid' => 'success',
                        'failed' => 'danger',
                        'expired' => 'secondary',
                    ];

                    $paymentStatusColor = $paymentStatusColors[$paymentStatusValue]
                        ?? 'secondary';
                @endphp

                <div class="checkout-card mb-4">

                    {{-- Header Pesanan --}}
                    <div class="checkout-card-header">

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                            <div class="d-flex align-items-center gap-3">

                                <div class="checkout-icon">
                                    <i class="fa-solid fa-receipt"></i>
                                </div>

                                <div>
                                    <h5 class="mb-1">
                                        {{ $order->order_number }}
                                    </h5>

                                    <p class="text-muted mb-0 small">
                                        <i class="fa-regular fa-calendar me-1"></i>
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>

                            </div>

                            <div>
                                <span class="badge bg-{{ $orderStatusColor }} px-3 py-2">
                                    {{ $orderStatus }}
                                </span>
                            </div>

                        </div>

                    </div>

                    <div class="checkout-card-body">

                        {{-- Daftar Menu --}}
                        <div class="order-items">

                            @forelse ($order->orderItems as $item)

                                @php
                                    $menu = $item->menu ?? null;

                                    $gambar = $menu && $menu->gambar
                                        ? asset('storage/' . $menu->gambar)
                                        : asset('landing/img/inner/shop-cart.jpg');

                                    $namaMenu = $item->nama_menu
                                        ?? ($menu->nama_menu ?? 'Menu tidak tersedia');

                                    $harga = (float) $item->harga;
                                    $quantity = (int) $item->quantity;
                                    $subtotalItem = (float) ($item->subtotal ?? ($harga * $quantity));
                                @endphp

                                <div class="order-item">

                                    {{-- Gambar Menu --}}
                                    <div class="order-item-image">
                                        <img src="{{ $gambar }}" alt="{{ $namaMenu }}"
                                            onerror="this.onerror=null;this.src='{{ asset('landing/img/inner/shop-cart.jpg') }}';">
                                    </div>

                                    {{-- Informasi Menu --}}
                                    <div class="order-item-info">

                                        <h6>
                                            {{ $namaMenu }}
                                        </h6>

                                        <span>
                                            Rp {{ number_format($harga, 0, ',', '.') }}
                                        </span>

                                        <div class="order-quantity">
                                            Jumlah: {{ $quantity }}
                                        </div>

                                    </div>

                                    {{-- Subtotal --}}
                                    <div class="order-item-price">
                                        Rp {{ number_format($subtotalItem, 0, ',', '.') }}
                                    </div>

                                </div>

                            @empty

                                <p class="text-muted text-center py-3 mb-0">
                                    Tidak ada detail menu pada pesanan ini.
                                </p>

                            @endforelse

                        </div>


                        {{-- Rincian Pembayaran --}}
                        <div class="payment-summary mt-4">

                            <div class="summary-row">
                                <span>Subtotal Pesanan</span>

                                <strong>
                                    Rp {{ number_format($order->subtotal ?? $order->total_price, 0, ',', '.') }}
                                </strong>
                            </div>

                            @if (isset($order->delivery_fee))
                                <div class="summary-row">
                                    <span>Ongkos Kirim</span>

                                    <strong>
                                        Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}
                                    </strong>
                                </div>
                            @endif

                            <div class="summary-total">

                                <div>
                                    <h5>Total Pembayaran</h5>
                                    <small>Termasuk ongkos kirim</small>
                                </div>

                                <strong>
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </strong>

                            </div>

                        </div>


                        {{-- Informasi Pembayaran --}}
                        <div class="delivery-information mt-4">

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                                <div class="d-flex align-items-center gap-3">

                                    <i class="fa-solid fa-credit-card"></i>

                                    <div>
                                        <h6 class="mb-1">
                                            Status Pembayaran
                                        </h6>

                                        <span class="badge bg-{{ $paymentStatusColor }} px-3 py-2">
                                            {{ $paymentStatus }}
                                        </span>
                                    </div>

                                </div>

                                <div class="text-muted small">
                                    <i class="fa-solid fa-shield-halved me-1"></i>
                                    Pembayaran Online
                                </div>

                            </div>

                        </div>


                        {{-- Tombol Aksi --}}
                        <div class="checkout-actions mt-4">

                            <div class="d-flex flex-wrap gap-3">

                                {{-- Detail Pesanan --}}
                                <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-outline-secondary">

                                    <i class="fa-solid fa-eye me-2"></i>
                                    Detail Pesanan

                                </a>

                                {{-- Tracking Pesanan --}}
                                @if ($order->status !== 'cancelled')
                                    <a href="{{ route('customer.tracking.show', $order->id) }}" class="btn btn-outline-primary">

                                        <i class="fa-solid fa-truck-fast me-2"></i>
                                        Lacak Pesanan

                                    </a>
                                @endif

                                {{-- Bayar Sekarang --}}
                                @if (
                                        $order->payment &&
                                        in_array($order->payment->payment_status, ['unpaid', 'pending'], true) &&
                                        $order->status !== 'cancelled'
                                    )

                                    <form action="{{ route('customer.payments.create', $order->id) }}" method="POST">

                                        @csrf

                                        <button type="submit" class="theme-btn">

                                            <i class="fa-solid fa-credit-card me-2"></i>
                                            Bayar Sekarang

                                        </button>

                                    </form>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                {{-- Belum Ada Pesanan --}}
                <div class="checkout-card">

                    <div class="checkout-card-body text-center py-5">

                        <div class="mb-4">
                            <i class="fa-solid fa-receipt fa-4x text-muted"></i>
                        </div>

                        <h4 class="text-black fw-semibold mb-2">
                            Belum Ada Pesanan
                        </h4>

                        <p class="text-muted mb-4">
                            Kamu belum memiliki riwayat pesanan.
                            Silakan pilih menu dan lakukan pemesanan terlebih dahulu.
                        </p>

                        <a href="{{ route('semua-menu') }}" class="theme-btn">

                            <i class="fa-solid fa-utensils me-2"></i>
                            Lihat Menu

                        </a>

                    </div>

                </div>

            @endforelse

            @if ($orders->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    <div class="orders-pagination">
                        {{ $orders->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif

        </div>

    </section>

@endsection