@extends('layouts.admin')

@section('title', 'Input Absensi Manual')

@section('content')

    <div class="ptitle">
        <h2 class="ptitle-h"><i class="bi bi-pencil-square"></i> Input Absensi Manual</h2>
        <p class="ptitle-p">Catat kehadiran anggota secara manual</p>
    </div>

    <div class="card-main p-3 p-md-4">
        <form action="{{ route('admin.absensi.store-manual') }}" method="POST" class="form-custom">
            @csrf
            <div class="mb-3">
                <label for="user_id" class="form-label">Anggota</label>
                <select class="form-control @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                    <option value="">Pilih Anggota</option>
                    @foreach ($anggota as $a)
                        <option value="{{ $a->id }}" {{ old('user_id') == $a->id ? 'selected' : '' }}>{{ $a->name }} @if($a->nim)({{ $a->nim }}) @endif- {{ $a->jabatan ?? 'Anggota' }}</option>
                    @endforeach
                </select>
                @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="kegiatan_id" class="form-label">Kegiatan</label>
                <select class="form-control @error('kegiatan_id') is-invalid @enderror" id="kegiatan_id" name="kegiatan_id" required>
                    <option value="">Pilih Kegiatan</option>
                    @foreach ($kegiatans as $k)
                        <option value="{{ $k->id }}" {{ old('kegiatan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kegiatan }} - {{ \Carbon\Carbon::parse($k->tanggal)->format('d/m/Y') }}</option>
                    @endforeach
                </select>
                @error('kegiatan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="hadir" {{ old('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="izin" {{ old('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="sakit" {{ old('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="alfa" {{ old('status') == 'alfa' ? 'selected' : '' }}>Alfa (Tanpa Keterangan)</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan <small style="color:var(--text-light);font-weight:400;">(opsional)</small></label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="2">{{ old('keterangan') }}</textarea>
                @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn-main"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('admin.absensi.index') }}" class="btn-outline"><i class="bi bi-x"></i> Batal</a>
            </div>
        </form>
    </div>

@endsection
