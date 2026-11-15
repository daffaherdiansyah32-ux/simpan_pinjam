
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::all();

        return view('mahasiswa.index', compact('data'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        // Proses menyimpan data mahasiswa
    }

    public function edit($nim)
    {
        $data = Mahasiswa::where('nim', $nim)->firstOrFail();

        return view('mahasiswa.edit', compact('data'));
    }

    public function update(Request $request, $nim)
    {
        // Proses memperbarui data mahasiswa
    }

    public function destroy($nim)
    {
        // Proses menghapus data mahasiswa
    }
}
