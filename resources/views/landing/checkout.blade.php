@extends('landing.layouts.app')

@section('content')

    {{-- Breadcrumb --}}
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url('{{ asset('landing/img/hero/breadcrumb-banner.jpg') }}');">

        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Checkout
                </h2>

                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>Checkout</li>
                </ul>
            </div>
        </div>

        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img"
            class="bread-shape-start position-absolute">

        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    {{-- Checkout Section --}}
    <section class="shop-section position-relative z-1 fix section-padding checkout-modern">

        <div class="container">

            {{-- Pesan Error --}}
            @if ($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <strong><i class="fa-solid fa-circle-exclamation me-2"></i>
                        Periksa kembali data checkout:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger rounded-3 mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('customer.checkout.store') }}" method="POST">
                @csrf

                <div class="row g-4">

                    {{-- DETAIL PENGIRIMAN --}}
                    <div class="col-lg-7">

                        <div class="checkout-card h-100">

                            {{-- Card Header --}}
                            <div class="checkout-card-header">
                                <div class="d-flex align-items-center gap-3">

                                    <div class="checkout-icon">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>

                                    <div>
                                        <h4 class="mb-1">Detail Pengiriman</h4>
                                        <p class="text-muted mb-0">
                                            Masukkan informasi penerima dan alamat pengiriman.
                                        </p>
                                    </div>

                                </div>
                            </div>

                            {{-- Card Body --}}
                            <div class="checkout-card-body">

                                <div class="row g-3">

                                    {{-- Nama Penerima --}}
                                    <div class="col-md-6">

                                        <label for="recipient_name" class="checkout-label">
                                            Nama Penerima
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" id="recipient_name" name="recipient_name"
                                            class="form-control checkout-input"
                                            value="{{ old('recipient_name', auth()->user()->name) }}"
                                            placeholder="Masukkan nama penerima" required>

                                    </div>

                                    {{-- Nomor Telepon --}}
                                    <div class="col-md-6">

                                        <label for="phone" class="checkout-label">
                                            Nomor Telepon
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="tel" id="phone" name="phone" class="form-control checkout-input"
                                            value="{{ old('phone') }}" placeholder="Contoh: 081234567890" required>

                                    </div>

                                    {{-- Kecamatan --}}
                                    <div class="col-12">

                                        <label for="kecamatan" class="checkout-label">
                                            Kecamatan
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" id="kecamatan" name="kecamatan"
                                            class="form-control checkout-input" value="{{ old('kecamatan') }}"
                                            placeholder="Masukkan kecamatan di Kota Semarang" required>

                                        <small class="text-muted mt-2 d-block">
                                            <i class="fa-solid fa-circle-info me-1"></i>
                                            Saat ini pengiriman hanya tersedia di Kota Semarang.
                                        </small>

                                    </div>

                                    {{-- Alamat Lengkap --}}
                                    <div class="col-12">

                                        <label for="delivery_address" class="checkout-label">
                                            Alamat Lengkap
                                            <span class="text-danger">*</span>
                                        </label>

                                        <textarea id="delivery_address" name="delivery_address" rows="4"
                                            class="form-control checkout-input"
                                            placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, dan patokan lokasi..."
                                            required>{{ old('delivery_address') }}</textarea>

                                    </div>

                                    {{-- Catatan --}}
                                    <div class="col-12">

                                        <label for="notes" class="checkout-label">
                                            Catatan Pesanan
                                            <span class="text-muted fw-normal">(Opsional)</span>
                                        </label>

                                        <textarea id="notes" name="notes" rows="3" class="form-control checkout-input"
                                            placeholder="Contoh: Rumah pagar hitam, dekat minimarket...">{{ old('notes') }}</textarea>

                                    </div>

                                </div>

                                {{-- Informasi Pengiriman --}}
                                <div class="delivery-information mt-4">

                                    <div class="d-flex align-items-start gap-3">

                                        <i class="fa-solid fa-truck-fast"></i>

                                        <div>
                                            <h6 class="mb-1">Informasi Pengiriman</h6>

                                            <p class="mb-0">
                                                Pastikan alamat dan nomor telepon sudah benar
                                                agar pesanan dapat dikirim dengan lancar.
                                            </p>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- RINGKASAN PESANAN --}}
                    <div class="col-lg-5">

                        <div class="checkout-card order-card">

                            {{-- Header --}}
                            <div class="checkout-card-header">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="checkout-icon">
                                        <i class="fa-solid fa-receipt"></i>
                                    </div>

                                    <div>
                                        <h4 class="mb-1">Ringkasan Pesanan</h4>
                                        <p class="text-muted mb-0">
                                            Periksa kembali pesanan kamu.
                                        </p>
                                    </div>

                                </div>

                            </div>

                            <div class="checkout-card-body">

                                {{-- Daftar Menu --}}
                                <div class="order-items">

                                    @foreach ($cart as $id => $item)

                                        @php
                                            $menu = $menus[$id];
                                            $harga = (float) $menu->harga;
                                            $quantity = (int) $item['quantity'];
                                            $itemSubtotal = $harga * $quantity;
                                         @endphp

                                            <div class="order-item">

                                                {{-- Gambar Menu --}}
                                                <div class="order-item-image">

                                                    <img src="{{ $menu->gambar
                                                        ? asset('storage/' . $menu->gambar)
                                                        : asset('landing/img/inner/shop-cart.jpg') }}" alt="{{ $menu->nama_menu }}">

                                                </div>

                                                {{-- Informasi Menu --}}
                                                <div class="order-item-info">

                                                    <h6>{{ $menu->nama_menu }}</h6>

                                                    <span>
                                                        Rp {{ number_format($harga, 0, ',', '.') }}
                                                    </span>

                                                        <div class="order-quantity">
                                                            Jumlah: {{ $quantity }}
                                                        </div>

                                                </div>

                                                {{-- Subtotal Menu --}}
                                                <div class="order-item-price">

                                                    Rp {{ number_format($itemSubtotal, 0, ',', '.') }}

                                                </div>

                                            </div>

                                    @endforeach

                                </div>
                                
                                <div class="payment-method-section">

                                    <h5 class="mb-3">Metode Pembayaran</h5>

                                    <div class="border rounded p-3">

                                        <div class="d-flex align-items-start">

                                            <input class="form-check-input m-0 me-2 shrink-0" type="radio"
                                                name="payment_method" id="payment_xendit" value="xendit" checked>

                                            <label class="form-check-label m-0" for="payment_xendit">
                                                <strong class="fs-16">Pembayaran Online</strong>

                                                <div class="text-muted fs-14 mt-1">
                                                    QRIS, Virtual Account, dan E-Wallet melalui Xendit.
                                                </div>
                                            </label>

                                        </div>

                                    </div>

                                </div>

                                {{-- Rincian Pembayaran --}}
                                <div class="payment-summary">

                                    <div class="summary-row">
                                        <span>Subtotal</span>

                                        <strong>
                                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    <div class="summary-row">
                                        <span>Ongkos Kirim</span>

                                        <strong>
                                            Rp {{ number_format($deliveryFee, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    <div class="summary-total">

                                        <div>
                                            <h5>Total Pembayaran</h5>
                                            <small>Termasuk ongkos kirim</small>
                                        </div>

                                        <strong>
                                            Rp {{ number_format($total, 0, ',', '.') }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Tombol Checkout --}}
                                <div class="checkout-actions">

                                    <button type="submit" class="theme-btn w-100 justify-content-center">

                                        <i class="fa-solid fa-lock me-2"></i>
                                        Konfirmasi Pesanan

                                    </button>

                                    <a href="{{ route('customer.cart.index') }}"
                                        class="btn btn-outline-secondary w-100 mt-3">

                                        <i class="fa-solid fa-arrow-left me-2"></i>
                                        Kembali ke Keranjang

                                    </a>

                                    <div class="checkout-secure text-center mt-3">

                                        <i class="fa-solid fa-shield-halved me-1"></i>
                                        Pastikan pesanan sudah sesuai sebelum dikonfirmasi.

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </section>


@endsection