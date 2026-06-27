@extends('layouts.admin')

@section('title', 'Edit Anggota')

@section('content')

    <div class="ptitle">
        <h2 class="ptitle-h"><i class="bi bi-pencil-square"></i> Edit Anggota</h2>
        <p class="ptitle-p">Perbarui data anggota HMPS Bisnis Digital</p>
    </div>

    <div class="card-main p-3 p-md-4">
        <form action="{{ route('admin.anggota.update', $anggota->id) }}" method="POST" class="form-custom">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $anggota->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row mb-3">
                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control @error('nim') is-invalid @enderror" id="nim" name="nim" value="{{ old('nim', $anggota->nim) }}">
                    @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="departemen" class="form-label">Departemen</label>
                    <input type="text" class="form-control @error('departemen') is-invalid @enderror" id="departemen" name="departemen" value="{{ old('departemen', $anggota->departemen) }}">
                    @error('departemen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <input type="text" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan" name="jabatan" value="{{ old('jabatan', $anggota->jabatan) }}" placeholder="cth: Anggota">
                    @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $anggota->email) }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password <small style="color:var(--text-light);font-weight:400;">(Kosongkan jika tidak diubah)</small></label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn-main"><i class="bi bi-save"></i> Perbarui</button>
                <a href="{{ route('admin.anggota.index') }}" class="btn-outline"><i class="bi bi-x"></i> Batal</a>
            </div>
        </form>
    </div>

@endsection
