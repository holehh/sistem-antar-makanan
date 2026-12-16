@extends('kurir.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="mb-1">Bukti Pengantaran</h3>
                    <p class="text-muted mb-0">
                        Lengkapi informasi setelah pesanan berhasil diserahkan kepada penerima.
                    </p>
                </div>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">

                {{-- Informasi Pesanan --}}
                <div class="col-xl-5 col-lg-5 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Informasi Pesanan</h5>
                        </div>

                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted d-block">Nomor Pesanan</small>
                                <strong>{{ $order->order_number }}</strong>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block">Nama Penerima Pesanan</small>
                                <strong>{{ $order->recipient_name }}</strong>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block">Nomor Telepon</small>
                                <strong>{{ $order->phone }}</strong>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block">Alamat Pengantaran</small>
                                <strong>{{ $order->delivery_address }}</strong>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block">Kecamatan</small>
                                <strong>{{ $order->kecamatan ?? '-' }}</strong>
                            </div>

                            <hr>

                            <h6 class="mb-3">Daftar Menu</h6>

                            @foreach ($order->orderItems as $item)
                                <div class="d-flex justify-content-between mb-2">
                                    <span>
                                        {{ $item->nama_menu }}
                                        <small class="text-muted">
                                            × {{ $item->quantity }}
                                        </small>
                                    </span>

                                    <span>
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach

                            <hr>

                            <div class="d-flex justify-content-between">
                                <strong>Total Pesanan</strong>
                                <strong class="text-primary">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </strong>
                            </div>

                            @if ($order->notes)
                                <div class="alert alert-light mt-3 mb-0">
                                    <strong>Catatan pelanggan:</strong>
                                    <p class="mb-0">{{ $order->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Form Bukti Pengantaran --}}
                <div class="col-xl-7 col-lg-7 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Form Bukti Pengantaran</h5>
                        </div>

                        <div class="card-body">
                            <form id="deliveryProofForm" action="{{ route('courier.orders.delivery-proof.store', $order) }}"
                                method="POST" enctype="multipart/form-data">
                                @csrf


                                {{-- Foto Bukti --}}
                                <div class="mb-4">
                                    <label class="form-label">
                                        Foto Bukti Pengantaran
                                        <span class="text-danger">*</span>
                                    </label>

                                    <div class="border rounded p-3 text-center">

                                        <div class="mb-3">
                                            <i class="fa fa-camera fa-3x text-primary"></i>
                                            <p class="mt-2 mb-0">
                                                Ambil foto menggunakan kamera atau pilih dari galeri.
                                            </p>
                                        </div>

                                        {{-- Input Kamera HP --}}
                                        <input type="file" id="cameraInput" accept="image/*" capture="environment"
                                            class="d-none">

                                        {{-- Input Galeri --}}
                                        <input type="file" id="galleryInput" accept="image/jpeg,image/png,image/webp"
                                            class="d-none">

                                        {{-- Input Foto untuk Laravel --}}
                                        <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp"
                                            class="d-none" required>

                                        {{-- Tombol --}}
                                        <div class="d-flex justify-content-center flex-wrap gap-2 mb-3">

                                            <button type="button" id="cameraButton" class="btn btn-primary">
                                                <i class="fa fa-camera me-1"></i>
                                                Ambil Foto
                                            </button>

                                            <button type="button" id="galleryButton" class="btn btn-outline-primary">
                                                <i class="fa fa-image me-1"></i>
                                                Pilih dari Galeri
                                            </button>

                                        </div>

                                        {{-- Preview --}}
                                        <div id="previewContainer" class="mt-4 d-none">

                                            <p class="fw-semibold mb-2">Pratinjau Foto</p>

                                            <img id="photoPreview" src="" alt="Preview foto bukti"
                                                class="img-fluid rounded border"
                                                style="max-height:300px; object-fit:contain;">

                                            <p id="photoName" class="small text-muted mt-2"></p>

                                            <button type="button" id="removePhoto"
                                                class="btn btn-sm btn-outline-danger mt-2">
                                                <i class="fa fa-trash me-1"></i>
                                                Ganti Foto
                                            </button>

                                        </div>

                                        {{-- Error --}}
                                        <div id="photoError" class="alert alert-danger mt-3 d-none mb-0"></div>

                                    </div>

                                    <small class="text-muted d-block mt-2">
                                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                                    </small>

                                    @error('photo')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror
                                </div>



                                {{-- Nama Penerima --}}
                                <div class="mb-3">
                                    <label for="recipient_name" class="form-label">
                                        Nama Orang yang Menerima
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" class="form-control @error('recipient_name') is-invalid @enderror"
                                        id="recipient_name" name="recipient_name"
                                        value="{{ old('recipient_name', $order->recipient_name) }}" maxlength="255" required
                                        placeholder="Masukkan nama penerima">

                                    @error('recipient_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Catatan --}}
                                <div class="mb-4">
                                    <label for="notes" class="form-label">
                                        Catatan Pengantaran
                                    </label>

                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes"
                                        name="notes" rows="4" maxlength="1000"
                                        placeholder="Contoh: Pesanan diterima langsung oleh pelanggan.">{{ old('notes') }}</textarea>

                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="alert alert-warning">
                                    <i class="fa fa-info-circle me-2"></i>
                                    Pastikan foto bukti dan nama penerima sudah benar.
                                    Setelah dikirim, status pesanan akan berubah menjadi selesai.
                                </div>

                                <div class="d-flex justify-content-between flex-wrap gap-2">
                                    <a href="{{ route('courier.dashboard') }}" class="btn btn-light">
                                        <i class="fa fa-arrow-left me-1"></i>
                                        Kembali
                                    </a>

                                    <button type="submit" class="btn btn-primary" id="submitButton">
                                        <i class="fa fa-check me-1"></i>
                                        Selesaikan Pengantaran
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Kamera dan Preview Foto --}}
    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const cameraInput = document.getElementById('cameraInput');
            const galleryInput = document.getElementById('galleryInput');
            const photoInput = document.getElementById('photo');

            const cameraButton = document.getElementById('cameraButton');
            const galleryButton = document.getElementById('galleryButton');
            const removeButton = document.getElementById('removePhoto');

            const previewContainer = document.getElementById('previewContainer');
            const photoPreview = document.getElementById('photoPreview');
            const photoName = document.getElementById('photoName');
            const photoError = document.getElementById('photoError');

            const form = document.getElementById('deliveryProofForm');
            const submitButton = document.getElementById('submitButton');

            let previewUrl = null;

            function showError(message) {
                photoError.textContent = message;
                photoError.classList.remove('d-none');
            }

            function clearError() {
                photoError.textContent = '';
                photoError.classList.add('d-none');
            }

            // Deteksi perangkat mobile.
            function isMobileDevice() {
                if (navigator.userAgentData) {
                    return navigator.userAgentData.mobile;
                }

                return /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent);
            }

            // Tampilkan foto pada preview dan input Laravel.
            function displayPhoto(file) {
                clearError();

                if (!file) return false;

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    showError('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                    return false;
                }

                if (file.size > 5 * 1024 * 1024) {
                    showError('Ukuran foto maksimal 5 MB.');
                    return false;
                }

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                }

                previewUrl = URL.createObjectURL(file);

                photoPreview.src = previewUrl;
                photoName.textContent = file.name;

                previewContainer.classList.remove('d-none');

                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                photoInput.files = dataTransfer.files;

                return true;
            }

            // Ambil foto langsung dari webcam laptop.
            async function captureLaptopCamera() {
                let stream = null;
                let video = null;

                try {
                    if (!navigator.mediaDevices ||
                        !navigator.mediaDevices.getUserMedia) {

                        throw new Error(
                            'Browser tidak mendukung kamera. Gunakan browser terbaru dan koneksi HTTPS.'
                        );
                    }

                    clearError();

                    cameraButton.disabled = true;
                    cameraButton.innerHTML =
                        '<i class="fa fa-spinner fa-spin me-1"></i> Membuka Kamera...';

                    // Meminta akses webcam.
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            width: { ideal: 1280 },
                            height: { ideal: 720 },
                            facingMode: 'user'
                        },
                        audio: false
                    });

                    // Video hanya dibuat sementara dan tidak ditampilkan.
                    video = document.createElement('video');
                    video.autoplay = true;
                    video.playsInline = true;
                    video.muted = true;
                    video.srcObject = stream;

                    await video.play();

                    // Tunggu sampai gambar webcam siap.
                    if (!video.videoWidth) {
                        await new Promise((resolve) => {
                            video.onloadedmetadata = resolve;
                        });
                    }

                    await new Promise(resolve => setTimeout(resolve, 500));

                    if (!video.videoWidth || !video.videoHeight) {
                        throw new Error('Webcam belum siap mengambil foto.');
                    }

                    // Ambil gambar menggunakan canvas.
                    const canvas = document.createElement('canvas');

                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;

                    const context = canvas.getContext('2d');

                    context.drawImage(
                        video,
                        0,
                        0,
                        canvas.width,
                        canvas.height
                    );

                    // Ubah hasil kamera menjadi file JPEG.
                    const blob = await new Promise(resolve => {
                        canvas.toBlob(resolve, 'image/jpeg', 0.85);
                    });

                    if (!blob) {
                        throw new Error('Gagal mengambil foto dari webcam.');
                    }

                    const file = new File(
                        [blob],
                        'bukti-pengantaran-' + Date.now() + '.jpg',
                        { type: 'image/jpeg' }
                    );

                    displayPhoto(file);

                } catch (error) {

                    console.error('Webcam error:', error);

                    let message = error.message ||
                        'Tidak dapat mengakses kamera laptop.';

                    if (error.name === 'NotAllowedError') {
                        message = 'Izin kamera ditolak. Izinkan akses kamera pada browser.';
                    } else if (error.name === 'NotFoundError') {
                        message = 'Webcam tidak ditemukan pada laptop.';
                    } else if (error.name === 'NotReadableError') {
                        message = 'Webcam sedang digunakan aplikasi lain.';
                    } else if (error.name === 'NotAllowedError') {
                        message = 'Browser tidak diizinkan mengakses kamera.';
                    }

                    showError(message);

                } finally {

                    // Kamera langsung dimatikan setelah pengambilan foto.
                    if (stream) {
                        stream.getTracks().forEach(track => track.stop());
                    }

                    if (video) {
                        video.srcObject = null;
                    }

                    cameraButton.disabled = false;
                    cameraButton.innerHTML =
                        '<i class="fa fa-camera me-1"></i> Ambil Foto';
                }
            }

            // Tombol Ambil Foto.
            cameraButton.addEventListener('click', function () {

                if (isMobileDevice()) {
                    // HP: gunakan kamera bawaan perangkat.
                    cameraInput.click();
                } else {
                    // Laptop: gunakan webcam tanpa tampilan video.
                    captureLaptopCamera();
                }

            });

            // Hasil foto dari kamera HP.
            cameraInput.addEventListener('change', function () {

                if (this.files.length > 0) {
                    displayPhoto(this.files[0]);
                }

                this.value = '';
            });

            // Pilih foto dari galeri atau File Explorer.
            galleryButton.addEventListener('click', function () {
                galleryInput.click();
            });

            galleryInput.addEventListener('change', function () {

                if (this.files.length > 0) {
                    displayPhoto(this.files[0]);
                }

                this.value = '';
            });

            // Hapus foto.
            removeButton.addEventListener('click', function () {

                photoInput.value = '';

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                photoPreview.src = '';
                photoName.textContent = '';

                previewContainer.classList.add('d-none');

                clearError();
            });

            // Validasi sebelum submit.
            form.addEventListener('submit', function (event) {

                if (!photoInput.files.length) {
                    event.preventDefault();
                    showError('Silakan ambil foto atau pilih foto dari perangkat.');
                    return;
                }

                submitButton.disabled = true;

                submitButton.innerHTML =
                    '<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan...';
            });

        });



    </script>
@endsection