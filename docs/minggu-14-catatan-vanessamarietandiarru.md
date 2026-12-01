# Catatan Praktikum Modul Minggu 14 — Debugging dan Testing

- **Nama:** Vanessa Marie Tandiarru
- **NIM:** 10251118
- **Kelas / Kelompok:** Pemrograman Web (Kelas B - Kelompok 07)
- **Repositori:** [https://github.com/Vexusian/kampuslms-B-kelompok-07.git](https://github.com/Vexusian/kampuslms-B-kelompok-07.git)

---

## 1. Ringkasan Pelaksanaan Praktikum (Minggu 14)

### A. READ — Pembacaan Kegagalan & Penelusuran Log
1. **Verifikasi Test Suite Awal:**  
   Menjalankan perintah `php artisan test`. Tercatat sebanyak **80 automated tests** (256 assertions) berjalan dan seluruhnya berstatus lolos (**100% PASS**).
2. **Inspeksi Stack Trace:**  
   Menelusuri berkas `storage/logs/laravel.log` ketika terjadi eksepsi. Titik awal pelacakan difokuskan pada baris pertama yang menyebut direktori `app/` untuk mengisolasi galat pada kode aplikasi pengembang, bukan pada layer framework vendor.
3. **Pemantauan Query Basis Data:**  
   Mengamati query SQL menggunakan listener `DB::listen()` di `AppServiceProvider.php` untuk memvalidasi ketiadaan $N+1$ query pada halaman dashboard dan rekap nilai mata kuliah.

### B. BREAK — Observasi Skenario Uji Cacat
Menguji 7 skenario pengujian di lingkungan terisolasi untuk memahami karakteristik pengujian otomatis yang rapuh atau menipu:
1. **Uji Berstatus 200 Kosong:** Pengujian yang hanya memvalidasi `assertStatus(200)` tetap hijau meskipun controller tidak menjalankan logika simpan data sama sekali.
2. **Penghapusan Otorisasi:** Menghapus baris `Gate::authorize()` pada controller langsung memicu kegagalan (status merah) pada feature test yang menguji penolakan hak akses (`assertStatus(403)`).
3. **Ketiadaan `RefreshDatabase`:** Mengabaikan trait pembersih database menyebabkan data antar pengujian saling menimpa (*test state pollution*).
4. **Ketergantungan Data Seeder:** Pengujian yang bergantung pada ID hasil seeder statis rentan gagal saat dijalankan di lingkungan CI yang bersih.
5. **Ketiadaan Mock Storage (`Storage::fake()`):** Tanpa mock penyimpanan, berkas uji sungguhan akan menumpuk dan mengotori direktori `storage/app/`.
6. **Kegagalan Reversible Migration:** Kerusakan pada fungsi `down()` migrasi menyebabkan siklus reset database otomatis gagal dieksekusi.
7. **Penggunaan `dd()`:** Meninggalkan fungsi `dd()` di controller menyebabkan eksekusi test suite terhenti seketika (*dump and die*).

### C. FIX — Perbaikan Pengujian yang Menipu
Memastikan setiap test case yang ditulis tidak sekadar mengecek ketiadaan error 500, melainkan memverifikasi:
- Ketepatan kode status HTTP (`200 OK`, `403 Forbidden`, `404 Not Found`, `422 Unprocessable Content`).
- Integritas data di basis data menggunakan `assertDatabaseHas` dan `assertDatabaseMissing`.
- Pemanggilan event dan notifikasi menggunakan fakes bawaan framework.

### D. BUILD — Implementasi Test Suite KampusLMS
1. **Total Test Suite:** Mengembangkan dan mengintegrasikan **80 feature tests** yang mencakup:
   - Alur autentikasi (login sukses, login gagal, throttling 5 percobaan, logout).
   - Otorisasi CRUD mata kuliah (izin penuh admin, pembatasan dosen dan mahasiswa).
   - Isolasi data enrollment (mahasiswa hanya melihat kelas yang diikutinya).
   - Manajemen materi (unggah oleh dosen pengampu, penolakan dosen lain).
   - Pengumpulan tugas (pembatasan deadline `allow_late`, proteksi mahasiswa luar kelas).
   - Unduhan berkas privat (pencegahan IDOR pengunduhan materi dan jawaban tugas).
   - Penilaian tugas (eksklusif dosen pengampu, larangan penilaian oleh admin).
   - Antrean notifikasi (penerbitan tugas dan pengumuman nilai via event/listener).
   - Fitur pertukaran data (impor/ekspor CSV & XLSX, validasi role, audit log).
2. **Dokumentasi Pendukung:**
   - Menghubungkan setiap titik rawan di `docs/keamanan.md` dengan nama pengujian otomatis yang menutupinya.
   - Menyusun berkas `docs/debugging.md` yang memuat 3 studi kasus investigasi bug nyata secara terstruktur (isu driver SQLite, celah IDOR unduhan tugas, dan pelanggaran lazy loading N+1).

---

## 2. Jawaban Checkpoint Minggu 14

### 1. Peragakan: Hapus satu fitur, tunjukkan test yang menjadi merah karenanya.
- **Prosedur Pengujian:**
  1. Buka berkas `app/Http/Controllers/SubmissionController.php` pada method `download()`.
  2. Nonaktifkan baris pengecekan otorisasi:
     ```php
     // Gate::authorize('download', $submission);
     ```
  3. Jalankan pengujian otomatis di terminal:
     ```bash
     php artisan test --filter=test_unduhan_submission_ditolak_untuk_bukan_pemilik
     ```
- **Hasil:**
  Pengujian langsung berstatus **FAILED (Merah)** dengan pesan galat:
  `Expected response status code [403] but received 200.`
  Hal ini membuktikan bahwa test suite secara aktif memantau integritas kebijakan otorisasi pada aplikasi.

### 2. Kenapa test yang hanya `assertStatus(200)` sering tidak bermakna?
Respons HTTP status `200` hanya menandakan bahwa server berhasil mengembalikan respons tanpa mengalami exception atau error 500. Assertion ini tidak memverifikasi apakah logika bisnis berhasil diproses. Sebagai contoh, jika logika penyimpanan database di controller terhapus dan controller hanya me-render halaman kosong, pengujian berstatus 200 akan tetap berstatus hijau (lolos), padahal data tidak pernah tersimpan di sistem.

### 3. Kenapa test jalur ditolak lebih penting daripada test jalur sukses di aplikasi ini?
KampusLMS mengelola data sensitif multi-peran dengan batasan hak akses yang ketat (mahasiswa dilarang mengakses jawaban tugas mahasiswa lain, admin dilarang memberi nilai, dosen dilarang mengedit materi kelas milik dosen lain). 
- Test jalur sukses hanya membuktikan bahwa pengguna yang berhak dapat mengakses sistem.
- Test jalur ditolak (memverifikasi kode status `403 Forbidden`) secara aktif membuktikan bahwa perimeter keamanan bekerja dan celah eskalasi hak akses (*Insecure Direct Object Reference* / IDOR) tertutup bagi pengguna yang tidak sah.

### 4. Apa fungsi `RefreshDatabase`? Kenapa migrasi harus reversible agar ia bekerja?
- **Fungsi `RefreshDatabase`:** Menjamin independensi antar pengujian (*test isolation*) dengan mereset dan memigrasi ulang basis data uji setiap kali satu method test selesai dijalankan, sehingga data dari test sebelumnya tidak mencemari test berikutnya.
- **Sifat Reversible:** Mekanisme reset database mengandalkan rollback migrasi melalui pemanggilan method `down()`. Jika method `down()` rusak, tidak didefinisikan, atau urutan penghapusan tabel melanggar *foreign key constraint*, proses rollback akan gagal dan lingkungan pengujian terkontaminasi.

### 5. Ceritakan satu bug dari `docs/debugging.md`: Bagaimana Anda mempersempit penyebabnya?
- **Studi Kasus:** Celah IDOR pada Pengunduhan Berkas Tugas (`GET /submissions/{submission}/download`).
- **Gejala:** Mahasiswa A dapat mengunduh berkas submission milik Mahasiswa B hanya dengan mengganti parameter ID submission pada URL.
- **Metode Persempitan Masalah:**
  1. *Reproduksi:* Menembak endpoint menggunakan `curl` dengan menyertakan cookie sesi milik Mahasiswa A. Ditemukan berkas berhasil diunduh (HTTP 200).
  2. *Penelusuran Controller:* Memeriksa method `download()` pada `SubmissionController.php`. Ditemukan bahwa berkas langsung diserahkan via `Storage::disk('local')->download()` tanpa pemanggilan otorisasi.
  3. *Verifikasi Policy:* Meninjau `SubmissionPolicy.php` method `view()`/`download()`. Aturan otorisasi sudah tersedia tetapi belum dihubungkan ke controller.
- **Solusi & Pencegahan:** Menambahkan `Gate::authorize('download', $submission)` di controller dan membuat *automated feature test* (`test_unduhan_submission_ditolak_untuk_bukan_pemilik`) untuk memastikan percobaan unduh tanpa hak akses selalu ditolak dengan status 403.

### 6. Kenapa `dd()` tidak boleh masuk PR, sementara `Log::info()` boleh?
- **`dd()` (*dump and die*):** Berfungsi menghentikan eksekusi skrip seketika dan mencetak seluruh struktur data mentah ke antarmuka pengguna. Jika masuk ke lingkungan produksi, aplikasi akan mengalami *downtime* fungsional serta membocorkan variabel privat (kredensial, token, struktur basis data) ke publik.
- **`Log::info()`:** Menuliskan rekaman aktivitas secara asinkron ke dalam berkas log privat server (`storage/logs/laravel.log`) tanpa mengganggu alur eksekusi aplikasi dan tidak pernah ditampilkan ke layar peramban pengguna.
