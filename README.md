# KampusLMS — Kelompok 07 (Kelas B)

**Aplikasi Produksi (HTTPS):** [https://kampuslms-b-kelompok-07-production.up.railway.app](https://kampuslms-b-kelompok-07-production.up.railway.app)

KampusLMS adalah sistem manajemen pembelajaran berbasis web menggunakan Laravel 12 untuk pengelolaan mata kuliah, materi perkuliahan, penugasan, pengumpulan berkas privat, penilaian, serta notifikasi asinkron melalui database queue.

---

## Anggota dan Pembagian Kerja

Pembagian kerja berikut disusun berdasarkan riwayat kontribusi pada repositori (`git shortlog`):

| Nama | NIM | Akun Git | Bagian yang Dikerjakan |
|---|---|---|---|
| Vanessa Marie Tandiarru | 10251118 | `Vexusian` / `Vanessa Marie Tandiarru` | Autentikasi & otorisasi (Policy/Gate), caching dashboard, fitur impor/ekspor CSV & XLSX (`DataExchangeController`), konfigurasi deployment Railway/Docker, serta perbaikan konsistensi penugasan |
| Wahyu Ramadan | 10241074 | `wahyyrmdann` / `forbidenperson` | Inisialisasi proyek, sistem event & queue notifikasi (`NotificationController`, Listeners), pengelolaan materi, serta refactoring `DataExchangeService` dan fitur diferensiasi |
| Zalfa Putri Sopyandi | 10241076 | `ZalfaPutriSopyandi` / `Zalfa Putri` | Perancangan skema database & migrasi, pengujian fitur & keamanan (`Minggu14FeatureTest`), validasi upload materi, serta perbaikan tampilan mata kuliah |
| Tresia Uyang | 10241072 | `10241072-jpg` / `Tresia` | Antarmuka Blade UI, penyesuaian pesan notifikasi, pengujian akun demo & responsivitas mobile, serta dokumentasi praktikum |

---

## Fitur

### Fitur Wajib
- **Autentikasi & Otorisasi Berbasis Peran:** Pemisahan hak akses untuk `admin`, `dosen`, dan `mahasiswa` dengan middleware role, Laravel Policy (`Gate::authorize`), serta proteksi login (`throttle:5,1`).
- **Mata Kuliah & Enrollment:** Pengelolaan mata kuliah oleh admin, penugasan dosen pengampu, dan pendaftaran mahasiswa ke kelas.
- **Materi Perkuliahan:** Unggah materi berbentuk teks, tautan eksternal, atau berkas privat (PDF/DOC/PPT) yang dilindungi otorisasi saat diunduh.
- **Penugasan & Pengumpulan Tugas:** Pembuatan tugas dengan batas waktu (`due_at`), opsi keterlambatan (`allow_late`), pencatatan status tepat waktu/terlambat di server, penyimpanan berkas di disk privat (`storage/app/private`), dan proteksi unduhan anti-IDOR.
- **Penilaian & Rekap Nilai:** Pemberian nilai (0–100) serta umpan balik oleh dosen pengampu dan halaman rekap nilai per mata kuliah.
- **Notifikasi Asinkron:** Pengiriman notifikasi tugas baru dan nilai masuk melalui Event, Listener (`ShouldQueue`), dan database queue worker.
- **REST API:** Endpoint terproteksi Laravel Sanctum untuk autentikasi token, mata kuliah, tugas, pengumpulan, penilaian, dan notifikasi.

### Fitur Diferensiasi: Impor & Ekspor Data Akademik (CSV / XLSX)
- Impor data mahasiswa massal dan impor nilai mata kuliah oleh dosen pengampu melalui `DataExchangeController`, `DataExchangeService`, dan `SimpleSpreadsheetService`.
- Ekspor rekapitulasi nilai akhir dan huruf mutu dalam format CSV dan XLSX dengan sanitasi formula injection.
- Pencatatan riwayat proses impor ke tabel `import_logs` beserta validasi batas skor, kepesertaan kelas, dan pencegahan overwrite role admin/dosen.

---

## Teknologi
- **Backend:** PHP ^8.2 (8.3/8.4), Laravel 12
- **Database:** MySQL 8.x (SQLite `:memory:` untuk automated test)
- **Frontend:** Laravel Blade, Vite
- **Queue & Cache:** Database Queue & Database Cache
- **API Auth:** Laravel Sanctum

---

## Instalasi Lokal

### Kebutuhan Sistem
- PHP ^8.2 dengan ekstensi `pdo`, `pdo_mysql`, `pdo_sqlite`, `fileinfo`, `mbstring`, `openssl`, `curl`, `zip`
- Composer ^2.x
- MySQL 8.x / MariaDB 11.x
- Node.js 18+ & npm

### Langkah Instalasi

1. **Clone repositori:**
   ```bash
   git clone https://github.com/Vexusian/kampuslms-B-kelompok-07.git
   cd kampuslms-B-kelompok-07
   ```

2. **Pasang dependensi PHP dan frontend:**
   ```bash
   composer install
   npm install
   ```

3. **Salin berkas environment dan buat key aplikasi:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Sesuaikan `.env` untuk database, zona waktu, dan queue:**
   ```env
   APP_TIMEZONE=Asia/Jakarta

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kampuslms
   DB_USERNAME=root
   DB_PASSWORD=

   QUEUE_CONNECTION=database
   ```

5. **Jalankan migrasi dan seeder:**
   ```bash
   php artisan migrate --seed
   ```
   *(Jika hanya ingin mengisi 3 akun demo dasar tanpa data dummy penuh, gunakan `php artisan db:seed --class=DemoAccountSeeder`.)*

6. **Tautkan storage dan jalankan aplikasi:**
   ```bash
   php artisan storage:link
   php artisan serve
   ```
   Untuk memproses antrean notifikasi di terminal terpisah:
   ```bash
   php artisan queue:work
   ```

---

## Akun Demo

Akun standar yang disediakan oleh `DemoAccountSeeder` dan `DatabaseSeeder`:

| Peran | Email | Password Lokal Default |
|---|---|---|
| Admin | `admin@kampuslms.test` | `password` |
| Dosen | `dosen@kampuslms.test` | `password` |
| Mahasiswa | `mahasiswa@kampuslms.test` | `password` |

*Catatan: Pada server produksi, nilai password akun demo mengikuti variabel environment `DEMO_PASSWORD` jika dikonfigurasi.*

---

## Menjalankan Pengujian Otomatis

Seluruh pengujian berjalan menggunakan SQLite `:memory:` sesuai `phpunit.xml`:

```bash
# Jalankan seluruh feature & unit test
php artisan test

# Jalankan test spesifik
php artisan test --filter=NotificationWorkflowTest
```

---

## Deployment

Aplikasi di-deploy ke **Railway** menggunakan `Dockerfile` (`php:8.4-apache`) dengan layanan **MySQL 8.0** dan environment produksi (`APP_ENV=production`, `APP_DEBUG=false`, `QUEUE_CONNECTION=database`).

Ringkasan perintah manajemen antrean di server:
```bash
php artisan queue:work database --queue=default --tries=3 --timeout=60
php artisan queue:failed
php artisan queue:retry all
```

Langkah deployment lengkap dari awal beserta bukti pengujian keamanan produksi tercatat di [docs/deployment.md](docs/deployment.md).

---

## Struktur Dokumentasi

- [docs/api.md](docs/api.md) — kontrak endpoint REST API Sanctum
- [docs/keamanan.md](docs/keamanan.md) — daftar titik rawan keamanan, proteksi Policy/middleware, dan test penutupnya
- [docs/performa.md](docs/performa.md) — pengukuran query N+1, eager loading, indexing, dan caching
- [docs/deployment.md](docs/deployment.md) — panduan deployment Railway dan hasil verifikasi keamanan produksi
- [docs/debugging.md](docs/debugging.md) — studi kasus debugging sepanjang semester dan test pencegah regresinya
- `docs/integrasi.md` — dokumentasi uji alur penuh di server produksi *(dibuat setelah pengujian produksi dijalankan)*

---

## Lisensi

Proyek ini menggunakan [MIT License](LICENSE).
