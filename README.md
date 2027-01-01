# TeduhAlam

TeduhAlam adalah aplikasi penyewaan perlengkapan camping dengan katalog pelanggan, pemesanan, dashboard mitra, dan pengelolaan akun mitra.

[Demo TeduhAlam](https://teduh-alam-id.vercel.app)

## Alur penggunaan

1. Pelanggan melihat katalog, memilih perlengkapan dan tanggal sewa, lalu masuk dengan akun Google untuk melanjutkan pemesanan.
2. Sistem memeriksa ketersediaan pada rentang tanggal sewa dan mencatat pesanan beserta data pembayaran.
3. Mitra mengelola katalog serta memeriksa pesanan dan pembayaran melalui dashboard.
4. Super admin mengelola akun mitra, termasuk status dan perpanjangan akun.

## Akun demo

| Peran | Halaman masuk | Username | Password |
| --- | --- | --- | --- |
| Super admin | [Super Admin](https://teduh-alam-id.vercel.app/admin/super-admin.html) | `superadmin@gmail.com` | `sahabatselamanya123` |
| Admin mitra | [Login Mitra](https://teduh-alam-id.vercel.app/admin/login.html) | `hakim` | `hakim123456789` |

## Arsitektur dan teknologi

Antarmuka HTML, CSS, dan JavaScript berkomunikasi dengan API PHP. API menangani logika pemesanan, katalog, pembayaran, dan akun menggunakan MySQL sebagai penyimpanan data. Google OAuth digunakan untuk login pelanggan.

## Struktur proyek

```text
public/       Halaman pelanggan dan admin, aset, serta API
backend/      Bootstrap aplikasi, router lokal, dan skrip setup
database/     Skema SQL dan diagram relasi
storage/      Penyimpanan berkas unggahan
docs/         Dokumentasi deployment
```
