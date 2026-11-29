<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with(['pesanan.pelanggan'])->latest()->get();
        return view('pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        $pesanan = Pesanan::with('pelanggan')->doesntHave('pembayaran')->latest()->get();
        return view('pembayaran.create', compact('pesanan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pesanan_id' => 'required|exists:pesanan,id|unique:pembayaran,pesanan_id',
            'metode_bayar' => 'required|in:Tunai,Transfer,QRIS',
            'jumlah_bayar' => 'required|integer|min:0',
            'status_bayar' => 'required|in:Belum Lunas,Lunas',
            'tanggal_bayar' => 'required|date',
        ]);

        Pembayaran::create($data);

        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil ditambahkan.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        $pesanan = Pesanan::with('pelanggan')->latest()->get();
        return view('pembayaran.edit', compact('pembayaran', 'pesanan'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'pesanan_id' => 'required|exists:pesanan,id|unique:pembayaran,pesanan_id,' . $pembayaran->id,
            'metode_bayar' => 'required|in:Tunai,Transfer,QRIS',
            'jumlah_bayar' => 'required|integer|min:0',
            'status_bayar' => 'required|in:Belum Lunas,Lunas',
            'tanggal_bayar' => 'required|date',
        ]);

        $pembayaran->update($data);

        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil dihapus.');
    }
}