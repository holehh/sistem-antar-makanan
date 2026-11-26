@extends('landing.layouts.app')
@section('content')
    <!-- Hero section start -->
    <section class="hero-section position-relative fix hero-style1 hero-style5 hero-bg5">
        <div class="container">
            <div class="hero-content1 z-1 position-relative text-center">
                <p class="fs-18 mb-lg-3 mb-2 text-dark fw-500 lh-sm heading-font-bhalo wow fadeInUp" data-wow-delay="0.5s">
                    Explore top-rated attractions,
                    activities and more</p>
                <h2 class="mb-30 black-clr heading-font-bhalo wow fadeInUp" data-wow-delay="0.7s">Hot Meals, Quick Bites
                    & Fresh Groceries</h2>
                <div class="form-wrapper-five wow fadeInUp" data-wow-delay="0.8s">
                    <div
                        class="search-adjust1 style2 w-auto bg-white rounded-2 d-flex align-items-center justify-content-between gap-2 mb-3">
                        <div
                            class="bg-white rounded-2 d-flex align-items-center justify-content-between gap-2 border w-100 pe-3">
                            <form action="#" class="gap-2 d-flex align-items-center bg-white rounded-10 w-100">
                                <input class="fs-14 w-100 py-2 px-2 border-0" type="text"
                                    placeholder="Enter delivery address">
                            </form>
                            <div class="d-flex align-items-center gap-xl-4 gap-3">
                                <div class="d-flex align-content-center gap-2 text-title fw-medium cursor-pointer">
                                    <i class="fa-solid fa-location-crosshairs"></i> <span
                                        class="d-sm-block fs-16 d-none fs-16 fw-medium text-title text-nowrap">Locate
                                        Me</span>
                                </div>
                            </div>
                        </div>
                        <button type="submit"
                            class="theme-btn theme3-btn text-nowrap px-4 h-44px fw-500 text-capitalize d-center gap-2 rounded-2">
                            <i class="fa-solid fa-magnifying-glass fs-14"></i> <span
                                class="d-sm-block text-capitalize d-none fs-16 fw-semibold text-white">Find Food</span>
                        </button>
                    </div>
                    <div class="d-flex align-items-center gap-2 fs-16 text-dark wow fadeInUp" data-wow-delay="0.9s">
                        Already member or not? <a href="#0" class="fs-18 fw-semibold theme3-clr">Sign Up!</a>
                    </div>
                </div>
            </div>
        </div>
        <img src="landing/img/home-1/hero-burger-flower.png" alt="img" class="position-absolute hero-burger-flower">
        <img src="landing/img/home-1/hero-price25.png" alt="img"
            class="position-absolute hero-burger-price d-sm-block d-none">
        <img src="landing/img/home-1/hero-burger-tometo.png" alt="img" class="position-absolute bounce-x d-sm-block d-none"
            style="right: 300px; bottom: -40px;">
        <img src="landing/img/home-1/hero-egg.png" alt="img" class="position-absolute top-0 bounce-x d-sm-block d-none"
            style="left: 220px;">
        <img src="landing/img/home-1/chees-burger-hero.png" alt="img" class="position-absolute ms-40 ps-3 d-lg-block d-none"
            style="bottom: -30px;">
    </section>

    <!-- Menu Section start -->
    <section class="menu-section-5 pt-100 fix">
        <div class="container">
            <div class="text-center gap-2 mb-30 pb-md-2 pb-2">
                <h3 class="wow fadeInUp white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".5s">
                    Popular Categories
                </h3>
            </div>
            <div class="menu-section-wrap position-relative menu-bg">
                <div class="swiper menu-slid-wrap">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="menu-component text-center d-flex flex-column gap-2">
                                <a href="restaurant-list.html"
                                    class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                                    <img width="60" height="60" src="landing/img/home-1/pp-categori1.png" alt="icon"
                                        class="rounded-3">
                                </a>
                                <div>
                                    <h6 class="text-black pt-1"><a href="restaurant-list.html" class="text-black">Kebab</a>
                                    </h6>
                                    <span class="fs-14">( 07 )</span>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="menu-component text-center d-flex flex-column gap-2">
                                <a href="restaurant-list.html"
                                    class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                                    <img width="60" height="60" src="landing/img/home-1/pp-categori2.png" alt="icon"
                                        class="rounded-3">
                                </a>
                                <div>
                                    <h6 class="text-black pt-1"><a href="restaurant-list.html" class="text-black">Burger</a>
                                    </h6>
                                    <span class="fs-14">( 12 )</span>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="menu-component text-center d-flex flex-column gap-2">
                                <a href="restaurant-list.html"
                                    class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                                    <img width="60" height="60" src="landing/img/home-1/pp-categori3.png" alt="icon"
                                        class="rounded-3">
                                </a>
                                <div>
                                    <h6 class="text-black pt-1"><a href="restaurant-list.html" class="text-black">Pizza</a>
                                    </h6>
                                    <span class="fs-14">( 18 )</span>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="menu-component text-center d-flex flex-column gap-2">
                                <a href="restaurant-list.html"
                                    class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                                    <img width="60" height="60" src="landing/img/home-1/pp-categori4.png" alt="icon"
                                        class="rounded-3">
                                </a>
                                <div>
                                    <h6 class="text-black pt-1"><a href="restaurant-list.html"
                                            class="text-black">Sandwich</a></h6>
                                    <span class="fs-14">( 05 )</span>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="menu-component text-center d-flex flex-column gap-2">
                                <a href="restaurant-list.html"
                                    class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                                    <img width="60" height="60" src="landing/img/home-1/pp-categori5.png" alt="icon"
                                        class="rounded-3">
                                </a>
                                <div>
                                    <h6 class="text-black pt-1"><a href="restaurant-list.html" class="text-black">Bakery</a>
                                    </h6>
                                    <span class="fs-14">( 07 )</span>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="menu-component text-center d-flex flex-column gap-2">
                                <a href="restaurant-list.html"
                                    class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                                    <img width="60" height="60" src="landing/img/home-1/pp-categori6.png" alt="icon"
                                        class="rounded-3">
                                </a>
                                <div>
                                    <h6 class="text-black pt-1"><a href="restaurant-list.html" class="text-black">Pasta</a>
                                    </h6>
                                    <span class="fs-14">( 03 )</span>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="menu-component text-center d-flex flex-column gap-2">
                                <a href="restaurant-list.html"
                                    class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                                    <img width="60" height="60" src="landing/img/home-1/pp-categori7.png" alt="icon"
                                        class="rounded-3">
                                </a>
                                <div>
                                    <h6 class="text-black pt-1"><a href="restaurant-list.html"
                                            class="text-black">Appetizers</a></h6>
                                    <span class="fs-14">( 02 )</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="adjustment-arrow d-flex justify-content-lg-between justify-content-center mt-lg-0 mt-4 align-items-center gap-3">
                    <div class="arrow arrow-start d-center bg-white rounded-circle">
                        <button type="button" class="slide-btn5 rounded-circle d-center btn-outline-blak array-prev">
                            <i class="fa-solid fa-arrow-left"></i>
                        </button>
                    </div>
                    <div class="arrow arrow-end d-center bg-white rounded-circle">
                        <button type="button" class="slide-btn5 rounded-circle d-center btn-outline-blak array-next">
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Offer Section start -->
    <section class="offer-section5 position-relative pt-100 fix">
        <div class="container">
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4">
                    <div class="offer-card fix h-100 rounded-4 position-relative wow fadeInUp" data-wow-delay="0.3s">
                        <a href="restaurant-details.html" class="w-100">
                            <img src="landing/img/home-1/offer-burger-thumb1.jpg" alt="icon" class="w-100">
                        </a>
                        <img src="landing/img/home-1/compo-11.png" alt="icon" class="position-absolute start-0 float-bob-y"
                            style="top: 200px;">
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="offer-card fix h-100 rounded-4 position-relative wow fadeInUp" data-wow-delay="0.3s">
                        <a href="restaurant-details.html" class="w-100">
                            <img src="landing/img/home-1/offer-burger-thumb2.jpg" alt="icon" class="w-100">
                        </a>
                        <img src="landing/img/home-1/pasta-12.png" alt="icon" class="position-absolute"
                            style="top: 35%; left: 50%; transform: translateX(-50%);">
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="offer-card fix h-100 rounded-4 position-relative wow fadeInUp" data-wow-delay="0.3s">
                        <a href="restaurant-details.html" class="w-100">
                            <img src="landing/img/home-1/offer-burger-thumb3.jpg" alt="icon" class="w-100">
                        </a>
                        <img src="landing/img/home-1/price-badge15.png" alt="icon"
                            class="position-absolute top-0 start-0 mt-4 pt-2 px-4 float-bob-y">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- restaurant Section start -->
    <section class="restaurant-section position-relative pt-100 pb-100 fix">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-0 pb-2">
                <div class="section-title-style1">
                    <div class="d-flex flex-column gap-2">
                        <h3 class="wow fadeInUp white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                            Most Visited Restaurants
                        </h3>
                        <span class="w-32px section-badge1 style5"></span>
                    </div>
                </div>
                <a href="restaurant-list.html" class="theme-btn btn-outline-blak heading-font">
                    See all Restaurant <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="landing/img/home-1/visit1.jpg" alt="img" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
                                    <a href="cart-page.html" class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Order Later</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="landing/img/icons/offer_2.png" alt="img"> Flat 15% Off
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="restaurant-details.html" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">North-East Cafe</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i
                                            class="fa-solid fa-star"></i></div><span><span class="text-black">4.8</span>
                                        (32)</span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.5s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="landing/img/home-1/visit2.jpg" alt="img" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
                                    <a href="cart-page.html" class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Order Later</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="landing/img/icons/offer_2.png" alt="img"> Flat 15% Off
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="restaurant-details.html" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Pizza mama</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.6s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="landing/img/home-1/visit3.jpg" alt="img" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
                                    <a href="cart-page.html" class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Order Later</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="landing/img/icons/offer_2.png" alt="img"> Flat 15% Off
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="restaurant-details.html" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Crispe Fry Buket</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.4s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="landing/img/home-1/visit4.jpg" alt="img" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
                                    <a href="cart-page.html" class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Order Later</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="landing/img/icons/offer_2.png" alt="img"> FOODIO
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="restaurant-details.html" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Mr Bakery Shop</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.7s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="landing/img/home-1/visit5.jpg" alt="img" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
                                    <a href="cart-page.html" class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Order Later</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="landing/img/icons/offer_2.png" alt="img"> Flat 15% Off
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="restaurant-details.html" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Jikkas restaurant</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.4s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="landing/img/home-1/visit6.jpg" alt="img" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
                                    <a href="cart-page.html" class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Order Later</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="landing/img/icons/offer_2.png" alt="img"> Flat 15% Off
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="restaurant-details.html" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Korean Restaurant</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="1s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="landing/img/home-1/visit7.jpg" alt="img" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
                                    <a href="cart-page.html" class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Order Later</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="landing/img/icons/offer_2.png" alt="img"> Flat 15% Off
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="restaurant-details.html" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Pizzario Pan</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.5s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="landing/img/home-1/visit8.jpg" alt="img" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
                                    <a href="cart-page.html" class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Order Later</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="landing/img/icons/offer_2.png" alt="img"> Flat 15% Off
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="restaurant-details.html" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Mango Cafe</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="how-order-section z-1 section-bg2 position-relative pb-80 pt-80 fix">
        <div class="container">
            <div class="section-title-style1 mx-auto mb-40 max-w-450 text-center">
                <h3 class="wow fadeInUp mb-sm-3 fw-bold mb-2 white-clr text-black fs-30 lh-1 fw-semibold text-capitalize text-capitalize"
                    data-wow-delay=".3s">
                    How to order?
                </h3>
                <p class="fs-16 wow fadeInUp" data-wow-delay="0.4s">dolor sit amet consectetur. Massa a of est sit
                    commodo
                    convallis auctor aliquet ready works</p>
            </div>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="order-card_box order-card__theme3 icon-effect bg-white rounded-20 position-relative">
                        <div class="icons smooth rounded-circle w-80px h-80px d-center theme2-bg mb-sm-4 mb-3">
                            <img src="landing/img/icons/order-icon1.png" alt="img" class="icon">
                        </div>
                        <h4 class="mb-xl-2 mb-2"><a href="restaurant-list.html" class="link-effect">Choose your
                                Product</a></h4>
                        <p class="fs-16">dolor sit amet consecte Massa areestery
                            sit commodo convallis auctor aliquet
                            ready moderns areaworks</p>
                        <div
                            class="py-2 px-3 step-badge smooth fs-16 fw-semibold theme-clr rounded-start-pill position-absolute end-0 top-0 mt-lg-5 mt-md-4 mt-3">
                            Step-01
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="order-card_box order-card__theme3 icon-effect bg-white rounded-20 position-relative">
                        <div class="icons smooth rounded-circle w-80px h-80px d-center theme2-bg mb-sm-4 mb-3">
                            <img src="landing/img/icons/order-icon2.png" alt="img" class="icon">
                        </div>
                        <h4 class="mb-xl-2 mb-2"><a href="restaurant-list.html" class="link-effect">Make your Order</a>
                        </h4>
                        <p class="fs-16">dolor sit amet consecte Massa areestery
                            sit commodo convallis auctor aliquet
                            ready moderns areaworks</p>
                        <div
                            class="py-2 px-3 step-badge smooth fs-16 fw-semibold theme-clr rounded-start-pill position-absolute end-0 top-0 mt-lg-5 mt-md-4 mt-3">
                            Step-02
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay="0.8s">
                    <div class="order-card_box order-card__theme3 icon-effect bg-white rounded-20 position-relative">
                        <div class="icons smooth rounded-circle w-80px h-80px d-center theme2-bg mb-sm-4 mb-3">
                            <img src="landing/img/icons/order-icon3.png" alt="img" class="icon">
                        </div>
                        <h4 class="mb-xl-2 mb-2"><a href="restaurant-list.html" class="link-effect">Food is on the
                                way</a></h4>
                        <p class="fs-16">dolor sit amet consecte Massa areestery
                            sit commodo convallis auctor aliquet
                            ready moderns areaworks</p>
                        <div
                            class="py-2 px-3 step-badge smooth fs-16 fw-semibold theme-clr rounded-start-pill position-absolute end-0 top-0 mt-lg-5 mt-md-4 mt-3">
                            Step-03
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="landing/img/home-1/order-ele1.png" alt="img" class="position-absolute z-n1 d-sm-block d-none"
            style="bottom: -20px; right: -50px;">
    </div>

    <!-- Popular Section start -->
    <section class="popular-section position-relative pt-80 pb-80 fix">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-8 col-lg-8">
                    <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-2 pb-2">
                        <div class="section-title-style1">
                            <div class="d-flex flex-column gap-2">
                                <h3 class="wow fadeInUp white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                                    Most Popular Items
                                </h3>
                                <span class="w-32px section-badge1 style5"></span>
                            </div>
                        </div>
                        <a href="restaurant-list.html" class="theme-btn btn-outline-blak heading-font">
                            See all Menu <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="row g-3">
                        <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                            <div
                                class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
                                <div class="cont">
                                    <h6 class="mb-lg-1 mb-1"><a href="single-food-menu.html" class="link-effect">Breakfast
                                            Grilled
                                            Platter</a></h6>
                                    <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
                                    <h6 class="theme3-clr fs-16 fw-bold">$15.00</h6>
                                </div>
                                <div class="thumb rounded-2 position-relative w-90px h-90px">
                                    <img width="90" height="90" src="landing/img/home-1/popular-items1.jpg" alt="img"
                                        class="rounded-2">
                                    <a href="single-food-menu.html"
                                        class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                        <i class="fa-solid fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                            <div
                                class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
                                <div class="cont">
                                    <h6 class="mb-lg-1 mb-1"><a href="single-food-menu.html"
                                            class="link-effect">Appetizer</a></h6>
                                    <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
                                    <h6 class="theme3-clr fs-16 fw-bold">$19.00</h6>
                                </div>
                                <div class="thumb rounded-2 position-relative w-90px h-90px">
                                    <img width="90" height="90" src="landing/img/home-1/popular-items2.jpg" alt="img"
                                        class="rounded-2">
                                    <a href="single-food-menu.html"
                                        class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                        <i class="fa-solid fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                            <div
                                class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
                                <div class="cont">
                                    <h6 class="mb-lg-1 mb-1"><a href="single-food-menu.html" class="link-effect">Chicken
                                            Somucha</a></h6>
                                    <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
                                    <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                                </div>
                                <div class="thumb rounded-2 position-relative w-90px h-90px">
                                    <img width="90" height="90" src="landing/img/home-1/popular-items3.jpg" alt="img"
                                        class="rounded-2">
                                    <a href="single-food-menu.html"
                                        class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                        <i class="fa-solid fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
                            <div
                                class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
                                <div class="cont">
                                    <h6 class="mb-lg-1 mb-1"><a href="single-food-menu.html" class="link-effect">Peri
                                            Peri Pasta</a></h6>
                                    <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
                                    <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                                </div>
                                <div class="thumb rounded-2 position-relative w-90px h-90px">
                                    <img width="90" height="90" src="landing/img/home-1/popular-items4.jpg" alt="img"
                                        class="rounded-2">
                                    <a href="single-food-menu.html"
                                        class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                        <i class="fa-solid fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                            <div
                                class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
                                <div class="cont">
                                    <h6 class="mb-lg-1 mb-1"><a href="single-food-menu.html" class="link-effect">Hot
                                            Chocolate Coffee</a>
                                    </h6>
                                    <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
                                    <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                                </div>
                                <div class="thumb rounded-2 position-relative w-90px h-90px">
                                    <img width="90" height="90" src="landing/img/home-1/popular-items5.jpg" alt="img"
                                        class="rounded-2">
                                    <a href="single-food-menu.html"
                                        class="w-28px h-28px z-1 card-effect position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                        <i class="fa-solid fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.8s">
                            <div
                                class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
                                <div class="cont">
                                    <h6 class="mb-lg-1 mb-1"><a href="single-food-menu.html" class="link-effect">Mixed
                                            Fruits Salad</a>
                                    </h6>
                                    <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
                                    <h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
                                </div>
                                <div class="thumb rounded-2 position-relative w-90px h-90px">
                                    <img width="90" height="90" src="landing/img/home-1/popular-items6.jpg" alt="img"
                                        class="rounded-2">
                                    <a href="single-food-menu.html"
                                        class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                        <i class="fa-solid fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="popular-thumb-most position-relative rounded-20 overflow-hidden h-100 wow fadeInUp"
                        data-wow-delay="0.5s">
                        <img src="landing/img/home-1/popular-price5.jpg" alt="img" class="w-100">
                        <div class="price-badge position-absolute top-0 start-0 ms-2 mt-5 pt-5">
                            <img src="landing/img/home-1/price-badge-black.png" alt="img">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- App Section start -->
    <section class="app-section position-relative py-lg-0 py-5 fix bg-cover"
        style="background-image: url(landing/img/apps-bg5.jpg);">
        <div class="container position-relative py-lg-5">
            <div class="row g-4 align-items-center justify-content-between py-5">
                <div class="col-lg-5 col-md-6">
                    <h3 class="text-dark mb-lg-3 mb-2 fw-semibold wow fadeInUp" data-wow-delay="0.3s">Download the app
                    </h3>
                    <h2 class="text-dark mb-30 fw-light wow fadeInUp" data-wow-delay="0.5s">
                        Get <strong class="fw-bold">20% Discount</strong> of
                        your First Order
                    </h2>
                    <div class="d-flex align-items-center gap-xl-3 gap-2 wow fadeInUp" data-wow-delay="0.7s">
                        <img src="landing/img/google.png" alt="img">
                        <img src="landing/img/app-store.png" alt="img">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.9s">
                    <div class="app-thumb1" style="margin-bottom: -140px;">
                        <img src="landing/img/app-thum5.png" alt="">
                    </div>
                </div>
            </div>
        </div>
        <img src="landing/img/fresh-beef.png" alt="img" class="app-buger position-absolute bounce-x">
    </section>

    <div class="client-section z-1 position-relative pb-100 pt-80 fix">
        <div class="container">
            <div class="section-title-style1 mx-auto mb-40 max-w-450 text-center">
                <h3 class="wow fadeInUp text-black fs-30 lh-1 fw-semibold" data-wow-delay=".4s">
                    What’s Client Think About
                    Our Services
                </h3>
            </div>
            <div class="row g-4 align-items-center">
                <div class="col-lg-9">
                    <div class="testimonial-wrapper1">
                        <img src="landing/img/flow-theme3.png" alt="img" class="position-absolute"
                            style="top: -50px; left: -50px;">
                        <div class="swiper testimonial-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="landing/img/client-admin1.jpg" alt="img" class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Great Product! Highly Recommended!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Great Quality Products WitheryGood
                                                awrPackaging unknown
                                                printer took a galle rambled it make pecimive centuries
                                                Delicious Food Context ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="landing/img/admin1.jpg" alt="img"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Annette Black
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Sr.Designer</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="landing/img/quote-white.png" alt="img" class="quote-icon">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="landing/img/client-admin1.jpg" alt="img" class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Great Product! Highly Recommended!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Great Quality Products WitheryGood
                                                awrPackaging unknown
                                                printer took a galle rambled it make pecimive centuries
                                                Delicious Food Context ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="landing/img/admin1.jpg" alt="img"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Annette Black
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Sr.Designer</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="landing/img/quote-white.png" alt="img" class="quote-icon">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="landing/img/client-admin1.jpg" alt="img" class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Great Product! Highly Recommended!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Great Quality Products WitheryGood
                                                awrPackaging unknown
                                                printer took a galle rambled it make pecimive centuries
                                                Delicious Food Context ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="landing/img/admin1.jpg" alt="img"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Annette Black
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Sr.Designer</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="landing/img/quote-white.png" alt="img" class="quote-icon">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-dot dot-theme3"></div>
                    </div>
                </div>
                <div class="col-lg-3 mt-lg-0 mt-4">
                    <div class="theme3-bg text-center p-30 rounded-12 position-relative">
                        <img src="landing/img/satisfied-like.png" alt="icon" class="mb-30 pb-1 wow fadeInUp"
                            data-wow-delay="0.4s">
                        <h5 class="mb-xl-2 text-white mb-1 fw-500 wow fadeInUp" data-wow-delay="0.5s">Satisfied Clients
                        </h5>
                        <h1 class="text-white fw-semibold wow fadeInUp" data-wow-delay="0.7s">98%</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blog section start -->
    <section class="blog-section section-bg2 pt-100 pb-100">
        <div class="container">
            <div class="section-title-style1 mx-auto mb-40 max-w-450 text-center">
                <h3 class="wow fadeInUp mb-sm-3 fw-bold mb-2 white-clr text-black fs-30 lh-1 fw-semibold text-capitalize"
                    data-wow-delay=".3s">
                    Latest blog posts
                </h3>
                <p class="fs-16 wow fadeInUp" data-wow-delay="0.5s">dolor sit amet consectetur. Massa a of est sit
                    commodo
                    convallis auctor aliquet ready works</p>
            </div>
            <div class="row g-md-4 g-4">
                <div class="col-sm-6 col-lg-4">
                    <div class="blog-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".4s">
                        <div class="thumb d-block w-100 overflow-hidden">
                            <img src="landing/img/home-1/blog1.png" alt="img" class="w-100 overflow-hidden">
                        </div>
                        <div class="content position-absolute bottom-0 z-1 bg-white rounded-12 p-lg-4 p-3 mb-3"
                            style="width: 90%; left: 50%; transform: translateX(-50%);">
                            <div class="p-xxl-2">
                                <ul class="blog-admin mb-1 d-flex align-items-center gap-2">
                                    <li class="d-flex align-items-center gap-2 text-clr">
                                        <i class="fa-regular fa-calendar text-clr"></i> 25 May, 2025 / Food
                                    </li>
                                </ul>
                                <h4>
                                    <a href="blog-details.html" class="fw-semibold lh-base">
                                        Chef’s specialty Food for
                                        personal and all staff
                                    </a>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="blog-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".6s">
                        <div class="thumb d-block w-100 overflow-hidden">
                            <img src="landing/img/home-1/blog2.jpg" alt="img" class="w-100 overflow-hidden">
                        </div>
                        <div class="content position-absolute bottom-0 z-1 bg-white rounded-12 p-lg-4 p-3 mb-3"
                            style="width: 90%; left: 50%; transform: translateX(-50%);">
                            <div class="p-xxl-2">
                                <ul class="blog-admin mb-1 d-flex align-items-center gap-2">
                                    <li class="d-flex align-items-center gap-2 text-clr">
                                        <i class="fa-regular fa-calendar text-clr"></i> 25 May, 2025 / Food
                                    </li>
                                </ul>
                                <h4>
                                    <a href="blog-details.html" class="fw-semibold lh-base">
                                        Marinate chicken Mango
                                        achiote, a Yucatecan
                                    </a>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="blog-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".8s">
                        <div class="thumb d-block w-100 overflow-hidden">
                            <img src="landing/img/home-1/blog3.jpg" alt="img" class="w-100 overflow-hidden">
                        </div>
                        <div class="content position-absolute bottom-0 z-1 bg-white rounded-12 p-lg-4 p-3 mb-3"
                            style="width: 90%; left: 50%; transform: translateX(-50%);">
                            <div class="p-xxl-2">
                                <ul class="blog-admin mb-1 d-flex align-items-center gap-2">
                                    <li class="d-flex align-items-center gap-2 text-clr">
                                        <i class="fa-regular fa-calendar text-clr"></i> 25 May, 2025 / Food
                                    </li>
                                </ul>
                                <h4>
                                    <a href="blog-details.html" class="fw-semibold lh-base">
                                        Preparation the best of
                                        vegetables, and starches
                                    </a>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        <img src="landing/img/icons/f-chef2.png" alt="img">
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div class="thumb w-100 rounded-4">
                                <img src="landing/img/inner/t-details-1.jpg" alt="img" class="w-100 rounded-4">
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
                                            <img src="landing/img/inner/shop-grilled1.jpg" alt="img" class="w-100 rounded-2">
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
                                            <img src="landing/img/inner/shop-grilled1.jpg" alt="img" class="w-100 rounded-2">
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
                                            <img src="landing/img/inner/shop-grilled1.jpg" alt="img" class="w-100 rounded-2">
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