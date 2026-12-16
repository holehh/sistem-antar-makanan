
@extends('kurir.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="mb-1">Riwayat Pengantaran</h3>
                    <p class="text-muted mb-0">
                        Daftar pesanan yang pernah ditangani selama bertugas.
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

            {{-- Ringkasan --}}
            <div class="row">
                <div class="col-xl-6 col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Pesanan Selesai</p>
                                    <h3 class="mb-0 text-success">
                                        {{ $completedOrders ?? 0 }}
                                    </h3>
                                </div>

                                <div class="rounded p-3 bg-light">
                                    <i class="fa fa-check-circle text-success fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Pengantaran Bermasalah</p>
                                    <h3 class="mb-0 text-danger">
                                        {{ $failedOrders ?? 0 }}
                                    </h3>
                                </div>

                                <div class="rounded p-3 bg-light">
                                    <i class="fa fa-exclamation-circle text-danger fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel Riwayat --}}
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="mb-0">Daftar Riwayat Pesanan</h5>

                    <a href="{{ route('courier.dashboard') }}" class="btn btn-light btn-sm">
                        <i class="fa fa-arrow-left me-1"></i>
                        Kembali ke Dashboard
                    </a>
                </div>

                <div class="card-body">

                    @if ($orders->count() > 0)

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Pesanan</th>
                                        <th>Penerima</th>
                                        <th>Tanggal Pengantaran</th>
                                        <th>Status</th>
                                        <th>Bukti Pengantaran</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($orders as $index => $order)
                                        <tr>
                                            <td>
                                                {{ $orders->firstItem() + $index }}
                                            </td>

                                            <td>
                                                <strong>{{ $order->order_number }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                                </small>
                                            </td>

                                            <td>
                                                {{ $order->deliveryProof?->recipient_name ?? $order->recipient_name }}
                                                <br>
                                                <small class="text-muted">
                                                    {{ $order->phone }}
                                                </small>
                                            </td>

                                            <td>
                                                @if ($order->deliveryProof?->delivered_at)
                                                    {{ \Carbon\Carbon::parse($order->deliveryProof->delivered_at)->format('d-m-Y H:i') }}
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <td>
                                                @if ($order->status === 'completed')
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
                                            </td>

                                            <td>
                                                @if ($order->deliveryProof?->photo)
                                                    <a
                                                        href="{{ asset('storage/' . $order->deliveryProof->photo) }}"
                                                        target="_blank"
                                                        class="btn btn-sm btn-outline-primary"
                                                    >
                                                        <i class="fa fa-image me-1"></i>
                                                        Lihat Foto
                                                    </a>
                                                @else
                                                    <span class="text-muted">Belum tersedia</span>
                                                @endif
                                            </td>
                                        </tr>

                                        @if ($order->deliveryProof?->notes)
                                            <tr>
                                                <td></td>
                                                <td colspan="5">
                                                    <small class="text-muted">
                                                        <strong>Catatan pengantaran:</strong>
                                                        {{ $order->deliveryProof->notes }}
                                                    </small>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $orders->links() }}
                        </div>

                    @else
                        <div class="text-center py-5">
                            <i class="fa fa-history fa-3x text-muted mb-3"></i>
                            <h5>Belum Ada Riwayat Pengantaran</h5>
                            <p class="text-muted mb-0">
                                Riwayat pesanan yang sudah ditangani akan muncul di sini.
                            </p>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
@endsection
