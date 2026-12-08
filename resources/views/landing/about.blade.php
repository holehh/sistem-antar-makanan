@extends('landing.layouts.app')

@section('content')

    <div class="brand-about">

        <!-- HERO -->
        <section class="story-hero">
            <div class="container">
                <div class="story-hero-content">
                    <span class="eyebrow">Selamat Datang di PEAZE</span>
                    <h1>Pizza Favoritmu,<br>Lebih Mudah<br>Sampai ke Rumah.</h1>
                    <p>
                        Lagi ingin pizza? Temukan menu favoritmu, pesan secara online,
                        dan nikmati kemudahannya tanpa harus keluar rumah.
                    </p>
                    <a href="{{ url('/menu') }}" class="peaze-btn">
                        Lihat Menu <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- TENTANG PEAZE -->
        <section class="story-intro" id="tentang-peaze">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <div class="story-intro-image">
                            <img src="{{ asset('landing/img/inner/about-m-thumb-small.png') }}" alt="Pizza pilihan PEAZE">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="story-intro-copy">
                            <span class="eyebrow">01 — Tentang PEAZE</span>
                            <h2 class="display-heading">Pesan Pizza Favorit Jadi Lebih Praktis.</h2>
                            <p class="section-text">
                                PEAZE hadir untuk membuat pengalaman menikmati pizza terasa lebih mudah.
                                Melalui website ini, pelanggan dapat melihat pilihan menu, menentukan
                                pesanan, dan melakukan pemesanan dalam satu tempat.
                            </p>
                            <p class="section-text">
                                Tidak perlu bingung mencari menu atau datang langsung ke tempat.
                                Cukup pilih pizza yang kamu inginkan, masukkan ke keranjang,
                                lalu lanjutkan pesanan sesuai petunjuk yang tersedia.
                            </p>
                            <div class="brand-signature">
                                <strong>PEAZE</strong>
                                <span>Pizza pilihanmu, tinggal pesan.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- BRAND STATEMENT -->
        <section class="story-statement">
            <div class="container">
                <span class="eyebrow">Cara Baru Menikmati Pizza</span>
                <h2>Lebih Sedikit Repot, Lebih Banyak Waktu untuk Menikmati.</h2>
                <p>
                    Kami ingin proses memesan makanan terasa sederhana, mulai dari memilih pizza
                    sampai menyelesaikan pesanan. Karena menikmati makanan favorit seharusnya
                    menjadi pengalaman yang menyenangkan.
                </p>
            </div>
        </section>

        <!-- CARA PEMESANAN -->
        <section class="story-steps" id="cara-pesan">
            <div class="container">
                <div class="steps-heading">
                    <span class="eyebrow">02 — Cara Pemesanan</span>
                    <h2 class="display-heading">Empat Langkah Mudah Menuju Pizza Favoritmu.</h2>
                    <p class="section-text">
                        Pesan pizza lewat website PEAZE dengan langkah yang sederhana.
                        Pilih yang kamu suka, lalu selesaikan pesananmu.
                    </p>
                </div>

                <div class="row g-4">
                    <div class="col-lg-3 col-sm-6">
                        <div class="step-card">
                            <div class="step-icon"><i class="fa-solid fa-pizza-slice"></i></div>
                            <span class="step-number">LANGKAH 01</span>
                            <h3>Pilih Menu</h3>
                            <p>Jelajahi pilihan pizza dan temukan menu yang paling sesuai dengan seleramu.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="step-card">
                            <div class="step-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                            <span class="step-number">LANGKAH 02</span>
                            <h3>Masuk Keranjang</h3>
                            <p>Tambahkan menu pilihan ke keranjang dan periksa kembali pesananmu.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="step-card">
                            <div class="step-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                            <span class="step-number">LANGKAH 03</span>
                            <h3>Checkout</h3>
                            <p>Lengkapi informasi pemesanan dan alamat tujuan sesuai petunjuk checkout.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="step-card">
                            <div class="step-icon"><i class="fa-solid fa-motorcycle"></i></div>
                            <span class="step-number">LANGKAH 04</span>
                            <h3>Tunggu Pesanan</h3>
                            <p>Setelah pesanan diproses, pizza disiapkan untuk dikirim ke alamat tujuan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- KEUNGGULAN PEAZE -->
        <section class="story-benefits">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="benefit-image">
                            <img src="{{ asset('landing/img/inner/details-pizza.jpg') }}" alt="Pizza yang siap dinikmati">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="benefit-content">
                            <span class="eyebrow">03 — Kenapa Memilih PEAZE?</span>
                            <h2 class="display-heading">Pesan Lebih Mudah, Nikmati Lebih Nyaman.</h2>
                            <p class="section-text">
                                PEAZE dirancang untuk membantu pelanggan menemukan dan memesan
                                pizza dengan alur yang praktis melalui satu website.
                            </p>

                            <div class="benefit-item">
                                <span class="number">01</span>
                                <div>
                                    <h4>Pilihan Menu dalam Satu Tempat</h4>
                                    <p>Lihat pilihan pizza yang tersedia sebelum menentukan pesanan.</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <span class="number">02</span>
                                <div>
                                    <h4>Proses Pemesanan Praktis</h4>
                                    <p>Pilih menu, masukkan ke keranjang, dan lanjutkan ke checkout.</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <span class="number">03</span>
                                <div>
                                    <h4>Pesan dari Mana Saja</h4>
                                    <p>Akses website untuk melakukan pemesanan tanpa harus datang langsung.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA IMAGE -->
        <section class="story-closing">
            <div class="container">
                <img src="{{ asset('landing/img/home-2/closing-banner.png') }}" alt="PEAZE Pizza" class="img-fluid w-100">
            </div>
        </section>

    </div>

@endsection