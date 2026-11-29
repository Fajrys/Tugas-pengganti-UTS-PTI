@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Edit Layanan</div>
        <div class="card-body">
            <form action="{{ route('layanan.update', $layanan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Layanan</label>
                    <input type="text" name="nama_layanan" class="form-control"
                        value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga per Kg</label>
                    <input type="number" name="harga_per_kg" class="form-control"
                        value="{{ old('harga_per_kg', $layanan->harga_per_kg) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Estimasi (Hari)</label>
                    <input type="number" name="estimasi_hari" class="form-control"
                        value="{{ old('estimasi_hari', $layanan->estimasi_hari) }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('layanan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection