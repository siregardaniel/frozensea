# FrozenSea — Website E-Commerce Makhluk Laut Beku

Implementasi penuh sesuai **PRD FrozenSea v1.1** (28 Desember 2026) menggunakan **Laravel 10**, **MySQL**, **Blade Template**, **Bootstrap 5**, **Custom CSS**, dan **Vanilla JavaScript**.

## Fitur Utama

### Customer
- Registrasi (otomatis berperan `customer`), Login, Logout
- **Beranda**: hero banner, kategori, produk unggulan (ditandai admin), produk terbaru
- **Katalog Produk**: dapat diakses tanpa login, pencarian, filter kategori, pengurutan, pagination
- **Detail Produk**: foto, harga, berat/satuan, stok, status ketersediaan, guard stok 0
- **Keranjang Belanja**: satu keranjang per customer, harga selalu mengikuti harga terkini, validasi batas stok, penanda otomatis untuk produk habis/tidak aktif/dihapus
- **Checkout**: data penerima, metode simulasi transfer dari `config/frozensea.php`, tanpa ongkos kirim (`total_amount` hanya harga barang). Transaksi atomik (`DB::transaction` + `lockForUpdate`) mencegah stok negatif saat checkout bersamaan
- **Pembayaran**: instruksi transfer, unggah dan unggah ulang bukti (JPG/PNG maks. 2 MB) ke **disk privat** (`storage/app/private`)
- **Riwayat & Detail Pesanan**: timeline status, alasan penolakan/pembatalan, pembatalan mandiri sebelum membayar (stok kembali tepat 1x)
- **Profil**: ubah nama, nomor HP, alamat, dan password

### Admin
- Login khusus admin (`/admin/login`), akun dibuat via seeder
- **Dashboard**: total produk, kategori, customer, pesanan Menunggu Verifikasi, Diproses, Selesai, total transaksi (SUM pesanan dengan pembayaran `Terverifikasi`), pesanan terbaru, dan peringatan stok menipis
- **Kelola Kategori**: CRUD; kategori yang masih memiliki produk (termasuk soft delete) tidak dapat dihapus
- **Kelola Produk & Stok**: CRUD, upload gambar JPG/PNG maks. 2 MB, ubah stok cepat, status `Aktif`/`Tidak Aktif`, toggle `Unggulan`, penghapusan memakai **soft delete**
- **Data Customer**: daftar customer + jumlah pesanan (password tidak pernah ditampilkan)
- **Kelola Pesanan & Verifikasi Pembayaran**: lihat bukti transfer privat, terima (`Terverifikasi` → `Diproses`, isi `paid_at`) atau tolak dengan alasan wajib (`Ditolak` → kembali `Menunggu Pembayaran`), ubah status berurutan (`Diproses → Dikirim → Selesai`), batalkan hanya saat `Menunggu Pembayaran` dengan alasan wajib
- **Profil Admin**: ubah nama dan password

## Akun Demo (Seeder)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@frozensea.id` | `Admin123!` |
| Customer | `budi@example.com` | `Customer123!` |
| Customer | `siti@example.com` | `Customer123!` |

## Menjalankan di Laragon 6.0 / Lokal

1. Pastikan **PHP 8.1+** dan **MySQL** aktif.
2. Salin project ke `C:\laragon\www\frozensea` (atau folder kerja lokal).
3. Konfigurasi `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=frozensea
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Buat database `frozensea` di MySQL/phpMyAdmin.
5. Jalankan:
   ```bash
   composer install
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed
   php artisan serve
   ```
   *(Alternatif database: file dump siap impor tersedia di `database/sql/frozensea.sql`.)*
6. Buka `http://127.0.0.1:8000` (customer) atau `http://127.0.0.1:8000/admin/login` (admin).

## Catatan Keamanan
- Kolom `role` tidak berada di `$fillable` model `User` dan tidak pernah diterima dari input form.
- File bukti pembayaran disimpan di disk privat (`storage/app/private/payment_proofs`) dan disajikan melalui route `GET /orders/{order}/payment-proof` yang memverifikasi kepemilikan pesanan atau role `admin`.
- Daftar rekening simulasi dapat diubah di `config/frozensea.php`.
- Sesuai catatan PRD v1.1, Laravel 10 dan PHP 8.1 dipakai untuk pengembangan lokal/pembelajaran.

## Pengujian Otomatis

```bash
php artisan test --filter=FrozenSeaFlowTest
```
