@extends('landing.layouts.app')

@section('content')

    <style>
        .brand-about {
            --brand: #c62828;
            --brand-dark: #8f1717;
            --ink: #241b18;
            --muted: #766a64;
            --cream: #fff5e9;
            --accent: #f4a62a;
            color: var(--ink);
            overflow: hidden;
        }

        .brand-about * {
            box-sizing: border-box;
        }

        .brand-about img {
            width: 100%;
            display: block;
            object-fit: cover;
        }

        .brand-about .eyebrow {
            display: block;
            margin-bottom: 18px;
            color: var(--brand);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            text-transform: uppercase;
        }

        .brand-about .display-heading {
            color: var(--ink);
            font-size: clamp(36px, 5vw, 64px);
            line-height: 1.08;
            font-weight: 800;
            letter-spacing: -2px;
        }

        .brand-about .section-text {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.9;
        }

        .brand-about .peaze-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 15px 25px;
            border-radius: 4px;
            background: var(--brand);
            color: #fff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: .25s ease;
        }

        .brand-about .peaze-btn:hover {
            background: var(--brand-dark);
            color: #fff;
            transform: translateY(-3px);
        }

        /* HERO */
        .brand-about .story-hero {
            min-height: 650px;
            position: relative;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(28, 9, 5, .88) 0%, rgba(28, 9, 5, .62) 52%, rgba(28, 9, 5, .16) 100%),
                url('{{ asset("landing/img/inner/about-m-tumb-big.png") }}') center/cover no-repeat;
        }

        .brand-about .story-hero-content {
            position: relative;
            z-index: 2;
            max-width: 720px;
            padding: 105px 0;
            color: #fff;
        }

        .brand-about .story-hero .eyebrow {
            color: var(--accent);
        }

        .brand-about .story-hero h1 {
            margin: 0 0 24px;
            color: #fff;
            font-size: clamp(48px, 7vw, 86px);
            line-height: 1.02;
            font-weight: 900;
            letter-spacing: -3px;
        }

        .brand-about .story-hero p {
            max-width: 540px;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, .9);
            font-size: 16px;
            line-height: 1.9;
        }

        /* ABOUT */
        .brand-about .story-intro {
            padding: 115px 0;
            background: #fff;
        }

        .brand-about .story-intro-image {
            height: 510px;
            overflow: hidden;
            border-radius: 5px;
        }

        .brand-about .story-intro-image img {
            height: 100%;
            transition: .6s;
        }

        .brand-about .story-intro-image:hover img {
            transform: scale(1.04);
        }

        .brand-about .story-intro-copy {
            padding-left: 55px;
        }

        .brand-about .story-intro-copy .display-heading {
            margin-bottom: 24px;
        }

        .brand-about .brand-signature {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #eee5dc;
        }

        .brand-about .brand-signature strong {
            color: var(--brand);
            font-size: 29px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .brand-about .brand-signature span {
            color: var(--muted);
            font-size: 12px;
        }

        /* STATEMENT */
        .brand-about .story-statement {
            padding: 95px 20px;
            background: var(--brand);
            color: #fff;
            text-align: center;
        }

        .brand-about .story-statement .eyebrow {
            color: #ffe0b2;
        }

        .brand-about .story-statement h2 {
            max-width: 900px;
            margin: auto;
            color: #fff;
            font-size: clamp(34px, 5vw, 60px);
            line-height: 1.15;
            font-weight: 850;
            letter-spacing: -1.5px;
        }

        .brand-about .story-statement p {
            max-width: 650px;
            margin: 22px auto 0;
            color: rgba(255, 255, 255, .88);
            line-height: 1.9;
        }

        /* ORDER STEPS */
        .brand-about .story-steps {
            padding: 115px 0;
            background: var(--cream);
        }

        .brand-about .steps-heading {
            max-width: 700px;
            margin-bottom: 55px;
        }

        .brand-about .step-card {
            height: 100%;
            padding: 32px 27px;
            background: #fff;
            border: 1px solid #f0e6dc;
            border-radius: 5px;
            transition: .3s ease;
        }

        .brand-about .step-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 16px 35px rgba(63, 32, 18, .08);
        }

        .brand-about .step-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            border-radius: 50%;
            background: #fff0e5;
            color: var(--brand);
            font-size: 23px;
        }

        .brand-about .step-number {
            display: block;
            margin-bottom: 12px;
            color: var(--brand);
            font: 700 13px Georgia, serif;
        }

        .brand-about .step-card h3 {
            margin-bottom: 12px;
            font-size: 21px;
            font-weight: 800;
        }

        .brand-about .step-card p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        /* WHY PEAZE */
        .brand-about .story-benefits {
            padding: 115px 0;
            background: #fff;
        }

        .brand-about .benefit-image {
            height: 570px;
            overflow: hidden;
            border-radius: 5px;
        }

        .brand-about .benefit-image img {
            height: 100%;
            transition: .6s;
        }

        .brand-about .benefit-image:hover img {
            transform: scale(1.04);
        }

        .brand-about .benefit-content {
            padding-left: 65px;
        }

        .brand-about .benefit-content .display-heading {
            margin-bottom: 22px;
        }

        .brand-about .benefit-item {
            display: flex;
            gap: 18px;
            padding: 21px 0;
            border-bottom: 1px solid #eee5dc;
        }

        .brand-about .benefit-item .number {
            flex: 0 0 34px;
            color: var(--brand);
            font: 24px Georgia, serif;
        }

        .brand-about .benefit-item h4 {
            margin: 0 0 6px;
            font-size: 17px;
            font-weight: 800;
        }

        .brand-about .benefit-item p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* DELIVERY */
        .brand-about .story-delivery {
            padding: 105px 0;
            background: #271915;
            color: #fff;
        }

        .brand-about .delivery-copy {
            padding-right: 45px;
        }

        .brand-about .delivery-copy .eyebrow {
            color: var(--accent);
        }

        .brand-about .delivery-copy .display-heading {
            color: #fff;
            margin-bottom: 20px;
        }

        .brand-about .delivery-copy p {
            color: rgba(255, 255, 255, .78);
            font-size: 15px;
            line-height: 1.9;
        }

        .brand-about .delivery-photo {
            height: 430px;
            overflow: hidden;
            border-radius: 5px;
        }

        .brand-about .delivery-photo img {
            height: 100%;
        }

        .brand-about .delivery-note {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-top: 25px;
            color: #fff;
            font-size: 13px;
        }

        .brand-about .delivery-note i {
            color: var(--accent);
            font-size: 22px;
        }

        /* CLOSING */
        .brand-about .story-closing {
            padding: 110px 20px;
            text-align: center;
            color: #fff;
            background: linear-gradient(rgba(45, 12, 5, .78), rgba(45, 12, 5, .88)),
                url('{{ asset("landing/img/home-2/chefs-bg.jpg") }}') center/cover no-repeat;
        }

        .brand-about .story-closing .eyebrow {
            color: var(--accent);
        }

        .brand-about .story-closing h2 {
            max-width: 850px;
            margin: auto;
            color: #fff;
            font-size: clamp(38px, 6vw, 68px);
            font-weight: 850;
            line-height: 1.1;
            letter-spacing: -2px;
        }

        .brand-about .story-closing p {
            max-width: 620px;
            margin: 22px auto 28px;
            color: rgba(255, 255, 255, .88);
            line-height: 1.9;
        }

        @media (max-width: 991px) {

            .brand-about .story-intro-copy,
            .brand-about .benefit-content {
                padding-left: 0;
                margin-top: 42px;
            }

            .brand-about .delivery-copy {
                padding-right: 0;
                margin-bottom: 35px;
            }

            .brand-about .story-intro-image,
            .brand-about .benefit-image {
                height: 430px;
            }
        }

        @media (max-width: 767px) {
            .brand-about .story-hero {
                min-height: 540px;
                background-position: 58% center;
            }

            .brand-about .story-hero h1 {
                letter-spacing: -2px;
            }

            .brand-about .story-intro,
            .brand-about .story-steps,
            .brand-about .story-benefits {
                padding: 75px 0;
            }

            .brand-about .story-statement,
            .brand-about .story-delivery,
            .brand-about .story-closing {
                padding: 75px 20px;
            }

            .brand-about .story-intro-image,
            .brand-about .benefit-image,
            .brand-about .delivery-photo {
                height: 340px;
            }

            .brand-about .display-heading {
                letter-spacing: -1px;
            }
        }
    </style>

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
                            <img src="{{ asset('landing/img/inner/about-m-thumb-small.jpg') }}"
                                alt="Pizza yang siap dinikmati">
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

        <!-- LAYANAN ANTAR -->
        <section class="story-delivery">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="delivery-copy">
                            <span class="eyebrow">04 — Layanan Pengantaran</span>
                            <h2 class="display-heading">Dari Pilihanmu, Menuju Pintu Rumahmu.</h2>
                            <p>
                                Setelah pesanan diselesaikan, pesanan akan dipersiapkan untuk
                                pengantaran ke alamat yang kamu cantumkan. Jadi, kamu bisa
                                menikmati pizza favorit tanpa perlu repot datang langsung.
                            </p>
                            <div class="delivery-note">
                                <i class="fa-solid fa-location-dot"></i>
                                <span>Pastikan alamat pengantaran sudah benar saat checkout.</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="delivery-photo">
                            <img src="{{ asset('landing/img/inner/antarpizza.png') }}" alt="Pesanan PEAZE siap dinikmati">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="story-closing">
            <div class="container">
                <span class="eyebrow">Saatnya Menentukan Pilihanmu</span>
                <h2>Pizza Enak yang Kamu Mau, Tinggal Pesan.</h2>
                <p>
                    Sudah tahu ingin makan apa hari ini? Yuk, lihat pilihan menu PEAZE
                    dan temukan pizza yang cocok untuk menemani harimu.
                </p>
                <a href="{{ url('/menu') }}" class="peaze-btn">
                    Pesan Sekarang <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </section>

    </div>

@endsection