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
                    <li class="breadcrumb-item active">
                        <a href="javascript:void(0)">Verifikasi Pembayaran</a>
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

            {{-- Daftar Pembayaran --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header">
                            <h4 class="card-title">Daftar Pembayaran Transfer Bank</h4>
                        </div>

                        <div class="card-body">

                            <div class="table-responsive">
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nomor Pesanan</th>
                                            <th>Nama Customer</th>
                                            <th>Total Pembayaran</th>
                                            <th>Tanggal Upload</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($payments as $payment)
                                            <tr>
                                                <td>
                                                    {{ $payments->firstItem() + $loop->index }}
                                                </td>

                                                <td>
                                                    <strong>
                                                        {{ $payment->order->order_number }}
                                                    </strong>
                                                </td>

                                                <td>
                                                    {{ $payment->order->customer->name ?? '-' }}
                                                </td>

                                                <td>
                                                    Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                                </td>

                                                <td>
                                                    {{ $payment->updated_at->format('d/m/Y H:i') }}
                                                </td>

                                                <td>
                                                    <span class="badge bg-warning text-dark">
                                                        Menunggu Verifikasi
                                                    </span>
                                                </td>

                                                <td>
                                                    <a href="{{ route('admin.payments.show', $payment->id) }}"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="fa fa-eye"></i>
                                                        Periksa
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4">
                                                    Belum ada pembayaran yang perlu diverifikasi.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Pagination --}}
                            <div class="mt-3">
                                {{ $payments->links() }}
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection