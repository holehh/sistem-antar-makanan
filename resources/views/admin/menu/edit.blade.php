@extends('admin.layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            {{-- Judul halaman --}}
            <div class="page-titles">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.menu.index') }}">Menu</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Edit Menu
                    </li>
                </ol>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card">

                        <div class="card-header">
                            <h4 class="card-title">Edit Menu Makanan</h4>
                        </div>

                        <div class="card-body">

                            <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST"
                                enctype="multipart/form-data">

                                @csrf
                                @method('PUT')

                                {{-- Nama Menu --}}
                                <div class="mb-3">
                                    <label class="form-label">Nama Menu</label>
                                    <input type="text" name="nama_menu" class="form-control"
                                        value="{{ old('nama_menu', $menu->nama_menu) }}" placeholder="Masukkan nama menu"
                                        required>

                                    @error('nama_menu')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Kategori --}}
                                <div class="mb-3">
                                    <label class="form-label">Kategori Menu</label>
                                    <select name="kategori" class="form-control" required>
                                        <option value="">-- Pilih Kategori --</option>

                                        <option value="Pizza" {{ old('kategori', $menu->kategori) == 'Pizza' ? 'selected' : '' }}>
                                            Pizza
                                        </option>

                                        <option value="Pasta" {{ old('kategori', $menu->kategori) == 'Pasta' ? 'selected' : '' }}>
                                            Pasta
                                        </option>

                                        <option value="Minuman" {{ old('kategori', $menu->kategori) == 'Minuman' ? 'selected' : '' }}>
                                            Minuman
                                        </option>

                                        <option value="Paket" {{ old('kategori', $menu->kategori) == 'Paket' ? 'selected' : '' }}>
                                            Paket
                                        </option>
                                    </select>

                                    @error('kategori')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Harga --}}
                                <div class="mb-3">
                                    <label class="form-label">Harga Menu</label>
                                    <input type="number" name="harga" class="form-control"
                                        value="{{ old('harga', $menu->harga) }}" min="0" placeholder="Masukkan harga"
                                        required>

                                    @error('harga')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Deskripsi --}}
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi Menu</label>
                                    <textarea name="deskripsi" class="form-control" rows="4"
                                        placeholder="Masukkan deskripsi menu">{{ old('deskripsi', $menu->deskripsi) }}</textarea>

                                    @error('deskripsi')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Gambar Lama --}}
                                <div class="mb-3">
                                    <label class="form-label">Gambar Saat Ini</label>
                                    <div>
                                        @if ($menu->gambar)
                                            <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}"
                                                style="width: 150px; height: 120px; object-fit: cover; border-radius: 8px;">
                                        @else
                                            <p class="text-muted">Belum ada gambar.</p>
                                        @endif
                                    </div>
                                </div>

                                {{-- Gambar Baru --}}
                                <div class="mb-3">
                                    <label class="form-label">Ganti Gambar Menu</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*">

                                    <small class="text-muted">
                                        Kosongkan jika tidak ingin mengganti gambar.
                                    </small>

                                    @error('gambar')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Tombol --}}
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.menu.index') }}" class="btn btn-light">
                                        Batal
                                    </a>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save me-2"></i>
                                        Update Menu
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