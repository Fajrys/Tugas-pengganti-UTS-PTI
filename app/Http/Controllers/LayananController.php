<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanan = Layanan::latest()->get();
        return view('layanan.index', compact('layanan'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'harga_per_kg' => 'required|integer|min:1000',
            'estimasi_hari' => 'required|integer|min:1',
        ]);

        Layanan::create($data);

        return redirect()->route('layanan.index')->with('success', 'Data layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'harga_per_kg' => 'required|integer|min:1000',
            'estimasi_hari' => 'required|integer|min:1',
        ]);

        $layanan->update($data);

        return redirect()->route('layanan.index')->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return redirect()->route('layanan.index')->with('success', 'Data layanan berhasil dihapus.');
    }
}