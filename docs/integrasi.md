# Dokumentasi Uji Integrasi Alur Penuh — KampusLMS

Dokumen ini mencatat hasil pengujian integrasi sistem secara menyeluruh pada server produksi untuk memastikan seluruh modul (autentikasi, mata kuliah, enrollment, materi, penugasan, pengumpulan, penilaian, notifikasi antrean, dan rekap statistik) berjalan terpadu tanpa kendala.

- **URL Produksi:** `https://kampuslms-b-kelompok-07-production.up.railway.app`
- **Tanggal Pengujian:** 1 Desember 2026
- **Data Uji Peserta:** 20 akun mahasiswa dummy (`docs/mahasiswa-dummy-20.csv`)

---

## 1. Skenario dan Hasil Uji Alur Penuh (7 Langkah)

| No | Skenario Pengujian | Hasil yang Diharapkan | Status | Catatan |
|---|---|---|---|---|
| 1 | Admin membuat mata kuliah, menetapkan dosen pengampu, dan mendaftarkan 20 mahasiswa | Mata kuliah tersimpan, dosen terhubung, dan 20 mahasiswa terdaftar sebagai peserta | Selesai (dengan perbaikan) | Impor 20 akun mahasiswa menggunakan CSV; sempat ditemukan bug role dosen tersimpan sebagai mahasiswa (sudah diperbaiki) |
| 2 | Dosen mengunggah materi dan membuat tugas baru dengan batas waktu aktif | Materi dapat diakses mahasiswa, tugas terbit dengan waktu WIB dan status terbuka | Selesai | Jam server real-time (`Asia/Jakarta`) dan opsi `allow_late` tampil normal |
| 3 | Seluruh mahasiswa menerima notifikasi tugas baru | Notifikasi tugas baru masuk ke akun mahasiswa terdaftar tanpa duplikasi | Selesai (dengan perbaikan) | Awalnya notifikasi tertahan di tabel `jobs` karena worker belum aktif di container; normal setelah worker ditambahkan ke `Dockerfile` |
| 4 | 1 mahasiswa mengumpulkan tepat waktu, 1 mahasiswa mengumpulkan terlambat, dan peserta lain tidak mengumpulkan | Status `Tepat Waktu` (1), `Terlambat` (1), dan belum mengumpulkan (18) tercatat akurat | Siap verifikasi akhir | Diuji dengan akun perwakilan untuk mencakup seluruh kondisi status; perhitungan `is_late` di seluruh halaman sudah diseragamkan |
| 5 | Dosen membuka daftar pengumpulan dan menilai pengumpulan yang masuk | Ringkasan jumlah (20 terdaftar, 2 mengumpulkan, 18 belum) sesuai dan nilai tersimpan | Siap verifikasi akhir | Penilaian dilakukan pada pengumpulan perwakilan, dapat juga diuji lewat impor CSV/XLSX |
| 6 | Mahasiswa menerima notifikasi nilai dan memeriksa rekap nilai | Notifikasi nilai masuk tanpa membocorkan skor di payload dan rekap menampilkan nilai sesuai | Siap verifikasi akhir | Tombol `Ekspor CSV/XLSX` tersedia di halaman Rekap Nilai untuk dosen/admin |
| 7 | Admin membuka statistik mata kuliah dan dashboard | Angka statistik mata kuliah, peserta, materi, tugas, dan pengumpulan konsisten | Siap verifikasi akhir | Cache statistik dashboard otomatis diperbarui saat ada perubahan data |

---

## 2. Temuan dan Perbaikan Selama Uji Produksi

### Temuan 1: Pembuatan User Dosen Tersimpan sebagai Mahasiswa
* **Gejala:** Saat Admin menambah akun baru lewat menu Kelola User dengan memilih role `Dosen` atau `Admin`, akun yang tersimpan di database tetap ber-role `mahasiswa`.
* **Penyebab:** Pada `UserController::store()`, nilai role dipatok `$user->role = 'mahasiswa'`, sementara `StoreUserRequest` dan `UpdateUserRequest` belum memvalidasi input `role`.
* **Perbaikan:** Menambahkan validasi `role` (`in:admin,dosen,mahasiswa`) pada form request dan menetapkan `$user->role` secara eksplisit di `UserController::store()` dan `update()` (tanpa memasukkan `role` ke `$fillable`).

### Temuan 2: Notifikasi Tidak Masuk pada Server Produksi
* **Gejala:** Setelah dosen menerbitkan tugas, notifikasi tidak muncul pada akun mahasiswa meskipun di lokal berjalan normal.
* **Penyebab:** Perintah startup pada `Dockerfile` hanya menjalankan `apache2-foreground` tanpa menjalankan `php artisan queue:work`, sehingga pekerjaan di tabel `jobs` tidak pernah diproses.
* **Perbaikan:** Menambahkan proses latar belakang `php artisan queue:work --tries=3 --timeout=60 --sleep=3 --max-time=3600` pada `Dockerfile` sebelum `exec apache2-foreground`.

### Temuan 3: Ketidakkonsistenan Status Terlambat dan Zona Waktu
* **Gejala:** Halaman detail tugas membaca kolom `is_late` dari database, sedangkan halaman daftar pengumpulan, detail submission, dan rekap nilai menghitung ulang dari `submitted_at` terhadap `due_at`. Selain itu, default timezone aplikasi masih `UTC`.
* **Penyebab:** Jika dosen mengubah tenggat waktu setelah ada pengumpulan tepat waktu, status di dua halaman menjadi berbeda.
* **Perbaikan:** Menyeragamkan seluruh tampilan agar membaca `$submission->is_late`, menetapkan default `APP_TIMEZONE` ke `Asia/Jakarta`, dan menambahkan ticker jam server real-time pada halaman penugasan.

### Temuan 4: Catatan Pengalaman Penggunaan (UX)
* Pendaftaran 20 mahasiswa ke mata kuliah saat ini masih dilakukan satu per satu melalui dropdown pada halaman detail mata kuliah.
* Tombol unduh berkas submission (`Unduh Berkas`) berada di halaman detail pemeriksaan (`Periksa`), bukan langsung di tabel daftar pengumpulan.

---

## 3. Kesimpulan Sementara
Kendala fungsional utama pada server produksi (penetapan role dosen/admin, antrean notifikasi, dan konsistensi status tenggat) telah diperbaiki dan diverifikasi pada branch `main` dengan seluruh *automated test* berstatus lulus (86 passed). Langkah 4 sampai 7 tinggal dijalankan ulang pada sesi data uji terbaru di Railway untuk melengkapi status akhir pengujian.
