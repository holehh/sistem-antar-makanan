<!DOCTYPE html>
<html lang="id">

<head>
    <title>Daftar - Piece-za</title>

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

        .auth-form a {
            color: #FF5200;
            font-size: 13px;
            text-decoration: none;
        }

        .auth-form a:hover {
            color: #e84900;
        }

        .auth-form .btn-register {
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

        .auth-form .btn-register:hover {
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

        .invalid-feedback {
            display: block;
            font-size: 12px;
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

                            <!-- LOGO -->
                            <div class="text-center mb-3">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('admin/images/logopeaze1.png') }}" alt="Piece-za"
                                        class="logo-login">
                                </a>
                            </div>
                            <h4 class="text-center mb-4">
                                Buat Akun Anda
                            </h4>

                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Pendaftaran gagal!</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form action="{{ route('register.process') }}" method="POST">
                                @csrf

                                <div class="form-group mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name') }}"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Masukkan nama lengkap Anda" required>

                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Masukkan email Anda" required>

                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label">Password</label>

                                    <div class="input-group">
                                        <input type="password" name="password" id="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Buat password" required>

                                        <button type="button" class="btn btn-outline-secondary toggle-password"
                                            data-target="password">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </div>

                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label">Konfirmasi Password</label>

                                    <div class="input-group">
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                            class="form-control" placeholder="Ulangi password Anda" required>

                                        <button type="button" class="btn btn-outline-secondary toggle-password"
                                            data-target="password_confirmation">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn-register">
                                        Daftar Sekarang
                                    </button>
                                </div>

                            </form>

                            <div class="new-account">
                                <p>
                                    Sudah punya akun?
                                    <a href="{{ route('login') }}">Masuk sekarang</a>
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
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });
        });
    </script>

</body>

</html>