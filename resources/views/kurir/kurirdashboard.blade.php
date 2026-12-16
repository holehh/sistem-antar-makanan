@extends('kurir.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                <div>
                    <h3 class="mb-1">Dashboard Kurir</h3>
                    <p class="text-muted mb-0">
                        Kelola tugas dan proses pengantaran pesanan Piece-za.
                    </p>
                </div>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="row">

                <div class="col-xl-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Tugas Aktif</p>
                                    <h2 class="font-w600 mb-0">
                                        {{ $activeOrders }}
                                    </h2>
                                </div>
                                <div class="rounded p-3 bg-primary">
                                    <i class="fa fa-motorcycle text-white fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Pesanan Selesai</p>
                                    <h2 class="font-w600 mb-0">
                                        {{ $completedOrders }}
                                    </h2>
                                </div>
                                <div class="rounded p-3 bg-success">
                                    <i class="fa fa-check-circle text-white fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Nama Kurir</p>
                                    <h4 class="font-w600 mb-0">
                                        {{ auth()->user()->name }}
                                    </h4>
                                </div>
                                <div class="rounded p-3 bg-info">
                                    <i class="fa fa-user text-white fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Daftar tugas --}}
            <div class="card">
                <div class="card-header border-0 pb-0">
                    <div>
                        <h4 class="card-title">Daftar Tugas Pengantaran</h4>
                        <p class="text-muted mb-0">
                            Pesanan yang ditugaskan admin kepada Anda.
                        </p>
                    </div>
                </div>

                <div class="card-body">

                    @forelse ($orders as $order)

                        <div class="border rounded p-3 mb-4">

                            {{-- Header pesanan --}}
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
                                <div>
                                    <h5 class="mb-1">
                                        {{ $order->order_number }}
                                    </h5>

                                    <small class="text-muted">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>

                                @if ($order->status === 'assigned')
                                    <span class="badge badge-info">
                                        Menunggu Pengambilan
                                    </span>
                                @elseif ($order->status === 'picked_up')
                                    <span class="badge badge-warning">
                                        Pesanan Diambil
                                    </span>
                                @elseif ($order->status === 'on_delivery')
                                    <span class="badge badge-primary">
                                        Sedang Diantar
                                    </span>
                                @elseif ($order->status === 'completed')
                                    <span class="badge badge-success">
                                        Selesai
                                    </span>
                                @elseif ($order->status === 'delivery_failed')
                                    <span class="badge badge-danger">
                                        Pengantaran Bermasalah
                                    </span>
                                @else
                                    <span class="badge badge-secondary">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                @endif
                            </div>

                            <hr>

                            {{-- Informasi pelanggan --}}
                            <div class="row">

                                <div class="col-lg-6 mb-3">
                                    <h6 class="font-w600">
                                        <i class="fa fa-user text-primary me-2"></i>
                                        Informasi Penerima
                                    </h6>

                                    <p class="mb-1">
                                        <strong>{{ $order->recipient_name }}</strong>
                                    </p>

                                    <p class="text-muted mb-1">
                                        <i class="fa fa-phone me-1"></i>
                                        {{ $order->phone }}
                                    </p>

                                    <p class="text-muted mb-1">
                                        <i class="fa fa-map-marker me-1"></i>
                                        {{ $order->delivery_address }}
                                    </p>

                                    @if ($order->kecamatan)
                                        <p class="text-muted mb-0">
                                            Kecamatan: {{ $order->kecamatan }}
                                        </p>
                                    @endif
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <h6 class="font-w600">
                                        <i class="fa fa-shopping-bag text-primary me-2"></i>
                                        Rincian Pesanan
                                    </h6>

                                    @foreach ($order->orderItems as $item)
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>
                                                {{ $item->nama_menu }}
                                                <small class="text-muted">
                                                    ({{ $item->quantity }}x)
                                                </small>
                                            </span>
                                        </div>
                                    @endforeach

                                    <hr class="my-2">

                                    <div class="d-flex justify-content-between">
                                        <strong>Total Pesanan</strong>
                                        <strong class="text-primary">
                                            Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
                                        </strong>
                                    </div>
                                </div>

                            </div>

                            {{-- Catatan --}}
                            @if ($order->notes)
                                <div class="alert alert-light mb-3">
                                    <strong>Catatan pelanggan:</strong>
                                    <p class="mb-0">{{ $order->notes }}</p>
                                </div>
                            @endif

                            {{-- Aksi berdasarkan status --}}
                            <div class="d-flex flex-wrap gap-2">

                                @if ($order->status === 'assigned')

                                    <form action="{{ route('courier.orders.pickup', $order) }}" method="POST">
                                        @csrf

                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa fa-shopping-bag me-1"></i>
                                            Ambil Pesanan
                                        </button>
                                    </form>

                                @elseif ($order->status === 'picked_up')

                                    <form action="{{ route('courier.orders.start-delivery', $order) }}" method="POST">
                                        @csrf

                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa fa-motorcycle me-1"></i>
                                            Mulai Pengantaran
                                        </button>
                                    </form>

                                @elseif ($order->status === 'on_delivery')

                                    <a href="{{ route('courier.orders.delivery-proof', $order) }}" class="btn btn-success btn-sm">
                                        <i class="fa fa-camera me-1"></i>
                                        Upload Bukti Pengantaran
                                    </a>

                                @elseif ($order->status === 'completed')

                                    <span class="text-success">
                                        <i class="fa fa-check-circle me-1"></i>
                                        Pengantaran telah diselesaikan.
                                    </span>

                                @elseif ($order->status === 'delivery_failed')

                                    <span class="text-danger">
                                        <i class="fa fa-exclamation-circle me-1"></i>
                                        Hubungi admin untuk penanganan kendala.
                                    </span>

                                @endif

                                {{-- Tombol laporan kendala --}}
                                @if (in_array($order->status, ['picked_up', 'on_delivery']))
                                    <a href="{{ route('courier.orders.issue', $order->id) }}" class="btn btn-danger btn-sm">
                                        <i class="fa fa-exclamation-triangle me-1"></i>
                                        Laporkan Kendala
                                    </a>
                                @endif

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-5">
                            <i class="fa fa-motorcycle fa-3x text-muted mb-3"></i>

                            <h5>Belum Ada Tugas Pengantaran</h5>

                            <p class="text-muted mb-0">
                                Pesanan yang ditugaskan admin akan muncul di halaman ini.
                            </p>
                        </div>

                    @endforelse

                    {{-- Pagination --}}
                    @if ($orders->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $orders->links('pagination::bootstrap-5') }}
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
@endsection