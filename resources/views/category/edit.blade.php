@extends('layouts.app', ['title' => 'Edit Kategori'])

@section('content')

<h2>Edit Kategori</h2>

<a href="{{ route('category.index') }}" class="btn btn-dark mb-3">Kembali</a>

<form action="{{ route('category.update', $category->id) }}" method="POST">
    @csrf

    @method('PUT')

    <div class="mb-3">
        <label for="categoryName" class="form-label">Nama Kategori</label>
        <input type="text" name="name" value="{{ $category->name }}" class="form-control" id="categoryName" placeholder="Masukkan nama kategori" required>
    </div>

    <button type="submit" class="btn btn-outline-secondary">Perbaharui</button>
</form>

@endsection
