<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PinjamanController extends Controller
{
    public function index()
    {
        $pinjamans = Pinjaman::with('anggota')
            ->whereHas('anggota', fn ($query) => $query->where('user_id', auth()->id()))
            ->latest()
            ->get();

        return view('pinjaman.index', compact('pinjamans'));
    }

    public function create()
    {
        $anggotas = auth()->user()->anggotas()->orderBy('nama')->get();

        return view('pinjaman.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => ['required', Rule::exists('anggotas', 'id')->where('user_id', auth()->id())],
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:1',
            'status' => 'required|in:Belum Lunas,Lunas',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Pinjaman::create($data);

        return redirect()->route('pinjaman.index')
            ->with('success', 'Pinjaman berhasil ditambahkan');
    }

    public function edit(Pinjaman $pinjaman)
    {
        $pinjaman = $this->ownedPinjaman($pinjaman);
        $anggotas = auth()->user()->anggotas()->orderBy('nama')->get();

        return view('pinjaman.edit', compact('pinjaman', 'anggotas'));
    }

    public function update(Request $request, Pinjaman $pinjaman)
    {
        $pinjaman = $this->ownedPinjaman($pinjaman);
        $data = $request->validate([
            'anggota_id' => ['required', Rule::exists('anggotas', 'id')->where('user_id', auth()->id())],
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:1',
            'status' => 'required|in:Belum Lunas,Lunas',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $pinjaman->update($data);

        return redirect()->route('pinjaman.index')
            ->with('success', 'Pinjaman berhasil diubah');
    }

    public function destroy(Pinjaman $pinjaman)
    {
        $pinjaman = $this->ownedPinjaman($pinjaman);
        $pinjaman->delete();

        return redirect()->route('pinjaman.index')
            ->with('success', 'Pinjaman berhasil dihapus');
    }

    private function ownedPinjaman(Pinjaman $pinjaman): Pinjaman
    {
        return Pinjaman::whereKey($pinjaman->id)
            ->whereHas('anggota', fn ($query) => $query->where('user_id', auth()->id()))
            ->firstOrFail();
    }
}
