@extends('landing.layouts.app')

@section('content')
    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url('{{ asset('landing/img/hero/breadcrumb-banner.jpg') }}');">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    List layout
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="index.html">
                            Home
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        <a href="index.html">
                            Pages
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        List layout
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>


    <!-- Popular Section start -->
    <section class="populars-section position-relative section-padding fix wow fadeInDown" data-wow-delay=".4s">

        <div class="container">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Error validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="row g-3">

                @forelse ($menus as $menu)

                    <div class="col-lg-6 col-md-6 col-xxl-4">

                        <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                            data-wow-delay="0.3s">

                            <div class="cont">

                                <h6 class="mb-lg-1 mb-1">
                                    <a href="{{ route('menu.detail', $menu->id) }}" class="link-effect">
                                        {{ $menu->nama_menu }}
                                    </a>
                                </h6>

                                <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">
                                    {{ Str::limit($menu->deskripsi ?? 'Menu lezat pilihan kami.', 65) }}
                                </p>

                                <h6 class="theme3-clr fs-16 fw-bold">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </h6>

                            </div>

                            <div class="thumb rounded-2 position-relative w-90px h-90px">

                                @if ($menu->gambar)
                                    <img width="90" height="90" src="{{ Storage::url($menu->gambar) }}"
                                        alt="{{ $menu->nama_menu }}" class="rounded-2">
                                @else
                                    <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items1.jpg') }}"
                                        alt="{{ $menu->nama_menu }}" class="rounded-2">
                                @endif

                                {{-- Tombol tambah keranjang --}}
                                <form action="{{ route('customer.cart.add') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">

                                    <input type="hidden" name="quantity" value="1">

                                    <button type="submit"
                                        class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14 border-0">

                                        <i class="fa-solid fa-plus"></i>

                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            Belum ada menu yang tersedia.
                        </div>
                    </div>

                @endforelse

            </div>

            {{-- Tombol menuju keranjang --}}
            <div class="text-center mt-4">
                <a href="{{ route('customer.cart.index') }}" class="btn btn-primary">
                    <i class="fa-solid fa-shopping-cart me-2"></i>
                    Lihat Keranjang
                </a>
            </div>

        </div>

        <img src="{{ asset('landing/img/inner-global-left.png') }}" alt="img"
            class="position-absolute bottom-0 pb-100 mb-5 start-0 float-bob-y pt-5 z-n1 d-sm-block d-none">

        <img src="{{ asset('landing/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute top-40 end-0 float-bob-y z-n1 d-sm-block d-none">

    </section>

@endsection