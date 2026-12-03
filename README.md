# Sistem Pendataan Laundry

## Anggota Kelompok
1. **Fajry Shafwan Harahap** (NIM: 10124138)
2. **Muhammad Daffa Aditya Pratama** (NIM: 10124140 )

## Deskripsi Aplikasi
**Sistem Pendataan Laundry** adalah aplikasi berbasis web yang dirancang untuk mempermudah pengelolaan operasional harian usaha laundry kiloan. Aplikasi ini menggantikan pencatatan manual dengan sistem terintegrasi untuk mengelola data pelanggan, jenis layanan, transaksi pesanan (termasuk perhitungan total harga otomatis berdasarkan berat cucian), serta pencatatan status pembayaran.

## Fitur Utama
- **Autentikasi Pengguna (Login & Logout):** Pembatasan hak akses halaman admin menggunakan session dan middleware `auth` sehingga data hanya dapat diakses oleh pengguna yang sudah login.
- **Manajemen Data Pelanggan (CRUD):** Menambah, melihat, mengubah, dan menghapus data pelanggan (nama, nomor HP unik, dan alamat).
- **Manajemen Paket Layanan (CRUD):** Mengelola daftar jenis layanan laundry beserta tarif harga per kilogram.
- **Manajemen Transaksi Pesanan (CRUD):** Mencatat pesanan masuk yang berelasi dengan data pelanggan dan layanan, menghitung total biaya secara otomatis (`berat_kg × harga_per_kg`), serta memperbarui status cucian (*Proses*, *Selesai*, *Diambil*).
- **Manajemen Pembayaran (CRUD):** Mencatat pelunasan transaksi pesanan dengan validasi khusus agar satu pesanan hanya dapat dibayar satu kali.
- **Keamanan Dasar:** Dilengkapi dengan perlindungan *CSRF Token* (`@csrf`) pada setiap form, validasi input server-side, enkripsi password (`Hash`), serta proteksi bawaan terhadap *SQL Injection* (Eloquent ORM) dan *XSS* (Blade escaping).

## Teknologi yang Digunakan
- **Backend Framework:** Laravel (PHP)
- **Frontend & Styling:** Blade Template Engine & Bootstrap 5
- **Database:** MySQL (`db_laundry`)
- **Web Server Lokal:** Laragon / XAMPP (`php artisan serve`)

## Cara Menjalankan Aplikasi
1. **Clone repository ini** ke komputer lokal:
   ```bash
   git clone [https://github.com/Fajrys/Tugas-pengganti-UTS-PTI.git](https://github.com/Fajrys/Tugas-pengganti-UTS-PTI.git)
   cd Tugas-pengganti-UTS-PTI
2. **Install PHP mennggunakan composer:**
    ```bash 
   composer install
3. **Konvigurasi file .env dan generate application key:**
    ```bash 
    cp .env.example .env
    php artisan key:generate
4. **Jalankan tabel dan seeder:**
    ```bash
    php artisan migrate --seed
5. **Jalankan server Lokal:**
    ```bash
    php artisan serve
6.**Akses aplikasi melalui browser di http://127.0.0.1:8000 dan login:**
```bash
    email: admin@laundry.com
    Password: Password123
