
<div class="deznav">
    <div class="deznav-scroll dz-scroll">

        <ul class="metismenu" id="menu">

            {{-- Dashboard --}}
            <li class="{{ request()->routeIs('courier.dashboard') ? 'mm-active' : '' }}">
                <a href="{{ route('courier.dashboard') }}"
                   class="ai-icon"
                   aria-expanded="false">
                    <i class="flaticon-381-home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            {{-- Operasional Pengantaran --}}
            <li>
                <a class="has-arrow ai-icon"
                   href="javascript:void(0);"
                   aria-expanded="{{ request()->routeIs('courier.orders.*') ? 'true' : 'false' }}">
                    <i class="flaticon-381-delivery"></i>
                    <span class="nav-text">Pengantaran</span>
                </a>

                <ul aria-expanded="{{ request()->routeIs('courier.orders.*') ? 'true' : 'false' }}">
                    <li>
                        <a href="{{ route('courier.dashboard') }}">
                            Tugas Pengantaran
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Riwayat --}}
            <li class="{{ request()->routeIs('courier.history') ? 'mm-active' : '' }}">
                <a href="{{ route('courier.history') }}"
                   class="ai-icon"
                   aria-expanded="false">
                    <i class="flaticon-381-time"></i>
                    <span class="nav-text">Riwayat Pengantaran</span>
                </a>
            </li>

        </ul>

        {{-- Informasi Kurir --}}
        <div class="add-menu-sidebar">
            <img src="{{ asset('admin/images/food-serving.png') }}" alt="Pengantaran">

            <p class="mb-2">
                Antar pesanan dengan aman dan tepat waktu.
            </p>

            <span class="fs-12 d-block mb-3">
                Pastikan setiap pesanan diterima oleh penerima yang benar.
            </span>
        </div>

        {{-- Copyright --}}
        <div class="copyright">
            <p>
                <strong>Piece-za Courier</strong>
                © {{ date('Y') }} All Rights Reserved
            </p>
            <p>Delivery Management System</p>
        </div>

    </div>
</div>
