@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Judul halaman --}}
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                <div>
                    <h3 class="mb-1">Manajemen Pesanan</h3>
                    <p class="text-muted mb-0">
                        Kelola pesanan dan penugasan kurir.
                    </p>
                </div>
            </div>

            {{-- Notifikasi berhasil --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Notifikasi gagal --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tabel pesanan --}}
            <div class="card">
                <div class="card-header border-0 pb-0">
                    <h4 class="card-title">Daftar Pesanan</h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Kode Pesanan</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Menu</th>
                                    <th>Total</th>
                                    <th>Metode Pembayaran</th>
                                    <th>Status Pesanan</th>
                                    <th>Kurir</th>
                                    <th style="min-width: 220px;">Penugasan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($orders as $order)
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
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $order->recipient_name }}
                                            </strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ $order->phone }}
                                            </small>
                                        </td>

                                        <td>
                                            @foreach ($order->orderItems as $item)
                                                <div class="mb-1">
                                                    {{ $item->nama_menu }}
                                                    <small class="text-muted">
                                                        ({{ $item->quantity }}x)
                                                    </small>
                                                </div>
                                            @endforeach
                                        </td>

                                        <td class="text-nowrap">
                                            Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
                                        </td>

                                        {{-- Status pembayaran --}}
                                        <td>
                                            @if ($order->payment?->payment_status === 'paid')
                                                <span class="badge badge-success">
                                                    Lunas
                                                </span>
                                            @elseif ($order->payment?->payment_status === 'pending')
                                                <span class="badge badge-warning">
                                                    Menunggu
                                                </span>
                                            @elseif ($order->payment?->payment_status === 'unpaid')
                                                <span class="badge badge-secondary">
                                                    Belum dibayar
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">
                                                    {{ $order->payment?->payment_status ?? 'Belum ada pembayaran' }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Status pesanan --}}
                                        <td>
                                            @if ($order->status === 'pending')
                                                <span class="badge badge-warning">Menunggu</span>

                                            @elseif ($order->status === 'confirmed')
                                                <span class="badge badge-success">Dikonfirmasi</span>

                                            @elseif ($order->status === 'processing')
                                                <span class="badge badge-info">Sedang disiapkan</span>

                                            @elseif ($order->status === 'ready_for_pickup')
                                                <span class="badge badge-primary">Siap diambil</span>

                                            @elseif ($order->status === 'assigned')
                                                <span class="badge badge-info">Kurir ditugaskan</span>

                                            @elseif ($order->status === 'picked_up')
                                                <span class="badge badge-primary">Sudah diambil</span>

                                            @elseif ($order->status === 'on_delivery')
                                                <span class="badge badge-primary">Dalam pengantaran</span>

                                            @elseif ($order->status === 'completed')
                                                <span class="badge badge-success">Selesai</span>

                                            @elseif ($order->status === 'delivery_failed')
                                                <span class="badge badge-danger">Pengantaran bermasalah</span>

                                            @elseif ($order->status === 'cancelled')
                                                <span class="badge badge-secondary">Dibatalkan</span>

                                            @else
                                                <span class="badge badge-secondary">
                                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Kurir --}}
                                        <td>
                                            @if ($order->courier)
                                                <strong>
                                                    {{ $order->courier->name }}
                                                </strong>
                                            @else
                                                <span class="text-muted">
                                                    Belum ditugaskan
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Form penugasan dan pergantian kurir --}}
                                        <td>
                                            @if (
                                                $order->payment?->payment_status === 'paid' &&
                                                in_array($order->status, ['ready_for_pickup', 'assigned', 'delivery_failed'], true)
                                            )

                                                @if ($couriers->isEmpty())
                                                    <small class="text-danger">
                                                        Belum ada akun kurir yang tersedia.
                                                    </small>
                                                @else
                                                    <form
                                                        action="{{ route('admin.orders.assign-courier', $order) }}"
                                                        method="POST"
                                                        class="js-swal-confirm js-assign-courier"
                                                        data-order-number="{{ $order->order_number }}"
                                                        data-current-courier="{{ $order->courier_id }}"
                                                        novalidate
                                                    >
                                                        @csrf

                                                        <select
                                                            name="courier_id"
                                                            class="form-control form-control-sm mb-2"
                                                        >
                                                            <option value="">Pilih kurir</option>

                                                            @foreach ($couriers as $courier)
                                                                <option
                                                                    value="{{ $courier->id }}"
                                                                    {{ (int) $order->courier_id === (int) $courier->id ? 'selected' : '' }}
                                                                >
                                                                    {{ $courier->name }}
                                                                    {{ (int) $order->courier_id === (int) $courier->id ? '(Saat ini)' : '' }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                        <button type="submit" class="btn btn-primary btn-sm w-100">
                                                            <i class="fa fa-motorcycle me-1"></i>

                                                            @if ($order->status === 'assigned')
                                                                Ganti Kurir
                                                            @elseif ($order->status === 'delivery_failed')
                                                                Tugaskan Ulang
                                                            @else
                                                                Tugaskan Kurir
                                                            @endif
                                                        </button>
                                                    </form>
                                                @endif

                                            @elseif (in_array($order->status, ['picked_up', 'on_delivery'], true))
                                                <small class="text-info">
                                                    <i class="fa fa-motorcycle me-1"></i>
                                                    Sedang ditangani kurir.
                                                </small>

                                            @elseif ($order->status === 'completed')
                                                <small class="text-success">
                                                    <i class="fa fa-check-circle me-1"></i>
                                                    Pengantaran selesai.
                                                </small>

                                            @elseif ($order->status === 'cancelled')
                                                <small class="text-muted">
                                                    Pesanan dibatalkan.
                                                </small>

                                            @elseif ($order->payment?->payment_status !== 'paid')
                                                <small class="text-muted">
                                                    Menunggu pembayaran berhasil.
                                                </small>

                                            @elseif ($order->status === 'confirmed')
                                                <form
                                                    action="{{ route('admin.orders.start-preparing', $order) }}"
                                                    method="POST"
                                                    class="js-swal-confirm"
                                                    data-title="Mulai Persiapan Pesanan?"
                                                    data-text="Pesanan {{ $order->order_number }} akan masuk ke tahap persiapan."
                                                    data-confirm="Ya, Mulai Persiapan"
                                                    data-icon="question"
                                                >
                                                    @csrf

                                                    <button type="submit" class="btn btn-warning btn-sm w-100">
                                                        <i class="fa fa-utensils me-1"></i>
                                                        Mulai Persiapan
                                                    </button>
                                                </form>

                                            @elseif ($order->status === 'processing')
                                                <form
                                                    action="{{ route('admin.orders.ready-for-pickup', $order) }}"
                                                    method="POST"
                                                    class="js-swal-confirm"
                                                    data-title="Pesanan Siap Diambil?"
                                                    data-text="Pesanan {{ $order->order_number }} akan ditandai siap untuk diambil kurir."
                                                    data-confirm="Ya, Tandai Siap"
                                                    data-icon="success"
                                                >
                                                    @csrf

                                                    <button type="submit" class="btn btn-success btn-sm w-100">
                                                        <i class="fa fa-check me-1"></i>
                                                        Pesanan Siap Diambil
                                                    </button>
                                                </form>

                                            @else
                                                <small class="text-muted">
                                                    Menunggu proses selanjutnya.
                                                </small>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-5">
                                            <i class="fa fa-shopping-bag fa-2x text-muted mb-3"></i>
                                            <p class="mb-0">
                                                Belum ada pesanan.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if ($orders->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            <div class="orders-pagination">
                                {{ $orders->onEachSide(1)->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- SweetAlert2 --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const forms = document.querySelectorAll('.js-swal-confirm');

            forms.forEach(function (form) {

                form.addEventListener('submit', function (event) {
                    event.preventDefault();

                    // Khusus form penugasan kurir
                    if (form.classList.contains('js-assign-courier')) {

                        const courierSelect = form.querySelector('[name="courier_id"]');
                        const courierId = courierSelect.value;
                        const selectedOption = courierSelect.options[courierSelect.selectedIndex];
                        const courierName = selectedOption ? selectedOption.text.trim() : '';
                        const orderNumber = form.dataset.orderNumber;
                        const currentCourier = form.dataset.currentCourier;

                        if (!courierId) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Kurir Belum Dipilih',
                                text: 'Silakan pilih kurir terlebih dahulu.',
                                confirmButtonText: 'Mengerti'
                            });
                            return;
                        }

                        if (currentCourier && courierId === currentCourier) {
                            Swal.fire({
                                icon: 'info',
                                title: 'Tidak Ada Perubahan',
                                text: 'Kurir yang dipilih merupakan kurir yang sedang ditugaskan.',
                                confirmButtonText: 'Mengerti'
                            });
                            return;
                        }

                        const isChangingCourier = Boolean(currentCourier);

                        Swal.fire({
                            icon: 'question',
                            title: isChangingCourier
                                ? 'Ganti Penugasan Kurir?'
                                : 'Konfirmasi Penugasan',
                            text:
                                'Pesanan ' + orderNumber +
                                ' akan ditugaskan kepada ' + courierName + '.',
                            showCancelButton: true,
                            confirmButtonText: isChangingCourier
                                ? 'Ya, Ganti Kurir'
                                : 'Ya, Tugaskan',
                            cancelButtonText: 'Batalkan',
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#6c757d',
                            reverseButtons: true,
                            allowOutsideClick: false
                        }).then(function (result) {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });

                        return;
                    }

                    // Konfirmasi untuk aksi lainnya
                    Swal.fire({
                        icon: form.dataset.icon || 'question',
                        title: form.dataset.title || 'Konfirmasi Tindakan',
                        text: form.dataset.text || 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
                        showCancelButton: true,
                        confirmButtonText: form.dataset.confirm || 'Ya, Lanjutkan',
                        cancelButtonText: 'Batalkan',
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#6c757d',
                        reverseButtons: true,
                        allowOutsideClick: false
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });

                });

            });

        });
    </script>
@endsection
