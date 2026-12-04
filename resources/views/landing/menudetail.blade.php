@extends('landing.layouts.app')

@section('content')
 <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url('{{ asset('landing/img/hero/breadcrumb-banner.jpg') }}');">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Shop Details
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
                        Shop Details
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!--- SHop Section -->
    <section class="shop-section position-relative z-1 fix section-padding pb-0">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="shop-big-details me-lg-5 wow fadeInDown" data-wow-delay="0.3s">
                        <div style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff"
                            class="swiper mySwiper2 mb-3">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ asset('landing/img/inner/shop-slide1.jpg') }}" alt="img">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ asset('landing/img/inner/shop-slide2.jpg') }}" alt="img">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ asset('landing/img/inner/shop-slide3.jpg') }}" alt="img">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ asset('landing/img/inner/shop-slide4.jpg') }}" alt="img">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ asset('landing/img/inner/shop-slide3.jpg') }}" alt="img">
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                        <div class="swiper mySwiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ asset('landing/img/inner/shop-slide1.jpg') }}" alt="img">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ asset('landing/img/inner/shop-slide2.jpg') }}" alt="img">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ asset('landing/img/inner/shop-slide3.jpg') }}" alt="img">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ asset('landing/img/inner/shop-slide4.jpg') }}" alt="img">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ asset('landing/img/inner/shop-slide3.jpg') }}" alt="img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="shop-details-right">
                        <h4 class="text-black mb-1 wow fadeInUp" data-wow-delay="0.1s">Spicy Mushroom Pasta</h4>
                        <div class="d-flex align-items-center gap-xl-3 gap-2 flex-wrap mb-3 wow fadeInUp"
                            data-wow-delay="0.2s">
                            <div class="d-flex gap-1">
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 text3-clr"></i>
                            </div>
                            <span class="fs-14 wow fadeInUp" data-wow-delay="0.3s">(4.8 Reviews)</span>
                            <span class="fs-14 wow fadeInUp" data-wow-delay="0.4s">I Write a Review</span>
                        </div>
                        <h5 class="theme3-clr mb-2 wow fadeInUp" data-wow-delay="0.1s">13.50</h5>
                        <div class="d-flex align-items-center gap-1 mb-xl-3 mb-2 fs-18 wow fadeInUp"
                            data-wow-delay="0.5s">
                            Availability: <span class="theme3-clr">In Stock</span>
                        </div>
                        <p class="text-clr mb-30 fs-16 wow fadeInUp" data-wow-delay="0.6s">
                            Aromatic mushrooms cooked in a creamy, spicy sauce with
                            garlic and herbs. Perfectly tossed with pasta for a
                            bold, flavorful bite!
                        </p>
                        <!-- Quantity Wrapper -->
                        <div class="mb-30 wow fadeInUp" data-wow-delay="0.7s">
                            <h6 class="text-black mb-2">Quantity</h6>
                            <div class="quantity-wrapper d-inline-flex align-items-center">
                                <button type="button" class="quantityDecrement">-</button>
                                <input type="text" value="1" readonly>
                                <button type="button" class="quantityIncrement">+</button>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-xl-3 gap-2 flex-wrap mb-40 wow fadeInUp"
                            data-wow-delay="0.8s">
                            <button type="button" class="theme-btn h-44px">
                                <img src="{{ asset('landing/img/icons/cart.png') }}" alt="img"> Add To Cart
                            </button>
                            <a href="about.html"
                                class="theme-btn rounded-1 h-44px fw-semibold theme-opacity-10 text-capitalize fs-14 ">
                                <img src="{{ asset('landing/img/icons/hart.png') }}" alt="img">
                                <span class="theme-clr">Add To Wishlist</span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center gap-3 flex-wrap wow fadeInUp" data-wow-delay="0.9s">
                            <h6 class="text-black mb-2">Social Share:</h6>
                            <div class="soical-gray d-flex align-items-center gap-2">
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-facebook-f fs-18"></i>
                                </a>
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-twitter fs-18"></i>
                                </a>
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-instagram fs-18"></i>
                                </a>
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-pinterest-p fs-18"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute top-0 end-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none">
    </section>

    <!--- Shop Description Section -->
    <section class="shop-description-section fix section-padding pt-0">
        <div class="container pt-100">
            <div class="shop-description_inner">
                <ul class="nav d-flex flex-wrap align-items-center nav-tabs border-0 mb-4" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link p-0 active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                            type="button" role="tab" aria-controls="home" aria-selected="true">
                            Product Description
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link p-0" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                            type="button" role="tab" aria-controls="profile" aria-selected="false">
                            Specification
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link p-0" id="profile-tab01" data-bs-toggle="tab" data-bs-target="#profile01"
                            type="button" role="tab" aria-controls="profile01" aria-selected="false">
                            (4) Reviews
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <p class="fs-16 heading-font mb-sm-3 mb-2">
                            Indulge in the bold flavors of our Spicy Mushroom Pasta — a perfect fusion of heat and
                            creaminess. Fresh mushrooms are
                            sautéed with garlic,
                            chili flakes, and herbs, then blended into a rich, spicy sauce that coats every strand of
                            pasta. Ideal for those who
                            crave a kick in every bite,
                            this dish delivers warmth, comfort, and irresistible taste in one bowl.
                        </p>
                        <h4 class="mb-1 text-black">Key Features</h4>
                        <ul class="d-flex flex-column before-list">
                            <li class="position-relative fs-16 text-black d-flex align-items-center"> Loaded with fresh,
                                sautéed mushrooms</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Infused with chili
                                flakes for a spicy kick</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Flavored with
                                garlic and aromatic herbs</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Rich and creamy
                                sauce perfectly coats the pasta</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Vegetarian-friendly
                                and full of bold taste</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Ideal for lunch or
                                dinner with a spicy twist</li>
                        </ul>
                    </div>
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <p class="fs-16 heading-font mb-sm-3 mb-2">
                            Indulge in the bold flavors of our Spicy Mushroom Pasta — a perfect fusion of heat and
                            creaminess. Fresh mushrooms are
                            sautéed with garlic,
                            chili flakes, and herbs, then blended into a rich, spicy sauce that coats every strand of
                            pasta. Ideal for those who
                            crave a kick in every bite,
                            this dish delivers warmth, comfort, and irresistible taste in one bowl.
                        </p>
                    </div>
                    <div class="tab-pane fade" id="profile01" role="tabpanel" aria-labelledby="profile-tab01">
                        <p class="fs-16 heading-font mb-sm-3 mb-2">
                            Indulge in the bold flavors of our Spicy Mushroom Pasta — a perfect fusion of heat and
                            creaminess. Fresh mushrooms are
                            sautéed with garlic,
                            chili flakes, and herbs, then blended into a rich, spicy sauce that coats every strand of
                            pasta. Ideal for those who
                            crave a kick in every bite,
                            this dish delivers warmth, comfort, and irresistible taste in one bowl.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection