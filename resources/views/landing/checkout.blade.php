@extends('landing.layouts.app')

@section('content')
    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url('{{ asset('landing/img/hero/breadcrumb-banner.jpg') }}');">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Checkout
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        Checkout
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!--- SHop Section -->
    <section class="shop-section position-relative z-1 fix section-padding">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="checkout-billing-details h-100">
                        <h4 class="text-black mb-lg-4 mb-3 wow fadeInUp" data-wow-delay="fadeInUp0.2s">Detail Pengiriman
                        </h4>
                        <form action="#0" class="billing-form">
                            <div class="row g-4">
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Nama Depan">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Nama Belakang">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Nama Perusahaan (Opsional)">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <select name="select">
                                            <option value="">Kota / Kecamatan</option>
                                            <option value="">Us</option>
                                            <option value="">Uk</option>
                                            <option value="">Tr</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <select name="select">
                                            <option value="">Provinsi</option>
                                            <option value="">Us</option>
                                            <option value="">Uk</option>
                                            <option value="">Tr</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <select name="select">
                                            <option value="">Kabupaten</option>
                                            <option value="">Us</option>
                                            <option value="">Uk</option>
                                            <option value="">Tr</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Alamat Lengkap (Nama Jalan, Nomor Rumah, RT/RW)">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Kode Pos">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Alamat Email">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Nomor Telepon">
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mt-40">
                            <div>
                                <span class="text-black mb-3 d-block fs-16 wow fadeInUp" data-wow-delay="0.3s">Pilih jenis alamat pengiriman:</span>
                                <div class="d-flex align-items-center gap-xl-3 gap-2">
                                    <button type="button" class="btn office-tag d-flex align-items-center gap-1">
                                        <i class="fa-solid fa-briefcase"></i> Rumah
                                    </button>
                                    <button type="button" class="btn office-tag d-flex align-items-center gap-1">
                                        <i class="fa-solid fa-briefcase"></i> Kantor
                                    </button>
                                </div>
                            </div>
                            <button type="button" class="theme-btn px-4 rounded-2">
                                Simpan Alamat
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="shadow-cus d-flex flex-column justify-content-between coupon-group position-relative h-100 p-xl-4 p-3 rounded-3 bg-white wow fadeInDown"
                        data-wow-delay="6.s">
                        <div class="div">
                            <h5 class="border-bottom pb-2 mb-3">Ringkasan Pesanan</h5>
                            <div class="d-flex flex-column gap-3 align-items-center pb-4">
                                <div class="order-summary d-flex justify-content-between w-100 gap-2">
                                    <div class="d-flex align-items-center gap-3">
                                        <img width="40" height="40" src="{{ asset('landing/img/inner/shop-cart.jpg') }}" alt=""
                                            class="border rounded-2">
                                        <div>
                                            <h5 class="text-black fs-12 lh-1 max-w-180 fw-500">Pizza Pepperoni</h5>
                                            <span class="fw-semibold theme-clr fs-12">Rp 45.000</span>
                                        </div>
                                    </div>
                                    <div class="quantity-wrapper d-inline-flex align-items-center">
                                        <button type="button" class="quantityDecrement">-</button>
                                        <input type="text" value="1" readonly>
                                        <button type="button" class="quantityIncrement">+</button>
                                    </div>
                                </div>
                                <div class="order-summary d-flex justify-content-between w-100 gap-2">
                                    <div class="d-flex align-items-center gap-3">
                                        <img width="40" height="40" src="{{ asset('landing/img/inner/shop-cart.jpg') }}" alt=""
                                            class="border rounded-2">
                                        <div>
                                            <h5 class="text-black fs-12 lh-1 max-w-180 fw-500">Pizza Keju</h5>
                                            <span class="fw-semibold theme-clr fs-12">Rp 40.000</span>
                                        </div>
                                    </div>
                                    <div class="quantity-wrapper d-inline-flex align-items-center">
                                        <button type="button" class="quantityDecrement">-</button>
                                        <input type="text" value="1" readonly>
                                        <button type="button" class="quantityIncrement">+</button>
                                    </div>
                                </div>
                                <div class="order-summary d-flex justify-content-between w-100 gap-2">
                                    <div class="d-flex align-items-center gap-3">
                                        <img width="40" height="40" src="{{ asset('landing/img/inner/shop-cart.jpg') }}" alt=""
                                            class="border rounded-2">
                                        <div>
                                            <h5 class="text-black fs-12 lh-1 max-w-180 fw-500">Pizza Meat Lovers</h5>
                                            <span class="fw-semibold theme-clr fs-12">Rp55.000</span>
                                        </div>
                                    </div>
                                    <div class="quantity-wrapper d-inline-flex align-items-center">
                                        <button type="button" class="quantityDecrement">-</button>
                                        <input type="text" value="1" readonly>
                                        <button type="button" class="quantityIncrement">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="order-summary-footer">
                            <div class="d-flex flex-column">
                                <div class="d-flex align-items-center justify-content-between border-top pt-2 pb-1">
                                    <span class="fs-12 text-black fw-medium">Subtotal</span>
                                    <span class="fs-12 text-black fw-medium">Rp 140.000</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pb-2">
                                    <span class="fs-12 text-black fw-medium">Ongkos Kirim</span>
                                    <span class="fs-12 text-black fw-medium">Rp 8.000</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-2 pb-3">
                                    <span class="fs-12 text-black fw-medium">Total Pembayaran</span>
                                    <span class="fs-12 text-black fw-medium">Rp 148.000</span>
                                </div>
                            </div>
                            <button type="button" class="theme-btn text-center justify-content-center w-100">
                                Konfirmasi Pesanan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute bottom-0 end-0 float-bob-y mt-4 z-n1 d-sm-block d-none">
    </section>
@endsection