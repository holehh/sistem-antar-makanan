@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1">Monitoring Pengantaran</h3>
                            <p class="text-muted mb-0">
                                Pantau seluruh proses pengantaran pesanan pelanggan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Statistik --}}
            <div class="row">

                <div class="col-xl-3 col-sm-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Pengantaran</p>
                                    <h3 class="mb-0">{{ $totalDeliveries }}</h3>
                                </div>
                                <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                                    <i class="fas fa-motorcycle text-primary fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Sedang Diantarkan</p>
                                    <h3 class="mb-0">{{ $activeDeliveries }}</h3>
                                </div>
                                <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                                    <i class="fas fa-shipping-fast text-warning fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Selesai</p>
                                    <h3 class="mb-0">{{ $completedDeliveries }}</h3>
                                </div>
                                <div class="rounded-circle bg-success bg-opacity-10 p-3">
                                    <i class="fas fa-check-circle text-success fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Mengalami Kendala</p>
                                    <h3 class="mb-0">{{ $failedDeliveries }}</h3>
                                </div>
                                <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                                    <i class="fas fa-exclamation-circle text-danger fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Tabel Monitoring --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                            <div>
                                <h4 class="card-title mb-1">Daftar Pengantaran</h4>
                                <small class="text-muted">
                                    Informasi status pengantaran seluruh pesanan.
                                </small>
                            </div>
                        </div>

                        <div class="card-body">

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>No. Pesanan</th>
                                            <th>Pelanggan</th>
                                            <th>Kurir</th>
                                            <th>Alamat</th>
                                            <th>Status</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($orders as $order)
                                            <tr>
                                                <td>
                                                    {{ $orders->firstItem() + $loop->index }}
                                                </td>

                                                <td>
                                                    <strong>
                                                        {{ $order->order_number }}
                                                    </strong>
                                                </td>

                                                <td>
                                                    {{ $order->customer->name ?? '-' }}
                                                </td>

                                                <td>
                                                    @if($order->courier)
                                                        {{ $order->courier->name }}
                                                    @else
                                                        <span class="text-muted">Belum ditugaskan</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    <span title="{{ $order->delivery_address }}">
                                                        {{ \Illuminate\Support\Str::limit($order->delivery_address, 30) }}
                                                    </span>
                                                </td>

                                                <td>
                                                    @php
                                                        $status = [
                                                            'assigned' => [
                                                                'label' => 'Kurir Ditugaskan',
                                                                'class' => 'primary'
                                                            ],
                                                            'picked_up' => [
                                                                'label' => 'Pesanan Diambil',
                                                                'class' => 'info'
                                                            ],
                                                            'on_delivery' => [
                                                                'label' => 'Dalam Pengantaran',
                                                                'class' => 'warning'
                                                            ],
                                                            'delivery_failed' => [
                                                                'label' => 'Pengantaran Gagal',
                                                                'class' => 'danger'
                                                            ],
                                                            'completed' => [
                                                                'label' => 'Selesai',
                                                                'class' => 'success'
                                                            ],
                                                        ];

                                                        $currentStatus = $status[$order->status] ?? [
                                                            'label' => ucfirst(str_replace('_', ' ', $order->status)),
                                                            'class' => 'secondary'
                                                        ];
                                                    @endphp

                                                    <span class="badge badge-{{ $currentStatus['class'] }}">
                                                        {{ $currentStatus['label'] }}
                                                    </span>
                                                </td>

                                                <td>
                                                    {{ $order->created_at->format('d/m/Y') }}
                                                </td>

                                                <td>
                                                    <a href="{{ route('admin.deliveries.detail', $order->id) }}"
                                                        class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye me-1"></i>
                                                        Detail
                                                    </a>
                                                </td>
                                            </tr>

                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-4">
                                                    <i class="fas fa-motorcycle fa-2x text-muted mb-3"></i>
                                                    <p class="mb-0 text-muted">
                                                        Belum ada data pengantaran.
                                                    </p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Pagination --}}
                            <div class="d-flex justify-content-end mt-3">
                                {{ $orders->links() }}
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection