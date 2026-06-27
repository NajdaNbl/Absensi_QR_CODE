<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::where('user_id', auth()->id())
            ->with(['kegiatan' => fn($q) => $q->withTrashed()])
            ->latest('waktu_absen')
            ->paginate(15);

        return view('anggota.absensi.index', compact('absensis'));
    }
}
