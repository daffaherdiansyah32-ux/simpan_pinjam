<?php

namespace App\Http\Controllers;

use App\Models\Simpanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SimpananController extends Controller
{
    public function index()
    {
        $simpanans = Simpanan::with('anggota')
            ->whereHas('anggota', fn ($query) => $query->where('user_id', auth()->id()))
            ->latest()
            ->get();

        return view('simpanan.index', compact('simpanans'));
    }

    public function create()
    {
        $anggotas = auth()->user()->anggotas()->orderBy('nama')->get();

        return view('simpanan.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => ['required', Rule::exists('anggotas', 'id')->where('user_id', auth()->id())],
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Simpanan::create($data);

        return redirect()->route('simpanan.index')
            ->with('success', 'Simpanan berhasil ditambahkan');
    }

    public function edit(Simpanan $simpanan)
    {
        $simpanan = $this->ownedSimpanan($simpanan);
        $anggotas = auth()->user()->anggotas()->orderBy('nama')->get();

        return view('simpanan.edit', compact('simpanan', 'anggotas'));
    }

    public function update(Request $request, Simpanan $simpanan)
    {
        $simpanan = $this->ownedSimpanan($simpanan);
        $data = $request->validate([
            'anggota_id' => ['required', Rule::exists('anggotas', 'id')->where('user_id', auth()->id())],
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $simpanan->update($data);

        return redirect()->route('simpanan.index')
            ->with('success', 'Simpanan berhasil diubah');
    }

    public function destroy(Simpanan $simpanan)
    {
        $simpanan = $this->ownedSimpanan($simpanan);
        $simpanan->delete();

        return redirect()->route('simpanan.index')
            ->with('success', 'Simpanan berhasil dihapus');
    }

    private function ownedSimpanan(Simpanan $simpanan): Simpanan
    {
        return Simpanan::whereKey($simpanan->id)
            ->whereHas('anggota', fn ($query) => $query->where('user_id', auth()->id()))
            ->firstOrFail();
    }
}
