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


Fitur notifikasi yang dikembangkan oleh Zalfa dimulai ketika dosen menekan tombol submit penugasan atau submit nilai. Di balik layar, controller menjalankan AssignmentPublished::dispatch($assignment) atau GradeSubmitted::dispatch($grade) untuk memicu event bahwa telah terjadi aksi penugasan atau penilaian.

Setelah event disiarkan, notifikasi tidak langsung dikirim saat itu juga secara langsung (synchronous). Pemrosesan notifikasi diserahkan kepada listener (SendAssignmentPublishedNotification dan SendGradeSubmittedNotification) yang mengimplementasikan interface ShouldQueue. Dengan ShouldQueue, pemrosesan notifikasi dimasukkan ke dalam antrean (queue) di latar belakang dan diselesaikan oleh queue worker secara asinkron. Hal ini membuat respons controller sangat cepat, sehingga dosen tidak perlu menunggu seluruh mahasiswa menerima notifikasi dan bisa langsung meninggalkan halaman tersebut.

Di dalam listener, digunakan pula fungsi loadMissing() untuk memuat data mahasiswa dan relasi terkait secara efisien, sehingga mencegah terjadinya query berulang ($N+1$) ke basis data.


### B. Pertanyaan yang Diajukan Selama Sesi

1. *Mengapa `GradeSubmittedNotification` tidak langsung menampilkan nilai angka di teks notifikasi?*  
   **Jawaban:** Untuk menjaga privasi penilaian agar data sensitif (skor & feedback) tidak terekspos di ringkasan notifikasi, sehingga mahasiswa tetap melewati pengecekan otorisasi `SubmissionPolicy@view` saat membuka halaman detail.
2. *Apa yang terjadi jika queue worker gagal mengirim notifikasi karena koneksi database sempat putus?*  
   **Jawaban:** Job akan dicoba ulang hingga 3 kali dengan jeda backoff eksponensial 10 detik, 30 detik, dan 60 detik; jika masih gagal, method `failed()` akan mencatat log error permanen ke `storage/logs/laravel.log`.
3. *Mengapa perlu `loadMissing()` di dalam `handle()` listener?*  
   **Jawaban:** Karena model yang di-serialize ke queue hanya menyimpan ID/atribut dasar; saat job dijalankan ulang oleh worker, relasi belum dimuat sehingga `loadMissing()` mencegah lazy loading / query $N+1$.

---

## 2. Sesi 2 — Pertukaran Peran (Penjelasan dari B ke A)
1. **Lapisan Database & Antrean :**
   - Menambahkan 3 migrasi bawaan antrean Laravel: `create_jobs_table`, `create_failed_jobs_table`, dan `create_job_batches_table` sebagai tempat menyimpan antrean background job saat `QUEUE_CONNECTION=database`.
   - Mendaftarkan 3 rute web di bawah middleware `auth` pada `routes/web.php`:
     - `GET /notifications` $\rightarrow$ `NotificationController@index` (`notifications.index`)
     - `PATCH /notifications/{id}/read` $\rightarrow$ `NotificationController@markAsRead` (`notifications.read`)
     - `PATCH /notifications/read-all` $\rightarrow$ `NotificationController@markAllAsRead` (`notifications.markAllAsRead`)
2. **Lapisan Event, Listener, & Notification :**
   - Membuat 2 Event: `AssignmentPublished` (dipicu saat tugas dibuat) dan `SubmissionGraded` (dipicu saat nilai diberikan).
   - Membuat 2 Listener `ShouldQueue`: `SendNewAssignmentNotification` dan `SendGradeNotification` untuk memproses pengiriman notifikasi secara asinkron di background agar tidak memperlambat respons HTTP.
   - Membuat 2 Notification kanal `database`: `NewAssignmentNotification` dan `GradeReceivedNotification`.
3. **Lapisan Controller & Trigger:**
   - Menambahkan `AssignmentPublished::dispatch($assignment)` di `AssignmentController@store` dan `SubmissionGraded::dispatch($grade)` di `SubmissionController@grade`.
   - Membuat `NotificationController` dengan tiga aksi utama:
     - `index()`: mengambil notifikasi user login dengan `latest()->paginate(20)` dan merender view `notifications.index`.
     - `markAsRead()`: menandai satu notifikasi sebagai sudah dibaca (`markAsRead()`), lalu melakukan redirect otomatis berdasarkan `data['type']` (`new_assignment` ke `assignments.show`, `grade_received` ke `submissions.show`).
     - `markAllAsRead()`: menandai seluruh `unreadNotifications` milik user sebagai sudah dibaca.


---

## 3. Pertanyaan yang Belum Terjawab (Tindak Lanjut)

1. **Eksekusi Queue Worker di Lingkungan Produksi Railway:**  
   Pada konfigurasi `Dockerfile` saat ini, container hanya menjalankan `apache2-foreground` (`CMD` utama) tanpa menjalankan `php artisan queue:work` di dalam proses yang sama. Perlu dipastikan apakah di Railway sudah tersedia *service/worker* terpisah yang menjalankan `kampuslms-worker.conf` (`queue:work`), atau apakah `QUEUE_CONNECTION` di produksi disetel ke `sync` jika worker terpisah belum aktif.
2. **Pembersihan Notifikasi Lama (`notifications`):**  
   Belum ada mekanisme *pruning* atau jadwal pembersihan otomatis untuk notifikasi yang sudah dibaca dan berusia lama agar ukuran tabel `notifications` tidak terus membengkak.
