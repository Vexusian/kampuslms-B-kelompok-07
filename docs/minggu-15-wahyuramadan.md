# Catatan Praktikum Minggu 15 — Peer Code Walkthrough & Pemahaman Lintas Fitur

- **Nama:** Wahyu Ramadan
- **NIM:** 10241074
- **Kelas / Kelompok:** Pemrograman Web (Kelas B - Kelompok 07)
- **Pasangan Walkthrough:** Zalfa Putri Sopyandi (NIM 10241076)

---

## 1. Sesi 1 — Fitur yang Saya Pelajari (Penjelasan dari A ke B)

- **Pembuat Fitur (A):** Zalfa Putri Sopyandi (Commit `16f9e1d`)
- **Pendengar & Penanya (B):** Wahyu Ramadan
- **Fitur yang Dipelajari:** **Sistem Notifikasi Asinkron (Event, Listener, Database Queue), Navbar Badge, dan Halaman Notifikasi**

### A. Alur Fitur (Dipelajari & Dijelaskan Ulang Tanpa Bantuan A)

1. **Pemicuan Event (*Trigger*):**
   - **Tugas Baru Dipublikasikan:** Saat dosen menyimpan tugas baru melalui `Api\AssignmentController@store` (maupun jalur web), sistem memanggil `AssignmentPublished::dispatch($assignment)`.
   - **Nilai Diberikan:** Saat dosen menyimpan nilai melalui `SubmissionController@grade` atau `Api\SubmissionController@grade` (serta saat impor nilai di `DataExchangeService@importGrades`), sistem memanggil `GradeSubmitted::dispatch($grade)`.
2. **Pemrosesan Asinkron via Antrean (*Database Queue*):**
   - Listener `SendAssignmentPublishedNotification` dan `SendGradeSubmittedNotification` mengimplementasikan `ShouldQueue` (dengan `$tries = 3` dan `backoff() = [10, 30, 60]`), sehingga pengiriman notifikasi tidak memblokir respons HTTP dosen.
   - Job dicatat ke tabel `jobs` dan dieksekusi oleh `php artisan queue:work`.
   - Listener melakukan *eager loading* (`loadMissing('course.students')` pada tugas baru, dan `loadMissing('submission.student', 'submission.assignment.course')` pada nilai) untuk mencegah masalah query $N+1$.
3. **Penyimpanan Payload Notifikasi:**
   - `NewAssignmentNotification` mengirim notifikasi ke seluruh mahasiswa yang terdaftar di mata kuliah terkait via `Notification::send($students, ...)`.
   - `GradeSubmittedNotification` mengirim notifikasi khusus hanya ke mahasiswa pemilik submission (`$student->notify(...)`). Demi privasi data penilaian, payload `toArray()` pada `notifications.data` **tidak menyertakan skor angka maupun teks umpan balik**, melainkan hanya judul tugas, nama mata kuliah, `submission_id`, dan pesan ajakan membuka detail.
4. **Tampilan UI & Penandaan Dibaca:**
   - Pada navbar di `resources/views/components/layout.blade.php`, pengguna yang terautentikasi melihat ikon lonceng dengan badge merah yang menghitung `auth()->user()->unreadNotifications->count()`.
   - Halaman daftar notifikasi tersedia di `GET /notifications` (`resources/views/notifications/index.blade.php`).
   - Saat notifikasi diklik (`PATCH /notifications/{id}/read`), `NotificationController@markAsRead` menandai `read_at`, lalu mengarahkan pengguna sesuai `data['type']`:
     - `new_assignment` $\rightarrow$ ke `assignments.show`
     - `grade_submitted` / `grade_received` $\rightarrow$ ke `submissions.show`

### B. Pertanyaan yang Diajukan Selama Sesi

1. *Mengapa `GradeSubmittedNotification` tidak langsung menampilkan nilai angka di teks notifikasi?*  
   **Jawaban:** Untuk menjaga privasi penilaian agar data sensitif (skor & feedback) tidak terekspos di ringkasan notifikasi, sehingga mahasiswa tetap melewati pengecekan otorisasi `SubmissionPolicy@view` saat membuka halaman detail.
2. *Apa yang terjadi jika queue worker gagal mengirim notifikasi karena koneksi database sempat putus?*  
   **Jawaban:** Job akan dicoba ulang hingga 3 kali dengan jeda backoff eksponensial 10 detik, 30 detik, dan 60 detik; jika masih gagal, method `failed()` akan mencatat log error permanen ke `storage/logs/laravel.log`.
3. *Mengapa perlu `loadMissing()` di dalam `handle()` listener?*  
   **Jawaban:** Karena model yang di-serialize ke queue hanya menyimpan ID/atribut dasar; saat job dijalankan ulang oleh worker, relasi belum dimuat sehingga `loadMissing()` mencegah lazy loading / query $N+1$.

---

## 2. Sesi 2 — Pertukaran Peran (Penjelasan dari B ke A)

- **Pembuat Fitur (Menjelaskan):** Wahyu Ramadan
- **Pendengar & Penanya:** Zalfa Putri Sopyandi
- **Fitur yang Dijelaskan:** **Impor/Ekspor Data Mahasiswa & Nilai (CSV/XLSX)** (`DataExchangeController`, `DataExchangeService`, `SimpleSpreadsheetService`)

### Ringkasan Alur yang Dijelaskan
1. **Pemisahan Lapisan (*Thin Controller & Service*):** `DataExchangeController` hanya menangani otorisasi peran/kepemilikan kelas, pengecekan status `archived`, dan validasi file upload (`mimes:csv,txt,xlsx`, maks 2 MB), sedangkan pemrosesan data ditangani oleh `DataExchangeService`.
2. **Dukungan CSV & XLSX Mandiri:** `SimpleSpreadsheetService` membaca dan men-stream file CSV (UTF-8 BOM) dan XLSX (OpenXML via `ZipArchive`) tanpa library eksternal.
3. **Keamanan & Integritas Data:**
   - Sanitasi **CSV/Formula Injection (CWE-1236)** lewat `sanitizeCell()` (menambahkan `'` pada sel berawalan `=`, `+`, `-`, `@`, `\t`, `\r`).
   - Proteksi anti-eskalasi role pada impor mahasiswa (akun `admin`/`dosen` tidak bisa ditimpa).
   - Validasi keterdaftaran `course_user` dan batas `max_score` pada impor nilai, dibungkus `DB::transaction`, lalu dicatat ke tabel audit `import_logs`.

---

## 3. Pertanyaan yang Belum Terjawab (Tindak Lanjut)

1. **Eksekusi Queue Worker di Lingkungan Produksi Railway:**  
   Pada konfigurasi `Dockerfile` saat ini, container hanya menjalankan `apache2-foreground` (`CMD` utama) tanpa menjalankan `php artisan queue:work` di dalam proses yang sama. Perlu dipastikan apakah di Railway sudah tersedia *service/worker* terpisah yang menjalankan `kampuslms-worker.conf` (`queue:work`), atau apakah `QUEUE_CONNECTION` di produksi disetel ke `sync` jika worker terpisah belum aktif.
2. **Pembersihan Notifikasi Lama (`notifications`):**  
   Belum ada mekanisme *pruning* atau jadwal pembersihan otomatis untuk notifikasi yang sudah dibaca dan berusia lama agar ukuran tabel `notifications` tidak terus membengkak.
