@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="mb-4">
                <h3 class="mb-1">Dashboard Piece-za</h3>
                <p class="text-muted mb-0">
                    Ringkasan aktivitas dan operasional layanan pesan antar makanan.
                </p>
            </div>

            {{-- Statistik Utama --}}
            <div class="row">

                {{-- Total Pesanan --}}
                <div class="col-xl-4 col-md-6 col-sm-6 mb-4">
                    <div class="card grd-card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div>
                                    <h2 class="text-white font-w600 mb-2">
                                        {{ number_format($totalOrders) }}
                                    </h2>
                                    <span class="text-white">Total Pesanan</span>
                                    <small class="text-white d-block mt-2">
                                        {{ $todayOrders }} pesanan hari ini
                                    </small>
                                </div>
                                <i class="fa fa-shopping-bag fa-2x text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Total Customer --}}
                <div class="col-xl-4 col-md-6 col-sm-6 mb-4">
                    <div class="card grd-card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div>
                                    <h2 class="text-white font-w600 mb-2">
                                        {{ number_format($totalCustomers) }}
                                    </h2>
                                    <span class="text-white">Total Pelanggan</span>
                                    <small class="text-white d-block mt-2">
                                        Akun customer terdaftar
                                    </small>
                                </div>
                                <i class="fa fa-users fa-2x text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Total Kurir --}}
                <div class="col-xl-4 col-md-6 col-sm-6 mb-4">
                    <div class="card grd-card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div>
                                    <h2 class="text-white font-w600 mb-2">
                                        {{ number_format($totalCouriers) }}
                                    </h2>
                                    <span class="text-white">Total Kurir</span>
                                    <small class="text-white d-block mt-2">
                                        Akun kurir terdaftar
                                    </small>
                                </div>
                                <i class="fa fa-motorcycle fa-2x text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Statistik Tambahan --}}
            <div class="row">

                {{-- Total Menu --}}
                <div class="col-xl-3 col-md-6 col-sm-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div>
                                    <span class="text-muted">Total Menu</span>
                                    <h3 class="font-w600 text-black mt-2 mb-0">
                                        {{ number_format($totalMenus) }}
                                    </h3>
                                </div>
                                <div class="rounded-circle bg-primary light p-3">
                                    <i class="fa fa-utensils text-primary fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Menunggu Konfirmasi --}}
                <div class="col-xl-3 col-md-6 col-sm-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div>
                                    <span class="text-muted">Menunggu Konfirmasi</span>
                                    <h3 class="font-w600 text-black mt-2 mb-0">
                                        {{ number_format($pendingOrders) }}
                                    </h3>
                                </div>
                                <div class="rounded-circle bg-warning light p-3">
                                    <i class="fa fa-clock text-warning fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sedang Diproses --}}
                <div class="col-xl-3 col-md-6 col-sm-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div>
                                    <span class="text-muted">Sedang Diproses</span>
                                    <h3 class="font-w600 text-black mt-2 mb-0">
                                        {{ number_format($processingOrders) }}
                                    </h3>
                                </div>
                                <div class="rounded-circle bg-info light p-3">
                                    <i class="fa fa-box text-info fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Dalam Pengantaran --}}
                <div class="col-xl-3 col-md-6 col-sm-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div>
                                    <span class="text-muted">Dalam Pengantaran</span>
                                    <h3 class="font-w600 text-black mt-2 mb-0">
                                        {{ number_format($onDeliveryOrders) }}
                                    </h3>
                                </div>
                                <div class="rounded-circle bg-primary light p-3">
                                    <i class="fa fa-motorcycle text-primary fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Statistik Status Pesanan --}}
            <div class="row">

                {{-- Pesanan Selesai --}}
                <div class="col-xl-4 col-md-6 col-sm-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div>
                                <span class="text-muted">Pesanan Selesai</span>
                                <h3 class="font-w600 text-success mt-2 mb-0">
                                    {{ number_format($completedOrders) }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pengantaran Bermasalah --}}
                <div class="col-xl-4 col-md-6 col-sm-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div>
                                <span class="text-muted">Pengantaran Bermasalah</span>
                                <h3 class="font-w600 text-danger mt-2 mb-0">
                                    {{ number_format($failedOrders) }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pesanan Dibatalkan --}}
                <div class="col-xl-4 col-md-6 col-sm-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div>
                                <span class="text-muted">Pesanan Dibatalkan</span>
                                <h3 class="font-w600 text-muted mt-2 mb-0">
                                    {{ number_format($cancelledOrders) }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Pesanan Terbaru --}}
            <div class="row">
                <div class="col-12">
                    <div class="card h-100">

                        <div class="card-header border-0 d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h4 class="card-title mb-1">Pesanan Terbaru</h4>
                                <p class="text-muted mb-0">
                                    Delapan pesanan terakhir yang masuk ke Piece-za.
                                </p>
                            </div>

                            <a href="{{ route('admin.dashboard.show') }}" class="btn btn-primary btn-sm mt-2">
                                Lihat Semua Pesanan
                                <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered align-middle">

                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nomor Pesanan</th>
                                            <th>Pelanggan</th>
                                            <th>Kurir</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($latestOrders as $order)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>

                                                <td>
                                                    <strong>
                                                        {{ $order->order_number ?? 'ORD-' . $order->id }}
                                                    </strong>
                                                </td>

                                                <td>
                                                    {{ $order->customer->name ?? '-' }}
                                                </td>

                                                <td>
                                                    {{ $order->courier->name ?? 'Belum ditugaskan' }}
                                                </td>

                                                <td>
                                                    Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
                                                </td>

                                                <td>
                                                    @php
                                                        $statusLabels = [
                                                            'pending' => 'Menunggu',
                                                            'confirmed' => 'Dikonfirmasi',
                                                            'processing' => 'Diproses',
                                                            'ready_for_pickup' => 'Siap Diambil',
                                                            'assigned' => 'Kurir Ditugaskan',
                                                            'picked_up' => 'Sudah Diambil',
                                                            'on_delivery' => 'Dalam Pengantaran',
                                                            'completed' => 'Selesai',
                                                            'delivery_failed' => 'Pengantaran Gagal',
                                                            'cancelled' => 'Dibatalkan',
                                                        ];

                                                        $statusColors = [
                                                            'pending' => 'warning',
                                                            'confirmed' => 'info',
                                                            'processing' => 'primary',
                                                            'ready_for_pickup' => 'info',
                                                            'assigned' => 'primary',
                                                            'picked_up' => 'info',
                                                            'on_delivery' => 'primary',
                                                            'completed' => 'success',
                                                            'delivery_failed' => 'danger',
                                                            'cancelled' => 'secondary',
                                                        ];
                                                    @endphp

                                                    <span
                                                        class="badge badge-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                                        {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                                                    </span>
                                                </td>

                                                <td>
                                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                                </td>
                                            </tr>

                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4">
                                                    <i class="fa fa-shopping-bag fa-2x text-muted mb-2"></i>
                                                    <p class="mb-0">Belum ada pesanan.</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection