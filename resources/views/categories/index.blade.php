@extends('layouts.app')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1 text-dark">Daftar Kategori</h3>
            <small class="text-muted">
                Kelola kategori frozen food inventory
            </small>
        </div>

        <a href="{{ route('categories.create') }}" class="btn btn-accent">
            Tambah Kategori
        </a>

    </div>

    <form id="category-search-form" class="row g-3 align-items-center mb-4" method="GET"
        action="{{ route('categories.index') }}">

        <div class="col-12">

            <div class="input-group category-search-group">

                <input
                    id="category-search-input"
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="Cari kategori..."
                    autocomplete="off">

                <a href="{{ route('categories.index') }}" class="btn btn-reset">
                    Reset
                </a>

            </div>

        </div>

    </form>

    @if(!empty($search))

        <p class="text-muted mb-4">
            Hasil pencarian untuk
            <strong>"{{ $search }}"</strong>
        </p>

    @endif

    <div class="table-wrapper">

        <table class="table modern-table align-middle">

            <thead>

                <tr>
                    <th>Nama Kategori</th>
                    <th>Jumlah Barang</th>
                    <th>Dibuat</th>
                    <th width="180">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr>

                        <td class="fw-semibold category-name">
                            {{ $category->name }}
                        </td>

                        <td>

                            <span class="badge-category">
                                {{ $category->products_count }} barang
                            </span>

                        </td>

                        <td>
                            {{ $category->created_at->format('j M Y') }}
                        </td>

                        <td>

                            <div class="table-actions">

                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-warning">

                                    <i data-lucide="pencil"></i>

                                </a>

                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteCategoryModal{{ $category->id }}">
                                    <i data-lucide="trash-2"></i>
                                </button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center py-5 text-muted">

                            Belum ada data kategori

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @foreach($categories as $category)

        <div class="modal fade" id="deleteCategoryModal{{ $category->id }}" tabindex="-1">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content confirm-modal">

                    <div class="confirm-modal__body">
                        <div class="confirm-modal__icon">
                            <i data-lucide="alert-triangle"></i>
                        </div>
                        <div class="confirm-modal__content">
                            <h5 class="confirm-modal__title">Hapus kategori?</h5>
                            <p class="confirm-modal__text">
                                Kategori <strong>{{ $category->name }}</strong> akan dihapus.
                                Barang terkait akan menjadi tanpa kategori.
                            </p>
                        </div>
                    </div>

                    <div class="confirm-modal__footer">
                        <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">
                            Batal
                        </button>

                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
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

    <p class="mt-3 text-muted">
        {{ $categories->count() }} kategori terdaftar
    </p>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const form = document.getElementById('category-search-form');
            const input = document.getElementById('category-search-input');

            let timerId = null;

            if (!form || !input) {
                return;
            }

            input.addEventListener('input', () => {

                clearTimeout(timerId);

                timerId = setTimeout(() => {
                    form.submit();
                }, 400);

            });

        });
    </script>

@endsection