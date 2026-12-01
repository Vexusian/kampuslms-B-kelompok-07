# Catatan Lengkap Perintah & Fungsi Penting — KampusLMS (Kuis / Wawancara Akhir)

Dokumen ini merangkum seluruh perintah eksekusi proyek **KampusLMS (Laravel 12)** dari awal instalasi hingga deployment produksi, beserta daftar fungsi/method penting yang ada di basis kode.

---

## Daftar Isi

1. [Perintah Lengkap: Setup Awal sampai Jalan di Lokal](#1-perintah-lengkap-setup-awal-sampai-jalan-di-lokal)
2. [Perintah Database, Migrasi, & Seeding](#2-perintah-database-migrasi--seeding)
3. [Perintah Menjalankan Server & Queue Worker](#3-perintah-menjalankan-server--queue-worker)
4. [Perintah Pengujian Otomatis (PHPUnit / Artisan Test)](#4-perintah-pengujian-otomatis-phpunit--artisan-test)
5. [Perintah Skrip Keamanan & Debugging (Bash / Curl)](#5-perintah-skrip-keamanan--debugging-bash--curl)
6. [Perintah Git & Deployment Produksi (Railway)](#6-perintah-git--deployment-produksi-railway)
7. [Fungsi & Method Penting di Basis Kode](#7-fungsi--method-penting-di-basis-kode)
8. [Daftar Akun Demo Seeder & Endpoint Kunci](#8-daftar-akun-demo-seeder--endpoint-kunci)

---

## 1. Perintah Lengkap: Setup Awal sampai Jalan di Lokal

```bash
# 1. Clone repositori
git clone https://github.com/Vexusian/kampuslms-B-kelompok-07.git
cd kampuslms-B-kelompok-07

# 2. Install dependensi PHP & Node.js
composer install
npm install

# 3. Salin file konfigurasi & generate APP_KEY
cp .env.example .env
php artisan key:generate

# 4. Buat symlink storage publik (jika diperlukan untuk aset publik)
php artisan storage:link

# 5. Build aset frontend (opsional jika menggunakan Vite)
npm run build
```

---

## 2. Perintah Database, Migrasi, & Seeding

```bash
# Menjalankan semua migrasi yang belum dieksekusi
php artisan migrate

# Menghapus seluruh tabel, migrasi ulang dari nol, dan mengisi data dummy seeder
php artisan migrate:fresh --seed

# Menguji reversibilitas migrasi (memastikan method down() dan up() berjalan lancar)
php artisan migrate:refresh

# Menjalankan seeder saja secara terpisah
php artisan db:seed
```

---

## 3. Perintah Menjalankan Server & Queue Worker

```bash
# 1. Jalankan server web lokal Laravel (http://127.0.0.1:8000)
php artisan serve

# 2. Jalankan Vite dev server (di terminal terpisah, untuk hot-reload CSS/JS)
npm run dev

# 3. Jalankan Queue Worker agar notifikasi database asinkron diproses
php artisan queue:work

# Alternatif mode development (otomatis reload saat kode berubah):
php artisan queue:listen --tries=1

# Restart worker setelah update kode di produksi:
php artisan queue:restart
```

---

## 4. Perintah Pengujian Otomatis (PHPUnit / Artisan Test)

Seluruh test menggunakan database SQLite in-memory (`:memory:`) sesuai konfigurasi `phpunit.xml`.

```bash
# Menjalankan seluruh test suite (80 test, 256 assertions)
php artisan test

# Menjalankan file test tertentu
php artisan test tests/Feature/DataExchangeTest.php
php artisan test tests/Feature/Minggu14FeatureTest.php
php artisan test tests/Feature/Minggu7AuthTest.php
php artisan test tests/Feature/Minggu6ApiTest.php
php artisan test tests/Feature/Minggu5Test.php
php artisan test tests/Feature/NotificationWorkflowTest.php

# Menjalankan satu method test spesifik (--filter)
php artisan test --filter=test_unduhan_submission_ditolak_untuk_bukan_pemilik
php artisan test --filter=test_import_grades_rejected_when_course_archived
php artisan test --filter=test_pengumpulan_tugas_ditolak_setelah_deadline_bila_allow_late_false
```

---

## 5. Perintah Skrip Keamanan & Debugging (Bash / Curl)

Di Windows (PowerShell/CMD), jalankan skrip `.sh` menggunakan `bash` bawaan Git/Laragon:

```bash
# 1. Uji Studi Kasus 2 (Celah IDOR pada /submissions/{id}/download)
bash scripts/testDebugging.sh http://localhost:8000
bash scripts/testDebugging.sh https://kampuslms-b-kelompok-07-production.up.railway.app

# 2. Uji Keamanan Otorisasi & Anti-IDOR Produksi
bash scripts/test-auth.sh
bash scripts/test-auth.sh http://localhost:8000

# 3. Uji Otorisasi Lokal dengan Simulasi Login (/dev/login)
bash scripts/test-authz.sh

# 4. Uji Endpoint API Sanctum
bash scripts/test-api.sh
```

---

## 6. Perintah Git & Deployment Produksi (Railway)

Railway men-deploy otomatis dari branch **`main`** menggunakan `Dockerfile`.

```bash
# Cek status perubahan & branch aktif
git status
git branch -a

# Cek kontribusi per anggota untuk pencocokan tabel README
git shortlog -sn --all

# Commit perubahan di branch kerja (misal: wahyu)
git add .
git commit -m "feat: deskripsi perubahan"
git push origin wahyu

# Merge ke main untuk memicu deploy ke produksi Railway
git checkout main
git pull origin main
git merge wahyu
git push origin main
```

**Perintah yang otomatis dijalankan oleh `Dockerfile` saat container produksi start:**
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan migrate --force
```

**Skrip deploy manual (`deploy.sh`) jika dijalankan langsung di server:**
```bash
bash deploy.sh
```

---

## 7. Fungsi & Method Penting di Basis Kode

### A. Controllers (`app/Http/Controllers/`)

| File | Method Penting | Fungsi Utama |
|---|---|---|
| `AuthController.php` | `store()`, `destroy()` | Autentikasi web (`Auth::attempt`), regenerasi session (`session()->regenerate()`), logout & invalidasi session. |
| `CourseController.php` | `index()` | **Query Scoping** berdasarkan role (`admin` semua, `dosen` kelas ajarnya, `mahasiswa` kelas terdaftar) + `with('lecturer')`. |
| `CourseController.php` | `show()`, `grades()` | Menampilkan detail mata kuliah, daftar mahasiswa untuk enrollment, serta rekap nilai kelas. |
| `CourseController.php` | `enroll()`, `unenroll()` | Mendaftarkan/mengeluarkan mahasiswa (`attach`/`detach` di `course_user`) dengan otorisasi `Gate::authorize('enroll', $course)` dan reset cache dashboard. |
| `SubmissionController.php` | `store()`, `grade()`, `download()` | Pengumpulan tugas, pemberian nilai & feedback, serta pengunduhan berkas privat dengan `Gate::authorize('view', $submission)`. |
| `MaterialController.php` | `store()`, `download()` | Unggah & unduh materi kuliah privat dengan perlindungan `MaterialPolicy`. |
| `DataExchangeController.php` | `exportStudents()`, `studentTemplate()`, `importStudents()` | Endpoint admin untuk ekspor, template, dan impor data mahasiswa (CSV/XLSX). |
| `DataExchangeController.php` | `exportGrades()`, `gradesTemplate()`, `importGrades()` | Endpoint dosen/admin untuk ekspor rekap nilai, template, dan impor nilai (CSV/XLSX) dengan pengecekan kepemilikan MK & status `archived`. |
| `UserController.php` | `index()`, `store()`, `update()`, `destroy()` | CRUD user oleh Admin (memakai `Hash::make()` untuk password). |
| `NotificationController.php` | `index()`, `markAsRead()`, `markAllAsRead()` | Menampilkan daftar notifikasi dan menandai sudah dibaca. |

---

### B. Services (`app/Services/`)

| File | Method Penting | Fungsi Utama |
|---|---|---|
| `DataExchangeService.php` | `importStudents()`, `importGrades()` | Validasi baris CSV/XLSX, proteksi anti-eskalasi role (dilarang menimpa `admin`/`dosen`), cek `course_user` & `max_score`, `DB::transaction`, dispatch `GradeSubmitted`, dan catat ke `import_logs`. |
| `DataExchangeService.php` | `exportStudents()`, `exportGrades()`, `studentTemplate()`, `gradesTemplate()` | Menghitung `Nilai Akhir MK` & `Huruf Mutu` per mahasiswa, lalu memanggil stream CSV/XLSX. |
| `SimpleSpreadsheetService.php` | `sanitizeCell()` | **Mitigasi Formula/CSV Injection (CWE-1236)**: menambah awalan `'` jika sel diawali `=`, `+`, `-`, `@`, `\t`, `\r`. |
| `SimpleSpreadsheetService.php` | `getGradeLetter()` | Konversi nilai akhir numerik ke huruf mutu (`A`, `AB`, `B`, `BC`, `C`, `D`, `E`). |
| `SimpleSpreadsheetService.php` | `streamCsv()`, `streamXlsx()`, `readSpreadsheet()`, `readCsv()`, `readXlsx()` | Baca/tulis format CSV (UTF-8 BOM) dan XLSX (OpenXML via `ZipArchive`) tanpa library eksternal. |

---

### C. Policies (`app/Policies/`)

| Policy | Method Penting | Aturan Otorisasi |
|---|---|---|
| `CoursePolicy.php` | `view()`, `create()`, `update()`, `delete()`, `enroll()` | `create`/`delete` khusus `admin`; `update`/`enroll` untuk `admin` atau `dosen` pemilik (`lecturer_id`); `view` juga mengizinkan mahasiswa yang terdaftar di kelas. |
| `SubmissionPolicy.php` | `view()`, `viewAny()` | Mahasiswa hanya boleh melihat/mengunduh submission miliknya sendiri (`$submission->user_id === $user->id`); dosen pengampu & admin boleh melihat seluruh submission kelas. |
| `GradePolicy.php` | `view()`, `create()`, `update()`, `delete()` | Pemberian/perubahan nilai hanya oleh dosen pengampu mata kuliah terkait. |
| `MaterialPolicy.php` | `view()`, `create()` | Materi hanya bisa dilihat/diunduh anggota kelas; unggah hanya oleh admin/dosen pengampu. |
| `AssignmentPolicy.php` | `view()` | Tugas hanya bisa dilihat anggota kelas terkait. |

---

### D. Event, Listener, & Notifikasi (`app/Events/`, `app/Listeners/`, `app/Notifications/`)

| Komponen | Class | Fungsi |
|---|---|---|
| Event | `AssignmentPublished`, `GradeSubmitted` | Dipicu saat tugas dipublikasikan atau nilai disimpan. |
| Listener | `SendAssignmentPublishedNotification`, `SendGradeSubmittedNotification` | Mengimplementasikan `ShouldQueue` untuk memproses pengiriman notifikasi secara asinkron via tabel `jobs`. |
| Notification | `NewAssignmentNotification`, `GradeSubmittedNotification` | Menyimpan payload notifikasi ke tabel `notifications` (kanal `database`). |

---

### E. Service Provider (`app/Providers/AppServiceProvider.php`)

| Method | Fungsi Penting |
|---|---|
| `boot()` | 1. `Model::preventLazyLoading(! app()->isProduction())` — mendeteksi query $N+1$ saat pengembangan lokal.<br>2. `URL::forceScheme('https')` saat `production` — memaksa seluruh URL aset dan route menggunakan HTTPS. |

---

## 8. Daftar Akun Demo Seeder & Endpoint Kunci

**Akun Demo (`DatabaseSeeder.php`):**
- **Admin:** `admin@kampuslms.test` / `password`
- **Dosen:** `dosen@kampuslms.test` / `password`
- **Mahasiswa:** `mahasiswa@kampuslms.test` / `password`

**Endpoint Penting:**
- Login Web: `GET /login` (`POST /login` dengan `throttle:5,1`)
- Simulasi Login Lokal (hanya `local`/`testing`): `GET /dev/login/{user}`
- Daftar User & Impor/Ekspor Mahasiswa (Admin): `GET /admin/users`
- Detail Mata Kuliah & Enrollment: `GET /courses/{course}`
- Rekap Nilai & Impor/Ekspor Nilai (CSV/XLSX): `GET /courses/{course}/grades`
- Unduh Berkas Privat Submission (Anti-IDOR): `GET /submissions/{submission}/download`
- Notifikasi: `GET /notifications`
