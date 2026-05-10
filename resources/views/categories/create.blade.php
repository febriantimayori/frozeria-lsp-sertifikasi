@extends('layouts.app')

@section('content')

<h1 class="mb-4">Tambah Kategori</h1>

<form action="{{ route('categories.store') }}"
      method="POST">

    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>

        <input type="text"
               name="name"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>

        <textarea name="description"
                  class="form-control"
                  rows="4"></textarea>
    </div>

    <button type="submit"
            class="btn btn-primary">
        Simpan
    </button>

</form>

@endsection