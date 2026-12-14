@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
<div class="container py-4">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">
        Kembali
    </a>

    <h2 class="mt-3 mb-4">Tambah Kategori</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control"
                        rows="4">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Kategori
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
