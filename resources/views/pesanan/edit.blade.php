@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Edit Pesanan</div>
        <div class="card-body">
            <form action="{{ route('pesanan.update', $pesanan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-select" required>
                        @foreach ($pelanggan as $p)
                            <option value="{{ $p->id }}" {{ old('pelanggan_id', $pesanan->pelanggan_id) == $p->id ? 'selected' : '' }}>
                                {{ $p->nama }} ({{ $p->no_hp }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Layanan</label>
                    <select name="layanan_id" class="form-select" required>
                        @foreach ($layanan as $l)
                            <option value="{{ $l->id }}" {{ old('layanan_id', $pesanan->layanan_id) == $l->id ? 'selected' : '' }}>
                                {{ $l->nama_layanan }} - Rp {{ number_format($l->harga_per_kg, 0, ',', '.') }}/kg
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Berat (Kg)</label>
                    <input type="number" step="0.1" name="berat_kg" class="form-control"
                        value="{{ old('berat_kg', $pesanan->berat_kg) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Proses" {{ old('status', $pesanan->status) == 'Proses' ? 'selected' : '' }}>Proses
                        </option>
                        <option value="Selesai" {{ old('status', $pesanan->status) == 'Selesai' ? 'selected' : '' }}>Selesai
                        </option>
                        <option value="Diambil" {{ old('status', $pesanan->status) == 'Diambil' ? 'selected' : '' }}>Diambil
                        </option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control"
                        value="{{ old('tanggal_masuk', $pesanan->tanggal_masuk) }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection