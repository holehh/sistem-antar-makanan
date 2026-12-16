@extends('landing.layouts.app')

@section('content')

    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url('{{ asset('landing/img/hero/breadcrumb-banner.jpg') }}');">

        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Keranjang Belanja
                </h2>

                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="{{ route('home') }}">Beranda</a>
                    </li>

                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>

                    <li>Keranjang Belanja</li>
                </ul>
            </div>
        </div>

        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img"
            class="bread-shape-start position-absolute">

        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">

    </section>

    <!-- Shop Section -->
    <section class="shop-section position-relative z-1 fix section-padding">

        <div class="container">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="row g-4">

                {{-- Daftar Keranjang --}}
                <div class="col-lg-9">

                    <div class="table-cart-inner p-xxl-4 p-xl-4 p-3">

                        <div class="table-responsive">

                            <table class="table m-0 align-middle table-borderless">

                                <thead>
                                    <tr>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Menu</div>
                                        </th>

                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Harga</div>
                                        </th>

                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Jumlah</div>
                                        </th>

                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Subtotal</div>
                                        </th>

                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Hapus</div>
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse ($cart as $id => $item)

                                        @php
                                            $subtotal = $item['harga'] * $item['quantity'];
                                        @endphp

                                        <tr class="border overflow-hidden rounded">

                                            {{-- Menu --}}
                                            <td class="p-3">

                                                <div class="d-flex align-items-center gap-3">

                                                    @if ($item['gambar'])
                                                        <img src="{{ Storage::url($item['gambar']) }}"
                                                            alt="{{ $item['nama_menu'] }}" class="border rounded-2" width="70"
                                                            height="70" style="object-fit: cover;">
                                                    @else
                                                        <img src="{{ asset('landing/img/inner/shop-cart.jpg') }}"
                                                            alt="{{ $item['nama_menu'] }}" class="border rounded-2" width="70"
                                                            height="70" style="object-fit: cover;">
                                                    @endif

                                                    <h5 class="text-black max-w-180 fw-500">
                                                        {{ $item['nama_menu'] }}
                                                    </h5>

                                                </div>

                                            </td>

                                            {{-- Harga --}}
                                            <td class="p-3">
                                                <h5 class="theme-clr fw-500">
                                                    Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                                </h5>
                                            </td>

                                            {{-- Jumlah --}}
                                            <td class="p-3">

                                                <div class="quantity-wrapper d-inline-flex align-items-center">

                                                    <button type="button" onclick="updateCartQuantity(this, -1, '{{ $id }}')">
                                                        -
                                                    </button>

                                                    <input type="number" value="{{ $item['quantity'] }}" min="1" max="99"
                                                        class="cart-quantity" style="width: 45px; text-align: center;" readonly>

                                                    <button type="button" onclick="updateCartQuantity(this, 1, '{{ $id }}')">
                                                        +
                                                    </button>

                                                </div>

                                            </td>
                                            {{-- Subtotal --}}
                                            <td class="p-3">
                                                <h5 class="p-3 theme-clr fw-500">
                                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                                </h5>
                                            </td>

                                            {{-- Hapus --}}
                                            <td class="text-center">

                                                <form action="{{ route('customer.cart.remove', $id) }}" method="POST"
                                                    class="delete-cart-form">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="text-center btn p-0 border-0 text-danger">

                                                        <i class="fa-solid fa-xmark"></i>

                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="5" class="text-center py-5">

                                                <i class="fa-solid fa-cart-shopping fa-3x mb-3 text-muted"></i>

                                                <h5 class="text-black">
                                                    Keranjang masih kosong
                                                </h5>

                                                <p class="text-muted">
                                                    Silakan pilih menu terlebih dahulu.
                                                </p>

                                                <a href="{{ route('semua-menu') }}" class="theme-btn rounded-2">
                                                    Mulai Belanja
                                                </a>

                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        {{-- Tombol bawah --}}
                        @if (!empty($cart))

                            <div class="d-flex align-items-center gap-4 mt-4 flex-wrap">

                                <a href="{{ route('semua-menu') }}" class="text-black">
                                    <h6 class="text-black">Kembali ke Menu</h6>
                                </a>

                                <form action="{{ route('customer.cart.clear') }}" method="POST" class="clear-cart-form">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="theme-btn rounded-2">

                                        Kosongkan Keranjang

                                    </button>

                                </form>

                            </div>

                        @endif

                    </div>

                </div>

                {{-- Ringkasan Pesanan --}}
                <div class="col-lg-3">

                    <div class="d-flex flex-column gap-3">

                        <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white">

                            <h5 class="border-bottom pb-2 mb-3">
                                Ringkasan Pesanan
                            </h5>

                            <div class="d-flex flex-column gap-2">

                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Jumlah Menu</span>

                                    <span class="fs-16 text-black fw-medium">
                                        {{ count($cart) }} item
                                    </span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Subtotal</span>

                                    <span class="fs-16 text-black fw-medium">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Ongkos Kirim</span>

                                    <span class="fs-16 text-black fw-medium text-end">
                                        Dihitung saat checkout
                                    </span>
                                </div>

                                <hr>

                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-black fw-bold">Total</span>

                                    <span class="fs-16 text-black fw-bold">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </span>
                                </div>

                            </div>

                        </div>

                        {{-- Lanjut Checkout --}}
                        @if (!empty($cart))

                            <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white">

                                <h5 class="border-bottom pb-2 mb-3">
                                    Pembayaran
                                </h5>

                                <p class="text-muted fs-14">
                                    Pilih metode pembayaran pada halaman checkout.
                                </p>

                                <a href="{{ route('customer.checkout') }}"
                                    class="theme-btn text-center justify-content-center w-100">

                                    Lanjut ke Checkout

                                </a>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

        <img src="{{ asset('landing/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute bottom-0 pb-100 end-0 float-bob-y mt-4 z-n1 d-sm-block d-none">

    </section>

    <script>
        function updateCartQuantity(button, change, id) {

            const wrapper = button.closest('.quantity-wrapper');
            const input = wrapper.querySelector('.cart-quantity');

            let quantity = parseInt(input.value);

            quantity += change;

            // Batas jumlah produk
            if (quantity < 1 || quantity > 99) {
                return;
            }

            // Update tampilan sementara
            input.value = quantity;

            // Kirim perubahan ke Laravel
            fetch(`/customer/keranjang/${id}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    quantity: quantity
                })
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Gagal memperbarui keranjang.');
                    }

                    return response.json();
                })
                .then(data => {
                    // Reload halaman agar subtotal dan total ikut berubah
                    location.reload();
                })
                .catch(error => {
                    console.error(error);
                    alert('Gagal memperbarui jumlah produk.');

                    // Kembalikan nilai jika gagal
                    input.value = quantity - change;
                });
        }
    </script>

    <script>
        // Popup hapus satu menu
        document.querySelectorAll('.delete-cart-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Hapus Menu?',
                    text: 'Menu ini akan dihapus dari keranjang belanja.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#FF5200',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Popup kosongkan seluruh keranjang
        document.querySelectorAll('.clear-cart-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Kosongkan Keranjang?',
                    text: 'Semua menu dalam keranjang akan dihapus.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Kosongkan',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

@endsection