<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk - Cafe POS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="mb-4">
        <h2>Tambah Produk</h2>
        <p class="text-muted">Masukkan informasi produk Cafe POS.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.products.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKU Produk</label>
                        <input type="text"
                               name="sku"
                               class="form-control"
                               value="{{ old('sku') }}"
                               placeholder="Contoh: CF013"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Cappuccino"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @if ($categories->isEmpty())
                            <small class="text-danger">
                                Belum ada kategori. Tambahkan kategori terlebih dahulu.
                            </small>
                        @endif
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Produk (Rp)</label>
                        <input type="number"
                               name="price"
                               class="form-control"
                               value="{{ old('price') }}"
                               min="0.01"
                               step="0.01"
                               placeholder="Contoh: 18000"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok Produk</label>
                        <input type="number"
                               name="stock"
                               class="form-control"
                               value="{{ old('stock', 0) }}"
                               min="0"
                               step="1"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Produk</label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">URL Gambar Produk</label>
                        <input type="text"
                               name="image"
                               class="form-control"
                               value="{{ old('image') }}"
                               placeholder="https://contoh.com/gambar.jpg">
                        <small class="text-muted">
                            Opsional. Masukkan alamat gambar jika tersedia.
                        </small>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Deskripsi Produk</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Masukkan deskripsi produk">{{ old('description') }}</textarea>
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.products.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Produk
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
