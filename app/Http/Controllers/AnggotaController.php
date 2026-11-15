<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = auth()->user()->anggotas()->latest()->get();

        return view('anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_anggota' => 'required|string|max:255|unique:anggotas,nomor_anggota',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:2000',
            'telepon' => 'required|string|max:30',
        ]);

        auth()->user()->anggotas()->create($data);

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan');
    }

    public function edit(Anggota $anggota)
    {
        $anggota = auth()->user()->anggotas()->findOrFail($anggota->id);

        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $anggota = auth()->user()->anggotas()->findOrFail($anggota->id);
        $data = $request->validate([
            'nomor_anggota' => 'required|string|max:255|unique:anggotas,nomor_anggota,'.$anggota->id,
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:2000',
            'telepon' => 'required|string|max:30',
        ]);

        $anggota->update($data);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diubah');
    }

    public function destroy(Anggota $anggota)
    {
        $anggota = auth()->user()->anggotas()->findOrFail($anggota->id);
        $anggota->delete();

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus');
    }
}
