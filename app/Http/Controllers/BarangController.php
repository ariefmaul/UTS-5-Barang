<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $show = $request->input('show', 10);
        $barangs = \App\Models\Barang::paginate($show);
        return view('welcome', ['barangs' => $barangs]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|max:50|unique:barang,kode_barang',
            'harga_barang' => 'required|numeric|min:0',
        ]);

        $barang = \App\Models\Barang::create($validated);

        return response()->json(['status' => 'success', 'message' => 'Barang berhasil dibuat', 'data' => $barang], 201);
    }

    public function show($id)
    {
        $barang = \App\Models\Barang::findOrFail($id);
        return response()->json($barang);
    }
    public function update(Request $request, $id)
    {
        $barang = \App\Models\Barang::findOrFail($id);

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => "required|string|max:50|unique:barang,kode_barang,{$id}",
            'harga_barang' => 'required|numeric|min:0',
        ]);

        $barang->update($validated);

        return response()->json(['status' => 'success', 'message' => 'Barang berhasil diupdate', 'data' => $barang]);
    }

    public function destroy($id)
    {
        $barang = \App\Models\Barang::findOrFail($id);
        $barang->delete();
        return response()->json(['status' => 'success', 'message' => 'Barang berhasil dihapus']);
    }
}
