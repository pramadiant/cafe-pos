<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Produk - Cafe POS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Detail Produk</h2>
            <p class="text-muted">Informasi lengkap spesifikasi dan harga produk Cafe POS</p>
        </div>

        <div>
            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning me-2">
                Edit Produk
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">{{ $product->name }} ({{ $product->sku }})</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-4">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="bg-light">ID Produk</th>
                                <td>{{ $product->id }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kode SKU</th>
                                <td><code>{{ $product->sku }}</code></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Produk</th>
                                <td class="fw-bold">{{ $product->name }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kategori</th>
                                <td>{{ $product->category->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Harga Jual</th>
                                <td class="fs-5 text-success fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kuantitas Stok</th>
                                <td>{{ $product->stock }} unit</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Status Ketersediaan</th>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge bg-success">Aktif (Tersedia di POS)</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif (Disembunyikan)</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Deskripsi</th>
                                <td>{{ $product->description ?? 'Tidak ada deskripsi' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">URL Gambar</th>
                                <td>{{ $product->image ?? 'Tidak ada gambar' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Terakhir Diperbarui</th>
                                <td>{{ $product->updated_at ? $product->updated_at->format('d/m/Y H:i:s') : '-' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                            &laquo; Kembali ke Daftar Produk
                        </a>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary">
                            Ubah Data Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
