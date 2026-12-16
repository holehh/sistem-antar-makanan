@extends('landing.layouts.app')

@section('content')

    @php
        // Label status pesanan
        $statusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'processing' => 'Sedang Disiapkan',
            'ready_for_pickup' => 'Siap Diambil Kurir',
            'assigned' => 'Kurir Ditugaskan',
            'picked_up' => 'Pesanan Diambil Kurir',
            'on_delivery' => 'Dalam Perjalanan',
            'completed' => 'Pesanan Telah Tiba',
            'delivery_failed' => 'Pengantaran Bermasalah',
            'cancelled' => 'Pesanan Dibatalkan',
        ];

        $statusLabel = $statusLabels[$order->status] ?? ucfirst($order->status);

        // Urutan tahapan tracking
        $stages = [
            [
                'key' => 'pending',
                'title' => 'Pesanan Diterima',
                'description' => 'Pesanan berhasil diterima oleh sistem kami.',
                'time' => $order->created_at,
            ],
            [
                'key' => 'confirmed',
                'title' => 'Pesanan Dikonfirmasi',
                'description' => 'Pesanan telah dikonfirmasi oleh pihak restoran.',
                'time' => $order->confirmed_at,
            ],
            [
                'key' => 'processing',
                'title' => 'Sedang Disiapkan',
                'description' => 'Pesanan sedang dibuat dan dipersiapkan oleh tim dapur.',
                'time' => $order->processing_at,
            ],
            [
                'key' => 'ready_for_pickup',
                'title' => 'Siap Diambil Kurir',
                'description' => 'Pesanan telah selesai disiapkan dan siap diambil kurir.',
                'time' => $order->ready_at,
            ],
            [
                'key' => 'assigned',
                'title' => 'Kurir Ditugaskan',
                'description' => 'Kurir telah ditugaskan untuk mengantarkan pesanan.',
                'time' => optional(
                    $order->courierAssignments->sortByDesc('assigned_at')->first()
                )->assigned_at,
            ],
            [
                'key' => 'picked_up',
                'title' => 'Pesanan Diambil Kurir',
                'description' => 'Kurir telah mengambil pesanan dari restoran.',
                'time' => $order->picked_up_at,
            ],
            [
                'key' => 'on_delivery',
                'title' => 'Dalam Perjalanan',
                'description' => 'Kurir sedang mengantarkan pesanan menuju alamat Anda.',
                'time' => $order->on_delivery_at,
            ],
            [
                'key' => 'completed',
                'title' => 'Pesanan Telah Tiba',
                'description' => 'Pesanan telah diterima. Selamat menikmati!',
                'time' => $order->deliveryProof?->delivered_at,
            ],
        ];

        $stageKeys = array_column($stages, 'key');

        $currentIndex = array_search($order->status, $stageKeys, true);

        if ($order->status === 'delivery_failed') {
            $currentIndex = $order->on_delivery_at ? 6 : 5;
        }

        if ($currentIndex === false || $order->status === 'cancelled') {
            $currentIndex = 0;
        }

        $progress = $order->status === 'cancelled'
            ? 0
            : round(($currentIndex / (count($stages) - 1)) * 100);

        // Informasi pembayaran
        $paymentStatus = $order->payment->payment_status ?? 'unpaid';

        $paymentLabels = [
            'unpaid' => 'Belum Dibayar',
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Sudah Dibayar',
            'failed' => 'Pembayaran Gagal',
            'expired' => 'Kedaluwarsa',
        ];

        $paymentLabel = $paymentLabels[$paymentStatus] ?? ucfirst($paymentStatus);

        // Kendala pengantaran terakhir
        $latestIssue = $order->deliveryIssues
            ->sortByDesc('reported_at')
            ->first();

        $reasonLabels = [
            'customer_unavailable' => 'Pelanggan tidak berada di tempat',
            'address_not_found' => 'Alamat tidak ditemukan',
            'customer_unreachable' => 'Pelanggan tidak dapat dihubungi',
            'vehicle_problem' => 'Kendala kendaraan',
            'other' => 'Kendala lainnya',
        ];
    @endphp

    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url('{{ asset('landing/img/hero/breadcrumb-banner.jpg') }}');">

        <div class="container">
            <div class="breadcrumb-content">
                <h3 class="white-clr fs-1 fw-semibold text-center heading-font mb-2">
                    Lacak Pesanan
                </h3>

                <p class="fs-16 text-white text-center mb-3">
                    Pantau perkembangan pesanan dan pengiriman Anda.
                </p>

                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        <a href="{{ route('customer.orders.index') }}">Riwayat Pesanan</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>Tracking</li>
                </ul>
            </div>
        </div>

        <img src="{{ asset('landing/img/home-1/home-shape-start.png') }}" alt="img"
            class="bread-shape-start position-absolute">

        <img src="{{ asset('landing/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>


    {{-- Tracking Pesanan --}}
    <section class="reservation-section fix section-padding position-relative">

        <div class="container">

            {{-- Informasi utama dan timeline --}}
            <div class="shadow-cus p-lg-5 p-sm-4 p-3 mb-4">

                {{-- Header --}}
                <div class="d-flex justify-content-between flex-wrap gap-3 mb-4">

                    <div>
                        <h4 class="text-black mb-2">
                            Pesanan #{{ $order->order_number }}
                        </h4>

                        <span class="text-clr fs-16">
                            Dipesan pada:
                            {{ $order->created_at->format('d M Y, H:i') }} WIB
                        </span>
                    </div>

                    <div>
                        <span class="badge bg-primary px-3 py-2 fs-14">
                            {{ $statusLabel }}
                        </span>
                    </div>

                </div>


                {{-- Progress --}}
                @if (!in_array($order->status, ['cancelled', 'delivery_failed'], true))

                    <div class="progress-area mb-4">

                        <div class="d-flex align-items-end justify-content-between gap-2 mb-2">
                            <h5 class="text-black fw-semibold">
                                Progres Pesanan
                            </h5>

                            <h5 class="text-black fw-semibold">
                                {{ $progress }}%
                            </h5>
                        </div>

                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%;"
                                aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>

                    </div>

                @endif


                {{-- Status khusus --}}
                @if ($order->status === 'cancelled')

                    <div class="alert alert-danger rounded-3">
                        <i class="fa-solid fa-circle-xmark me-2"></i>
                        Pesanan ini telah dibatalkan.
                    </div>

                @elseif ($order->status === 'delivery_failed')

                    <div class="alert alert-warning rounded-3">
                        <h6 class="fw-semibold mb-2">
                            <i class="fa-solid fa-triangle-exclamation me-2"></i>
                            Pengantaran Mengalami Kendala
                        </h6>

                        @if ($latestIssue)
                            <p class="mb-1">
                                {{ $reasonLabels[$latestIssue->reason] ?? $latestIssue->reason }}
                            </p>

                            @if ($latestIssue->description)
                                <p class="mb-1">
                                    {{ $latestIssue->description }}
                                </p>
                            @endif

                            <small>
                                Dilaporkan:
                                {{ optional($latestIssue->reported_at)->format('d M Y, H:i') ?? '-' }}
                            </small>
                        @else
                            <p class="mb-0">
                                Pesanan sedang menunggu penanganan dari admin.
                            </p>
                        @endif
                    </div>

                @elseif ($order->status === 'completed')

                    <div class="alert alert-success rounded-3">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        Pesanan telah berhasil diterima. Terima kasih telah memesan di Piece-za!
                    </div>

                @else

                    <div class="d-flex align-items-center gap-3 bg-gray-10 rounded py-3 px-3 mb-4">

                        <i class="fa-solid fa-truck-fast fs-3 text-clr"></i>

                        <div>
                            <h6 class="fw-semibold text-black mb-1">
                                {{ $statusLabel }}
                            </h6>

                            <span class="fs-14 text-clr">
                                @if ($order->status === 'pending')
                                    Pesanan Anda sedang menunggu konfirmasi.
                                @elseif ($order->status === 'confirmed')
                                    Pesanan telah dikonfirmasi dan menunggu proses persiapan.
                                @elseif ($order->status === 'processing')
                                    Tim dapur sedang menyiapkan pesanan Anda.
                                @elseif ($order->status === 'ready_for_pickup')
                                    Pesanan siap diambil oleh kurir.
                                @elseif ($order->status === 'assigned')
                                    Kurir telah ditugaskan untuk pesanan Anda.
                                @elseif ($order->status === 'picked_up')
                                    Kurir telah mengambil pesanan Anda.
                                @elseif ($order->status === 'on_delivery')
                                    Kurir sedang menuju alamat pengiriman Anda.
                                @endif
                            </span>
                        </div>

                    </div>

                @endif


                {{-- Timeline --}}
                <h4 class="text-black mb-4">
                    Riwayat Perjalanan Pesanan
                </h4>

                <ul class="preparetion-traking">

                    @foreach ($stages as $index => $stage)

                        @php
                            $isActive = $index <= $currentIndex
                                && $order->status !== 'cancelled';

                            $isCurrent = $index === $currentIndex
                                && !in_array($order->status, ['completed', 'cancelled'], true);
                        @endphp

                        <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 {{ $isActive ? 'active' : '' }}">

                            <i class="fa-solid fa-circle fs-20 {{ $isActive ? 'text-success' : 'text-muted' }}"></i>

                            <div class="pb-3">

                                <h5 class="fw-semibold fs-18 text-black mb-2">
                                    {{ $stage['title'] }}

                                    @if ($isCurrent)
                                        <span class="badge bg-primary ms-2">
                                            Saat ini
                                        </span>
                                    @endif
                                </h5>

                                <p class="fs-14 text-clr mb-1">
                                    {{ $stage['description'] }}
                                </p>

                                <p class="text-black fs-14 m-0">
                                    @if ($stage['time'])
                                        <i class="fa-regular fa-clock me-1"></i>
                                        {{ $stage['time']->format('d M Y, H:i') }} WIB
                                    @else
                                        <span class="text-muted">
                                            Menunggu proses
                                        </span>
                                    @endif
                                </p>

                            </div>

                        </li>

                    @endforeach

                </ul>

            </div>


            {{-- Informasi Kurir dan Penerima --}}
            <div class="traking-order mb-4">

                <div class="row g-4">

                    {{-- Informasi Kurir --}}
                    <div class="col-md-6">

                        <div class="delivery-box-indetails h-100 shadow-cus rounded p-4">

                            <h5 class="fs-20 text-black fw-semibold mb-3">
                                Informasi Kurir
                            </h5>

                            @if ($order->courier)

                                <div class="d-flex align-items-center gap-3 mb-3">

                                    <img width="48" height="48" src="{{ asset('landing/img/inner/delivery-thumb01.png') }}"
                                        alt="Kurir" class="rounded-circle">

                                    <div>
                                        <h5 class="text-black fs-16 mb-1">
                                            {{ $order->courier->name }}
                                        </h5>

                                        <span class="text-clr fs-14">
                                            Kurir Piece-za
                                        </span>
                                    </div>

                                </div>

                                <div class="bg-gray-10 rounded py-3 px-3 mb-3">
                                    <span class="text-black fs-14">
                                        @if ($order->status === 'completed')
                                            Pengantaran telah selesai.
                                        @elseif ($order->status === 'delivery_failed')
                                            Pengantaran mengalami kendala.
                                        @elseif ($order->status === 'on_delivery')
                                            Kurir sedang mengantarkan pesanan Anda.
                                        @elseif ($order->status === 'picked_up')
                                            Kurir telah mengambil pesanan Anda.
                                        @else
                                            Kurir sudah ditugaskan untuk pesanan ini.
                                        @endif
                                    </span>
                                </div>

                                @if ($order->courier->phone)
                                    <a href="tel:{{ $order->courier->phone }}" class="btn btn-outline-secondary w-100">
                                        <i class="fa-solid fa-phone me-2"></i>
                                        Telepon Kurir
                                    </a>
                                @endif

                            @else

                                <div class="text-center py-4">
                                    <i class="fa-solid fa-user-clock fs-1 text-muted mb-3"></i>

                                    <p class="text-muted mb-0">
                                        Kurir belum ditugaskan.
                                        Informasi kurir akan muncul setelah admin melakukan penugasan.
                                    </p>
                                </div>

                            @endif

                        </div>

                    </div>


                    {{-- Informasi Penerima --}}
                    <div class="col-md-6">

                        <div class="delivery-box-indetails h-100 shadow-cus rounded p-4">

                            <h5 class="fs-20 text-black fw-semibold mb-3">
                                Informasi Pengiriman
                            </h5>

                            <div class="bg-gray-10 rounded p-3 mb-3">

                                <div class="mb-3">
                                    <span class="text-clr fs-14 d-block mb-1">
                                        Nama Penerima
                                    </span>

                                    <strong class="text-black">
                                        {{ $order->recipient_name }}
                                    </strong>
                                </div>

                                <div class="mb-3">
                                    <span class="text-clr fs-14 d-block mb-1">
                                        Nomor Telepon
                                    </span>

                                    <strong class="text-black">
                                        {{ $order->phone }}
                                    </strong>
                                </div>

                                <div class="mb-3">
                                    <span class="text-clr fs-14 d-block mb-1">
                                        Kecamatan
                                    </span>

                                    <strong class="text-black">
                                        {{ $order->kecamatan ?? '-' }}
                                    </strong>
                                </div>

                                <div>
                                    <span class="text-clr fs-14 d-block mb-1">
                                        Alamat Pengiriman
                                    </span>

                                    <strong class="text-black">
                                        {{ $order->delivery_address }}
                                    </strong>
                                </div>

                            </div>

                            @if ($order->notes)
                                <div>
                                    <span class="text-clr fs-14 d-block mb-1">
                                        Catatan Pesanan
                                    </span>

                                    <p class="text-black mb-0">
                                        {{ $order->notes }}
                                    </p>
                                </div>
                            @endif

                        </div>

                    </div>

                </div>

            </div>


            {{-- Bukti Pengantaran --}}
            @if ($order->deliveryProof)

                <div class="shadow-cus p-lg-4 p-3 rounded mb-4">

                    <h5 class="text-black fw-semibold mb-3">
                        <i class="fa-solid fa-camera me-2"></i>
                        Bukti Pengantaran
                    </h5>

                    <div class="row g-3 align-items-start">

                        <div class="col-md-4">
                            <a href="{{ asset('storage/' . $order->deliveryProof->photo) }}" target="_blank">

                                <img src="{{ asset('storage/' . $order->deliveryProof->photo) }}" alt="Bukti pengantaran"
                                    class="img-fluid rounded" style="width: 100%; max-height: 280px; object-fit: cover;">

                            </a>
                        </div>

                        <div class="col-md-8">

                            <p class="text-black mb-2">
                                <strong>Diterima oleh:</strong>
                                {{ $order->deliveryProof->recipient_name }}
                            </p>

                            <p class="text-black mb-2">
                                <strong>Waktu diterima:</strong>
                                {{ $order->deliveryProof->delivered_at?->format('d M Y, H:i') ?? '-' }}
                            </p>

                            @if ($order->deliveryProof->notes)
                                <p class="text-black mb-0">
                                    <strong>Catatan kurir:</strong>
                                    {{ $order->deliveryProof->notes }}
                                </p>
                            @endif

                        </div>

                    </div>

                </div>

            @endif

            {{-- KONFIRMASI PENERIMAAN CUSTOMER --}}
            @if ($order->status === 'completed' && $order->deliveryProof)

                <div class="shadow-cus p-4 rounded mb-4">

                    @if ($order->customer_received_at)

                        <div class="alert alert-success mb-0">
                            <i class="fa-solid fa-circle-check me-2"></i>

                            <strong>Pesanan telah dikonfirmasi diterima.</strong>

                            <p class="mb-0 mt-2">
                                Konfirmasi dilakukan pada
                                {{ $order->customer_received_at->format('d M Y, H:i') }} WIB.
                            </p>
                        </div>

                    @else

                        <h5 class="text-black fw-semibold mb-2">
                            Apakah Pesanan Sudah Diterima?
                        </h5>

                        <p class="text-muted mb-3">
                            Silakan konfirmasi jika pesanan sudah Anda terima dengan baik.
                        </p>

                        <form action="{{ route('customer.tracking.confirm-received', $order->id) }}" method="POST"
                            onsubmit="return confirm('Apakah Anda yakin pesanan sudah diterima?')">
                            @csrf

                            <button type="submit" class="theme-btn">
                                <i class="fa-solid fa-circle-check me-2"></i>
                                Konfirmasi Pesanan Diterima
                            </button>
                        </form>

                    @endif

                </div>

            @endif


            {{-- Ringkasan Pesanan --}}
            <div class="shadow-cus p-lg-5 p-sm-4 p-3">

                <ul class="d-flex flex-column gap-3">

                    <li
                        class="d-flex align-items-center justify-content-between flex-wrap gap-2 fs-16 fw-semibold text-black">
                        Ringkasan Pesanan

                        <span class="badge bg-primary px-3 py-2">
                            {{ $statusLabel }}
                        </span>
                    </li>

                    <li class="d-flex align-items-center justify-content-between flex-wrap gap-2 fs-16 text-black">
                        Nomor Pesanan:

                        <strong>{{ $order->order_number }}</strong>
                    </li>

                    <li class="d-flex align-items-center justify-content-between flex-wrap gap-2 fs-16 text-black">
                        Status Pembayaran:

                        <strong>{{ $paymentLabel }}</strong>
                    </li>

                </ul>


                <div class="border-bottom my-4"></div>


                {{-- Daftar Menu --}}
                <h5 class="text-black fw-semibold mb-3">
                    Daftar Menu
                </h5>

                <ul class="d-flex flex-column gap-3">

                    @forelse ($order->orderItems as $item)

                        @php
                            $menu = $item->menu;

                            $namaMenu = $item->nama_menu
                                ?? ($menu->nama_menu ?? 'Menu tidak tersedia');

                            $gambar = $menu && $menu->gambar
                                ? asset('storage/' . $menu->gambar)
                                : asset('landing/img/inner/shop-cart.jpg');

                            $harga = (float) $item->harga;
                            $quantity = (int) $item->quantity;

                            $subtotalItem = (float) (
                                $item->subtotal ?? ($harga * $quantity)
                            );
                        @endphp

                        <li class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                            <div class="d-flex align-items-center gap-3">

                                <img src="{{ $gambar }}" alt="{{ $namaMenu }}" width="55" height="55" class="rounded"
                                    style="object-fit: cover;"
                                    onerror="this.onerror=null;this.src='{{ asset('landing/img/inner/shop-cart.jpg') }}';">

                                <div>
                                    <strong class="text-black d-block">
                                        {{ $namaMenu }}
                                    </strong>

                                    <span class="text-clr fs-14">
                                        {{ $quantity }} x Rp{{ number_format($harga, 0, ',', '.') }}
                                    </span>
                                </div>

                            </div>

                            <strong class="text-black">
                                Rp{{ number_format($subtotalItem, 0, ',', '.') }}
                            </strong>

                        </li>

                    @empty

                        <li class="text-muted">
                            Tidak ada detail menu pada pesanan ini.
                        </li>

                    @endforelse

                </ul>


                <div class="border-bottom my-4"></div>


                {{-- Rincian Pembayaran --}}
                <ul class="d-flex flex-column gap-3">

                    <li class="d-flex align-items-center justify-content-between fs-16 text-black">
                        Subtotal:

                        <strong>
                            Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                        </strong>
                    </li>

                    <li class="d-flex align-items-center justify-content-between fs-16 text-black">
                        Ongkos Kirim:

                        <strong>
                            Rp{{ number_format($order->delivery_fee, 0, ',', '.') }}
                        </strong>
                    </li>

                    @if ((float) $order->discount > 0)
                        <li class="d-flex align-items-center justify-content-between fs-16 text-black">
                            Diskon:

                            <strong class="text-success">
                                - Rp{{ number_format($order->discount, 0, ',', '.') }}
                            </strong>
                        </li>
                    @endif

                    <li class="d-flex align-items-center justify-content-between fs-18 fw-semibold text-black">
                        Total Pembayaran:

                        <strong class="theme-clr">
                            Rp{{ number_format($order->total_price, 0, ',', '.') }}
                        </strong>
                    </li>

                </ul>

                <div class="mt-4">
                    <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary">

                        <i class="fa-solid fa-arrow-left me-2"></i>
                        Kembali ke Riwayat Pesanan

                    </a>
                </div>

            </div>

        </div>

        <img src="{{ asset('landing/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute top-40 end-0 float-bob-y z-n1 d-sm-block d-none">

    </section>

@endsection