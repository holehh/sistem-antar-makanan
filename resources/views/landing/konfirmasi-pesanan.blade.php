@extends('landing.layouts.app')

@section('content')

    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url('{{ asset('landing/img/hero/breadcrumb-banner.jpg') }}');">

        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Konfirmasi Pesanan
                </h2>

                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li>Konfirmasi Pesanan</li>
                </ul>
            </div>
        </div>

        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img"
            class="bread-shape-start position-absolute">

        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>


    {{-- Konfirmasi Pesanan --}}
    <section class="shop-section position-relative z-1 fix section-padding">
        <div class="container">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="alert alert-success mb-4">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- Status Pesanan --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <div>
                            <span class="text-muted d-block mb-1">
                                Nomor Pesanan
                            </span>

                            <h5 class="text-black mb-0">
                                {{ $order->order_number }}
                            </h5>

                            <small class="text-muted">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </small>
                        </div>

                        <div>
                            @php
                                $orderStatuses = [
                                    'pending' => 'Menunggu Konfirmasi',
                                    'confirmed' => 'Dikonfirmasi',
                                    'processing' => 'Sedang Diproses',
                                    'ready_for_pickup' => 'Siap Diantar',
                                    'on_delivery' => 'Dalam Pengiriman',
                                    'completed' => 'Selesai',
                                    'cancelled' => 'Dibatalkan',
                                ];

                                $orderStatus = $orderStatuses[$order->status] ?? ucfirst($order->status);
                            @endphp

                            <span class="badge bg-warning text-dark px-3 py-2">
                                {{ $orderStatus }}
                            </span>
                        </div>

                    </div>

                </div>
            </div>


            <div class="row g-4">

                {{-- Detail Pesanan --}}
                <div class="col-lg-7">

                    {{-- Detail Pengiriman --}}
                    <div class="card border-0 shadow-sm rounded-3 mb-4">
                        <div class="card-body p-4">

                            <h5 class="text-black mb-3">
                                <i class="fa-solid fa-location-dot theme-clr me-2"></i>
                                Detail Pengiriman
                            </h5>

                            <div class="mb-3">
                                <small class="text-muted d-block">Nama Penerima</small>
                                <strong>{{ $order->recipient_name }}</strong>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block">Nomor Telepon</small>
                                <strong>{{ $order->phone }}</strong>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block">Kecamatan</small>
                                <strong>{{ $order->kecamatan }}</strong>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block">Alamat Lengkap</small>
                                <strong>{{ $order->delivery_address }}</strong>
                            </div>

                            @if ($order->notes)
                                <div>
                                    <small class="text-muted d-block">Catatan</small>
                                    <strong>{{ $order->notes }}</strong>
                                </div>
                            @endif

                        </div>
                    </div>


                    {{-- Daftar Menu --}}
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body p-4">

                            <h5 class="text-black mb-4">
                                <i class="fa-solid fa-receipt theme-clr me-2"></i>
                                Detail Pesanan
                            </h5>

                            @foreach ($order->orderItems as $item)
                                <div class="d-flex justify-content-between align-items-center gap-3 mb-3">

                                    <div>
                                        <h6 class="text-black mb-1">
                                            {{ $item->nama_menu }}
                                        </h6>

                                        <small class="text-muted">
                                            {{ $item->quantity }} x
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </small>
                                    </div>

                                    <strong class="text-black">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </strong>

                                </div>
                            @endforeach

                            <hr>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span>
                                    Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Ongkos Kirim</span>
                                <span>
                                    Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}
                                </span>
                            </div>

                            @if ($order->discount > 0)
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Diskon</span>
                                    <span>
                                        - Rp {{ number_format($order->discount, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endif

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="text-black">Total Pembayaran</strong>

                                <h5 class="theme-clr mb-0">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </h5>
                            </div>

                        </div>
                    </div>

                </div>


                {{-- Pembayaran --}}
                <div class="col-lg-5">

                    @if ($order->payment && $order->payment->payment_status !== 'paid')
                        <div class="mt-4">
                            <h5>Informasi Pembayaran</h5>

                            <p>
                                Metode: Pembayaran Online (Xendit)
                            </p>

                            <p>
                                Status:
                                <strong>{{ ucfirst($order->payment->payment_status) }}</strong>
                            </p>

                            <form action="{{ route('customer.payments.create', $order->id) }}" method="POST">
                                @csrf

                                <button type="submit" class="btn btn-primary">
                                    Bayar Sekarang
                                </button>
                            </form>
                        </div>
                    @elseif ($order->payment && $order->payment->payment_status === 'paid')
                        <div class="alert alert-success mt-4">
                            Pembayaran sudah berhasil.
                        </div>
                    @endif

                    <a href="{{ route('customer.tracking.show', $order->id) }}"
                        class="btn btn-outline-secondary w-100 mt-3">
                        <i class="fa-solid fa-truck me-2"></i>
                        Lihat Status Pesanan
                    </a>

                    <a href="{{ route('semua-menu') }}" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="fa-solid fa-utensils me-2"></i>
                        Kembali ke Menu
                    </a>

                </div>

            </div>
        </div>

    </section>

@endsection