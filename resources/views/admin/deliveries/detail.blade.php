@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h3 class="mb-1">Detail Pengantaran</h3>
                            <p class="text-muted mb-0">
                                Informasi lengkap proses pengantaran pesanan.
                            </p>
                        </div>

                        <a href="{{ route('admin.deliveries.index') }}" class="btn btn-light mt-2 mt-md-0">
                            <i class="fas fa-arrow-left me-2"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>

            // Status Pesanan
            @php
                $statuses = [
                    'pending' => ['label' => 'Menunggu Pembayaran', 'class' => 'secondary'],
                    'confirmed' => ['label' => 'Dikonfirmasi', 'class' => 'primary'],
                    'processing' => ['label' => 'Sedang Diproses', 'class' => 'info'],
                    'ready_for_pickup' => ['label' => 'Siap Diambil', 'class' => 'primary'],
                    'assigned' => ['label' => 'Kurir Ditugaskan', 'class' => 'primary'],
                    'picked_up' => ['label' => 'Pesanan Diambil', 'class' => 'info'],
                    'on_delivery' => ['label' => 'Dalam Pengantaran', 'class' => 'warning'],
                    'delivery_failed' => ['label' => 'Pengantaran Gagal', 'class' => 'danger'],
                    'completed' => ['label' => 'Selesai', 'class' => 'success'],
                    'cancelled' => ['label' => 'Dibatalkan', 'class' => 'danger'],
                ];

                $currentStatus = $statuses[$order->status] ?? [
                    'label' => ucfirst(str_replace('_', ' ', $order->status)),
                    'class' => 'secondary'
                ];
            @endphp

            <div class="row">

                {{-- Informasi Pesanan --}}
                <div class="col-xl-8 col-lg-7">

                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Informasi Pesanan</h4>
                        </div>

                        <div class="card-body">

                            <div class="d-flex justify-content-between flex-wrap mb-4">
                                <div>
                                    <small class="text-muted">Nomor Pesanan</small>
                                    <h4 class="mb-1">{{ $order->order_number }}</h4>
                                    <small class="text-muted">
                                        {{ $order->created_at->format('d F Y, H:i') }}
                                    </small>
                                </div>

                                <div class="mt-2">
                                    <span class="badge badge-{{ $currentStatus['class'] }} px-3 py-2">
                                        {{ $currentStatus['label'] }}
                                    </span>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3">Informasi Penerima</h5>

                            <div class="row mb-3">
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted">Nama Penerima</small>
                                    <p class="mb-0 fw-semibold">
                                        {{ $order->recipient_name }}
                                    </p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <small class="text-muted">Nomor Telepon</small>
                                    <p class="mb-0 fw-semibold">
                                        {{ $order->phone }}
                                    </p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <small class="text-muted">Kecamatan</small>
                                    <p class="mb-0">
                                        {{ $order->kecamatan ?? '-' }}
                                    </p>
                                </div>

                                <div class="col-12 mb-3">
                                    <small class="text-muted">Alamat Pengantaran</small>
                                    <p class="mb-0">
                                        {{ $order->delivery_address }}
                                    </p>
                                </div>

                                <div class="col-12">
                                    <small class="text-muted">Catatan Pesanan</small>
                                    <p class="mb-0">
                                        {{ $order->notes ?: 'Tidak ada catatan.' }}
                                    </p>
                                </div>
                            </div>

                            <hr>

                            {{-- Detail Menu --}}
                            <h5 class="mb-3">Detail Menu Pesanan</h5>

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead>
                                        <tr>
                                            <th>Nama Menu</th>
                                            <th class="text-center">Jumlah</th>
                                            <th class="text-end">Harga</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($order->orderItems as $item)
                                            <tr>
                                                <td>{{ $item->nama_menu }}</td>
                                                <td class="text-center">
                                                    {{ $item->quantity }}
                                                </td>
                                                <td class="text-end">
                                                    Rp{{ number_format((float) $item->harga, 0, ',', '.') }}
                                                </td>
                                                <td class="text-end">
                                                    Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">
                                                    Tidak ada detail menu.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Ringkasan Pembayaran --}}
                            <div class="row justify-content-end">
                                <div class="col-md-6">

                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Subtotal</span>
                                        <span>
                                            Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Ongkos Kirim</span>
                                        <span>
                                            Rp{{ number_format((float) $order->delivery_fee, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Diskon</span>
                                        <span>
                                            Rp{{ number_format((float) $order->discount, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <hr>

                                    <div class="d-flex justify-content-between">
                                        <strong>Total Pembayaran</strong>
                                        <strong class="text-primary">
                                            Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Riwayat Penugasan Kurir --}}
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Riwayat Penugasan Kurir</h4>
                        </div>

                        <div class="card-body">

                            @forelse($order->courierAssignments->sortByDesc('assigned_at') as $assignment)
                                                <div class="d-flex align-items-start mb-4">

                                                    <div class="me-3">
                                                        @if($assignment->status === 'assigned')
                                                            <i class="fas fa-motorcycle text-primary fs-4"></i>
                                                        @elseif($assignment->status === 'completed')
                                                            <i class="fas fa-check-circle text-success fs-4"></i>
                                                        @else
                                                            <i class="fas fa-times-circle text-danger fs-4"></i>
                                                        @endif
                                                    </div>

                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between flex-wrap">
                                                            <strong>
                                                                {{ $assignment->courier->name ?? 'Kurir tidak ditemukan' }}
                                                            </strong>

                                                            @if($assignment->status === 'assigned')
                                                                <span class="badge badge-primary">Ditugaskan</span>
                                                            @elseif($assignment->status === 'completed')
                                                                <span class="badge badge-success">Selesai</span>
                                                            @else
                                                                <span class="badge badge-secondary">Dibatalkan</span>
                                                            @endif
                                                        </div>

                                                        <small class="text-muted">
                                                            {{ $assignment->assigned_at
                                ? $assignment->assigned_at->format('d F Y, H:i')
                                : '-' }}
                                                        </small>
                                                    </div>

                                                </div>
                            @empty
                                <p class="text-muted mb-0">
                                    Belum ada riwayat penugasan kurir.
                                </p>
                            @endforelse

                        </div>
                    </div>

                </div>

                {{-- Informasi Kurir dan Bukti --}}
                <div class="col-xl-4 col-lg-5">


                    {{-- Konfirmasi Penerimaan Customer --}}
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Konfirmasi Penerimaan Customer</h4>
                        </div>

                        <div class="card-body">

                            @if($order->customer_received_at)

                                <div class="text-center py-3">
                                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex
                                            align-items-center justify-content-center mb-3" style="width: 65px; height: 65px;">
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    </div>

                                    <h5 class="text-success mb-2">
                                        Pesanan Telah Diterima
                                    </h5>

                                    <span class="badge badge-success mb-3">
                                        Dikonfirmasi Customer
                                    </span>

                                    <p class="text-muted mb-1">
                                        Customer telah mengonfirmasi penerimaan pesanan.
                                    </p>

                                    <small class="text-muted">
                                        Waktu Konfirmasi:
                                        <strong class="d-block text-dark mt-1">
                                            {{ $order->customer_received_at->format('d F Y, H:i') }}
                                        </strong>
                                    </small>
                                </div>

                            @elseif($order->status === 'completed' && $order->deliveryProof)

                                <div class="text-center py-3">
                                    <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex
                                            align-items-center justify-content-center mb-3" style="width: 65px; height: 65px;">
                                        <i class="fas fa-clock fa-2x text-warning"></i>
                                    </div>

                                    <h5 class="text-warning mb-2">
                                        Menunggu Konfirmasi
                                    </h5>

                                    <span class="badge badge-warning">
                                        Belum Dikonfirmasi
                                    </span>

                                    <p class="text-muted mt-3 mb-0">
                                        Kurir telah menyelesaikan pengantaran.
                                        Customer belum mengonfirmasi penerimaan pesanan.
                                    </p>
                                </div>

                            @else

                                <div class="text-center py-3">
                                    <i class="fas fa-hourglass-half fa-2x text-muted mb-3"></i>

                                    <p class="text-muted mb-0">
                                        Konfirmasi penerimaan belum tersedia.
                                        Pesanan belum selesai diantarkan.
                                    </p>
                                </div>

                            @endif

                        </div>
                    </div>


                    {{-- Bukti Pengantaran --}}
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Bukti Pengantaran</h4>
                        </div>

                        <div class="card-body">

                            @if($order->deliveryProof)

                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $order->deliveryProof->photo) }}" alt="Bukti Pengantaran"
                                        class="img-fluid rounded" style="width: 100%; max-height: 260px; object-fit: cover;">
                                </div>

                                <div class="mb-3">
                                    <small class="text-muted">Nama Penerima Aktual</small>
                                    <p class="fw-semibold mb-0">
                                        {{ $order->deliveryProof->recipient_name }}
                                    </p>
                                </div>

                                <div class="mb-3">
                                    <small class="text-muted">Waktu Pengantaran</small>
                                    <p class="mb-0">
                                        {{ $order->deliveryProof->delivered_at?->format('d F Y, H:i') ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <small class="text-muted">Catatan Kurir</small>
                                    <p class="mb-0">
                                        {{ $order->deliveryProof->notes ?: 'Tidak ada catatan.' }}
                                    </p>
                                </div>

                            @else

                                <div class="text-center py-3">
                                    <i class="fas fa-image fa-2x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">
                                        Bukti pengantaran belum tersedia.
                                    </p>
                                </div>

                            @endif

                        </div>
                    </div>

                    {{-- Informasi Pembayaran --}}
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Informasi Pembayaran</h4>
                        </div>

                        <div class="card-body">

                            @if($order->payment)
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Metode</span>
                                    <strong>
                                        {{ $order->payment->payment_method ?? '-' }}
                                    </strong>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Status</span>
                                    <strong>
                                        {{ ucfirst($order->payment->payment_status ?? '-') }}
                                    </strong>
                                </div>
                            @else
                                <p class="text-muted mb-0">
                                    Informasi pembayaran belum tersedia.
                                </p>
                            @endif

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection