<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::withCount(['absensis' => function ($q) {
            $q->where('status', 'hadir');
        }])->latest()->get();

        $pending = Absensi::whereIn('status', ['izin', 'sakit'])
            ->whereNull('approved_by')
            ->whereHas('kegiatan')
            ->with(['user', 'kegiatan'])
            ->latest('waktu_absen')
            ->get();

        return view('admin.absensi.index', compact('kegiatans', 'pending'));
    }

    public function show(Kegiatan $kegiatan)
    {
        $absensis = Absensi::where('kegiatan_id', $kegiatan->id)
            ->with('user')
            ->latest('waktu_absen')
            ->get();

        return view('admin.absensi.show', compact('kegiatan', 'absensis'));
    }

    public function rekap()
    {
        $anggota = User::where('role', 'anggota')
            ->with(['absensis' => function ($q) {
                $q->with('kegiatan')->latest('waktu_absen');
            }])
            ->latest()
            ->paginate(20);

        return view('admin.absensi.rekap', compact('anggota'));
    }

    public function approve(Absensi $absensi)
    {
        $absensi->update([
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Pengajuan ' . $absensi->status . ' dari ' . $absensi->user->name . ' telah disetujui.');
    }

    public function tolak(Request $request, Absensi $absensi)
    {
        $absensi->delete();

        return back()->with('success', 'Pengajuan ' . $absensi->status . ' dari ' . $absensi->user->name . ' telah ditolak.');
    }

    public function createManual()
    {
        $kegiatans = Kegiatan::latest()->get();
        $anggota = User::where('role', 'anggota')->get();
        return view('admin.absensi.create', compact('kegiatans', 'anggota'));
    }

    public function storeManual(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'kegiatan_id' => 'required|exists:kegiatans,id',
            'status' => 'required|in:hadir,izin,sakit,alfa',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $sudahAbsen = Absensi::where('user_id', $request->user_id)
            ->where('kegiatan_id', $request->kegiatan_id)
            ->exists();

        if ($sudahAbsen) {
            return back()->with('error', 'Anggota sudah memiliki catatan absensi untuk kegiatan ini.');
        }

        Absensi::create([
            'user_id' => $request->user_id,
            'kegiatan_id' => $request->kegiatan_id,
            'waktu_absen' => now(),
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'approved_by' => auth()->id(),
        ]);

        $label = match($request->status) { 'hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alfa' => 'Alfa' };
        return redirect()->route('admin.absensi.index')->with('success', 'Absensi ' . $label . ' berhasil dicatat.');
    }
}
