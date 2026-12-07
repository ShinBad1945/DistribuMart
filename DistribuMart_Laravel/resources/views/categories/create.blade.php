
@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page-heading', 'Tambah Kategori')

@section('content')

<div class="page-head">
    <div>
        <h1>Tambah Kategori</h1>
        <p>Tambahkan kategori produk baru ke DistribuMart.</p>
    </div>
</div>

<section class="card">
    <div class="card-h">
        <b>Form Kategori Produk</b>
    </div>

    <div class="card-b">

        @if ($errors->any())
            <div class="flash err">
                <b>Terjadi kesalahan:</b>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input
                        type="text"
                        id="nama_kategori"
                        name="nama_kategori"
                        class="input"
                        value="{{ old('nama_kategori') }}"
                        placeholder="Contoh: Minuman"
                        required
                    >
                    @error('nama_kategori')
                        <small class="err-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        class="input"
                        rows="4"
                        placeholder="Masukkan deskripsi kategori..."
                    >{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <small class="err-text">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Kategori
                </button>

                <a href="{{ route('categories.index') }}" class="btn">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</section>

@endsection
