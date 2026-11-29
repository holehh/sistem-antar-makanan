@extends('landing.layouts.app')

@section('content')

    <style>
        .brand-about {
            --brand: rgba(165, 42, 34, 1);
            --ink: #25221f;
            --muted: #77716b;
            --cream: #f6f2eb;
            color: var(--ink);
            overflow: hidden;
        }

        .brand-about img {
            width: 100%;
            display: block;
            object-fit: cover;
        }

        .brand-about .eyebrow {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--brand);
            display: block;
            margin-bottom: 20px;
        }

        .brand-about .display-heading {
            font-size: clamp(38px, 5vw, 68px);
            line-height: 1.08;
            font-weight: 700;
            letter-spacing: -2px;
            color: var(--ink);
        }

        .brand-about .story-text {
            color: var(--muted);
            font-size: 15px;
            line-height: 2;
        }

        /* HERO */
        .story-hero {
            min-height: 570px;
            position: relative;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(0, 0, 0, .72), rgba(0, 0, 0, .12)),
                url('{{ asset("landing/img/hero/breadcrumb-banner.jpg") }}') center/cover no-repeat;
        }

        .story-hero-content {
            position: relative;
            z-index: 2;
            max-width: 750px;
            padding: 100px 0;
            color: white;
        }

        .story-hero .eyebrow {
            color: #f0b9a8;
        }

        .story-hero h1 {
            color: white;
            font-size: clamp(48px, 7vw, 88px);
            line-height: 1.02;
            font-weight: 700;
            letter-spacing: -3px;
            margin-bottom: 25px;
        }

        .story-hero p {
            max-width: 510px;
            color: rgba(255, 255, 255, .82);
            font-size: 16px;
            line-height: 1.9;
        }

        .story-scroll {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
            color: white;
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .story-scroll i {
            color: #f0b9a8;
        }

        /* INTRO */
        .story-intro {
            padding: 120px 0;
            background: white;
        }

        .story-intro-image {
            height: 550px;
            border-radius: 3px;
            overflow: hidden;
        }

        .story-intro-image img {
            height: 100%;
            transition: .6s;
        }

        .story-intro-image:hover img {
            transform: scale(1.04);
        }

        .story-intro-copy {
            padding-left: 65px;
        }

        .story-intro-copy .display-heading {
            margin-bottom: 28px;
        }

        .story-signature {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid #e9e5df;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .story-signature span {
            color: var(--brand);
            font-family: Georgia, serif;
            font-size: 30px;
            font-style: italic;
        }

        .story-signature p {
            font-size: 12px;
            color: var(--muted);
            margin: 0;
        }

        /* STATEMENT */
        .story-statement {
            padding: 105px 0;
            background: var(--brand);
            text-align: center;
            color: white;
        }

        .story-statement .eyebrow {
            color: #f4c8b9;
        }

        .story-statement h2 {
            max-width: 900px;
            margin: auto;
            color: white;
            font-size: clamp(34px, 5vw, 62px);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -1.5px;
        }

        .story-statement p {
            max-width: 580px;
            margin: 25px auto 0;
            color: rgba(255, 255, 255, .8);
            line-height: 1.9;
        }

        /* JOURNEY */
        .story-journey {
            padding: 120px 0;
            background: var(--cream);
        }

        .journey-header {
            margin-bottom: 75px;
        }

        .journey-item {
            display: grid;
            grid-template-columns: 100px 1fr 1.2fr;
            gap: 35px;
            align-items: center;
            padding: 35px 0;
            border-top: 1px solid #ded8ce;
        }

        .journey-number {
            font-size: 32px;
            color: var(--brand);
            font-family: Georgia, serif;
        }

        .journey-item h3 {
            font-size: 25px;
            font-weight: 700;
            margin: 0;
        }

        .journey-item p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
            margin: 0;
        }

        /* PHILOSOPHY */
        .story-philosophy {
            background: white;
            padding: 120px 0;
        }

        .philosophy-image {
            height: 600px;
            overflow: hidden;
        }

        .philosophy-image img {
            height: 100%;
            transition: .6s;
        }

        .philosophy-image:hover img {
            transform: scale(1.04);
        }

        .philosophy-content {
            padding-left: 75px;
        }

        .philosophy-point {
            display: flex;
            gap: 22px;
            padding: 23px 0;
            border-bottom: 1px solid #e9e5df;
        }

        .philosophy-point .number {
            color: var(--brand);
            font-family: Georgia, serif;
            font-size: 23px;
        }

        .philosophy-point h4 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .philosophy-point p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        /* FOOD GALLERY */
        .story-gallery {
            padding: 100px 0;
            background: var(--cream);
        }

        .gallery-heading {
            margin-bottom: 50px;
        }

        .gallery-image {
            height: 390px;
            overflow: hidden;
            position: relative;
        }

        .gallery-image img {
            height: 100%;
            transition: .6s;
        }

        .gallery-image:hover img {
            transform: scale(1.06);
        }

        .gallery-image.tall {
            height: 500px;
        }

        .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 45px 25px 22px;
            background: linear-gradient(transparent, rgba(0, 0, 0, .7));
            color: white;
        }

        .gallery-caption span {
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .gallery-caption h3 {
            font-size: 23px;
            font-weight: 700;
            color: white;
            margin: 7px 0 0;
        }

        /* TEAM */
        .story-team {
            padding: 120px 0;
            background: white;
        }

        .team-card {
            position: relative;
        }

        .team-card img {
            height: 390px;
            transition: .6s;
        }

        .team-card .team-photo {
            overflow: hidden;
        }

        .team-card:hover img {
            transform: scale(1.04);
        }

        .team-info {
            padding-top: 20px;
        }

        .team-info h3 {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .team-info span {
            font-size: 13px;
            color: var(--muted);
        }

        /* CLOSING */
        .story-closing {
            padding: 120px 20px;
            text-align: center;
            background:
                linear-gradient(#ffffff, #410804ff),
                url('{{ asset("landing/img/home-2/chefs-bg.jpg") }}') center/cover no-repeat;
            color: white;
        }

        .story-closing .eyebrow {
            color: #f0b9a8;
        }

        .story-closing h2 {
            color: white;
            max-width: 850px;
            margin: auto;
            font-size: clamp(38px, 6vw, 72px);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -2px;
        }

        .story-closing p {
            color: rgba(255, 255, 255, .8);
            margin: 25px auto 0;
            max-width: 550px;
            line-height: 1.9;
        }

        /* RESPONSIVE */
        @media(max-width: 991px) {

            .story-intro-copy,
            .philosophy-content {
                padding-left: 0;
                margin-top: 45px;
            }

            .story-intro-image {
                height: 450px;
            }

            .philosophy-image {
                height: 450px;
            }

            .journey-item {
                grid-template-columns: 65px 1fr;
                gap: 15px;
            }

            .journey-item p {
                grid-column: 2;
            }
        }

        @media(max-width: 767px) {
            .story-hero {
                min-height: 500px;
            }

            .story-hero h1 {
                letter-spacing: -2px;
            }

            .story-intro,
            .story-journey,
            .story-philosophy,
            .story-team {
                padding: 75px 0;
            }

            .story-statement,
            .story-closing {
                padding: 80px 20px;
            }

            .story-intro-image,
            .philosophy-image {
                height: 350px;
            }

            .gallery-image,
            .gallery-image.tall {
                height: 350px;
            }

            .team-card img {
                height: 300px;
            }

            .journey-item {
                padding: 25px 0;
            }

            .journey-item h3 {
                font-size: 20px;
            }
        }
    </style>

    <div class="brand-about">

        <!-- HERO -->
        <section class="story-hero">
            <div class="container">
                <div class="story-hero-content">

                    <span class="eyebrow">Get to Know Us</span>

                    <h1>
                        More Than<br>
                        Just Good Food.
                    </h1>

                    <p>
                        Every great meal has a story. Discover the passion,
                        people, and inspiration behind every dish we serve.
                    </p>

                    <a href="#our-story" class="story-scroll">
                        Discover Our Story
                        <i class="fa-solid fa-arrow-down"></i>
                    </a>

                </div>
            </div>
        </section>


        <!-- OUR STORY -->
        <section class="story-intro" id="our-story">
            <div class="container">
                <div class="row align-items-center g-4">

                    <div class="col-lg-6">
                        <div class="story-intro-image">
                            <img src="{{ asset('landing/img/inner/about-m-thumb-big.png') }}" alt="Our Restaurant">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="story-intro-copy">

                            <span class="eyebrow">01 — Our Story</span>

                            <h2 class="display-heading">
                                A Story That Begins With Passion.
                            </h2>

                            <p class="story-text">
                                Every restaurant has a beginning. Ours started
                                with a simple passion for bringing people
                                together through delicious food and meaningful
                                moments.
                            </p>

                            <p class="story-text">
                                From choosing ingredients to preparing every
                                dish, we believe that the little details make
                                a big difference. That is the experience we
                                want to share with everyone who visits us.
                            </p>

                            <div class="story-signature">
                                <span>Our Passion</span>
                                <p>A little story behind every great meal.</p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- BRAND STATEMENT -->
        <section class="story-statement">
            <div class="container">

                <span class="eyebrow">Our Belief</span>

                <h2>
                    Great Food Brings People Together.
                </h2>

                <p>
                    Because the best memories are often created around
                    a table, shared with the people who matter most.
                </p>

            </div>
        </section>


        <!-- OUR JOURNEY -->
        <section class="story-journey">
            <div class="container">

                <div class="journey-header">
                    <span class="eyebrow">02 — Our Journey</span>

                    <h2 class="display-heading">
                        Every Step Has<br>A Story To Tell.
                    </h2>

                    <p class="story-text">
                        A journey built on passion, dedication, and
                        the desire to serve something special.
                    </p>
                </div>

                <div class="journey-item">
                    <div class="journey-number">01</div>
                    <h3>The Beginning</h3>
                    <p>
                        It all started with a dream to create a place
                        where people could enjoy good food and great company.
                    </p>
                </div>

                <div class="journey-item">
                    <div class="journey-number">02</div>
                    <h3>Growing Together</h3>
                    <p>
                        Through dedication and support from our guests,
                        we continue to learn and improve every day.
                    </p>
                </div>

                <div class="journey-item">
                    <div class="journey-number">03</div>
                    <h3>Looking Forward</h3>
                    <p>
                        We keep moving forward with the same passion:
                        creating enjoyable experiences through food.
                    </p>
                </div>

            </div>
        </section>


        <!-- OUR PHILOSOPHY -->
        <section class="story-philosophy">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-6">
                        <div class="philosophy-image">
                            <img src="{{ asset('landing/img/inner/about-m-thumb-small.jpg') }}" alt="Our Food Philosophy">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="philosophy-content">

                            <span class="eyebrow">03 — Our Philosophy</span>

                            <h2 class="display-heading">
                                Made With Care. Served With Heart.
                            </h2>

                            <p class="story-text">
                                We believe every dish deserves attention.
                                Our philosophy is simple: create food that
                                tastes good, feels special, and brings joy.
                            </p>

                            <div class="philosophy-point">
                                <span class="number">01</span>
                                <div>
                                    <h4>Quality Ingredients</h4>
                                    <p>
                                        Giving attention to the ingredients
                                        behind every dish.
                                    </p>
                                </div>
                            </div>

                            <div class="philosophy-point">
                                <span class="number">02</span>
                                <div>
                                    <h4>Passion in Every Dish</h4>
                                    <p>
                                        Preparing every meal with care
                                        and dedication.
                                    </p>
                                </div>
                            </div>

                            <div class="philosophy-point">
                                <span class="number">03</span>
                                <div>
                                    <h4>Hospitality Matters</h4>
                                    <p>
                                        Making every guest feel welcome
                                        and appreciated.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- OUR PASSION -->
        <section class="story-gallery">
            <div class="container">

                <div class="gallery-heading">
                    <span class="eyebrow">04 — Behind The Experience</span>

                    <h2 class="display-heading">
                        A Glimpse Into<br>Our World.
                    </h2>

                    <p class="story-text">
                        From the kitchen to the table, every moment
                        is part of our story.
                    </p>
                </div>

                <div class="row g-4">

                    <div class="col-lg-7">
                        <div class="gallery-image tall">
                            <img src="{{ asset('landing/img/home-2/chef_01.jpg') }}" alt="Our Kitchen">

                            <div class="gallery-caption">
                                <span>Behind The Kitchen</span>
                                <h3>Passion In Every Process</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="gallery-image mb-4">
                            <img src="{{ asset('landing/img/home-2/chef_02.jpg') }}" alt="Our Team">

                            <div class="gallery-caption">
                                <span>Our People</span>
                                <h3>Made By Passion</h3>
                            </div>
                        </div>

                        <div class="gallery-image">
                            <img src="{{ asset('landing/img/home-2/chef_03.jpg') }}" alt="Our Experience">

                            <div class="gallery-caption">
                                <span>Our Experience</span>
                                <h3>Every Detail Matters</h3>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- OUR TEAM -->
        <section class="story-team">
            <div class="container">

                <div class="row align-items-end mb-5">
                    <div class="col-lg-8">
                        <span class="eyebrow">05 — The People Behind Us</span>

                        <h2 class="display-heading">
                            Meet The People<br>Behind The Story.
                        </h2>
                    </div>

                    <div class="col-lg-4">
                        <p class="story-text">
                            A dedicated team working together to create
                            memorable dining experiences.
                        </p>
                    </div>
                </div>

                <div class="row g-4">

                    <div class="col-lg-3 col-sm-6">
                        <div class="team-card">
                            <div class="team-photo">
                                <img src="{{ asset('landing/img/home-2/chef_01.jpg') }}" alt="Jenny Wilson">
                            </div>
                            <div class="team-info">
                                <h3>Jenny Wilson</h3>
                                <span>Chef Director</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="team-card">
                            <div class="team-photo">
                                <img src="{{ asset('landing/img/home-2/chef_02.jpg') }}" alt="De Enjoy">
                            </div>
                            <div class="team-info">
                                <h3>De Enjoy</h3>
                                <span>Head Chef</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="team-card">
                            <div class="team-photo">
                                <img src="{{ asset('landing/img/home-2/chef_03.jpg') }}" alt="Devid Lue">
                            </div>
                            <div class="team-info">
                                <h3>Devid Lue</h3>
                                <span>Kitchen Chef</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="team-card">
                            <div class="team-photo">
                                <img src="{{ asset('landing/img/home-2/chef_04.jpg') }}" alt="Kon Joy">
                            </div>
                            <div class="team-info">
                                <h3>Kon Joy</h3>
                                <span>Assistant Chef</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- CLOSING -->
        <section class="story-closing">
            <div class="container">

                <span class="eyebrow">Our Story Continues</span>

                <h2>
                    Every Table Has A Story. Let's Make Yours.
                </h2>

                <p>
                    Thank you for being part of our journey.
                    We look forward to sharing more delicious moments with you.
                </p>

            </div>
        </section>

    </div>

@endsection