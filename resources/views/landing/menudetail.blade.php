@extends('landing.layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url('{{ asset('landing/img/hero/breadcrumb-banner.jpg') }}');">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Detail Menu
                </h2>

                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        <a href="{{ route('semua-menu') }}">Semua Menu</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        {{ $menu->nama_menu }}
                    </li>
                </ul>
            </div>
        </div>

        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img"
            class="bread-shape-start position-absolute">

        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Detail Menu Section -->
    <section class="shop-section position-relative z-1 fix section-padding pb-0">
        <div class="container">
            <div class="row g-4">

                <!-- Foto Menu -->
                <div class="col-lg-6">
                    <div class="shop-big-details me-lg-5 wow fadeInDown" data-wow-delay="0.3s">

                        <div class="thumbSlide-big">
                            @if ($menu->gambar)
                                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="w-100">
                            @else
                                <img src="{{ asset('landing/img/inner/shop-cart.jpg') }}" alt="Foto menu tidak tersedia"
                                    class="w-100">
                            @endif
                        </div>

                    </div>
                </div>

                <!-- Informasi Menu -->
                <div class="col-lg-5">
                    <div class="shop-details-right">

                        <span class="badge bg-warning text-dark mb-3">
                            {{ ucfirst($menu->kategori) }}
                        </span>

                        <h4 class="text-black mb-2 wow fadeInUp" data-wow-delay="0.1s">
                            {{ $menu->nama_menu }}
                        </h4>

                        <h5 class="theme3-clr mb-3 wow fadeInUp" data-wow-delay="0.2s">
                            Rp{{ number_format($menu->harga, 0, ',', '.') }}
                        </h5>

                        <div class="d-flex align-items-center gap-1 mb-3 fs-18 wow fadeInUp" data-wow-delay="0.3s">
                            Ketersediaan:
                            <span class="theme3-clr">Tersedia</span>
                        </div>

                        <p class="text-clr mb-30 fs-16 wow fadeInUp" data-wow-delay="0.4s">
                            {{ $menu->deskripsi ?: 'Belum ada deskripsi untuk menu ini.' }}
                        </p>

                        <div class="mb-30 wow fadeInUp" data-wow-delay="0.5s">
                            <h6 class="text-black mb-2">Jumlah Pesanan</h6>

                            <div class="quantity-wrapper d-inline-flex align-items-center">
                                <button type="button" class="quantityDecrement">-</button>

                                <input type="number" id="quantity" value="1" min="1" readonly>

                                <button type="button" class="quantityIncrement">+</button>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-xl-3 gap-2 flex-wrap mb-40 wow fadeInUp"
                            data-wow-delay="0.6s">

                            <a href="{{ route('semua-menu') }}" class="theme-btn h-44px">
                                <i class="fa-solid fa-arrow-left me-1"></i>
                                Kembali ke Menu
                            </a>

                        </div>

                        <div class="d-flex align-items-center gap-3 flex-wrap wow fadeInUp" data-wow-delay="0.7s">

                            <h6 class="text-black mb-2">Kategori:</h6>

                            <span class="text-clr">
                                {{ ucfirst($menu->kategori) }}
                            </span>

                        </div>

                    </div>
                </div>
            </div>
        </div>

        <img src="{{ asset('landing/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute top-0 end-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none">
    </section>

    <!-- Deskripsi Menu -->
    <section class="shop-description-section fix section-padding pt-0">
        <div class="container pt-100">
            <div class="shop-description_inner">

                <ul class="nav d-flex flex-wrap align-items-center nav-tabs border-0 mb-4" id="menuTab" role="tablist">

                    <li class="nav-item" role="presentation">
                        <button class="nav-link p-0 active" id="description-tab" data-bs-toggle="tab"
                            data-bs-target="#description" type="button" role="tab" aria-controls="description"
                            aria-selected="true">
                            Deskripsi Menu
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link p-0" id="specification-tab" data-bs-toggle="tab"
                            data-bs-target="#specification" type="button" role="tab" aria-controls="specification"
                            aria-selected="false">
                            Informasi Menu
                        </button>
                    </li>

                </ul>

                <div class="tab-content" id="menuTabContent">

                    <!-- Tab Deskripsi -->
                    <div class="tab-pane fade show active" id="description" role="tabpanel"
                        aria-labelledby="description-tab">

                        <h4 class="mb-2 text-black">
                            {{ $menu->nama_menu }}
                        </h4>

                        <p class="fs-16 heading-font mb-sm-3 mb-2">
                            {{ $menu->deskripsi ?: 'Belum ada deskripsi untuk menu ini.' }}
                        </p>

                    </div>

                    <!-- Tab Informasi -->
                    <div class="tab-pane fade" id="specification" role="tabpanel" aria-labelledby="specification-tab">

                        <ul class="d-flex flex-column before-list">
                            <li class="position-relative fs-16 text-black">
                                Nama Menu: {{ $menu->nama_menu }}
                            </li>

                            <li class="position-relative fs-16 text-black">
                                Kategori: {{ ucfirst($menu->kategori) }}
                            </li>

                            <li class="position-relative fs-16 text-black">
                                Harga: Rp{{ number_format($menu->harga, 0, ',', '.') }}
                            </li>
                        </ul>

                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection