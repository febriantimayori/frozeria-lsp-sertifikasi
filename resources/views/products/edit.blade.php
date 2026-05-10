@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('products.index') }}"
           class="btn btn-sm btn-outline-secondary"
           title="Kembali"
           aria-label="Kembali">
            <i class="bi bi-arrow-left"></i>
        </a>

        <h1 class="mb-0">Edit Produk</h1>
    </div>

</div>

<form action="{{ route('products.update', $product->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="row g-3">

        <div class="col-12">
            <label class="form-label">Foto Barang</label>

            @if($product->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="Foto {{ $product->name }}"
                        class="product-image product-image--preview rounded border">
                </div>
            @endif

            <input type="file"
                   name="image"
                   class="form-control">
            <small class="text-muted">
                Biarkan kosong jika tidak diganti.
            </small>
        </div>

        <div class="col-md-6">
            <label class="form-label">Nama Barang</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $product->name) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Kategori</label>

            <select name="category_id"
                    class="form-select">

                <option value="">
                    -- Pilih Kategori --
                </option>

                @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>

                    {{ $category->name }}

                </option>

                @endforeach

            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Satuan</label>

            <input type="text"
                   name="unit"
                   class="form-control"
                   value="{{ old('unit', $product->unit) }}">
        </div>

        <div class="col-md-4">
            <label class="form-label">Jumlah Stok</label>

            <input type="number"
                   name="stock"
                   class="form-control"
                   value="{{ old('stock', $product->stock) }}">
        </div>

        <div class="col-md-4">
            <label class="form-label">Stok Minimum</label>

            <input type="number"
                   name="minimum_stock"
                   class="form-control"
                   value="{{ old('minimum_stock', $product->minimum_stock) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Harga Jual</label>

            <input type="number"
                   name="selling_price"
                   class="form-control"
                   value="{{ old('selling_price', $product->selling_price) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Harga Beli</label>

            <input type="number"
                   name="purchase_price"
                   class="form-control"
                   value="{{ old('purchase_price', $product->purchase_price) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Berat / Ukuran</label>

            <input type="text"
                   name="weight_size"
                   class="form-control"
                   value="{{ old('weight_size', $product->weight_size) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Lokasi Simpan</label>

            <input type="text"
                   name="storage_location"
                   class="form-control"
                   value="{{ old('storage_location', $product->storage_location) }}">
        </div>

        <div class="col-12">
            <label class="form-label">Deskripsi</label>

            <textarea name="description"
                      rows="4"
                      class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

    </div>

    <button type="submit"
            class="btn btn-primary">
        Simpan Perubahan
    </button>

</form>

@endsection
