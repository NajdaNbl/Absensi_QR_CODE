@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-6">
            <div class="card-main stat-box h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--blue-soft);color:var(--blue);">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="stat-num">{{ $totalAnggota }}</div>
                        <div class="stat-lbl" style="color:var(--blue);">Total Anggota</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="card-main stat-box h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--purple-soft);color:var(--purple);">
                        <i class="bi bi-calendar-event-fill"></i>
                    </div>
                    <div>
                        <div class="stat-num">{{ $totalKegiatan }}</div>
                        <div class="stat-lbl" style="color:var(--purple);">Total Kegiatan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="card-main stat-box h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--emerald-soft);color:var(--emerald);">
                        <i class="bi bi-clipboard-check-fill"></i>
                    </div>
                    <div>
                        <div class="stat-num">{{ $totalKehadiran }}</div>
                        <div class="stat-lbl" style="color:var(--emerald);">Total Kehadiran</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
