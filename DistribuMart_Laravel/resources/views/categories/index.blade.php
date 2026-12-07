
@extends('layouts.admin')

@section('title', 'Kategori Produk')
@section('page-heading', 'Kategori Produk')

@section('content')

<div class="page-head">
    <div>
        <h1>Kategori Produk</h1>
        <p>Kelola kategori produk DistribuMart.</p>
    </div>

    <div class="actions">
    <a href="{{ route('categories.report') }}"
       class="btn"
       target="_blank">
        Cetak Report PDF
    </a>

    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        + Tambah Kategori
    </a>
</div>
</div>

<section class="card">

    <form class="toolbar" method="GET"
          action="{{ route('categories.index') }}">

        <div class="search">
            <input
                class="input"
                type="search"
                name="q"
                placeholder="Cari nama kategori..."
                value="{{ $q ?? '' }}"
            >
        </div>

        <button class="btn" type="submit">
            Cari
        </button>

        <a href="{{ route('categories.index') }}" class="btn">
            Reset
        </a>

    </form>

    <div class="card-b">
        <p>
            Total kategori ditemukan:
            <b>{{ $categories->total() }}</b>
        </p>
    </div>

    <div class="tbl-wrap">
        <table class="tbl">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr>
                        <td class="id">
                            {{ $category->id_kategori }}
                        </td>

                        <td>
                            <b>{{ $category->nama_kategori }}</b>
                        </td>

                        <td>
                            {{ $category->deskripsi ?: '-' }}
                        </td>

                        <td>
                            <div class="row-actions">

                                <a
                                    href="{{ route('categories.edit', $category->id_kategori) }}"
                                    class="btn btn-sm"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('categories.destroy', $category->id_kategori) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger"
                                    >
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4">
                            Data kategori tidak ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
        <div class="pager">
            <div>
                Menampilkan {{ $categories->firstItem() }}
                sampai {{ $categories->lastItem() }}
                dari {{ $categories->total() }} kategori
            </div>

            <div class="pager-n">
                {{ $categories->links() }}
            </div>
        </div>
    @endif

</section>

@endsection
