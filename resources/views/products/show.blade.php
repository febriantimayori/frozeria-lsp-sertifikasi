@extends('layouts.app')

@section('content')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('products.index') }}"
           class="btn btn-sm btn-reset btn-icon"
           title="Kembali"
           aria-label="Kembali">
            <i data-lucide="arrow-left"></i>
        </a>

        <div>
            <h3 class="fw-bold mb-1 text-dark">Detail Barang</h3>
            <small class="text-muted">Informasi lengkap barang</small>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('products.edit', $product->id) }}"
           class="btn btn-warning">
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

<div class="form-card">

    <div class="card-body">

        <div class="row">

            <div class="col-md-4 d-flex align-items-center justify-content-center">

                @if($product->image)

                 <img src="{{ asset('storage/' . $product->image) }}"
                     class="product-image product-image--detail">

                @else

                 <div class="empty-photo">
                    Tidak ada foto
                </div>

                @endif

            </div>

            <div class="col-md-8">

                <table class="table detail-table">

                    <tr>
                        <th width="220">Nama Barang</th>
                        <td>{{ $product->name }}</td>
                    </tr>

                    <tr>
                        <th>Kategori</th>
                        <td>
                            <span class="badge-category">
                                {{ $product->category?->name ?? '-' }}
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

        <div class="modal-content confirm-modal">

            <div class="confirm-modal__body">
                <div class="confirm-modal__icon">
                    <i data-lucide="alert-triangle"></i>
                </div>
                <div class="confirm-modal__content">
                    <h5 class="confirm-modal__title">Hapus barang?</h5>
                    <p class="confirm-modal__text">
                        Data <strong>{{ $product->name }}</strong> akan dihapus secara permanen dari sistem.
                        Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <div class="confirm-modal__footer">
                <button type="button"
                        class="btn btn-ghost"
                        data-bs-dismiss="modal">
                    Batal
                </button>

                <form action="{{ route('products.destroy', $product->id) }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-ghost-danger">
                        Ya, Hapus
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection