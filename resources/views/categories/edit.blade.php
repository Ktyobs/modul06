@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Kategori</h2>

    {{-- Tampilkan Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" 
                   name="nama_kategori" 
                   class="form-control"
                   value="{{ old('nama_kategori', $category->nama_kategori) }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" 
                      class="form-control"
                      rows="4">{{ old('deskripsi', $category->deskripsi) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection