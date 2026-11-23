# Sistem Informasi Klinik

## 1. Ringkasan

Sistem Informasi Klinik merupakan aplikasi berbasis web Laravel untuk membantu pengelolaan kegiatan klinik, mulai dari pendaftaran pasien, pengelolaan antrian, pemeriksaan dokter, resep obat, stok obat, penyerahan obat, hingga laporan.

Aplikasi juga memiliki versi Android untuk pasien agar dapat mengambil antrian, melihat status antrian, riwayat kunjungan, dan informasi struk.

## 2. Teknologi

| Teknologi | Penggunaan |
|---|---|
| PHP 8.4 | Bahasa backend |
| Laravel 13 | Framework web dan backend |
| SQLite | Database |
| Blade | Tampilan web |
| Tailwind CSS | Styling |
| Vite | Build frontend |
| Ionic React | Framework aplikasi mobile |
| React 19 | UI mobile |
| TypeScript | Pengembangan mobile |
| Capacitor 8 | Build Android |
| Sanctum | Autentikasi API |

## 3. Cara Menjalankan Server

### Persyaratan

- PHP 8.3+
- Composer
- Node.js dan npm
- Git

### Instalasi

Clone repository:

```bash
git clone URL_REPOSITORY
cd klinik
```

Install dependency:

```bash
composer install
```

Salin konfigurasi:

```bash
cp .env.example .env
```

Generate key:

```bash
php artisan key:generate
```

Buat database SQLite:

```bash
touch database/database.sqlite
```

Jalankan migration:

```bash
php artisan migrate
```

Import data awal:

```bash
php artisan app:import-data
```

Jalankan seeder:

```bash
php artisan db:seed
```

Build frontend:

```bash
npm install
npm run build
```

Jalankan server:

```bash
php artisan serve
```

Aplikasi dapat diakses melalui `http://127.0.0.1:8000`.

### Konfigurasi Pusat Farmasi

Isi URL dan API key layanan pada file `.env`:

```env
LAYANAN_URL=
LAYANAN_API_KEY=
```

Layanan dipanggil dari server. Jika layanan tidak tersedia, aplikasi tetap dapat berjalan.

## 4. Cara Memasang APK

APK tersedia di `apk/klinik.apk`.

1. Salin APK ke perangkat Android.
2. Buka file APK.
3. Izinkan instalasi dari sumber lain jika diminta.
4. Install aplikasi.
5. Pastikan HP dan server terhubung ke jaringan yang sama.

Alamat server API pada aplikasi perlu disesuaikan jika menggunakan jaringan berbeda. `localhost` pada HP bukan alamat komputer server.

## 5. Akun Uji

### Admin

| Username | Password | Role |
|---|---|---|
| admin | admin12345 | Admin |

Akun Admin dibuat melalui `AdminSeeder`.

Akun Petugas, Dokter, dan Pasien belum disediakan melalui seeder demo khusus. Akun tersebut dapat dibuat melalui fitur pengelolaan pengguna dan pasien.
## 6. Letak Berkas

| Berkas | Lokasi |
|---|---|
| Migration | `database/migrations/` |
| CSV Pasien | `database/data/pasien.csv` |
| CSV Obat | `database/data/obat.csv` |
| CSV Batch Stok | `database/data/stok_batch.csv` |
| Import CSV | `app/Console/Commands/ImportData.php` |
| Admin Seeder | `database/seeders/AdminSeeder.php` |
| Poli Seeder | `database/seeders/PoliSeeder.php` |
| Main Seeder | `database/seeders/DatabaseSeeder.php` |
| Service Antrian | `app/Services/AntrianService.php` |
| Service Pusat Farmasi | `app/Services/PusatFarmasiService.php` |
| Controller | `app/Http/Controllers/` |
| Route Web | `routes/web.php` |
| Route API | `routes/api.php` |
| Source Android | `mobile/klinik-mobile/` |
| APK | `apk/klinik.apk` |
| ERD | `docs/erd/` |
| UML | `docs/uml/` |

Perintah import data awal:

```bash
php artisan app:import-data
```

Perintah seeder:

```bash
php artisan db:seed
```

## 7. Keputusan Anda

1. NIK digunakan sebagai identitas pasien, divalidasi 16 digit dan tidak boleh duplikat.
2. Nomor rekam medis dibuat oleh sistem.
3. Data CSV dibersihkan saat import, termasuk normalisasi nama, format tanggal, validasi NIK, dan data tidak valid.
4. Obat dikelola berdasarkan kode obat.
5. Stok disimpan per batch agar tanggal kedaluwarsa dapat dipantau.
6. Penyerahan obat menggunakan metode FEFO, yaitu batch dengan tanggal kedaluwarsa terdekat digunakan terlebih dahulu.
7. Jika stok obat tidak cukup, obat tidak diserahkan sebagian dan ditandai beli di luar. Obat lain yang tersedia tetap dapat diserahkan.
8. Harga transaksi disimpan pada transaksi resep/struk agar transaksi lama tidak bergantung pada harga obat terbaru.
9. Biaya konsultasi pasien BPJS adalah Rp0.
10. Aplikasi Android terhubung ke backend melalui API agar data pasien dan antrian terintegrasi.

## 8. Lembar Self-Check

Status berdasarkan implementasi yang telah diperiksa. Fitur yang belum diuji secara langsung tidak dinyatakan selesai.

| No | Kriteria | Status | Catatan |
|---|---|---|---|
| 1 | Registrasi dan pencarian pasien, validasi NIK 16 digit, duplikat ditolak | Belum diverifikasi | Perlu pengujian |
| 2 | Antrian per poli, reset harian, jenis pasien, satu antrian aktif per hari | Belum diverifikasi | Perlu pengujian |
| 3 | Alur status antrian, pemeriksaan, obat, pembatalan | Sebagian | Alur dokter dan penyerahan obat telah diperiksa |
| 4 | Admin kelola Petugas dan Dokter, dokter memiliki poli | Sebagian | Controller admin telah diperiksa |
| 5 | Resep multi-obat dan resep obat stok rendah | Ya | Stok tidak dicek saat dokter meresepkan |
| 6 | Penyerahan FEFO dan batch expired tidak digunakan | Ya | Logika penyerahan telah diperiksa |
| 7 | Stok kurang atau harga kosong, obat tidak diserahkan dan ditandai beli luar | Ya | Logika penyerahan telah diperiksa |
| 8 | Struk konsultasi dan obat, BPJS Rp0, harga transaksi tersimpan | Sebagian | Pembuatan struk dan BPJS Rp0 terverifikasi |
| 9 | Laporan hanya dapat diakses Dokter | Sebagian | Route dokter menggunakan pembatasan role |
| 10 | Import CSV, duplikat NIK, batch, dan batch expired | Sebagian | Import tersedia, perlu pengujian lengkap |
| 11 | Integrasi Pusat Farmasi mengisi harga kosong dan menangani kegagalan layanan | Ya | Service telah diperiksa |
| 12 | Akun pasien, login RM, password, reset, logout | Sebagian | Login API pasien tersedia |
| 13 | APK pasien mengambil antrian hari ini sesuai aturan | Belum diverifikasi | Perlu pengujian |
| 14 | APK melihat antrian, riwayat, struk miliknya sendiri | Belum diverifikasi | Perlu pengujian |

### Fitur Opsional

| Kode | Fitur | Status |
|---|---|---|
| O1 | Peringatan obat hampir expired 30 hari | Belum diverifikasi |
| O2 | Laporan obat paling banyak digunakan | Belum diverifikasi |
| O3 | Cetak riwayat pasien | Belum diverifikasi |
| O4 | Log perubahan stok | Sebagian |
| O5 | Reset password melalui email dan Mailpit | Belum diverifikasi |

## 9. Belum Selesai / Keterbatasan

- Akun demo Petugas, Dokter, dan Pasien belum tersedia melalui seeder khusus.
- Data demo perlu disiapkan untuk presentasi.
- Obat dengan total stok tepat 5 untuk demo belum disiapkan.
- Diagram ERD dan UML belum dibuat atau ditempatkan di folder deliverable.
- Fitur opsional perlu diverifikasi lebih lanjut.
- APK menggunakan alamat IP server lokal yang perlu disesuaikan dengan jaringan.
- Self-check masih membutuhkan pengujian langsung terhadap beberapa kriteria.

## 10. Referensi dan Bantuan

### Referensi

- Laravel: https://laravel.com/docs
- Ionic: https://ionicframework.com/docs
- React: https://react.dev
- Capacitor: https://capacitorjs.com/docs
- Tailwind CSS: https://tailwindcss.com/docs
- SQLite: https://www.sqlite.org/docs.html

### Tools

- Kali Linux
- Visual Studio Code
- Terminal
- Git dan GitHub
- Composer
- npm
- Android Studio / Android SDK
- AI untuk membantu memahami error, debugging, penyusunan kode, dan dokumentasi.

Kode yang dibantu AI diperiksa, dicoba, dan disesuaikan kembali dengan kebutuhan sistem klinik.
