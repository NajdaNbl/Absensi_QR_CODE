<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKegiatanRequest;
use App\Http\Requests\UpdateKegiatanRequest;
use App\Models\Kegiatan;
use Illuminate\Support\Str;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::latest()->get();
        $trashed = Kegiatan::onlyTrashed()->latest()->get();
        return view('admin.kegiatan.index', compact('kegiatans', 'trashed'));
    }

    public function create()
    {
        return view('admin.kegiatan.create');
    }

    public function store(StoreKegiatanRequest $request)
    {
        Kegiatan::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'batas_absen' => $request->batas_absen,
            'qr_token' => Str::random(32),
        ]);

        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    public function update(UpdateKegiatanRequest $request, Kegiatan $kegiatan)
    {
        $kegiatan->update([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'batas_absen' => $request->batas_absen,
        ]);

        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();
        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }

    public function restore($id)
    {
        $kegiatan = Kegiatan::onlyTrashed()->findOrFail($id);
        $kegiatan->restore();
        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil dipulihkan.');
    }

    public function qrcode(Kegiatan $kegiatan)
    {
        $url = route('absensi.scan', $kegiatan->qr_token);
        return view('admin.kegiatan.qrcode', compact('kegiatan', 'url'));
    }
}
