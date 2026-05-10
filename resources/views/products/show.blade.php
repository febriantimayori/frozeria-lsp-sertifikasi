@extends('layouts.app')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('products.index') }}"
           class="btn btn-sm btn-outline-secondary"
           title="Kembali"
           aria-label="Kembali">
            <i class="bi bi-arrow-left"></i>
        </a>

        <h1 class="mb-0">Detail Produk</h1>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('products.edit', $product->id) }}"
           class="btn btn-primary">
            Edit
        </a>

        <button type="button"
                class="btn btn-danger"
                data-bs-toggle="modal"
                data-bs-target="#deleteProductModal">
            Hapus
        </button>
    </div>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <div class="row">

            <div class="col-md-4 d-flex align-items-center justify-content-center">

                @if($product->image)

                <img src="{{ asset('storage/' . $product->image) }}"
                     class="product-image product-image--detail rounded border">

                @else

                <div class="border rounded p-5 text-muted">
                    Tidak ada foto
                </div>

                @endif

            </div>

            <div class="col-md-8">

                <table class="table">

                    <tr>
                        <th width="220">Nama Barang</th>
                        <td>{{ $product->name }}</td>
                    </tr>

                    <tr>
                        <th>Kategori</th>
                        <td>
                            <span class="badge rounded-pill bg-primary">
                                {{ $product->category->name }}
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Jumlah Stok</th>
                        <td>
                            {{ $product->stock }}{{ $product->unit ? ' ' . $product->unit : '' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Stok Minimum</th>
                        <td>
                            {{ $product->minimum_stock }}{{ $product->unit ? ' ' . $product->unit : '' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Harga Jual</th>
                        <td>
                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Harga Beli</th>
                        <td>
                            Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Berat / Ukuran</th>
                        <td>{{ $product->weight_size }}</td>
                    </tr>

                    <tr>
                        <th>Lokasi Simpan</th>
                        <td>{{ $product->storage_location }}</td>
                    </tr>

                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $product->description }}</td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

<div class="modal fade"
     id="deleteProductModal"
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

@endsection