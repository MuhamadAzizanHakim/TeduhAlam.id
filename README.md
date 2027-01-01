# TeduhAlam

TeduhAlam adalah aplikasi penyewaan perlengkapan camping yang menghubungkan pelanggan dengan mitra rental. Pelanggan dapat menjelajahi katalog dan memesan perlengkapan, sementara mitra mengelola katalog, pesanan, dan pembayaran melalui dashboard.

[Demo aplikasi](https://teduh-alam-id.vercel.app)

## Alur aplikasi

1. **Pelanggan** melihat katalog, memilih perlengkapan dan tanggal sewa, lalu masuk untuk melanjutkan pemesanan.
2. **Sistem** memeriksa ketersediaan berdasarkan tanggal dan menyimpan pesanan beserta detail pembayaran ke database.
3. **Mitra** mengelola katalog dan memeriksa pesanan serta pembayaran melalui dashboard.
4. **Super admin** mengelola akun mitra, termasuk status dan perpanjangan akun.

## Akun demo

Domain utama [TeduhAlam](https://teduh-alam-id.vercel.app).

| Peran | Halaman masuk | Username | Password |
| --- | --- | --- | --- |
| Super admin | [Super Admin](https://teduh-alam-id.vercel.app/admin/super-admin.html) | `superadmin@gmail.com` | `sahabatselamanya123` |
| Admin mitra | [Login Mitra](https://teduh-alam-id.vercel.app/admin/login.html) | `hakim` | `hakim123456789` |

## Teknologi

- HTML, CSS, dan JavaScript untuk antarmuka pengguna.
- PHP untuk API dan pemrosesan logika aplikasi.
- MySQL untuk menyimpan akun, katalog, pesanan, dan pembayaran.

## Struktur proyek

```text
public/       Halaman pelanggan dan admin, aset, serta entry point API
backend/      Bootstrap aplikasi, router lokal, dan skrip setup
database/     Skema SQL dan diagram relasi
storage/      Penyimpanan berkas unggahan
docs/         Dokumentasi deployment
```

## Menjalankan secara lokal

Siapkan PHP 8.1+, MySQL, serta ekstensi PDO MySQL, fileinfo, dan GD.

1. Impor `database/schema.sql` ke MySQL.
2. Buat konfigurasi `.env` di root proyek dan isi koneksi database. Untuk login Google, tambahkan konfigurasi OAuth sesuai [panduan deployment](docs/DEPLOYMENT.md).
3. Buat akun super admin dengan menjalankan `php backend/bin/create-super-admin.php` dengan variabel lingkungan `ADMIN_USERNAME`, `ADMIN_EMAIL`, `ADMIN_NAME`, dan `ADMIN_PASSWORD`.
4. Jalankan server dari root proyek.

   ```sh
   php -S 127.0.0.1:8000 -t public backend/router.php
   ```

Buka [http://127.0.0.1:8000](http://127.0.0.1:8000). Login mitra tersedia di `/admin/login.html`.

Panduan konfigurasi produksi tersedia di [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md). Gunakan akun di atas untuk demo dan hindari memakai ulang kata sandinya di layanan lain.
