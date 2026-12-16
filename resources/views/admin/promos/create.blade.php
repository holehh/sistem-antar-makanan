@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="mb-4">
                <h3 class="mb-1">Tambah Banner Promo</h3>
                <p class="text-muted">
                    Tambahkan gambar banner promosi yang akan ditampilkan pada halaman website.
                </p>
            </div>

            {{-- Validasi Error --}}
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

            <div class="card">
                <div class="card-body">

                    <form action="{{ route('admin.promos.store') }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        {{-- Informasi Banner --}}
                        <h5 class="mb-3">Informasi Banner</h5>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Judul Banner *</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                    placeholder="Contoh: Promo Spesial Akhir Tahun" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Urutan Tampilan</label>
                                <input type="number" name="sort_order" class="form-control"
                                    value="{{ old('sort_order', 0) }}" min="0">
                                <small class="text-muted">
                                    Angka lebih kecil ditampilkan lebih dahulu.
                                </small>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3"
                                    placeholder="Deskripsi singkat banner (opsional)">{{ old('description') }}</textarea>
                            </div>

                        </div>

                        <hr class="my-4">

                        {{-- Gambar --}}
                        <h5 class="mb-3">Gambar Banner</h5>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">
                                    Gambar Banner / Background *
                                </label>

                                <input type="file" name="background_image" class="form-control"
                                    accept="image/jpeg,image/png,image/webp" required>

                                <small class="text-muted">
                                    Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                                </small>
                            </div>

                        </div>

                        <hr class="my-4">

                        {{-- Pengaturan Tampilan --}}
                        <h5 class="mb-3">Pengaturan Tampilan</h5>

                        <div class="row g-3">

                            <div class="col-12">
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" value="1" class="form-check-input"
                                        id="is_active" @checked(old('is_active', true))>

                                    <label class="form-check-label" for="is_active">
                                        Aktifkan banner
                                    </label>
                                </div>
                            </div>

                        </div>

                        <hr class="my-4">

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.promos.index') }}" class="btn btn-light">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save me-2"></i>
                                Simpan Banner
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
@endsection