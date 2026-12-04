@extends('landing.layouts.app')
@section('content')

    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url('{{ asset('landing/img/hero/breadcrumb-banner.jpg') }}');">
        <div class="container">
            <div class="breadcrumb-content">
                <h3 class="white-clr fs-1 fw-semibold text-center heading-font mb-2">
                    Lacak Pesanan
                </h3>
                <p class="fs-16 text-white text-center mb-xxl-4 mb-3">
                    Pantau status pesanan dan pengiriman pizza Anda secara langsung.
                </p>
                <div
                    class="search-adjust1 bg-white rounded-pill d-flex align-items-center justify-content-between gap-2 max-w-750 mx-auto p-2 mb-md-5 mb-4">
                    <form action="#" class="gap-2 d-flex align-items-center bg-white rounded-pill ps-4">
                        <input class="fs-14 w-100 py-2 px-2 border-0" type="text"
                            placeholder="Masukkan Nomor Pesanan atau Nomor Telepon">
                    </form>
                    <div class="d-flex align-items-center gap-xl-4 gap-3">

                        <button type="submit"
                            class="theme-btn py-2 px-3 fw-500 text-capitalize d-center gap-2 rounded-pill">
                            <i class="fa-solid fa-magnifying-glass fs-14"></i> <span
                                class="d-sm-block text-capitalize d-none fs-16 fw-semibold text-white">Cari Pesanan</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Traking order start -->
    <section class="reservation-section fix section-padding position-relative">
        <div class="container">
            <div class="shadow-cus p-lg-5 p-sm-4 p-3">
                <div class="d-flex justify-content-between flex-wrap gap-2 mb-xxl-5 mb-xl-4 mb-3">
                    <div>
                        <h4 class="text-black mb-1 lh-1">Pesanan #PZ896</h4>
                        <span class="text-clr fs-16">Dipesan pada: 12.00 WIB, 2 Desember 2026</span>
                    </div>
                    <div>
                        <h4 class="text-black mb-1 lh-1 fs-20">Perkiraan Tiba</h4>
                        <span class="text-clr fs-16">12.45 WIB, 2 Desember 2026</span>
                    </div>
                </div>
                <div class="progress-area mb-xxl-5 mb-xl-4 mb-3">
                    <div class="d-flex align-items-end justify-content-between gap-2 mb-2">
                        <h4 class="text-black fw-500 text-capitalize">Progres Pengiriman</h4>
                        <h4 class="text-black fw-500 text-capitalize">50%</h4>
                    </div>
                    <div class="progress">
                        <div class="progress-bar w-50" role="progressbar" aria-valuenow="75" aria-valuemin="0"
                            aria-valuemax="100"></div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 bg-gray-10 rounded py-2 px-3 mb-40">
                    <img src="{{ asset('landing/img/icons/pre-icon.png') }}" alt="img">
                    <div>
                        <h6 class="fw-500 text-black lh-1">Sedang Disiapkan</h6>
                        <span class="fs-14 text-clr">Pesanan pizza Anda sedang disiapkan oleh tim dapur kami.</span>
                    </div>
                </div>
                <h4 class="text-black mb-lg-4 mb-sm-3 mb-2">Riwayat Pesanan</h4>
                <ul class="preparetion-traking">
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 active">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Pesanan Diterima</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Pesanan Anda berhasil diterima oleh sistem kami.</p>
                            <p class="text-black fs-14 m-0">June12, 04.24 pm</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 active">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Pesanan Dikonfirmasi</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Pesanan Anda telah dikonfirmasi dan masuk ke proses berikutnya.</p>
                            <p class="text-black fs-14 m-0">June12, 04.24 pm</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 active">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Sedang Disiapkan</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Pizza Anda sedang dibuat dan dipersiapkan oleh tim dapur.</p>
                            <p class="text-black fs-14 m-0">June12, 04.24 pm</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Siap Diambil Kurir</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Pesanan telah selesai dan siap diambil oleh kurir.
                            </p>
                            <p class="text-black fs-14 m-0">June12, 04.24 pm</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Sudah Diambil Kurir</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Kurir telah mengambil pesanan dari toko.
                            </p>
                            <p class="text-black fs-14 m-0">June12, 04.24 pm</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Dalam Perjalanan</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">	Kurir sedang mengantarkan pesanan menuju alamat Anda.</p>
                            <p class="text-black fs-14 m-0">June12, 04.24 pm</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">	Pesanan Telah Tiba</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">	Pesanan telah sampai. Selamat menikmati pizza Anda!</p>
                            <p class="text-black fs-14 m-0">June12, 04.24 pm</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="traking-order mb-60">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="delivery-box-indetails h-100 shadow-cus rounded wow fadeInUp" data-wow-delay="0.4s">
                            <h5 class="fs-20 text-black fw-semibold mb-xl-3 mb-2">Informasi Kurir</h5>
                            <div class="d-flex align-items-center gap-2 mb-xl-4 mb-3">
                                <img width="40" height="40" src="{{ asset('landing/img/inner/delivery-thumb01.png') }}" alt="img"
                                    class="rounded-circle">
                                <div>
                                    <h5 class="text-black lh-1 fs-16">Andi Saputra</h5>
                                    <div class="d-flex align-items-center gap-1 fs-14">
                                        ⭐ 4.8 (50 pengantaran)
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-10 fs-16 text-black rounded py-2 px-3 mb-3">
                                Sedang Mengantarkan Pesanan Anda
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="bg-gray-10 py-2 px-3 rounded w-100">
                                    <span class="fs-14 text-clr d-block lh-1 mb-1">	Perkiraan Tiba</span>
                                    <span class="text-black fs-16 fw-semibold d-block">12.45 WIB</span>
                                </div>
                                <div class="bg-gray-10 py-2 px-3 rounded w-100">
                                    <span class="fs-14 text-clr d-block lh-1 mb-1">Jarak Pengiriman</span>
                                    <span class="text-black fs-16 fw-semibold d-block">2,5 km</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="contact.html"
                                    class="h-40px w-100 shadow-cus text-center py-1 px-2 text-black fs-16 fw-500">
                                    Telepon Kurir
                                </a>
                                <a href="contact.html"
                                    class="theme-btn w-100 justify-content-center fs-16 fw-500 h-40px">
                                    Pesan Kurir
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="delivery-box-indetails h-100 shadow-cus rounded wow fadeInUp" data-wow-delay="0.6s">
                            <h5 class="fs-20 text-black fw-semibold mb-xl-3 mb-2">Informasi Toko</h5>
                            <div class="d-flex align-items-center gap-2 mb-xl-4 mb-3">
                                <img width="40" height="40" src="{{ asset('landing/img/inner/delivery-thumb02.png') }}" alt="img"
                                    class="rounded-circle">
                                <div>
                                    <h5 class="text-black lh-1 fs-16">Pizza Hihu</h5>
                                    <div class="d-flex align-items-center gap-1 fs-14">
                                        ⭐ 4.8 (Penilaian Pelanggan)
                                    </div>
                                </div>
                            </div>
                            <ul class="bg-gray-10 gap-2 d-flex flex-column fs-16 text-black rounded p-xxl-4 p-3">
                                <li class="d-flex align-items-center gap-1 fs-16 text-black">
                                    <i class="fa-solid fa-circle text-clr"></i> Jl. Pandanaran No. 25, Semarang Tengah, Kota Semarang
                                </li>
                                <li class="d-flex align-items-center gap-1 fs-16 text-black">
                                    <i class="fa-solid fa-circle text-clr"></i> 0812-3456-7890
                                </li>
                                <li class="d-flex align-items-center gap-1 fs-16 text-black">
                                    <i class="fa-solid fa-circle text-clr"></i> Setiap Hari, 09.00–22.00 WIB
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="shadow-cus p-lg-5 p-sm-4 p-3">
                <ul class="d-flex flex-column gap-xl-3 gap-2">
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Ringkasan Pesanan
                        <div class="theme-btn rounded-1 h-44px fw-semibold theme-opacity-10 text-capitalize fs-14">
                            <span class="theme-clr">Sedang Diproses</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Nomor Pesanan:
                        <span>PZ-20261202-0896</span>
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Pembayaran:
                        <span class="text-clr">Sudah Dibayar</span>
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Perkiraan Pengiriman:
                        <span class="text-clr">2 Desember 2026 | 12.45 WIB</span>
                    </li>
                </ul>
                <div class="border-bottom my-xl-5 my-4"></div>
                <ul class="d-flex flex-column gap-xl-3 gap-2">
                    <li class="d-flex align-items-center justify-content-between fs-20 fw-semibold text-black">
                        Daftar Pesanan:
                    </li>
                    <li
                        class="d-flex flex-wrap gap-1 align-items-center justify-content-between fs-16 fw-semibold text-black">
                        <div class="d-flex gap-2">
                            <img width="24" height="24" src="{{ asset('landing/img/inner/traking-item1.png') }}" alt="img"
                                class="rounded-circle">
                            <div>
                                <span class="fs-16 fw-semibold text-black mb-1">Ongkos Kirim</span>
                                <span class="fs-14 text-black fw-normal d-block">(1 x Rp8.000)</span>
                            </div>
                        </div>
                        <span>Rp8.000</span>
                    </li>
                    <li
                        class="d-flex flex-wrap gap-1 align-items-center justify-content-between fs-16 fw-semibold text-black">
                        <div class="d-flex gap-2">
                            <img width="24" height="24" src="{{ asset('landing/img/inner/traking-item2.png') }}" alt="img"
                                class="rounded-circle">
                            <div>
                                <span class="fs-16 fw-semibold text-black mb-1">Pizza Pepperoni</span>
                                <span class="fs-14 text-black fw-normal d-block">(1 x Rp45.000)</span>
                            </div>
                        </div>
                        <span>Rp45.000</span>
                    </li>
                    <li
                        class="d-flex flex-wrap gap-1 align-items-center justify-content-between fs-16 fw-semibold text-black">
                        <div class="d-flex gap-2">
                            <img width="24" height="24" src="{{ asset('landing/img/inner/traking-item3.png') }}" alt="img"
                                class="rounded-circle">
                            <div>
                                <span class="fs-16 fw-semibold text-black mb-1">Pizza Keju</span>
                                <span class="fs-14 text-black fw-normal d-block">(1 x Rp40.000)</span>
                            </div>
                        </div>
                        <span>Rp40.000</span>
                    </li>
                </ul>
                <div class="border-bottom my-xl-5 my-4"></div>
                <ul class="d-flex flex-column gap-xl-3 gap-2">
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Subtotal:
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Ongkos Kirim
                        <span>Rp8.000</span>
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Pajak:
                        <span>Rp 0</span>
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Total Pembayaran:
                        <span>Rp93.000</span>
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute top-40 end-0 float-bob-y z-n1 d-sm-block d-none">
    </section>

    @endsection