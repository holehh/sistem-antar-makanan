@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                <div>
                    <h3 class="mb-1">Manajemen Banner Promo</h3>
                    <p class="text-muted mb-0">
                        Kelola gambar banner promosi yang ditampilkan pada website Piece-za.
                    </p>
                </div>

                <a href="{{ route('admin.promos.create') }}" class="btn btn-primary mt-2 mt-md-0">
                    <i class="fa fa-plus me-2"></i>
                    Tambah Banner
                </a>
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

            {{-- Daftar Banner --}}
            <div class="card">
                <div class="card-header border-0">
                    <h4 class="card-title">Daftar Banner Promo</h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">

                            <thead>
                                <tr>
                                    <th width="60">No.</th>
                                    <th width="220">Gambar Banner</th>
                                    <th>Informasi Banner</th>
                                    <th width="120" class="text-center">Urutan</th>
                                    <th width="120" class="text-center">Status</th>
                                    <th width="120" class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($promos as $promo)
                                    <tr>

                                        {{-- Nomor --}}
                                        <td>
                                            {{ $promos->firstItem() + $loop->index }}
                                        </td>

                                        {{-- Gambar --}}
                                        <td>
                                            @if ($promo->background_image)
                                                <img src="{{ asset('storage/' . $promo->background_image) }}"
                                                    alt="{{ $promo->name }}" class="img-fluid rounded border"
                                                    style="width: 190px; height: 100px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                    style="width: 190px; height: 100px;">
                                                    <span class="text-muted">
                                                        <i class="fa fa-image me-1"></i>
                                                        Tidak ada gambar
                                                    </span>
                                                </div>
                                            @endif
                                        </td>

                                        {{-- Informasi --}}
                                        <td>
                                            <strong class="d-block mb-1">
                                                {{ $promo->name }}
                                            </strong>

                                            <small class="text-muted">
                                                {{ $promo->description ?: 'Tidak ada deskripsi.' }}
                                            </small>

                                            <div class="mt-2">
                                                <small class="text-muted">
                                                    Dibuat:
                                                    {{ $promo->created_at->format('d/m/Y H:i') }}
                                                </small>
                                            </div>
                                        </td>

                                        {{-- Urutan --}}
                                        <td class="text-center">
                                            <span class="badge badge-primary">
                                                {{ $promo->sort_order }}
                                            </span>
                                        </td>

                                        {{-- Status --}}
                                        <td class="text-center">
                                            @if ($promo->is_active)
                                                <span class="badge badge-success">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Aksi --}}
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">

                                                <a href="{{ route('admin.promos.edit', $promo) }}"
                                                    class="btn btn-warning btn-sm" title="Edit Banner">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus banner ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus Banner">
                                                        <i class="fa fa-trash"></i>
                                                    </button>

                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="text-center py-5">

                                            <i class="fa fa-images fa-3x text-muted mb-3"></i>

                                            <h5 class="mb-2">
                                                Belum Ada Banner Promo
                                            </h5>

                                            <p class="text-muted mb-3">
                                                Tambahkan gambar banner untuk ditampilkan pada halaman website.
                                            </p>

                                            <a href="{{ route('admin.promos.create') }}" class="btn btn-primary btn-sm">
                                                <i class="fa fa-plus me-1"></i>
                                                Tambah Banner Pertama
                                            </a>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-end mt-3">
                        {{ $promos->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection