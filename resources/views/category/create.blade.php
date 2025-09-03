@extends('layouts.app', ['title' => 'Tambah Kategori'])

@section('content')

<h2>Tambah Kategori</h2>

<a href="{{ route('category.index') }}" class="btn btn-dark mb-3">Kembali</a>

<form action="{{ route('category.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="categoryName" class="form-label">Nama Kategori</label>
        <input type="text" name="name" class="form-control" id="categoryName" placeholder="Masukkan nama kategori" required>
    </div>

    <button type="submit" class="btn btn-outline-secondary">Simpan</button>
</form>

@endsection
