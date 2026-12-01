<header id="header-sticky" class="header-1 position-relative bg-white header-style03 header-style05">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main">
                <div class="header-left">
                    <div class="logo">
                        <a href="index.html" class="header-logo">
                            <img src="{{ asset('landing/img/logo/log-black.png') }}" alt="logo-img">
                        </a>
                    </div>
                </div>
                <div class="mean__menu-wrapper">
                    <div class="main-menu">
                        <nav id="mobile-menu">
                            <ul>
                                <li class="has-dropdown droop active menu-thumb">
                                    <a href="{{route('home')}}">
                                        Home
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('menu.index') }}">
                                        Menu
                                    </a>
                                </li>
                                <li>
                                    <a href="shop.html">
                                        Shop
                                        <i class="fas fa-angle-down"></i>
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="shop.html">Shop</a></li>
                                        <li><a href="shop-details.html">Shop Details</a></li>
                                        <li><a href="cart-page.html">Cart</a></li>
                                        <li><a href="checkout.html">Checkout</a></li>
                                        <li><a href="order-traking.html">Order Tracking</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="{{ route('about') }}">
                                        About
                                    </a>
                                </li>
                                <li class="has-dropdown">
                                    <a href="#0">
                                        Pages
                                        <i class="fas fa-angle-down"></i>
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="about.html">About Us</a></li>
                                        <li><a href="faqs.html">Faqs</a></li>
                                        <li><a href="team.html">Team</a></li>
                                        <li><a href="team-details.html">Team Details</a></li>
                                        <li><a href="restaurant-list.html">Restaurant List</a></li>
                                        <li><a href="restaurant-details.html">Restaurant Details 01</a></li>
                                        <li><a href="restaurant-details-2.html">Restaurant Details 02</a></li>
                                        <li><a href="contact.html">Contact</a></li>
                                        <li><a href="error.html">404</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="contact.html">Contact</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="header-right d-xl-none d-flex justify-content-end align-items-center gap-3">
                    <button type="button" class="tolly-icon d-lg-none position-relative">
                        <img src="{{ asset('landing/img/icons/tolly.png') }}" alt="tolly-icon">
                        <span class="count-quan d-center count-quan-black text-white">02</span>
                    </button>
                    <div class="language-area d-lg-none d-flex align-items-center gap-1">
                        <img src="{{ asset('landing/img/icons/glob.png') }}" alt="img">
                        <select name="languate" class="w-100">
                            <option value="all" disabled>all</option>
                            <option value="1">
                                Eng
                            </option>
                            <option value="1">
                                Spn
                            </option>
                            <option value="1">
                                Us
                            </option>
                        </select>
                    </div>
                    <div class="header__hamburger d-lg-none d-block my-auto">
                        <div
                            class="sidebar__toggle black-bg d-flex align-items-center justify-content-center w-40px h-40px rounded-circle sidebar__toggle fs-20 text-white">
                            <i class="fa-solid fa-bars"></i>
                        </div>
                    </div>
                </div>
                <div class="d-lg-flex d-none align-items-center gap-xxl-3 gap-3">
                    <a href="contact.html"
                        class="border-theme5 rounded-pill d-center gap-2 fw-bold theme3-clr login-theme3 fs-14 h-40px px-4">
                        <i class="fa-regular fa-user"></i>
                        Log In
                    </a>
                    <button type="button" class="tolly-icon border w-40px h-40px rounded-circle position-relative">
                        <img width="21" src="{{ asset('landing/img/icons/tolly.png') }}" alt="tolly-icon">
                        <span class="count-quan d-center count-quan-black text-white">02</span>
                    </button>
                    <button type="button"
                        class="destop-bars black-bg w-40px h-40px rounded-circle d-xl-none d-flex align-items-center justify-content-center sidebar__toggle fs-20 text-white">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="language-area d-lg-flex align-items-center gap-1">
                        <img src="{{ asset('landing/img/icons/glob.png') }}" alt="img">
                        <select name="languate" class="w-100">
                            <option value="all" disabled>all</option>
                            <option value="1">
                                Eng
                            </option>
                            <option value="1">
                                Spn
                            </option>
                            <option value="1">
                                Us
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>