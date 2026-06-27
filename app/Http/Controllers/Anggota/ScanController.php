<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index()
    {
        return view('anggota.scan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|string',
        ]);

        $kegiatan = Kegiatan::where('qr_token', $request->qr_token)->first();

        if (!$kegiatan) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid! Kegiatan tidak ditemukan.',
            ], 404);
        }

        if ($kegiatan->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code sudah kadaluarsa! Batas absensi telah berakhir.',
            ], 410);
        }

        $sudahAbsen = Absensi::where('user_id', auth()->id())
            ->where('kegiatan_id', $kegiatan->id)
            ->exists();

        if ($sudahAbsen) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi pada kegiatan <strong>' . e($kegiatan->nama_kegiatan) . '</strong>.',
            ]);
        }

        $absensi = Absensi::create([
            'user_id' => auth()->id(),
            'kegiatan_id' => $kegiatan->id,
            'waktu_absen' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil! Selamat mengikuti <strong>' . e($kegiatan->nama_kegiatan) . '</strong>.',
            'data' => [
                'kegiatan' => $kegiatan->nama_kegiatan,
                'lokasi' => $kegiatan->lokasi,
                'tanggal' => $kegiatan->tanggal,
                'waktu_absen' => $absensi->waktu_absen->format('d/m/Y H:i:s'),
            ],
        ]);
    }
}
