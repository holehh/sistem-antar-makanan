<!DOCTYPE html>
<html lang="id">

<head>
    <title>Login - Piece-za</title>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('landing/img/logo/favicon.png') }}">

    <!-- CSS Mozzo -->
    <link rel="stylesheet" href="{{ asset('landing/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/expose.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/main.css') }}">

    <style>
        body {
            min-height: 100vh;
            background: #F8F5F0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
            font-size: 14px;
        }

        .authincation {
            width: 100%;
        }

        .authincation-content {
            background: #fff;
            border-radius: 14px;
            padding: 35px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.08);
        }

        .auth-form .logo-login {
            max-width: 130px;
            margin-bottom: 20px;
        }

        .auth-form h4 {
            font-size: 22px;
            font-weight: 700;
            color: #01030D;
            margin-bottom: 25px;
        }

        .auth-form .form-label {
            color: #01030D;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .auth-form .form-control {
            min-height: 44px;
            border: 1px solid #e5e5e5;
            border-radius: 7px;
            padding: 10px 13px;
            font-size: 13px;
        }

        .auth-form .form-control::placeholder {
            font-size: 13px;
            color: #999;
        }

        .auth-form .form-control:focus {
            border-color: #FF5200;
            box-shadow: 0 0 0 3px rgba(255, 82, 0, 0.1);
        }

        .auth-form .form-check-label {
            font-size: 13px;
            color: #4B4B4B;
        }

        .auth-form a {
            color: #FF5200;
            font-size: 13px;
            text-decoration: none;
        }

        .auth-form a:hover {
            color: #e84900;
        }

        .auth-form .btn-login {
            width: 100%;
            min-height: 45px;
            background: #FF5200;
            color: #fff;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .auth-form .btn-login:hover {
            background: #e84900;
        }

        .new-account {
            text-align: center;
            margin-top: 20px;
            color: #4B4B4B;
            font-size: 13px;
        }

        .new-account p {
            margin-bottom: 0;
        }

        .new-account a {
            font-weight: 600;
        }

        @media (max-width: 576px) {
            .authincation-content {
                padding: 25px 20px;
            }

            .auth-form h4 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="authincation">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-5 col-md-7 col-sm-10">

                    <div class="authincation-content">
                        <div class="auth-form">

                            <div class="text-center mb-3">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('admin/images/logopeaze1.png') }}" alt="Piece-za"
                                        class="logo-login">
                                </a>
                            </div>

                            <h4 class="text-center mb-4">Masuk ke Akun Anda</h4>

                            <form action="{{ route('login.process') }}" method="POST">
                                @csrf

                                <div class="form-group mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                                        placeholder="Masukkan email Anda" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label">Password</label>

                                    <div class="position-relative">
                                        <input type="password" name="password" id="dz-password" class="form-control"
                                            placeholder="Masukkan password" required>

                                        <span
                                            class="position-absolute top-50 end-0 translate-middle-y me-3 toggle-login-password"
                                            style="cursor: pointer; z-index: 5;">
                                            <i class="fa-solid fa-eye"></i>
                                        </span>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between mt-4 mb-3 align-items-center">
                                    <div class="form-group me-3 py-1">
                                        <div class="form-check mb-0">
                                            <input type="checkbox" name="remember" class="form-check-input"
                                                id="customCheckBox1">

                                            <label class="form-check-label" for="customCheckBox1">
                                                Ingat saya
                                            </label>
                                        </div>
                                    </div>

                                    <div class="form-group py-1">
                                        <a href="#">Lupa Password?</a>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn-login">
                                        Masuk
                                    </button>
                                </div>

                            </form>

                            <div class="new-account">
                                <p>
                                    Belum punya akun?
                                    <a href="{{ route('register') }}">Daftar sekarang</a>
                                </p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- JS Mozzo -->
    <script src="{{ asset('landing/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('landing/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        document.querySelector('.toggle-login-password').addEventListener('click', function () {
            const password = document.getElementById('dz-password');
            const icon = this.querySelector('i');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    </script>

</body>

</html>