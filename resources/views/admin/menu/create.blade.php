@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Judul Halaman --}}
            <div class="page-titles">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.menu.index') }}">Menu</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Tambah Menu
                    </li>
                </ol>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Tambah Menu Makanan</h4>
                        </div>

                        <div class="card-body">

                            <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Nama Menu</label>
                                    <input type="text" name="nama_menu" class="form-control" value="{{ old('nama_menu') }}"
                                        required>
                                    @error('nama_menu')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kategori Menu</label>
                                    <select name="kategori" class="form-control" required>
                                        <option value="">-- Pilih Kategori --</option>

                                        <option value="Pizza" {{ old('kategori') == 'Pizza' ? 'selected' : '' }}>
                                            Pizza
                                        </option>

                                        <option value="Pasta" {{ old('kategori') == 'Pasta' ? 'selected' : '' }}>
                                            Pasta
                                        </option>

                                        <option value="Minuman" {{ old('kategori') == 'Minuman' ? 'selected' : '' }}>
                                            Minuman
                                        </option>

                                        <option value="Paket" {{ old('kategori') == 'Paket' ? 'selected' : '' }}>
                                            Paket
                                        </option>
                                    </select>

                                    @error('kategori')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Harga Menu</label>
                                    <input type="number" name="harga" class="form-control" value="{{ old('harga') }}"
                                        min="0" required>
                                    @error('harga')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Deskripsi Menu</label>
                                    <textarea name="deskripsi" class="form-control"
                                        rows="4">{{ old('deskripsi') }}</textarea>
                                    @error('deskripsi')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Gambar Menu</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                    @error('gambar')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.menu.index') }}" class="btn btn-light">
                                        Batal
                                    </a>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save me-2"></i>
                                        Simpan Menu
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