@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Judul halaman --}}
            <div class="page-titles">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="javascript:void(0)">Menu</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="javascript:void(0)">Daftar Menu</a>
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

            {{-- Tombol tambah menu --}}
            <div class="mb-4">
                <a href="{{ route('admin.menu.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus me-2"></i>
                    Tambah Menu
                </a>
            </div>

            {{-- Daftar menu --}}
            <div class="row">

                @forelse ($menus as $menu)
                    <div class="col-lg-12 col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="row m-b-30">

                                    {{-- Gambar menu --}}
                                    <div class="col-md-5 col-xxl-12">
                                        <div class="new-arrival-product mb-4 mb-xxl-4 mb-md-0">
                                            <div class="new-arrivals-img-contnent">

                                                @if ($menu->gambar)
                                                    <img class="img-fluid" src="{{ asset('storage/' . $menu->gambar) }}"
                                                        alt="{{ $menu->nama_menu }}">
                                                @else
                                                    <img class="img-fluid" src="{{ asset('images/product/2.jpg') }}"
                                                        alt="Gambar menu">
                                                @endif

                                            </div>
                                        </div>
                                    </div>

                                    {{-- Informasi menu --}}
                                    <div class="col-md-7 col-xxl-12">
                                        <div class="new-arrival-content position-relative">

                                            <h4>
                                                {{ $menu->nama_menu }}
                                            </h4>

                                            <p class="text-muted mb-2">
                                                Kategori: {{ $menu->kategori ?? '-' }}
                                            </p>

                                            <p class="price">
                                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                            </p>

                                            <p class="text-content">
                                                {{ $menu->deskripsi ?? '-' }}
                                            </p>

                                            {{-- Tombol aksi --}}
                                            <div class="mt-3 d-flex gap-2">

                                                <a href="{{ route('admin.menu.edit', $menu->id) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="fa fa-edit me-1"></i>
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash me-1"></i>
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                @empty
                    <div class="col-12">
                        <div class="alert alert-info">
                            Belum ada data menu.
                        </div>
                    </div>
                @endforelse

            </div>
        </div>
    </div>
@endsection