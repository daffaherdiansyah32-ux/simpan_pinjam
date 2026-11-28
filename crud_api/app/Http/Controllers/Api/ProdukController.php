<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // READ: Menampilkan semua produk
    public function index()
    {
        $produk = Produk::all();

        return response()->json([
            'message' => 'Data produk berhasil ditampilkan',
            'data' => $produk
        ], 200);
    }

    // CREATE: Menambahkan produk
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'kategori' => 'required|string|max:255'
        ]);

        $produk = Produk::create($data);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data' => $produk
        ], 201);
    }

    // DETAIL: Menampilkan satu produk
    public function show($id)
    {
        $produk = Produk::findOrFail($id);

        return response()->json([
            'message' => 'Detail produk berhasil ditampilkan',
            'data' => $produk
        ], 200);
    }

    // UPDATE: Mengubah produk
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'kategori' => 'required|string|max:255'
        ]);

        $produk->update($data);

        return response()->json([
            'message' => 'Produk berhasil diperbarui',
            'data' => $produk
        ], 200);
    }

    // DELETE: Menghapus produk
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        $produk->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus'
        ], 200);
    }
}
