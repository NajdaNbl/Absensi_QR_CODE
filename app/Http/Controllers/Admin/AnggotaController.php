<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnggotaRequest;
use App\Http\Requests\UpdateAnggotaRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = User::where('role', 'anggota')->latest()->paginate(20);
        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(StoreAnggotaRequest $request)
    {
        User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'departemen' => $request->departemen,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'anggota',
        ]);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(User $anggota)
    {
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(UpdateAnggotaRequest $request, User $anggota)
    {
        $data = [
            'name' => $request->name,
            'nim' => $request->nim,
            'departemen' => $request->departemen,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $anggota->update($data);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(User $anggota)
    {
        if ($anggota->role !== 'anggota') {
            return back()->with('error', 'Hanya anggota yang dapat dihapus.');
        }

        $anggota->delete();
        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
