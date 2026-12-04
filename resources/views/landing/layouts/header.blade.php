<header id="header-sticky" class="header-1 position-relative bg-white header-style03 header-style05">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main">
                <div class="header-left">
                    <div class="logo">
                        <a href="{{ route('home') }}" class="header-logo">
                            <img src="{{ asset('landing/img/logo/logo-pizza.png') }}" alt="logo-img">
                        </a>
                    </div>
                </div>
                <div class="mean__menu-wrapper">
                    <div class="main-menu">
                        <nav id="mobile-menu">
                            <ul>
                                <li class="active menu-thumb">
                                    <a href="{{ route('home') }}">
                                        Beranda
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('semua-menu') }}">
                                        Menu
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        Pesanan
                                        <i class="fas fa-angle-down"></i>
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="{{ route('cart') }}">Keranjang</a></li>
                                        <li><a href="{{ route('checkout') }}">Checkout</a></li>
                                        <li><a href="{{ route('tracking') }}">Lacak Pesanan</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="{{ route('about') }}">
                                        Tentang Kami
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('kontak') }}">
                                        Kontak
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>

                <!-- Header Right Mobile -->
                <div class="header-right d-xl-none d-flex justify-content-end align-items-center gap-3">
                    <a href="{{ route('cart') }}" class="tolly-icon d-lg-none position-relative">
                        <img src="{{ asset('landing/img/icons/tolly.png') }}" alt="tolly-icon">
                        <span class="count-quan d-center count-quan-black text-white">03</span>
                    </a>
                    <button type="button" class="tolly-icon d-lg-none position-relative">
                        <img src="{{ asset('landing/img/icons/history.png') }}" alt="history-icon">
                    </button>
                    <div class="header__hamburger d-lg-none d-block my-auto">
                        <div
                            class="sidebar__toggle black-bg d-flex align-items-center justify-content-center w-40px h-40px rounded-circle sidebar__toggle fs-20 text-white">
                            <i class="fa-solid fa-bars"></i>
                        </div>
                    </div>
                </div>
                <!-- Header Right Desktop -->
                <div class="d-lg-flex d-none align-items-center gap-xxl-3 gap-3">
                    <a href="{{ route('cart') }}"
                        class="tolly-icon border w-40px h-40px rounded-circle position-relative d-center">
                        <img width="21" src="{{ asset('landing/img/icons/tolly.png') }}" alt="tolly-icon">
                        <span class="count-quan d-center count-quan-black text-white">03</span>
                    </a>
                    <button type="button" class="tolly-icon border w-40px h-40px rounded-circle position-relative">
                        <img width="21" src="{{ asset('landing/img/icons/history.png') }}" alt="history-icon">
                    </button>
                    <a href="contact.html"
                        class="border-theme5 rounded-pill d-center gap-2 fw-bold theme3-clr login-theme3 fs-14 h-40px px-4">
                        <i class="fa-regular fa-user"></i>
                        Masuk/Daftar
                    </a>
                    <!-- Hamburger Menu Desktop -->
                    <button type="button"
                        class="destop-bars black-bg w-40px h-40px rounded-circle d-xl-none d-flex align-items-center justify-content-center sidebar__toggle fs-20 text-white">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>