@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Tambah Pembayaran</div>
        <div class="card-body">
            <form action="{{ route('pembayaran.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Pesanan (Belum Dibayar)</label>
                    <select name="pesanan_id" class="form-select" required>
                        <option value="">-- Pilih Pesanan --</option>
                        @foreach ($pesanan as $p)
                            <option value="{{ $p->id }}" {{ old('pesanan_id') == $p->id ? 'selected' : '' }}>
                                #{{ $p->id }} - {{ $p->pelanggan->nama }} (Total: Rp
                                {{ number_format($p->total_harga, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Metode Bayar</label>
                    <select name="metode_bayar" class="form-select" required>
                        <option value="Tunai" {{ old('metode_bayar') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="Transfer" {{ old('metode_bayar') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                        <option value="QRIS" {{ old('metode_bayar') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah Bayar</label>
                    <input type="number" name="jumlah_bayar" class="form-control" value="{{ old('jumlah_bayar') }}"
                        required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status Bayar</label>
                    <select name="status_bayar" class="form-select" required>
                        <option value="Lunas" {{ old('status_bayar') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Belum Lunas" {{ old('status_bayar') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas
                        </option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal Bayar</label>
                    <input type="date" name="tanggal_bayar" class="form-control"
                        value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection