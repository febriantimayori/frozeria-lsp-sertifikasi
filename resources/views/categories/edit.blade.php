@extends('layouts.app')

@section('content')

<h1 class="mb-4">Edit Kategori</h1>

<form action="{{ route('categories.update', $category->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>

        <input type="text"
               name="name"
               value="{{ $category->name }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>

        <textarea name="description"
                  class="form-control"
                  rows="4">{{ $category->description }}</textarea>
    </div>

    <button type="submit"
            class="btn btn-primary">
        Update
    </button>

</form>

@endsection