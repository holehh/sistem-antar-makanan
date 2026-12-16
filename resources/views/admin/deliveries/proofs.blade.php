@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h3 class="mb-1">Bukti Pengantaran</h3>
                            <p class="text-muted mb-0">
                                Daftar dokumentasi pesanan yang telah berhasil diantarkan.
                            </p>
                        </div>

                        <a href="{{ route('admin.deliveries.index') }}" class="btn btn-light mt-2 mt-md-0">
                            <i class="fas fa-arrow-left me-2"></i>
                            Monitoring Pengantaran
                        </a>
                    </div>
                </div>
            </div>

            {{-- Statistik --}}
            <div class="row mb-4">
                <div class="col-xl-4 col-sm-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-1">Total Bukti Pengantaran</p>
                            <h3 class="mb-0">{{ $proofs->total() }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-sm-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-1">Data Halaman Ini</p>
                            <h3 class="mb-0">{{ $proofs->count() }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-sm-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-1">Halaman</p>
                            <h3 class="mb-0">{{ $proofs->currentPage() }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Daftar Bukti --}}
            <div class="card">
                <div class="card-header">
                    <div>
                        <h4 class="card-title mb-1">Daftar Bukti Pengantaran</h4>
                        <small class="text-muted">
                            Foto dan informasi penerima dari setiap pengantaran.
                        </small>
                    </div>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Foto Bukti</th>
                                    <th>No. Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Kurir</th>
                                    <th>Penerima Aktual</th>
                                    <th>Waktu Pengantaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($proofs as $proof)
                                    <tr>
                                        <td>
                                            {{ $proofs->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <a href="{{ asset('storage/' . $proof->photo) }}" target="_blank"
                                                title="Lihat foto bukti">
                                                <img src="{{ asset('storage/' . $proof->photo) }}" alt="Foto Bukti Pengantaran"
                                                    class="rounded" style="width: 75px; height: 65px; object-fit: cover;">
                                            </a>
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $proof->order->order_number ?? '-' }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $proof->order->customer->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $proof->courier->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $proof->recipient_name }}
                                        </td>

                                        <td>
                                            @if($proof->delivered_at)
                                                {{ $proof->delivered_at->format('d/m/Y') }}
                                                <br>
                                                <small class="text-muted">
                                                    {{ $proof->delivered_at->format('H:i') }} WIB
                                                </small>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.deliveries.detail', $proof->order_id) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="fas fa-eye me-1"></i>
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="fas fa-images fa-3x text-muted mb-3"></i>
                                            <h5>Belum Ada Bukti Pengantaran</h5>
                                            <p class="text-muted mb-0">
                                                Bukti pengantaran akan muncul setelah kurir menyelesaikan pesanan.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-end mt-3">
                        {{ $proofs->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection