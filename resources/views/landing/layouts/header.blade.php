<header id="header-sticky" class="header-1 position-relative bg-white header-style03 header-style05">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main">
                <div class="header-left">
                    <div class="logo">
                        <a href="{{ route('home') }}" class="header-logo">
                            <img src="{{ asset('admin/images/logopeaze1.png') }}" alt="logo-img">
                        </a>
                    </div>
                </div>
                <div class="mean__menu-wrapper">
                    <div class="main-menu">
                        <nav id="mobile-menu">
                            <ul>
                                <li class="active menu-thumb">
                                    <a href="{{ route('home') }}">Beranda</a>
                                </li>

                                <li>
                                    <a href="{{ route('semua-menu') }}">Menu</a>
                                </li>

                                @if (Auth::check() && Auth::user()->role === 'customer')
                                    <li>
                                        <a href="javascript:void(0);">
                                            Pesanan
                                            <i class="fas fa-angle-down"></i>
                                        </a>
                                        <ul class="submenu">
                                            <li>
                                                <a href="{{ route('customer.cart') }}">Keranjang</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('customer.checkout') }}">Checkout</a>
                                            </li>
                                            <li>
                                                <a href="#">Lacak Pesanan</a>
                                            </li>
                                        </ul>
                                    </li>
                                @endif

                                <li>
                                    <a href="{{ route('about') }}">Tentang Kami</a>
                                </li>

                                <li>
                                    <a href="{{ route('kontak') }}">Kontak</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="header-right d-xl-none d-flex justify-content-end align-items-center gap-3">

                    @if (Auth::check() && Auth::user()->role === 'customer')
                        <a href="{{ route('customer.cart') }}" class="tolly-icon d-lg-none position-relative">
                            <img src="{{ asset('landing/img/icons/tolly.png') }}" alt="tolly-icon">
                            <span class="count-quan d-center count-quan-black text-white">03</span>
                        </a>

                        <button type="button" class="tolly-icon d-lg-none position-relative">
                            <img src="{{ asset('landing/img/icons/history.png') }}" alt="history-icon">
                        </button>

                    @else
                        <a href="{{ route('login') }}"
                            class="border-theme5 rounded-pill d-center gap-2 fw-bold theme3-clr login-theme3 fs-14 h-40px px-4">
                            <i class="fa-regular fa-user"></i>
                            Login
                        </a>
                    @endif

                    <div class="header__hamburger d-lg-none d-block my-auto">
                        <div
                            class="sidebar__toggle black-bg d-flex align-items-center justify-content-center w-40px h-40px rounded-circle sidebar__toggle fs-20 text-white">
                            <i class="fa-solid fa-bars"></i>
                        </div>
                    </div>
                </div>
                <div class="d-lg-flex d-none align-items-center gap-xxl-3 gap-3">

                    @if (Auth::check() && Auth::user()->role === 'customer')

                        @php
                            $cart = session('cart', []);

                            $cartCount = collect($cart)->sum(function ($item) {
                                return (int) ($item['quantity'] ?? 0);
                            });
                        @endphp

                        <a href="{{ route('customer.cart') }}"
                            class="tolly-icon border w-40px h-40px rounded-circle position-relative d-center">

                            <img width="21" src="{{ asset('landing/img/icons/tolly.png') }}" alt="tolly-icon">

                            @if ($cartCount > 0)
                                <span class="count-quan d-center count-quan-black text-white">
                                    {{ $cartCount > 99 ? '99+' : $cartCount }}
                                </span>
                            @endif

                        </a>

                        <a href="{{ route('customer.orders.index') }}"
                            class="tolly-icon border w-40px h-40px rounded-circle position-relative">
                            <img width="21" src="{{ asset('landing/img/icons/history.png') }}" alt="history-icon">
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit"
                                class="border-theme5 rounded-pill d-center gap-2 fw-bold theme3-clr login-theme3 fs-14 h-40px px-4 bg-transparent">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                Keluar
                            </button>
                        </form>

                    @else
                        <a href="{{ route('login') }}"
                            class="border-theme5 rounded-pill d-center gap-2 fw-bold theme3-clr login-theme3 fs-14 h-40px px-4">
                            <i class="fa-regular fa-user"></i>
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                            class="border-theme5 rounded-pill d-center gap-2 fw-bold theme3-clr login-theme3 fs-14 h-40px px-4">
                            Daftar
                        </a>

                    @endif
                    <button type="button"
                        class="destop-bars black-bg w-40px h-40px rounded-circle d-xl-none d-flex align-items-center justify-content-center sidebar__toggle fs-20 text-white">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                </div>
            </div>
        </div>
    </div>
</header>