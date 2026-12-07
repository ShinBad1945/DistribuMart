
@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-heading', 'Edit Kategori')

@section('content')

<div class="page-head">
    <div>
        <h1>Edit Kategori</h1>
        <p>Perbarui informasi kategori produk DistribuMart.</p>
    </div>
</div>

<section class="card">
    <div class="card-h">
        <b>Form Edit Kategori Produk</b>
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

        <form action="{{ route('categories.update', $category->id_kategori) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input
                        type="text"
                        id="nama_kategori"
                        name="nama_kategori"
                        class="input"
                        value="{{ old('nama_kategori', $category->nama_kategori) }}"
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
                    >{{ old('deskripsi', $category->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <small class="err-text">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Update Kategori
                </button>

                <a href="{{ route('categories.index') }}" class="btn">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</section>

@endsection
