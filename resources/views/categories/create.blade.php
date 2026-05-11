@extends('layouts.app')

@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('categories.index') }}"
       class="btn btn-sm btn-reset btn-icon"
       title="Kembali"
       aria-label="Kembali">
        <i data-lucide="arrow-left"></i>
    </a>

    <div>
        <h3 class="fw-bold mb-1 text-dark">Tambah Kategori</h3>
        <small class="text-muted">Lengkapi data kategori</small>
    </div>
</div>

<div class="form-card form-card--compact">
    <form action="{{ route('categories.store') }}"
          method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>

            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}"
                   required>

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>

            <textarea name="description"
                      class="form-control"
                      rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('categories.index') }}" class="btn btn-reset">
                Batal
            </a>

            <button type="submit"
                    class="btn btn-accent btn-no-hover">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

@endsection