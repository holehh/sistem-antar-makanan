@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Judul Halaman --}}
            <div class="page-titles">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard.index') }}">Dashboard</a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.payments.index') }}">
                            Verifikasi Pembayaran
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        <a href="javascript:void(0)">Detail Pembayaran</a>
                    </li>
                </ol>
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

            <div class="row">

                {{-- Informasi Pesanan dan Daftar Menu --}}
                <div class="col-xl-9 col-xxl-8">

                    {{-- Ifirmasi Pengiriman--}}
                    <div class="card">
                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-4">
                                <div>
                                    <h4 class="fs-20 text-black mb-1">
                                        Informasi Pesanan
                                    </h4>

                                    <span class="text-muted">
                                        Nomor Pesanan:
                                        <strong>{{ $payment->order->order_number }}</strong>
                                    </span>
                                </div>

                                <span class="badge badge-primary">
                                    {{ ucfirst(str_replace('_', ' ', $payment->order->status)) }}
                                </span>
                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fa fa-user text-primary me-3 mt-1"></i>

                                        <div>
                                            <small class="text-muted d-block">
                                                Nama Penerima
                                            </small>

                                            <span class="text-black font-w500">
                                                {{ $payment->order->recipient_name }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fa fa-phone text-primary me-3 mt-1"></i>

                                        <div>
                                            <small class="text-muted d-block">
                                                Nomor Telepon
                                            </small>

                                            <span class="text-black font-w500">
                                                {{ $payment->order->phone }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fa fa-map-marker-alt text-primary me-3 mt-1"></i>

                                        <div>
                                            <small class="text-muted d-block">
                                                Kecamatan
                                            </small>

                                            <span class="text-black font-w500">
                                                {{ $payment->order->kecamatan ?? '-' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fa fa-calendar text-primary me-3 mt-1"></i>

                                        <div>
                                            <small class="text-muted d-block">
                                                Tanggal Pesanan
                                            </small>

                                            <span class="text-black font-w500">
                                                {{ $payment->order->created_at->format('d M Y, H:i') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fa fa-sticky-note text-primary me-3 mt-1"></i>

                                        <div>
                                            <small class="text-muted d-block">
                                                Catatan Pesanan
                                            </small>

                                            <span class="text-black font-w500">
                                                {{ $payment->order->notes ?: 'Tidak ada catatan' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <hr>

                            <div class="mb-2">
                                <small class="text-muted d-block mb-1">
                                    Alamat Pengiriman
                                </small>

                                <span class="text-black font-w500">
                                    {{ $payment->order->delivery_address }}
                                </span>
                            </div>

                        </div>
                    </div>


                    {{-- Detail Menu Pesanan --}}
                    <div class="card">
                        <div class="card-body p-4 py-2">

                            <div class="d-flex justify-content-between align-items-center flex-wrap py-3">
                                <h4 class="fs-20 text-black font-w600 mb-0">
                                    Detail Menu Pesanan
                                </h4>

                                <span class="text-muted">
                                    {{ $payment->order->orderItems->count() }} jenis menu
                                </span>
                            </div>

                            <div class="table-responsive order-list">
                                <table class="table items-table table-responsive-md">

                                    <thead class="thead-white">
                                        <tr>
                                            <th class="text-black font-w500 fs-16">
                                                Menu
                                            </th>

                                            <th style="width: 10%" class="text-black font-w500 fs-16">
                                                Qty
                                            </th>

                                            <th style="width: 20%" class="text-black font-w500 fs-16">
                                                Harga
                                            </th>

                                            <th style="width: 20%" class="text-black font-w500 fs-16">
                                                Subtotal
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @forelse ($payment->order->orderItems as $item)
                                            <tr class="border-bottom">

                                                <td>
                                                    <div class="media align-items-center">

                                                        @if ($item->menu && $item->menu->gambar)
                                                            <img class="me-3 img-fluid rounded" width="75" height="75"
                                                                style="object-fit: cover;"
                                                                src="{{ asset('storage/' . $item->menu->gambar) }}"
                                                                alt="{{ $item->nama_menu }}">
                                                        @else
                                                            <div class="me-3 rounded bg-light d-flex align-items-center justify-content-center"
                                                                style="width: 75px; height: 75px;">
                                                                <i class="fa fa-utensils text-muted fs-24"></i>
                                                            </div>
                                                        @endif

                                                        <div class="media-body">

                                                            @if ($item->menu && $item->menu->kategori)
                                                                <small class="text-primary font-w500">
                                                                    {{ strtoupper($item->menu->kategori) }}
                                                                </small>
                                                            @endif

                                                            <h5 class="mt-1 mb-0 text-black font-w600">
                                                                {{ $item->nama_menu }}
                                                            </h5>

                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    <h5 class="my-0 text-black font-w600">
                                                        {{ $item->quantity }}x
                                                    </h5>
                                                </td>

                                                <td>
                                                    <h5 class="my-0 text-black font-w500">
                                                        Rp{{ number_format($item->harga, 0, ',', '.') }}
                                                    </h5>
                                                </td>

                                                <td>
                                                    <h5 class="my-0 text-primary font-w600">
                                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                                    </h5>
                                                </td>

                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    Belum ada menu dalam pesanan ini.
                                                </td>
                                            </tr>
                                        @endforelse

                                    </tbody>
                                </table>
                            </div>

                            {{-- RINGKASAN PEMBAYARAN --}}
                            <div class="row justify-content-end mt-4">
                                <div class="col-md-7">

                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Subtotal</span>

                                        <strong class="text-black">
                                            Rp{{ number_format($payment->order->subtotal, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Ongkos Kirim</span>

                                        <strong class="text-black">
                                            Rp{{ number_format($payment->order->delivery_fee, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    @if ($payment->order->discount > 0)
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Diskon</span>

                                            <strong class="text-danger">
                                                -Rp{{ number_format($payment->order->discount, 0, ',', '.') }}
                                            </strong>
                                        </div>
                                    @endif

                                    <hr>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <h4 class="text-black mb-0">
                                            Total Pembayaran
                                        </h4>

                                        <h4 class="text-primary mb-0">
                                            Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                        </h4>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="col-xl-3 col-xxl-4">

                    <div class="row">

                        {{-- Bukti Transfer --}}
                        <div class="col-xl-12 col-sm-6">
                            <div class="card">

                                <div class="card-header border-0 pb-0">
                                    <h4 class="fs-20 font-w600">
                                        Bukti Transfer
                                    </h4>
                                </div>

                                <div class="card-body">

                                    <div class="mb-3">
                                        <small class="text-muted d-block">
                                            Metode Pembayaran
                                        </small>

                                        <strong class="text-black">
                                            Transfer Bank
                                        </strong>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">
                                            Status Pembayaran
                                        </small>

                                        @if ($payment->payment_status === 'waiting_verification')
                                            <span class="badge badge-warning">
                                                Menunggu Verifikasi
                                            </span>
                                        @elseif ($payment->payment_status === 'paid')
                                            <span class="badge badge-success">
                                                Sudah Dibayar
                                            </span>
                                        @elseif ($payment->payment_status === 'rejected')
                                            <span class="badge badge-danger">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">
                                                Belum Dibayar
                                            </span>
                                        @endif
                                    </div>

                                    <hr>

                                    @if ($payment->proof_of_payment)
                                        <a href="{{ asset('storage/' . $payment->proof_of_payment) }}" target="_blank">

                                            <img src="{{ asset('storage/' . $payment->proof_of_payment) }}" alt="Bukti Transfer"
                                                class="img-fluid rounded border w-100">
                                        </a>

                                        <small class="text-muted d-block mt-2">
                                            Klik gambar untuk melihat ukuran penuh.
                                        </small>
                                    @else
                                        <div class="alert alert-warning mb-0">
                                            Bukti transfer belum tersedia.
                                        </div>
                                    @endif

                                    <hr>

                                    {{-- Verifikasi --}}
                                    @if (
                                            $payment->payment_method === 'bank_transfer' &&
                                            $payment->payment_status === 'waiting_verification'
                                        )

                                        <form action="{{ route('admin.payments.approve', $payment->id) }}" method="POST"
                                            class="mb-2"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menerima pembayaran ini?')">

                                            @csrf

                                            <button type="submit" class="btn btn-success w-100">
                                                <i class="fa fa-check me-1"></i>
                                                Terima Pembayaran
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menolak pembayaran ini?')">

                                            @csrf

                                            <button type="submit" class="btn btn-danger w-100">
                                                <i class="fa fa-times me-1"></i>
                                                Tolak Pembayaran
                                            </button>
                                        </form>

                                    @else

                                        <div class="alert alert-info mb-0">
                                            Pembayaran ini sudah tidak menunggu verifikasi.
                                        </div>

                                    @endif

                                </div>
                            </div>
                        </div>


                    </div>
                </div>

            </div>

            <div class="mt-3 mb-4">
                <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>

        </div>
    </div>
@endsection