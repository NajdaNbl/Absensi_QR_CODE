<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function scan($token)
    {
        $kegiatan = Kegiatan::where('qr_token', $token)->firstOrFail();

        if (!auth()->check()) {
            return redirect()->route('login')->with('info', 'Silakan login terlebih dahulu untuk melakukan absensi.');
        }

        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Admin tidak dapat melakukan absensi.');
        }

        if ($kegiatan->isExpired()) {
            return redirect()->route('anggota.dashboard')->with('error', 'QR Code sudah kadaluarsa. Batas absensi telah berakhir.');
        }

        $sudahAbsen = Absensi::where('user_id', auth()->id())
            ->where('kegiatan_id', $kegiatan->id)
            ->exists();

        if ($sudahAbsen) {
            return redirect()->route('anggota.dashboard')->with('info', 'Anda sudah melakukan absensi pada kegiatan ini.');
        }

        Absensi::create([
            'user_id' => auth()->id(),
            'kegiatan_id' => $kegiatan->id,
            'waktu_absen' => now(),
            'status' => 'hadir',
        ]);

        return redirect()->route('anggota.dashboard')->with('success', 'Absensi berhasil! Selamat mengikuti kegiatan ' . $kegiatan->nama_kegiatan . '.');
    }
}
