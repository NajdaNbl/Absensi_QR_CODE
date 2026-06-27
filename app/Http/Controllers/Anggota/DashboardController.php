<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Absensi;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $totalAbsensi = Absensi::where('user_id', $userId)->count();
        $totalHadir = Absensi::where('user_id', $userId)->where('status', 'hadir')->count();
        $totalIzin = Absensi::where('user_id', $userId)->where('status', 'izin')->count();
        $totalSakit = Absensi::where('user_id', $userId)->where('status', 'sakit')->count();
        $totalAlfa = Absensi::where('user_id', $userId)->where('status', 'alfa')->count();
        $kegiatanCount = Kegiatan::count();
        $absensiTerakhir = Absensi::where('user_id', $userId)
            ->with(['kegiatan' => fn($q) => $q->withTrashed()])
            ->latest('waktu_absen')
            ->take(5)
            ->get();

        return view('anggota.dashboard', compact('totalAbsensi', 'totalHadir', 'totalIzin', 'totalSakit', 'totalAlfa', 'kegiatanCount', 'absensiTerakhir'));
    }
}
