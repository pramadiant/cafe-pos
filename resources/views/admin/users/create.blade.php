@extends('layouts.admin')

@section('title', 'Tambah Pengguna - Cafe POS')

@section('content')

<h3 class="fw-bold mb-1">Tambah Pengguna Baru</h3>
<p class="text-muted mb-4">Daftarkan akun administrator atau kasir baru untuk sistem Cafe POS.</p>

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <form action="{{ route('admin.users.store') }}" method="POST" id="formTambahPengguna">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text"
                           name="name"
                           id="inputName"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Budi Santoso"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Email / Username <span class="text-danger">*</span></label>
                    <input type="email"
                           name="email"
                           id="inputEmail"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="Contoh: budi@cafepos.test"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                    <input type="password"
                           name="password"
                           id="inputPassword"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 6 karakter"
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Gunakan minimal 6 karakter kombinasi huruf dan angka.</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Role Akun <span class="text-danger">*</span></label>
                    <select name="role"
                            id="selectRole"
                            class="form-select @error('role') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Role --</option>
                        <option value="cashier" {{ old('role') === 'cashier' ? 'selected' : '' }}>Kasir (Cashier)</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator (Admin)</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input"
                           type="checkbox"
                           name="is_active"
                           id="checkIsActive"
                           value="1"
                           {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="checkIsActive">
                        Status Akun Aktif (Dapat Login)
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" id="btnSimpanPengguna">
                <i class="bi bi-save me-1"></i> Simpan Pengguna
            </button>

            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

@endsection
