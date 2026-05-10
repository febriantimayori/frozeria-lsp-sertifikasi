@extends('layouts.app')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="mb-0">Daftar Kategori</h1>

    <a href="{{ route('categories.create') }}"
       class="btn btn-primary">
        Tambah Kategori
    </a>
</div>

<form id="category-search-form"
            class="row g-2 align-items-center mb-3"
      method="GET"
      action="{{ route('categories.index') }}">
    <div class="col-sm-8 col-md-6 col-lg-4">
                <input id="category-search-input"
                             type="search"
               name="search"
               value="{{ $search ?? '' }}"
               class="form-control"
                             placeholder="Cari kategori"
                             autocomplete="off">
    </div>

    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">
            Cari
        </button>
    </div>

    @if(!empty($search))
        <div class="col-auto">
            <a href="{{ route('categories.index') }}"
               class="btn btn-outline-danger">
                Reset
            </a>
        </div>
    @endif
</form>

@if(!empty($search))
    <p class="text-muted">
        Hasil pencarian untuk "{{ $search }}"
    </p>
@endif

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('category-search-form');
        const input = document.getElementById('category-search-input');
        let timerId = null;

        if (!form || !input) {
            return;
        }

        input.addEventListener('input', () => {
            if (timerId) {
                clearTimeout(timerId);
            }

            timerId = setTimeout(() => {
                form.submit();
            }, 400);
        });
    });
</script>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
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
            <td>{{ $category->name }}</td>

            <td>
                {{ $category->products_count }} barang
            </td>

            <td>
                {{ $category->created_at->format('j M Y') }}
            </td>

            <td>

                <a href="{{ route('categories.edit', $category->id) }}"
                   class="btn btn-sm btn-primary">
                    Edit
                </a>

                <form action="{{ route('categories.destroy', $category->id) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-sm btn-danger">
                        Hapus
                    </button>

                </form>

            </td>
        </tr>

        @empty

        <tr>
            <td colspan="4" class="text-center">
                Data kategori kosong
            </td>
        </tr>

        @endforelse
    </tbody>
</table>

<p class="mt-3 text-muted">
    {{ $categories->count() }} kategori terdaftar
</p>

@endsection