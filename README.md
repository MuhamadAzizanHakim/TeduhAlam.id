# TeduhAlam

TeduhAlam adalah aplikasi penyewaan perlengkapan camping yang menghubungkan pelanggan dengan mitra rental. Pelanggan dapat menjelajahi katalog dan memesan perlengkapan, sementara mitra mengelola katalog, pesanan, dan pembayaran melalui dashboard.

[Demo aplikasi](https://teduh-alam-id.vercel.app)

## Alur aplikasi

1. **Pelanggan** melihat katalog, memilih perlengkapan dan tanggal sewa, lalu dapat masuk menggunakan akun Google untuk melanjutkan pemesanan.
2. **Sistem** memeriksa ketersediaan berdasarkan tanggal dan menyimpan pesanan beserta detail pembayaran ke database.
3. **Mitra** mengelola katalog dan memeriksa pesanan serta pembayaran melalui dashboard.
4. **Super admin** mengelola akun mitra, termasuk status dan perpanjangan akun.

## Akun demo

Domain utama [TeduhAlam](https://teduh-alam-id.vercel.app).

| Peran       | Halaman masuk                                                          | Username               | Password              |
| ----------- | ---------------------------------------------------------------------- | ---------------------- | --------------------- |
| Super admin | [Super Admin](https://teduh-alam-id.vercel.app/admin/super-admin.html) | `superadmin@gmail.com` | `sahabatselamanya123` |
| Admin mitra | [Login Mitra](https://teduh-alam-id.vercel.app/admin/login.html)       | `hakim`                | `hakim123456789`      |

## Teknologi

- HTML, CSS, dan JavaScript untuk antarmuka pengguna.
- PHP untuk API dan pemrosesan logika aplikasi.
- Google OAuth untuk login pelanggan menggunakan akun Google.
- MySQL untuk menyimpan akun, katalog, pesanan, dan pembayaran.

## Struktur proyek

```text
public/       Halaman pelanggan dan admin, aset, serta entry point API
backend/      Bootstrap aplikasi, router lokal, dan skrip setup
database/     Skema SQL dan diagram relasi
storage/      Penyimpanan berkas unggahan
docs/         Dokumentasi arsitektur dan arsip prototipe
```

## Gambaran arsitektur

Antarmuka HTML, CSS, dan JavaScript mengirim permintaan ke API PHP. API memproses data katalog, pemesanan, pembayaran, dan akun, lalu menyimpan atau mengambil data dari MySQL.

Pelanggan menggunakan halaman katalog dan pemesanan. Mitra menggunakan dashboard untuk mengelola data rental, sedangkan super admin mengelola akun mitra.

Detail alur data dan model database tersedia di [dokumentasi arsitektur](docs/ARCHITECTURE.md).
