@extends('layouts.admin')

@section('title', 'Tambah Anggota')

@section('content')

    <div class="ptitle">
        <h2 class="ptitle-h"><i class="bi bi-person-plus"></i> Tambah Anggota</h2>
        <p class="ptitle-p">Tambah anggota baru HMPS Bisnis Digital</p>
    </div>

    <div class="card-main p-3 p-md-4">
        <form action="{{ route('admin.anggota.store') }}" method="POST" class="form-custom">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row mb-3">
                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control @error('nim') is-invalid @enderror" id="nim" name="nim" value="{{ old('nim') }}">
                    @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="departemen" class="form-label">Departemen</label>
                    <input type="text" class="form-control @error('departemen') is-invalid @enderror" id="departemen" name="departemen" value="{{ old('departemen') }}">
                    @error('departemen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <input type="text" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan" name="jabatan" value="{{ old('jabatan') }}" placeholder="cth: Anggota">
                    @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn-main"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('admin.anggota.index') }}" class="btn-outline"><i class="bi bi-x"></i> Batal</a>
            </div>
        </form>
    </div>

@endsection
