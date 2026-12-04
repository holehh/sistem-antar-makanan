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
        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Popular Section start -->
    <section class="populars-section position-relative section-padding fix wow fadeInDown" data-wow-delay=".4s">
        <div class="container">
            <div class="row g-3">
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Breakfast
                                    Grilled
                                    Platter</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$15.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items1.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html"
                                    class="link-effect">Appetizer</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$19.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items2.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{route('menu.show')}}" class="link-effect">Chicken
                                    Somucha</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items3.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Peri Peri
                                    Pasta</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items4.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Peri Peri
                                    Pasta</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items4.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Hot
                                    Chocolate Coffee</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items5.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="#0"
                                class="w-28px h-28px z-1 card-effect position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Mixed
                                    Fruits Salad</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items6.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Breakfast
                                    Grilled
                                    Platter</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$15.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items1.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html"
                                    class="link-effect">Appetizer</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$19.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items2.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Chicken
                                    Somucha</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items3.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Peri Peri
                                    Pasta</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items4.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Peri Peri
                                    Pasta</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items4.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Hot
                                    Chocolate Coffee</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items5.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="#0"
                                class="w-28px h-28px z-1 card-effect position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Mixed
                                    Fruits Salad</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items6.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Hot
                                    Chocolate Coffee</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items5.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="#0"
                                class="w-28px h-28px z-1 card-effect position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Mixed
                                    Fruits Salad</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items6.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html" class="link-effect">Breakfast
                                    Grilled
                                    Platter</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$15.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items1.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="restaurant-details-2.html"
                                    class="link-effect">Appetizer</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">$19.00</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/img/home-1/popular-items2.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="restaurant-details-2.html"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <ul class="pagination d-flex align-items-center gap-1 justify-content-center flex-wrap mt-40">
                <li>
                    <a href="javascript:void(0)"
                        class="fs-17 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg active">
                        01
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)"
                        class="fs-17 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg">
                        02
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)"
                        class="fs-14 w-48px fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg">
                        <i class="fa-solid fa-angle-right"></i>
                    </a>
                </li>
            </ul>
        </div>
        <img src="{{ asset('landing/img/inner-global-left.png') }}" alt="img"
            class="position-absolute bottom-0 pb-100 mb-5 start-0 float-bob-y pt-5 z-n1 d-sm-block d-none">
        <img src="{{ asset('landing/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute top-40 end-0 float-bob-y z-n1 d-sm-block d-none">
    </section>
@endsection