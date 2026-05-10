@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <!-- <h1>Daftar Produk</h1> -->

    <a href="{{ route('products.create') }}"
       class="btn btn-mustard">
        + Tambah Barang
    </a>

</div><div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <small>Total barang</small>
                <h2>{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-card shadow-sm">
            <div class="card-body">
                <small>Total kategori</small>
                <h2>{{ $totalCategories }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <small>Stok menipis</small>
                <h2>{{ $lowStock }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <small>Stok habis</small>
                <h2>{{ $outOfStock }}</h2>
            </div>
        </div>
    </div>

</div>

<form method="GET"
      action="{{ route('products.index') }}"
      class="row mb-3">

    <div class="col-md-9">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Cari nama barang..."
               value="{{ request('search') }}">

    </div>

    <div class="col-md-3">

        <select name="category"
                class="form-select"
                onchange="this.form.submit()">

            <option value="">
                Semua kategori
            </option>

            @foreach($categories as $category)

            <option value="{{ $category->id }}"
                {{ request('category') == $category->id ? 'selected' : '' }}>

                {{ $category->name }}

            </option>

            @endforeach

        </select>

    </div>

</form>

<table class="table table-bordered">

    <thead class="table-light">
        <tr>
            <th>Foto</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Harga Jual</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>

        @forelse($products as $product)

        <tr>

            <td width="100">

                @if($product->image)

                <img src="{{ asset('storage/' . $product->image) }}"
                     class="product-image product-image--thumb img-thumbnail">

                @else

                <span class="text-muted">
                    Tidak ada foto
                </span>

                @endif

            </td>

            <td>{{ $product->name }}</td>

            <td>
                <span class="badge rounded-pill badge-category">
                    {{ $product->category->name }}
                </span>
            </td>

            <td>
                {{ $product->stock }}{{ $product->unit ? ' ' . $product->unit : '' }}
            </td>

            <td>
                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
            </td>

            <td>

                <a href="{{ route('products.show', $product->id) }}"
                   class="btn btn-sm btn-outline-info"
                   title="Detail"
                   aria-label="Detail">
                    <i class="bi bi-eye"></i>
                </a>

                     <a href="{{ route('products.edit', $product->id) }}"
                   class="btn btn-sm btn-outline-primary"
                   title="Edit"
                   aria-label="Edit">
                    <i class="bi bi-pencil-square"></i>
                </a>

                <button type="button"
                        class="btn btn-sm btn-outline-danger"
                        title="Hapus"
                        aria-label="Hapus"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteModal{{ $product->id }}">

                    <i class="bi bi-trash"></i>

                </button>

            </td>

        </tr>

        @empty

        <tr>
            <td colspan="6" class="text-center">
                Data produk kosong
            </td>
        </tr>

        @endforelse

    </tbody>

</table>

@foreach($products as $product)
    <div class="modal fade"
         id="deleteModal{{ $product->id }}"
         tabindex="-1"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title text-danger">
                        Hapus barang?
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <p>
                        Data <strong>{{ $product->name }}</strong>
                        akan dihapus secara permanen dari sistem.
                        Tindakan ini tidak dapat dibatalkan.
                    </p>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Batal

                    </button>

                    <form action="{{ route('products.destroy', $product->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger">

                            Ya, Hapus

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>
@endforeach

@endsection