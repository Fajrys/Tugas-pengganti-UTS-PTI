<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['pelanggan', 'layanan'])->latest()->get();
        return view('pesanan.index', compact('pesanan'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::orderBy('nama')->get();
        $layanan = Layanan::orderBy('nama_layanan')->get();
        return view('pesanan.create', compact('pelanggan', 'layanan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'layanan_id' => 'required|exists:layanan,id',
            'berat_kg' => 'required|numeric|min:0.1',
            'status' => 'required|in:Proses,Selesai,Diambil',
            'tanggal_masuk' => 'required|date',
        ]);

        $layanan = Layanan::findOrFail($data['layanan_id']);
        $data['total_harga'] = (int) round($layanan->harga_per_kg * $data['berat_kg']);

        Pesanan::create($data);

        return redirect()->route('pesanan.index')->with('success', 'Data pesanan berhasil ditambahkan.');
    }

    public function edit(Pesanan $pesanan)
    {
        $pelanggan = Pelanggan::orderBy('nama')->get();
        $layanan = Layanan::orderBy('nama_layanan')->get();
        return view('pesanan.edit', compact('pesanan', 'pelanggan', 'layanan'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'layanan_id' => 'required|exists:layanan,id',
            'berat_kg' => 'required|numeric|min:0.1',
            'status' => 'required|in:Proses,Selesai,Diambil',
            'tanggal_masuk' => 'required|date',
        ]);

        $layanan = Layanan::findOrFail($data['layanan_id']);
        $data['total_harga'] = (int) round($layanan->harga_per_kg * $data['berat_kg']);

        $pesanan->update($data);

        return redirect()->route('pesanan.index')->with('success', 'Data pesanan berhasil diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Data pesanan berhasil dihapus.');
    }
}