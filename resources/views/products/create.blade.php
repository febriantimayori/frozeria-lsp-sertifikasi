@extends('layouts.app')

@section('content')

<h1 class="mb-4">Tambah Produk</h1>

<form action="{{ route('products.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="row g-3">

        <div class="col-12">
            <label class="form-label">Foto Barang</label>

            <label for="product-image"
                   id="product-image-label"
                   class="upload-area">
                <div class="upload-area__icon">
                    <i class="bi bi-image"></i>
                </div>
                <div class="upload-area__text">
                    Klik untuk memilih foto, atau seret file ke sini
                </div>
                <div class="upload-area__hint">
                    Format: JPG, PNG - Maks. 2 MB
                </div>
                <span class="btn btn-outline-secondary btn-sm upload-area__button">
                    Pilih Foto
                </span>
                <div class="upload-area__file-name" id="product-image-name">
                    Belum ada file
                </div>

                <div class="upload-area__preview mt-3">
                    <img id="preview-image"
                         src=""
                         class="product-image product-image--preview rounded d-none"
                         alt="Preview foto">
                </div>
            </label>

            <input id="product-image"
                   type="file"
                   name="image"
                   class="upload-area__input"
                   accept="image/png,image/jpeg">
        </div>

        <div class="col-md-6">
            <label class="form-label">Nama Barang</label>

            <input type="text"
                   name="name"
                   class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label">Kategori</label>

            <select name="category_id"
                    class="form-select">

                <option value="">
                    -- Pilih Kategori --
                </option>

                @foreach($categories as $category)

                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>

                @endforeach

            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Satuan</label>

            <input type="text"
                   name="unit"
                   class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Jumlah Stok</label>

            <input type="number"
                   name="stock"
                   class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Stok Minimum</label>

            <input type="number"
                   name="minimum_stock"
                   class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label">Harga Jual</label>

            <input type="number"
                   name="selling_price"
                   class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label">Harga Beli</label>

            <input type="number"
                   name="purchase_price"
                   class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label">Berat / Ukuran</label>

            <input type="text"
                   name="weight_size"
                   class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label">Lokasi Simpan</label>

            <input type="text"
                   name="storage_location"
                   class="form-control">
        </div>

        <div class="col-12">
            <label class="form-label">Deskripsi</label>

            <textarea name="description"
                      rows="4"
                      class="form-control"></textarea>
        </div>

        <div class="col-12">
            <button type="submit"
                    class="btn btn-primary">
                Simpan
            </button>
        </div>

    </div>

</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('product-image');
        const label = document.getElementById('product-image-label');
        const fileName = document.getElementById('product-image-name');

        if (!input || !label || !fileName) {
            return;
        }

        const preview = document.getElementById('preview-image');

        if (input.files && input.files[0]) {

            fileName.textContent = input.files[0].name;

            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };

            reader.readAsDataURL(input.files[0]);

        } else {

            fileName.textContent = 'Belum ada file';

            preview.classList.add('d-none');
        }

        input.addEventListener('change', updateFileName);

        ['dragenter', 'dragover'].forEach((eventName) => {
            label.addEventListener(eventName, (event) => {
                event.preventDefault();
                label.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach((eventName) => {
            label.addEventListener(eventName, (event) => {
                event.preventDefault();
                label.classList.remove('is-dragover');
            });
        });

        label.addEventListener('drop', (event) => {
            if (!event.dataTransfer || !event.dataTransfer.files.length) {
                return;
            }

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(event.dataTransfer.files[0]);
            input.files = dataTransfer.files;
            updateFileName();
        });
    });
</script>

@endsection