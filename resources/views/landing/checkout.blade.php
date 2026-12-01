@extends('landing.layouts.app')

@section('content')
    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url(assets/img/hero/breadcrumb-banner.jpg);">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Checkout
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
                        Checkout
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!--- SHop Section -->
    <section class="shop-section position-relative z-1 fix section-padding">
        <div class="container">
            <div class="row g-4">

                <div class="col-lg-8">
                    <div class="checkout-billing-details h-100">

                        <h4 class="text-black mb-lg-4 mb-3 wow fadeInUp" data-wow-delay="0.2s">
                            Alamat Pengiriman
                        </h4>

                        <form action="#0" class="billing-form">

                            <div class="row g-4">

                                <!-- Nama Penerima -->
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" name="nama_penerima" placeholder="Nama Lengkap Penerima"
                                            class="form-control" required>
                                    </div>
                                </div>

                                <!-- Nomor Telepon -->
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="tel" name="no_hp" placeholder="Nomor WhatsApp" class="form-control"
                                            required>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="email" name="email" placeholder="Email (Opsional)"
                                            class="form-control">
                                    </div>
                                </div>

                                <!-- Kota -->
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" value="Kota Semarang" class="form-control" readonly>
                                    </div>
                                </div>

                                <!-- Kecamatan -->
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <select name="kecamatan" id="kecamatan" class="form-select" required>
                                            <option value="">Pilih Kecamatan</option>
                                            <option value="Banyumanik">Banyumanik</option>
                                            <option value="Candisari">Candisari</option>
                                            <option value="Gajahmungkur">Gajahmungkur</option>
                                            <option value="Gayamsari">Gayamsari</option>
                                            <option value="Genuk">Genuk</option>
                                            <option value="Gunungpati">Gunungpati</option>
                                            <option value="Mijen">Mijen</option>
                                            <option value="Ngaliyan">Ngaliyan</option>
                                            <option value="Pedurungan">Pedurungan</option>
                                            <option value="Semarang Barat">Semarang Barat</option>
                                            <option value="Semarang Selatan">Semarang Selatan</option>
                                            <option value="Semarang Tengah">Semarang Tengah</option>
                                            <option value="Semarang Timur">Semarang Timur</option>
                                            <option value="Semarang Utara">Semarang Utara</option>
                                            <option value="Tembalang">Tembalang</option>
                                            <option value="Tugu">Tugu</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Kelurahan -->
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" name="kelurahan" placeholder="Kelurahan" class="form-control"
                                            required>
                                    </div>
                                </div>

                                <!-- Alamat Lengkap -->
                                <div class="col-12">
                                    <div class="form-group m-0">
                                        <textarea name="alamat" rows="3" class="form-control"
                                            placeholder="Nama Jalan, Nomor Rumah, RT/RW, dan detail alamat lainnya"
                                            required></textarea>
                                    </div>
                                </div>

                                <!-- Detail Tambahan -->
                                <div class="col-12">
                                    <div class="form-group m-0">
                                        <input type="text" name="detail_alamat"
                                            placeholder="Patokan / Detail Tambahan (Opsional)" class="form-control">
                                    </div>
                                </div>

                            </div>
                        </form>

                        <!-- Label Alamat -->
                        <div class="mt-40">

                            <span class="text-black mb-3 d-block fs-16">
                                Simpan alamat sebagai:
                            </span>

                            <div class="d-flex align-items-center gap-3 flex-wrap">

                                <label class="office-tag">
                                    <input type="radio" name="label_alamat" value="Rumah" checked>
                                    <i class="fa-solid fa-house"></i>
                                    Rumah
                                </label>

                                <label class="office-tag">
                                    <input type="radio" name="label_alamat" value="Kantor">
                                    <i class="fa-solid fa-briefcase"></i>
                                    Kantor
                                </label>

                                <label class="office-tag">
                                    <input type="radio" name="label_alamat" value="Lainnya">
                                    <i class="fa-solid fa-location-dot"></i>
                                    Lainnya
                                </label>

                            </div>

                        </div>

                        <!-- Tombol Simpan -->
                        <div class="d-flex justify-content-end mt-4">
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
                            <h5 class="border-bottom pb-2 mb-3">Order Summary</h5>
                            <div class="d-flex flex-column gap-3 align-items-center pb-4">
                                <div class="order-summary d-flex justify-content-between w-100 gap-2">
                                    <div class="d-flex align-items-center gap-3">
                                        <img width="40" height="40" src="{{ asset('landing/img/inner/shop-cart.jpg') }}"
                                            alt="" class="border rounded-2">
                                        <div>
                                            <h5 class="text-black fs-12 lh-1 max-w-180 fw-500">Spicy Mushroom Pasta</h5>
                                            <span class="fw-semibold theme-clr fs-12">$24.00</span>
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
                                        <img width="40" height="40" src="{{ asset('landing/img/inner/shop-cart.jpg') }}"
                                            alt="" class="border rounded-2">
                                        <div>
                                            <h5 class="text-black fs-12 lh-1 max-w-180 fw-500">Spicy Mushroom Pasta</h5>
                                            <span class="fw-semibold theme-clr fs-12">$24.00</span>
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
                                        <img width="40" height="40" src="{{ asset('landing/img/inner/shop-cart.jpg') }}"
                                            alt="" class="border rounded-2">
                                        <div>
                                            <h5 class="text-black fs-12 lh-1 max-w-180 fw-500">Spicy Mushroom Pasta</h5>
                                            <span class="fw-semibold theme-clr fs-12">$24.00</span>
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
                                    <span class="fs-12 text-black fw-medium">$2,390.00</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pb-2">
                                    <span class="fs-12 text-black fw-medium">Subtotal</span>
                                    <span class="fs-12 text-black fw-medium">$2,390.00</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-2 pb-3">
                                    <span class="fs-12 text-black fw-medium">Total(USD)</span>
                                    <span class="fs-12 text-black fw-medium">$2450.00</span>
                                </div>
                            </div>
                            <button type="button" class="theme-btn text-center justify-content-center w-100">
                                Confirm Order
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