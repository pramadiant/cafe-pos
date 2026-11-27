@extends('layouts.admin')

@section('title', 'Tambah Kategori - Cafe POS')

@section('content')

<h3 class="fw-bold mb-1">Tambah Kategori</h3>
<p class="text-muted mb-4">Tambahkan kategori produk baru.</p>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Coffee"
                       required>

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description"
                          class="form-control"
                          rows="4"
                          placeholder="Masukkan deskripsi kategori">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan
            </button>

            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

@endsection
