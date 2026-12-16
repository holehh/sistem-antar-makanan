@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h3 class="mb-1">Kendala Pengantaran</h3>
                            <p class="text-muted mb-0">
                                Daftar laporan kendala selama proses pengantaran.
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
                            <p class="text-muted mb-1">Total Laporan Kendala</p>
                            <h3 class="mb-0 text-danger">{{ $issues->total() }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-sm-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-1">Laporan Belum Diselesaikan</p>
                            <h3 class="mb-0 text-warning">
                                {{ $issues->where('status', 'open')->count() }}
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-sm-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-1">Laporan Selesai</p>
                            <h3 class="mb-0 text-success">
                                {{ $issues->where('status', 'resolved')->count() }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Alert --}}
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

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tabel Kendala --}}
            <div class="card">
                <div class="card-header">
                    <div>
                        <h4 class="card-title mb-1">Daftar Laporan Kendala</h4>
                        <small class="text-muted">
                            Laporan yang dibuat oleh kurir selama pengantaran.
                        </small>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nomor Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Kurir</th>
                                    <th>Jenis Kendala</th>
                                    <th>Deskripsi</th>
                                    <th>Tanggal Laporan</th>
                                    <th>Status</th>
                                    <th>Tindakan Admin</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($issues as $issue)
                                    @php
                                        $order = $issue->order;

                                        $reasons = [
                                            'customer_unavailable' => 'Pelanggan tidak ada',
                                            'address_not_found' => 'Alamat tidak ditemukan',
                                            'customer_unreachable' => 'Pelanggan tidak dapat dihubungi',
                                            'vehicle_problem' => 'Kendala kendaraan',
                                            'other' => 'Lainnya',
                                        ];
                                    @endphp

                                    <tr>
                                        <td>
                                            {{ $issues->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $order->order_number ?? '-' }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $order->customer->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $issue->courier->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $reasons[$issue->reason] ?? $issue->reason }}
                                        </td>

                                        <td>
                                            <span title="{{ $issue->description }}">
                                                {{ \Illuminate\Support\Str::limit($issue->description ?: '-', 40) }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $issue->reported_at?->format('d/m/Y H:i') ?? $issue->created_at?->format('d/m/Y H:i') }}
                                        </td>

                                        <td>
                                            @if($issue->status === 'open')
                                                <span class="badge badge-warning">
                                                    Belum Diselesaikan
                                                </span>
                                            @else
                                                <span class="badge badge-success">
                                                    Selesai
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($issue->status === 'open')
                                                <form action="{{ route('admin.deliveries.issues.resolve', $issue->id) }}"
                                                    method="POST">
                                                    @csrf

                                                    <textarea name="resolution" class="form-control form-control-sm mb-2" rows="2"
                                                        placeholder="Tulis tindakan penyelesaian..." required></textarea>

                                                    <button type="submit" class="btn btn-success btn-sm"
                                                        onclick="return confirm('Apakah laporan kendala ini sudah ditangani?')">
                                                        <i class="fas fa-check me-1"></i>
                                                        Selesaikan
                                                    </button>
                                                </form>
                                            @else
                                                <div>
                                                    <span class="text-success">
                                                        <i class="fas fa-check-circle me-1"></i>
                                                        Selesai
                                                    </span>

                                                    <p class="small text-muted mb-0 mt-1">
                                                        {{ $issue->resolution ?: '-' }}
                                                    </p>

                                                    <small class="text-muted">
                                                        Oleh:
                                                        {{ $issue->resolver->name ?? '-' }}
                                                    </small>
                                                </div>
                                            @endif

                                            @if($order)
                                                <a href="{{ route('admin.deliveries.detail', $order->id) }}"
                                                    class="btn btn-info btn-sm mt-2">
                                                    <i class="fas fa-eye me-1"></i>
                                                    Detail Pesanan
                                                </a>
                                            @endif
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>

                                            <h5>Tidak Ada Kendala Pengantaran</h5>

                                            <p class="text-muted mb-0">
                                                Saat ini belum ada laporan kendala dari kurir.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-end mt-3">
                        {{ $issues->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection