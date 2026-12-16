@extends('landing.layouts.app')
@section('content')
    <!-- Hero Section start -->
    <section class="hero-section fix hero-style1 bg-cover"
        style="background-image: url('{{ asset('landing/img/home-1/element/hero-bg1.jpg') }}');">
        <div class="container">
            <div class="hero-content1 z-1 text-center" style="padding-top: 80px !important;">
                <p class="fs-20 mb-lg-3 mb-2 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.5s">Sajian
                    Istimewa untuk Anda</p>
                <h2 class="mb-sm-4 mb-3 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.7s">Pizza Lezat, Antar
                    Cepat!</h2>
                <div
                    class="hero-menu-wrap flex-wrap max-w-750 mx-auto d-flex justify-content-md-between justify-content-center gap-3 pt-3">
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="0.8s">
                        <a href="restaurant-list.html"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset('landing/img/home-1/menu-l4.png') }}" alt="icon"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="restaurant-list.html" class="text-white">Pizza</a></h6>
                    </div>
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="0.6s">
                        <a href="restaurant-list.html"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset('landing/img/home-1/menu-pasta.png') }}" alt="icon"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="restaurant-list.html" class="text-white">Pasta</a></h6>
                    </div>
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="0.7s">
                        <a href="restaurant-list.html"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset('landing/img/home-1/menu-drink.png') }}" alt="icon"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="restaurant-list.html" class="text-white">Minuman</a></h6>
                    </div>
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="0.8s">
                        <a href="restaurant-list.html"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset('landing/img/home-1/menu-paket.png') }}" alt="icon"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="restaurant-list.html" class="text-white">Paket Hemat</a></h6>
                    </div>
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="0.9s">
                        <a href="restaurant-list.html"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset('landing/img/home-1/menu-camilan.png') }}" alt="icon"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="restaurant-list.html" class="text-white">Camilan</a></h6>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img"
            class="hero1-shape-start position-absolute">
        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="hero1-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Offer Section start -->
    <section class="offer-section position-relative pt-80 pb-80 fix">
        <div class="container">
            <div class="row g-4">

                @forelse ($promos as $promo)

                    <a href="{{ $promo->link ?: '#' }}" class="col-sm-6 col-lg-4 text-decoration-none">

                        <div class="offer-card fix h-100 rounded-20 wow fadeInUp" style="
                            background-color: #f8f5f0;
                            background-image: {{ $promo->background_image
                            ? "url('" . asset('storage/' . $promo->background_image) . "')"
                            : 'none' }};
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                            overflow: hidden;
                            min-height: 230px;
                            position: relative;
                            " data-wow-delay="{{ 0.3 + ($loop->index * 0.2) }}s">

                            {{-- Gambar Promo --}}
                            @if ($promo->decoration_image)
                                <img src="{{ asset('storage/' . $promo->decoration_image) }}" alt="Promo {{ $promo->code }}"
                                    loading="lazy" style="
                                    width: 100%;
                                    height: 230px;
                                    object-fit: contain;
                                    object-position: center;
                                    display: block;
                                    padding: 40px 10px 10px;">
                            @endif

                        </div>

                    </a>

                @empty

                    <div class="col-12 text-center py-5">
                        <h4>Belum Ada Promo</h4>
                        <p class="text-muted">
                            Nantikan berbagai promo menarik dari Piece-za!
                        </p>
                    </div>

                @endforelse

            </div>
        </div>
    </section>


    <!-- Popular Section start -->
    <section class="popular-section position-relative pt-40 pb-80 fix">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-8 col-lg-8">
                    <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-2 pb-2">
                        <div class="section-title-style1">
                            <div class="d-flex flex-column gap-2">
                                <h3 class="wow fadeInUp white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                                    Menu Favorit Pelanggan
                                </h3>
                                <span class="w-32px section-badge1 style5"></span>
                            </div>
                        </div>
                        <a href="{{ route('semua-menu') }}" class="theme-btn btn-outline-blak heading-font">
                            Lihat Semua Menu <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="row g-3">

                        @forelse ($menus as $menu)

                            <div class="col-lg-6 col-md-6 wow fadeInUp"
                                data-wow-delay="{{ 0.3 + ($loop->index * 0.1) }}s">

                                <div class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">

                                    <div class="cont">
                                        <h6 class="mb-lg-1 mb-1">
                                            <a href="{{ route('menu.detail', $menu->id) }}" class="link-effect">
                                                {{ $menu->nama_menu }}
                                            </a>
                                        </h6>

                                        <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">
                                            {{ \Illuminate\Support\Str::limit($menu->deskripsi, 65) }}
                                        </p>

                                        <h6 class="theme3-clr fs-16 fw-bold">
                                            Rp{{ number_format($menu->harga, 0, ',', '.') }}
                                        </h6>
                                    </div>

                                    <div class="thumb rounded-2 position-relative w-90px h-90px">

                                        @if ($menu->gambar)
                                            <img
                                                width="90"
                                                height="90"
                                                src="{{ asset('storage/' . $menu->gambar) }}"
                                                alt="{{ $menu->nama_menu }}"
                                                class="rounded-2"
                                                style="object-fit: cover;">
                                        @else
                                            <img
                                                width="90"
                                                height="90"
                                                src="{{ asset('landing/img/home-1/popular-items1.jpg') }}"
                                                alt="{{ $menu->nama_menu }}"
                                                class="rounded-2"
                                                style="object-fit: cover;">
                                        @endif

                                        <a href="{{ route('menu.detail', $menu->id) }}"
                                            class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                            <i class="fa-solid fa-plus"></i>
                                        </a>

                                    </div>

                                </div>
                            </div>

                        @empty

                            <div class="col-12 text-center py-5">
                                <h5>Belum Ada Menu</h5>
                                <p class="text-muted">
                                    Menu makanan akan segera tersedia.
                                </p>
                            </div>

                        @endforelse

                    </div>

                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="popular-thumb-most position-relative rounded-20 overflow-hidden h-100 wow fadeInUp"
                        data-wow-delay="0.5s">
                        <img src="{{ asset('landing/img/home-1/popular-price5.jpg') }}" alt="img" class="w-100">
                        <div class="price-badge position-absolute top-0 start-0 ms-2 mt-5 pt-5">
                            <img src="{{ asset('landing/img/home-1/price-badge-black.png') }}" alt="img">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How to order -->
    <div class="how-order-section z-1 section-bg2 position-relative pb-40 pt-80 fix">
        <div class="container">
            <div class="section-title-style1 mx-auto mb-40 max-w-450 text-center">
                <h3 class="wow fadeInUp mb-sm-3 fw-bold mb-2 white-clr text-black fs-30 lh-1 fw-semibold text-capitalize text-capitalize"
                    data-wow-delay=".3s">
                    Bagaimana Cara Memesan?
                </h3>
                <p class="fs-16 wow fadeInUp" data-wow-delay="0.4s">Pesan pizza favoritmu dengan mudah melalui beberapa
                    langkah sederhana berikut.</p>
            </div>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="order-card_box order-card__theme3 icon-effect bg-white rounded-20 position-relative">
                        <div class="icons smooth rounded-circle w-80px h-80px d-center theme2-bg mb-sm-4 mb-3">
                            <img src="{{ asset('landing/img/icons/order-icon1.png') }}" alt="img" class="icon">
                        </div>
                        <h4 class="mb-xl-2 mb-2"><a href="restaurant-list.html" class="link-effect">Pilih Menu Favorit</a>
                        </h4>
                        <p class="fs-16">Pilih pizza, pasta, minuman, atau camilan sesuai selera dari berbagai pilihan menu
                            yang tersedia.</p>
                        <div
                            class="py-2 px-3 step-badge smooth fs-16 fw-semibold theme-clr rounded-start-pill position-absolute end-0 top-0 mt-lg-5 mt-md-4 mt-3">
                            Langkah 01
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="order-card_box order-card__theme3 icon-effect bg-white rounded-20 position-relative">
                        <div class="icons smooth rounded-circle w-80px h-80px d-center theme2-bg mb-sm-4 mb-3">
                            <img src="{{ asset('landing/img/icons/order-icon2.png') }}" alt="img" class="icon">
                        </div>
                        <h4 class="mb-xl-2 mb-2"><a href="restaurant-list.html" class="link-effect">Buat Pesanan</a>
                        </h4>
                        <p class="fs-16">Tambahkan menu ke keranjang, tentukan jumlah pesanan, isi alamat pengantaran, dan
                            selesaikan pembayaran.</p>
                        <div
                            class="py-2 px-3 step-badge smooth fs-16 fw-semibold theme-clr rounded-start-pill position-absolute end-0 top-0 mt-lg-5 mt-md-4 mt-3">
                            Langkah 02
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay="0.8s">
                    <div class="order-card_box order-card__theme3 icon-effect bg-white rounded-20 position-relative">
                        <div class="icons smooth rounded-circle w-80px h-80px d-center theme2-bg mb-sm-4 mb-3">
                            <img src="{{ asset('landing/img/icons/order-icon3.png') }}" alt="img" class="icon">
                        </div>
                        <h4 class="mb-xl-2 mb-2"><a href="restaurant-list.html" class="link-effect">Pesanan Diantar</a></h4>
                        <p class="fs-16">Pesanan akan disiapkan dan diantar oleh kurir ke alamat tujuan. Pantau status
                            pengiriman hingga pesanan tiba.</p>
                        <div
                            class="py-2 px-3 step-badge smooth fs-16 fw-semibold theme-clr rounded-start-pill position-absolute end-0 top-0 mt-lg-5 mt-md-4 mt-3">
                            Langkah 03
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/img/home-1/order-ele1.png') }}" alt="img"
            class="position-absolute z-n1 d-sm-block d-none" style="bottom: -20px; right: -50px;">
    </div>


    <!-- App Section start -->
    <section class="app-section position-relative py-lg-0 py-5 fix bg-cover"
        style="background-image: url('{{ asset('landing/img/apps-bg5.jpg') }}');">
        <div class="container position-relative py-lg-5">
            <div class="row g-4 align-items-center justify-content-between py-5">
                <div class="col-lg-5 col-md-6">
                    <h3 class="text-dark mb-lg-3 mb-2 fw-semibold wow fadeInUp" data-wow-delay="0.3s">Pesan Pizza Lebih
                        Mudah
                    </h3>
                    <h2 class="text-dark mb-30 fw-light wow fadeInUp" data-wow-delay="0.5s">
                        Nikmati <strong class="fw-bold">Diskon 20% </strong> untuk Pesanan Pertamamu!
                    </h2>
                    <div class="d-flex align-items-center gap-xl-3 gap-2 wow fadeInUp" data-wow-delay="0.7s">
                        <img src="{{ asset('landing/img/google.png') }}" alt="img">
                        <img src="{{ asset('landing/img/app-store.png') }}" alt="img">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.9s">
                    <div class="app-thumb1" style="margin-bottom: -140px;">
                        <img src="{{ asset('landing/img/app-thum5.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/img/fresh-beef.png') }}" alt="img" class="app-buger position-absolute bounce-x">
    </section>

    <div class="client-section z-1 position-relative pb-100 pt-80 fix">
        <div class="container">
            <div class="section-title-style1 mx-auto mb-40 max-w-450 text-center">
                <h3 class="wow fadeInUp text-black fs-30 lh-1 fw-semibold" data-wow-delay=".4s">
                    Apa Kata Pelanggan Kami?
                </h3>
            </div>
            <div class="row g-4 align-items-center">
                <div class="col-lg-9">
                    <div class="testimonial-wrapper1">
                        <img src="{{ asset('landing/img/flow-theme3.png') }}" alt="img" class="position-absolute"
                            style="top: -50px; left: -50px;">
                        <div class="swiper testimonial-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('landing/img/client-admin1.jpg') }}" alt="img"
                                                class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Pizza Enak, Topping Melimpah!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Rasa pizzanya enak banget, kejunya
                                                melimpah dan topping-nya juga banyak. Pasti bakal pesan lagi! ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('landing/img/admin1.jpg') }}"
                                                    alt="img" class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Andi Pratama
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Pelanggan</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('landing/img/quote-white.png') }}" alt="img" class="quote-icon">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('landing/img/client-admin1.jpg') }}" alt="img"
                                                class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Pesanan Cepat Sampai!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Proses pemesanannya mudah dan
                                                pengantarannya juga cepat. Sangat memuaskan! ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('landing/img/admin1.jpg') }}"
                                                    alt="img" class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Siti Rahmawati
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Pelanggan</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('landing/img/quote-white.png') }}" alt="img" class="quote-icon">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('landing/img/client-admin1.jpg') }}" alt="img"
                                                class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Pemesanan Mudah dan Praktis!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Pilihan menunya beragam, harganya
                                                terjangkau, dan proses pemesanannya sangat praktis melalui website. ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('landing/img/admin1.jpg') }}"
                                                    alt="img" class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Rizki Maulana
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Pelanggan</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('landing/img/quote-white.png') }}" alt="img" class="quote-icon">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-dot dot-theme3"></div>
                    </div>
                </div>
                <div class="col-lg-3 mt-lg-0 mt-4">
                    <div class="theme3-bg text-center p-30 rounded-12 position-relative">
                        <img src="{{ asset('landing/img/satisfied-like.png') }}" alt="icon" class="mb-30 pb-1 wow fadeInUp"
                            data-wow-delay="0.4s">
                        <h5 class="mb-xl-2 text-white mb-1 fw-500 wow fadeInUp" data-wow-delay="0.5s">Pelanggan Puas</h5>
                        <h1 class="text-white fw-semibold wow fadeInUp" data-wow-delay="0.7s">98%</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        <img src="{{ asset('landing/img/icons/f-chef2.png') }}" alt="img">
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div class="thumb w-100 rounded-4">
                                <img src="{{ asset('landing/img/inner/t-details-1.jpg') }}" alt="img"
                                    class="w-100 rounded-4">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="quick-view-content">
                                <h3 class="mb-2 fw-semibold">Chess Mashala</h3>
                                <p class="fs-16 text-clr mb-lg-4 mb-3">
                                    Reprehenderit quibusdam dignissimos assumenda, sapiente eos repudiandae quas tempora
                                    voluptate totam corrupti deleniti ipsa iste quo impedit dolorem ullam temporibus
                                    nisi eum.
                                </p>
                                <h5 class="fw-500 mb-1">Size</h5>
                                <div class="d-flex align-items-center gap-2 mb-lg-4 mb-3">
                                    <div class="size_available active w-40px h-40px rounded-circle d-center">
                                        S
                                    </div>
                                    <div class="size_available w-40px h-40px rounded-circle d-center">
                                        S
                                    </div>
                                    <div class="size_available w-40px h-40px rounded-circle d-center">
                                        S
                                    </div>
                                </div>
                                <div class="d-flex gap-lg-2 gap-1 mb-lg-4 mb-3">
                                    <div
                                        class="view-new-cart d-flex flex-column align-items-center align-items-center gap-2 py-lg-3 py-2 px-1">
                                        <a href="javascript:void(0)" class="thumb card-effect w-80px h-80px rounded-2">
                                            <img src="{{ asset('landing/img/inner/shop-grilled1.jpg') }}" alt="img"
                                                class="w-100 rounded-2">
                                        </a>
                                        <div class="content">
                                            <a href="javascript:void(0)"
                                                class="fs-14 mb-1 fw-semibold text-black lh-1 d-block">Grilled
                                                Platter</a>
                                            <div class="fs-16 theme3-clr fw-bold">$19.00</div>
                                        </div>
                                    </div>
                                    <div
                                        class="view-new-cart d-flex flex-column align-items-center align-items-center gap-2 py-lg-3 py-2 px-1">
                                        <a href="javascript:void(0)" class="thumb card-effect w-80px h-80px rounded-2">
                                            <img src="{{ asset('landing/img/inner/shop-grilled1.jpg') }}" alt="img"
                                                class="w-100 rounded-2">
                                        </a>
                                        <div class="content">
                                            <a href="javascript:void(0)"
                                                class="fs-14 mb-1 fw-semibold text-black lh-1 d-block">Eggstasy
                                                Omelet</a>
                                            <div class="fs-16 theme3-clr fw-bold">$14.00</div>
                                        </div>
                                    </div>
                                    <div
                                        class="view-new-cart d-flex flex-column align-items-center align-items-center gap-2 py-lg-3 py-2 px-1">
                                        <a href="javascript:void(0)" class="thumb card-effect w-80px h-80px rounded-2">
                                            <img src="{{ asset('landing/img/inner/shop-grilled1.jpg') }}" alt="img"
                                                class="w-100 rounded-2">
                                        </a>
                                        <div class="content">
                                            <a href="javascript:void(0)"
                                                class="fs-14 mb-1 fw-semibold text-black lh-1 d-block">Scramble
                                                Shine</a>
                                            <div class="fs-16 theme3-clr fw-bold">$36.00</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 d-flex flex-wrap align-items-center gap-xxl-2 gap-1">
                                    <div class="quantity-wrapper d-inline-flex align-items-center">
                                        <button type="button" class="quantityDecrement">-</button>
                                        <input type="text" value="1" readonly>
                                        <button type="button" class="quantityIncrement">+</button>
                                    </div>
                                    <a href="cart-page.html" class="theme-btn fs-14 px-3 text-nowrap">
                                        Buy Now
                                    </a>
                                    <h3 class="fw-semibold mt-2 text-end px-3">$541</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection