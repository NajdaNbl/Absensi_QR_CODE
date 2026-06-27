@extends('layouts.admin')

@section('title', 'Edit Kegiatan')

@section('content')

    <div class="ptitle">
        <h2 class="ptitle-h"><i class="bi bi-pencil-square"></i> Edit Kegiatan</h2>
        <p class="ptitle-p">Perbarui data kegiatan HMPS Bisnis Digital</p>
    </div>

    <div class="card-main p-3 p-md-4">
        <form action="{{ route('admin.kegiatan.update', $kegiatan->id) }}" method="POST" class="form-custom">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_kegiatan" class="form-label">Nama Kegiatan</label>
                <input type="text" class="form-control @error('nama_kegiatan') is-invalid @enderror" id="nama_kegiatan" name="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" required>
                @error('nama_kegiatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', $kegiatan->tanggal) }}" required>
                    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="lokasi" class="form-label">Lokasi</label>
                    <input type="text" class="form-control @error('lokasi') is-invalid @enderror" id="lokasi" name="lokasi" value="{{ old('lokasi', $kegiatan->lokasi) }}" required>
                    @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="batas_absen" class="form-label">Batas Absen <small style="color:var(--text-light);font-weight:400;">(kosongkan jika tidak ada batas)</small></label>
                    <input type="datetime-local" class="form-control @error('batas_absen') is-invalid @enderror" id="batas_absen" name="batas_absen" value="{{ old('batas_absen', $kegiatan->batas_absen ? \Carbon\Carbon::parse($kegiatan->batas_absen)->format('Y-m-d\TH:i') : '') }}">
                    @error('batas_absen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small style="color:var(--text-muted);font-size:12px;">QR Code tidak bisa digunakan setelah waktu ini.</small>
                </div>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn-main"><i class="bi bi-save"></i> Perbarui</button>
                <a href="{{ route('admin.kegiatan.index') }}" class="btn-outline"><i class="bi bi-x"></i> Batal</a>
            </div>
        </form>
    </div>

@endsection
