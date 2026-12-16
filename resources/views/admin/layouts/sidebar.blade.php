<div class="deznav">
    <div class="deznav-scroll dz-scroll">
        <ul class="metismenu" id="menu">

            {{-- Dashboard --}}
            <li>
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-networking"></i>
                    <span class="nav-text">Dashboard</span>
                </a>

                <ul aria-expanded="false">
                    <li>
                        <a href="{{ route('admin.dashboard.index') }}">Dashboard</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.dashboard.show') }}">Orders</a>
                    </li>
                </ul>
            </li>

            {{-- Apps --}}
            <li>
                <a  href="{{ route('admin.promos.index') }}" aria-expanded="false">
                    <i class="flaticon-381-television"></i>
                    <span class="nav-text">Banner Promo</span>
                </a>
            </li>

            {{-- Pengantaran --}}
            <li>
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-network"></i>
                    <span class="nav-text">Pengantaran</span>
                </a>

                <ul aria-expanded="false">
                    <li>
                        <a href="{{ route('admin.deliveries.index') }}">Daftar Pengantaran</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.deliveries.proofs') }}">Bukti Pengantaran</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.deliveries.issues') }}">Kendala Pengantaran</a>
                    </li>
                </ul>
            </li>

            {{-- Table --}}
            <li>
                <a  href="{{ route('admin.menu.index') }}" aria-expanded="false">
                    <i class="flaticon-381-database-1"></i>
                    <span class="nav-text">Daftar Menu</span>
                </a>
            </li>

        </ul>

        {{-- Copyright --}}
        <div class="copyright">
            <p><strong>Piece-za Admin Dashboard</strong> © {{ date('Y') }} All Rights Reserved</p>
            <p>Food Delivery Management System</p>
        </div>

    </div>
</div>