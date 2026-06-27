<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Absensi;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportPdfController extends Controller
{
    public function kegiatan(Kegiatan $kegiatan)
    {
        $allAnggota = User::where('role', 'anggota')->orderBy('name')->get();
        $absensis = Absensi::where('kegiatan_id', $kegiatan->id)
            ->with('user')
            ->latest('waktu_absen')
            ->get()
            ->keyBy('user_id');

        $rows = $allAnggota->map(function ($user) use ($absensis) {
            $a = $absensis->get($user->id);
            return (object) [
                'user' => $user,
                'status' => $a ? $a->status : 'tanpa keterangan',
                'waktu_absen' => $a?->waktu_absen,
            ];
        });

        $totalHadir = $absensis->where('status', 'hadir')->count();
        $totalAnggota = $allAnggota->count();

        $pdf = Pdf::loadView('admin.absensi.pdf-kegiatan', compact(
            'kegiatan', 'rows', 'totalHadir', 'totalAnggota'
        ));

        $filename = 'rekap-absensi-' . str_replace(' ', '-', strtolower($kegiatan->nama_kegiatan)) . '.pdf';
        return $pdf->download($filename);
    }

    public function rekap()
    {
        $anggota = User::where('role', 'anggota')
            ->with(['absensis' => function ($q) {
                $q->with('kegiatan');
            }])
            ->latest()
            ->get();

        $pdf = Pdf::loadView('admin.absensi.pdf-rekap', compact('anggota'));

        return $pdf->download('rekap-absensi-seluruh-anggota.pdf');
    }
}
