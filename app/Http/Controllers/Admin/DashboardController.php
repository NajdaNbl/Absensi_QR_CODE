<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kegiatan;
use App\Models\Absensi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = User::where('role', 'anggota')->count();
        $totalKegiatan = Kegiatan::count();
        $totalKehadiran = Absensi::count();

        return view('admin.dashboard', compact('totalAnggota', 'totalKegiatan', 'totalKehadiran'));
    }
}
