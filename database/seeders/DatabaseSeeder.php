<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Laundry',
            'email' => 'admin@laundry.com',
            'password' => Hash::make('password123'),
        ]);

        $pelanggan1 = Pelanggan::create([
            'nama' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 10',
        ]);

        $pelanggan2 = Pelanggan::create([
            'nama' => 'Siti Aminah',
            'no_hp' => '082345678901',
            'alamat' => 'Jl. Sudirman No. 25',
        ]);

        $layanan1 = Layanan::create([
            'nama_layanan' => 'Cuci Kering',
            'harga_per_kg' => 6000,
            'estimasi_hari' => 2,
        ]);

        $layanan2 = Layanan::create([
            'nama_layanan' => 'Cuci Setrika',
            'harga_per_kg' => 8000,
            'estimasi_hari' => 3,
        ]);

        $layanan3 = Layanan::create([
            'nama_layanan' => 'Setrika Saja',
            'harga_per_kg' => 5000,
            'estimasi_hari' => 1,
        ]);

        $pesanan1 = Pesanan::create([
            'pelanggan_id' => $pelanggan1->id,
            'layanan_id' => $layanan2->id,
            'berat_kg' => 3.5,
            'total_harga' => 28000,
            'status' => 'Proses',
            'tanggal_masuk' => now()->toDateString(),
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan1->id,
            'metode_bayar' => 'Tunai',
            'jumlah_bayar' => 28000,
            'status_bayar' => 'Lunas',
            'tanggal_bayar' => now()->toDateString(),
        ]);
    }
}