<footer class="footer-section fix black-bg">
    <div class="container">
        <div class="footer-widget-wrapper">
            <div class="row g-4">

                <!-- BRAND -->
                <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="single-footer-widget pt-0 pb-0">

                        <div class="widget-head">
                            <a href="{{ url('/') }}" class="text-decoration-none">
                                <h2 class="text-white fw-bold mb-0">PEAZE<span class="theme-clr">.</span></h2>
                            </a>
                        </div>

                        <div class="footer-content mt-3">
                            <p class="fs-16 white-clr opacity-75 mb-3">
                                PEAZE hadir untuk menemani harimu dengan pilihan pizza
                                lezat yang bisa kamu pesan dengan mudah.
                                Nikmati momen spesial bersama pizza favoritmu.
                            </p>
                        </div>

                    </div>
                </div>

                <!-- NAVIGASI -->
                <div class="d-flex justify-content-sm-center col-xl-2 col-lg-2 col-md-5 col-sm-6 wow fadeInUp"
                    data-wow-delay=".4s">
                    <div class="single-footer-widget pt-0 pb-0">

                        <h5 class="widget-head text-white text-uppercase fs-20 fw-semibold">
                            Navigasi
                        </h5>

                        <ul class="important-link d-grid gap-sm-2 gap-1">
                            <li>
                                <a href="{{ url('/') }}" class="text-white opacity-75 fw-light link-effect">
                                    Beranda
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/menu') }}" class="text-white opacity-75 fw-light link-effect">
                                    Menu Pizza
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/about') }}" class="text-white opacity-75 fw-light link-effect">
                                    Tentang Kami
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/contact') }}" class="text-white opacity-75 fw-light link-effect">
                                    Kontak
                                </a>
                            </li>
                        </ul>

                    </div>
                </div>

                <!-- INFORMASI -->
                <div class="d-flex justify-content-lg-center col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp"
                    data-wow-delay=".3s">
                    <div class="single-footer-widget pt-0 pb-0">

                        <h5 class="widget-head text-white text-uppercase fs-20 fw-semibold">
                            Informasi
                        </h5>

                        <ul class="important-link d-grid gap-sm-2 gap-1">
                            <li>
                                <a href="{{ url('/menu') }}" class="text-white opacity-75 fw-light link-effect">
                                    Pilihan Menu
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/menu') }}" class="text-white opacity-75 fw-light link-effect">
                                    Pesan Pizza
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/about') }}" class="text-white opacity-75 fw-light link-effect">
                                    Cerita PEAZE
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/contact') }}" class="text-white opacity-75 fw-light link-effect">
                                    Bantuan Pelanggan
                                </a>
                            </li>
                        </ul>

                    </div>
                </div>

                <!-- CTA -->
                <div class="col-xl-4 col-lg-4 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".5s">
                    <div class="single-footer-widget pt-0 pb-0">

                        <h5 class="widget-head text-white text-uppercase fs-20 fw-semibold">
                            Sudah Lapar?
                        </h5>

                        <p class="mb-4 fs-16 white-clr opacity-75">
                            Jangan biarkan perutmu menunggu terlalu lama.
                            Temukan pizza favoritmu dan nikmati kelezatannya
                            bersama orang-orang tersayang.
                        </p>

                        <a href="{{ route('semua-menu') }}" class="theme-btn theme3-btn w-100 theme-border d-center">
                            Lihat Menu Kami
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>

                    </div>
                </div>

            </div>
        </div>

        <!-- FOOTER BOTTOM -->
        <div
            class="footer-bottom d-flex align-items-center justify-content-sm-between justify-content-center flex-wrap gap-2 fs-16 text-center">

            <p class="fs-16 text3-clr mb-0">
                Copyright &copy; {{ date('Y') }}
                <a href="{{ url('/') }}" class="theme-clr fw-semibold">PEAZE</a>.
                Seluruh Hak Dilindungi.
            </p>

            <div class="d-flex align-items-center gap-3">
                <span class="text-white opacity-75 fs-14">
                    Dibuat dengan
                    <i class="fa-solid fa-heart theme-clr"></i>
                    untuk pecinta pizza
                </span>
            </div>

        </div>
    </div>
</footer>