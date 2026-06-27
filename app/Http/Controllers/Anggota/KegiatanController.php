<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Absensi;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::latest()->paginate(10);
        $absensiSaya = Absensi::where('user_id', auth()->id())
            ->whereIn('status', ['hadir', 'izin', 'sakit', 'alfa'])
            ->get()
            ->keyBy('kegiatan_id');

        return view('anggota.kegiatan.index', compact('kegiatans', 'absensiSaya'));
    }

    public function ajukanIzin(Request $request)
    {
        $request->validate([
            'kegiatan_id' => 'required|exists:kegiatans,id',
            'status' => 'required|in:izin,sakit',
            'keterangan' => 'required|string|max:500',
        ]);

        $kegiatan = Kegiatan::findOrFail($request->kegiatan_id);

        $sudahAbsen = Absensi::where('user_id', auth()->id())
            ->where('kegiatan_id', $kegiatan->id)
            ->exists();

        if ($sudahAbsen) {
            return back()->with('error', 'Kamu sudah memiliki catatan absensi untuk kegiatan ini.');
        }

        Absensi::create([
            'user_id' => auth()->id(),
            'kegiatan_id' => $kegiatan->id,
            'waktu_absen' => now(),
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        $label = $request->status === 'izin' ? 'Izin' : 'Sakit';
        return back()->with('success', 'Pengajuan ' . $label . ' berhasil dikirim. Menunggu persetujuan admin.');
    }
}
