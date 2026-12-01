# KampusLMS — Kelompok 07 (Kelas B)

**Aplikasi Produksi (HTTPS):** [https://kampuslms-b-kelompok-07-production.up.railway.app](https://kampuslms-b-kelompok-07-production.up.railway.app)

KampusLMS adalah sistem manajemen pembelajaran berbasis web menggunakan Laravel 12 untuk pengelolaan mata kuliah, materi perkuliahan, penugasan, pengumpulan berkas privat, penilaian, serta notifikasi asinkron melalui database queue.

---

## Anggota

| Nama | NIM | Bagian yang Dikerjakan |
|---|---|---|
| Vanessa Marie Tandiarru | 10251118 | Inisialisasi proyek, autentikasi & otorisasi, fitur impor/ekspor data, dan konfigurasi deployment produksi |
| Wahyu Ramadan | 10241074 | Sistem notifikasi antrean, pengelolaan materi, dan penyempurnaan fitur diferensiasi |
| Zalfa Putri Sopyandi | 10241076 | Skema basis data & migrasi, pengujian keamanan & fitur, validasi materi, dan tampilan mata kuliah |
| Tresia Uyang | 10241072 | Antarmuka pengguna (Blade UI), responsivitas tampilan mobile, pengujian akun demo, dan dokumentasi |

---

## Fitur

### Wajib
- **Manajemen Akun & Peran:** Login dan pemisahan hak akses untuk Admin, Dosen, dan Mahasiswa.
- **Mata Kuliah & Peserta Kelas:** Pengelolaan data mata kuliah, penugasan dosen pengampu, dan pendaftaran mahasiswa ke kelas.
- **Materi Perkuliahan:** Berbagi materi ajar berupa berkas dokumen maupun tautan eksternal untuk mahasiswa terdaftar.
- **Penugasan & Pengumpulan:** Pembuatan tugas dengan batas waktu dan opsi izin keterlambatan, serta pengumpulan jawaban oleh mahasiswa.
- **Penilaian & Rekap Nilai:** Pemberian nilai beserta catatan umpan balik dan halaman rekap nilai per mata kuliah.
- **Notifikasi:** Pemberitahuan otomatis di dalam aplikasi saat ada tugas baru atau nilai yang sudah keluar.

### Diferensiasi: Impor & Ekspor Data (CSV / XLSX)
- Impor data akun mahasiswa secara massal oleh Admin menggunakan format CSV atau XLSX.
- Ekspor dan impor rekap nilai mata kuliah beserta nilai akhir dan huruf mutu dalam format CSV atau XLSX oleh Dosen pengampu.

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
- `docs/integrasi.md` — hasil uji alur penuh di server produksi

---

## Lisensi

Proyek ini menggunakan [MIT License](LICENSE).
