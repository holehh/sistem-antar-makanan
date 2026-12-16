@extends('kurir.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="mb-1">Laporan Kendala Pengantaran</h3>
                    <p class="text-muted">
                        Laporkan kendala yang terjadi selama proses pengantaran pesanan.
                    </p>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-8 col-lg-10">

                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                Pesanan {{ $order->order_number }}
                            </h4>
                        </div>

                        <div class="card-body">

                            <div class="mb-4">
                                <h5 class="mb-2">Informasi Penerima</h5>

                                <p class="mb-1">
                                    <strong>Nama:</strong>
                                    {{ $order->recipient_name }}
                                </p>

                                <p class="mb-1">
                                    <strong>Telepon:</strong>
                                    {{ $order->phone }}
                                </p>

                                <p class="mb-0">
                                    <strong>Alamat:</strong>
                                    {{ $order->delivery_address }}
                                </p>
                            </div>

                            <hr>

                            <form action="{{ route('courier.orders.issue.store', $order->id) }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="reason" class="form-label">
                                        Alasan Kendala
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="reason" id="reason"
                                        class="form-control @error('reason') is-invalid @enderror" required>
                                        <option value="">-- Pilih alasan kendala --</option>

                                        <option value="customer_unavailable"
                                            @selected(old('reason') === 'customer_unavailable')>
                                            Pelanggan tidak berada di lokasi
                                        </option>

                                        <option value="address_not_found" @selected(old('reason') === 'address_not_found')>
                                            Alamat tidak ditemukan
                                        </option>

                                        <option value="customer_unreachable"
                                            @selected(old('reason') === 'customer_unreachable')>
                                            Pelanggan tidak dapat dihubungi
                                        </option>

                                        <option value="vehicle_problem" @selected(old('reason') === 'vehicle_problem')>
                                            Kendala kendaraan
                                        </option>

                                        <option value="other" @selected(old('reason') === 'other')>
                                            Kendala lainnya
                                        </option>
                                    </select>

                                    @error('reason')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="description" class="form-label">
                                        Keterangan Tambahan
                                    </label>

                                    <textarea name="description" id="description" rows="4" maxlength="1000"
                                        class="form-control @error('description') is-invalid @enderror"
                                        placeholder="Jelaskan kendala yang terjadi...">{{ old('description') }}</textarea>

                                    @error('description')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="alert alert-warning">
                                    <strong>Perhatian:</strong>
                                    Setelah laporan dikirim, status pesanan akan berubah menjadi
                                    <strong>delivery_failed</strong> dan admin akan menerima laporan
                                    untuk ditindaklanjuti.
                                </div>

                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('courier.dashboard') }}" class="btn btn-light">
                                        Kembali
                                    </a>

                                    <button type="submit" class="btn btn-danger">
                                        Kirim Laporan
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection