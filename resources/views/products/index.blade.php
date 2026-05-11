@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Dashboard</h3>
            <small class="text-muted">Kelola stok frozen food dengan mudah</small>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-accent">Tambah Barang</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <small>Total Barang</small>
                    <h2>{{ $totalProducts }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <small>Total Kategori</small>
                    <h2>{{ $totalCategories }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <small>Stok Menipis</small>
                    <h2 class="stat-warning">{{ $lowStock }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <small>Stok Habis</small>
                    <h2 class="stat-danger">{{ $outOfStock }}</h2>
                </div>
            </div>
        </div>
    </div>

    <form id="product-search-form" method="GET" action="{{ route('products.index') }}"
        class="row g-3 align-items-center mb-4">
        <div class="col-md-9">
            <div class="input-group">
                <input id="product-search-input" type="search" name="search" class="form-control"
                    placeholder="Cari nama barang..." value="{{ request('search') }}">
                <a href="{{ route('products.index') }}" class="btn btn-reset">Reset</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dropdown w-100">
                <input type="hidden" name="category" id="category-hidden" value="{{ request('category') }}">

                <button class="btn dropdown-toggle custom-dropdown-toggle w-100 text-start" type="button"
                    id="categoryDropdown" data-bs-toggle="dropdown">
                    Semua kategori
                </button>

                <ul class="dropdown-menu w-100 custom-dropdown-menu">

                    <li>
                        <button type="button" class="dropdown-item custom-dropdown-item" data-category-item data-value="">
                            Semua kategori
                        </button>
                    </li>

                    @foreach($categories as $category)

                        <li>
                            <button type="button" class="dropdown-item custom-dropdown-item" data-category-item
                                data-value="{{ $category->id }}">
                                {{ $category->name }}
                            </button>
                        </li>

                    @endforeach

                </ul>
            </div>
        </div>
    </form>

    <div class="table-wrapper">

        <table class="table modern-table align-middle">

            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Harga</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>

                        <td width="90">

                            @if($product->image)

                                <img src="{{ asset('storage/' . $product->image) }}" class="product-image--thumb">

                            @else

                                <span class="text-muted small">
                                    Tidak ada foto
                                </span>

                            @endif

                        </td>

                        <td class="fw-semibold">
                            {{ $product->name }}

                            @if($product->description)
                                <div class="product-description text-muted">
                                    {{ \Illuminate\Support\Str::limit($product->description, 70) }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <span class="badge-category">
                                {{ $product->category?->name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            @php
                                $stockValue = $product->stock;
                                $stockClass = $stockValue <= 0 ? 'is-danger' : ($stockValue < 20 ? 'is-warning' : '');
                            @endphp

                            <span class="badge-stock {{ $stockClass }}">
                                {{ $stockValue }}
                            </span>
                        </td>

                        <td>
                            {{ $product->unit }}
                        </td>

                        <td>
                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                        </td>

                        <td>

                            <div class="table-actions">

                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-info">
                                    <i data-lucide="eye"></i>
                                </a>

                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">
                                    <i data-lucide="pencil"></i>
                                </a>

                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $product->id }}">
                                    <i data-lucide="trash-2"></i>
                                </button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Belum ada data produk
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 gap-2">
        <small class="text-muted">
            @if($products->count())
                Menampilkan {{ $products->firstItem() }}-{{ $products->lastItem() }} dari {{ $products->total() }} barang
            @else
                Menampilkan 0 barang
            @endif
        </small>

        <div>
            {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>

    @foreach($products as $product)

        <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1">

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
                        <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">
                            Batal
                        </button>

                        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-ghost-danger">
                                Ya, Hapus
                            </button>
                        </form>
                    </div>

                </div>

            </div>

        </div>

    @endforeach

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('product-search-form');
            const input = document.getElementById('product-search-input');
            const dropdownButton = document.getElementById('categoryDropdown');
            const hiddenInput = document.getElementById('category-hidden');
            const dropdownItems = document.querySelectorAll('[data-category-item]');
            let timerId = null;

            const setSelectedItem = (value) => {
                dropdownItems.forEach((item) => {
                    item.classList.toggle('is-selected', item.dataset.value === value);
                });
            };

            const syncSelection = (value) => {
                const selectedItem = Array.from(dropdownItems).find((item) => item.dataset.value === value);

                if (selectedItem) {
                    dropdownButton.textContent = selectedItem.textContent.trim();
                    setSelectedItem(value);
                }
            };

            if (input) {
                input.addEventListener('input', () => {
                    clearTimeout(timerId);
                    timerId = setTimeout(() => {
                        form.submit();
                    }, 350);
                });
            }

            if (dropdownButton && hiddenInput && dropdownItems.length) {
                syncSelection(hiddenInput.value ?? '');

                dropdownItems.forEach((item) => {
                    item.addEventListener('click', () => {
                        hiddenInput.value = item.dataset.value;
                        syncSelection(item.dataset.value);
                        form.submit();
                    });
                });
            }
        });
    </script>
@endsection