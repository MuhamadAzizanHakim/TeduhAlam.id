# Arsitektur TeduhAlam

TeduhAlam menghubungkan pelanggan dengan mitra penyewaan perlengkapan camping. Halaman pelanggan, dashboard mitra, dan pengelolaan akun menggunakan API PHP yang sama.

## Komponen

| Komponen | Tanggung jawab |
| --- | --- |
| `public/` | Halaman HTML, aset antarmuka, dan endpoint API. |
| `backend/` | Inisialisasi aplikasi, akses database, router lokal, dan skrip data awal. |
| `database/` | Skema MySQL, migrasi, dan diagram relasi. |
| `storage/` | Penyimpanan berkas unggahan pada lingkungan dengan filesystem persisten. |

## Alur data

1. Antarmuka mengirim permintaan ke API di `/api/v1`.
2. API memproses permintaan dan membaca atau menulis data ke MySQL.
3. API mengembalikan respons yang digunakan antarmuka untuk menampilkan hasil.

## Pemesanan dan akun

Pelanggan memilih perlengkapan dan tanggal sewa. Sistem memeriksa ketersediaan, mencatat detail pemesanan, dan menyimpan data pembayaran. Mitra mengelola katalog serta memeriksa pesanan dan pembayaran melalui dashboard. Super admin mengelola akun mitra dan perpanjangannya.

Pelanggan dapat masuk dengan Google atau email dan password. Antarmuka menyediakan kedua pilihan pada halaman masuk dan pendaftaran.

## Model data

- `tenda`, `galeri_tenda`, dan `kelengkapan_tenda` menyimpan informasi katalog.
- `pemesanan` dan tabel detail menyimpan barang serta tambahan yang dipesan.
- `pembayaran` menyimpan data pembayaran pesanan.
- `akun_admin_mitra`, `super_admin`, dan tabel pelanggan menyimpan data akun sesuai peran.

Lihat [diagram relasi](../database/ERD.mmd) dan [skema SQL](../database/schema.sql) untuk hubungan antartabel.

## Konteks hosting

Konfigurasi [Vercel](../vercel.json) mengarahkan halaman statis, API PHP, dan permintaan media ke entry point masing-masing. Database menyimpan data operasional aplikasi.
