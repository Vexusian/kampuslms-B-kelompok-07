# Catatan Minggu 14 — Debugging dan Testing

**Nama:** Zalfa Putri Sopyandi  
**NIM:** 10241076  
**Kelompok:** Kelompok 07 (Kelas B)  

---

## CHECKPOINT MINGGU 14

---

### 1. Peragakan: hapus satu fitur, tunjukkan test yang menjadi merah karenanya.

#### Konsep Singkat & Gampang:
> * **Automated Testing:** Program "robot pemeriksa" kode kita, jadi kita tidak perlu capek klik-klik manual di browser setiap kali ada perubahan.
> * **Tes Hijau (PASS):** Fitur bekerja dengan benar sesuai aturan.
> * **Tes Merah (FAIL):** Ada fitur yang rusak atau salah.
> * **Kenapa Harus Dibikin Merah Dulu?** Untuk membuktikan tesnya beneran kerja. Kalau fiturnya sengaja dirusak tapi tesnya tetap hijau, berarti tesnya "palsu" atau tidur.

#### Peragaan Nyata pada Proyek KampusLMS:
Kami menguji fitur **Pencegahan Pengumpulan Tugas Terlambat saat `allow_late = false`** yang berada di berkas [`app/Http/Controllers/SubmissionController.php`](file:///d:/Laragon/www/KampusLms/kampuslms-B-kelompok-07/app/Http/Controllers/SubmissionController.php#L64):

1. **Kondisi Normal (Fitur Aktif):**
   Pada `SubmissionController.php` method `store()`, terpasang logika validasi batas waktu:
   ```php
   $isLate = $assignment->due_at ? now()->greaterThan($assignment->due_at) : false;

   // Tolak jika batas waktu berakhir dan pengumpulan terlambat dilarang
   if (! $assignment->allow_late && $isLate) {
       return back()->withErrors(['file' => 'Batas waktu pengumpulan tugas telah berakhir dan pengumpulan terlambat tidak diizinkan.'])->withInput();
   }
   ```
   Saat tes dijalankan, hasilnya **HIJAU (PASS)**:
   ```bash
   php artisan test --filter test_pengumpulan_tugas_ditolak_setelah_deadline_bila_allow_late_false
   # Output: PASS (1 test passed)
   ```

2. **Peragaan: Menghapus / Menonaktifkan Fitur Ini:**
   Kami menonaktifkan blok proteksi `if (! $assignment->allow_late && $isLate)` di atas (misalnya mengubah sementara menjadi `if (false && ! $assignment->allow_late && $isLate)` atau memberi tanda komentar), sehingga mahasiswa yang mengumpulkan tugas terlambat tidak lagi ditolak, melainkan tetap lolos disimpan ke database.

3. **Hasil Tes Langsung Berubah Menjadi MERAH (FAIL):**
   Saat tes dijalankan kembali:
   ```bash
   php artisan test --filter test_pengumpulan_tugas_ditolak_setelah_deadline_bila_allow_late_false
   ```
   Muncul kegagalan (*FAIL / MERAH*) karena tes mengharapkan adanya error validasi file di session, namun tugas terlambat tersebut malah berhasil disimpan ke database:
   ```text
      FAIL  Tests\Feature\Minggu14FeatureTest
     ⨯ pengumpulan tugas ditolak setelah deadline bila allow late false

      FAILED  Tests\Feature\Minggu14FeatureTest > pengumpulan tugas ditolak setelah deadline bila allow late false
     Session is missing expected key [errors].
     Failed asserting that false is true.

     at tests\Feature\Minggu14FeatureTest.php:236
       232▕         $response = $this->actingAs($student)->post("/mahasiswa/assignments/{$assignment->id}/submissions", [
       233▕             'content' => 'Jawaban terlambat',
       234▕         ]);
       235▕ 
     ➜ 236▕         $response->assertSessionHasErrors('file');
       237▕         $this->assertDatabaseMissing('submissions', [
       238▕             'assignment_id' => $assignment->id,
       239▕             'user_id' => $student->id,
       240▕         ]);
   ```

4. **Kesimpulan:** Begitu baris proteksi `if (! $assignment->allow_late && $isLate)` dikembalikan lagi seperti semula, tes otomatis kembali **HIJAU (PASS)**. Ini membuktikan bahwa tes otomatis kita benar-benar mengawal logika bisnis penolakan tugas terlambat secara nyata.

---

### 2. Kenapa test yang hanya `assertStatus(200)` sering tidak bermakna?

Status 200 OK cuma tanda bahwa halaman berhasil dibuka tanpa error atau crash (error 500). Tes seperti ini gampang menipu karena tidak mengecek isi halamannya:

- Data rahasia bocor tapi tes tetap hijau: Jika mahasiswa membuka halaman nilai dosen karena lupa dipasang otorisasi, statusnya tetap 200. Tesnya lolos, padahal keamanannya jebol.
- Halaman kosong dianggap sukses: Jika query salah sehingga tabel tidak muncul atau layar kosong melompong, server tetap mengirim status 200.

Solusinya: Jangan cuma cek status, tapi pastikan juga isinya benar dengan `assertSee()` (data yang berhak muncul), `assertDontSee()` (data rahasia orang lain tidak muncul), atau `assertDatabaseHas()` (data benar-benar tersimpan di database).

---

### 3. Kenapa test jalur ditolak lebih penting daripada test jalur sukses di aplikasi ini?

Jalur sukses cuma memastikan fitur berjalan normal saat dipakai orang yang berhak (misalnya dosen menginput nilai). Sedangkan jalur ditolak memastikan sistem memblokir (`403 Forbidden`) orang yang tidak berhak.

Di aplikasi KampusLMS, jalur ditolak jauh lebih penting karena:
- Menjaga keamanan nilai dan data: Jalur sukses cuma memastikan dosen bisa memberi nilai, tapi jalur ditolak yang menjamin mahasiswa tidak bisa iseng mengubah nilainya sendiri.
- Menutup celah IDOR: Penyerang sering mengutak-atik ID di URL untuk mengintip data atau mengunduh tugas milik orang lain. Tes jalur ditolak memastikan celah ini benar-benar tertutup.
- Tidak mungkin dicek manual satu per satu: Kombinasi peran (admin, dosen, mahasiswa) dan fitur sangat banyak. Tes otomatis adalah satu-satunya cara memastikan setiap pintu keamanan tetap terkunci setiap kali kode diubah.

---

### 4. Apa fungsi `RefreshDatabase`? Kenapa migrasi harus reversible agar ia bekerja?

Fungsi `RefreshDatabase`:  
Fitur ini memastikan database selalu kembali bersih sebelum setiap tes dijalankan. Tanpa ini, data sisa dari Tes A bisa bikin Tes B gagal (misalnya error email duplikat), sehingga hasil tes jadi tidak akurat.

Kenapa Migrasi Harus *Reversible* (Bisa Dibalikkan / Punya Method `down()`)?
* Agar `RefreshDatabase` dapat mereset dan membangun ulang skema database secara dinamis, Laravel harus bisa menjalankan operasi `migrate:rollback` atau `migrate:fresh`.
* Jika migrasi tidak *reversible* (misalnya method `down()` dibiarkan kosong, atau perintah `dropColumn`/`dropTable` tidak ditulis), maka Laravel tidak bisa membersihkan tabel lama saat proses reset. Akibatnya, eksekusi migrasi akan macet (*SQLSTATE error: table already exists*) dan seluruh suite pengujian otomatis akan rusak.

---

### 5. Buka `docs/debugging.md`. Ceritakan satu bug: bagaimana Anda mempersempit penyebabnya?

#### Cerita Bug Nyata dari [`docs/debugging.md`](file:///d:/Laragon/www/KampusLms/kampuslms-B-kelompok-07/docs/debugging.md) (Studi Kasus 2):  
**Celah Keamanan IDOR pada Pengunduhan Berkas Tugas Mahasiswa (`GET /submissions/{submission}`)**

* **Gejala Awal:**  
  Berkas jawaban tugas mahasiswa disimpan di direktori privat (`storage/app/private/submissions/...`). Namun, ketika Mahasiswa A mencoba mengakses tautan unduhan milik Mahasiswa B (`GET /submissions/99/download`), berkas jawaban teman tersebut berhasil terunduh dengan status `200 OK`. Hal ini memicu risiko kebocoran jawaban tugas dan plagiarisme massal.
* **Cara Mempersempit Penyebabnya Secara Bertahap:**
  1. *Langkah 1 (Reproduksi):* Kami menjalankan request HTTP menggunakan `curl` dengan menyertakan cookie sesi Mahasiswa A menuju URL unduhan submission milik Mahasiswa B:
     ```bash
     curl -i -b "kampuslms_session=..." http://localhost:8000/submissions/99/download
     ```
     Hasilnya mengembalikan HTTP 200 dan berkas biner tugas terunduh.
  2. *Langkah 2 (Inspeksi Controller):* Kami membuka method `download()` pada [`app/Http/Controllers/SubmissionController.php`](file:///d:/Laragon/www/KampusLms/kampuslms-B-kelompok-07/app/Http/Controllers/SubmissionController.php). Di sana terlihat controller langsung memanggil `Storage::disk('local')->download(...)` tanpa ada baris otorisasi Gate sama sekali!
  3. *Langkah 3 (Inspeksi Policy):* Kami memeriksa [`app/Policies/SubmissionPolicy.php`](file:///d:/Laragon/www/KampusLms/kampuslms-B-kelompok-07/app/Policies/SubmissionPolicy.php). Logika otorisasi kepemilikan (`$submission->user_id === $user->id` atau dosen pengampu kelas) sebenarnya sudah siap di method `download()`, namun controller lupa memanggilnya.
* **Akar Masalah (*Root Cause*):**  
  Ketiadaan pemanggilan `Gate::authorize('download', $submission)` pada method `download()` di `SubmissionController`.
* **Solusi Perbaikan:**  
  Menambahkan baris `Gate::authorize('download', $submission);` sebelum perintah penyerahan berkas dijalankan.
* **Pencegahan Permanen (*Automated Test*):**  
  Kami menuliskan test otomatis `test_unduhan_submission_ditolak_untuk_bukan_pemilik` pada `tests/Feature/Minggu14FeatureTest.php`. Sekarang, setiap kali ada mahasiswa lain mencoba mengunduh submission orang lain, sistem langsung menghempaskannya dengan status **`403 Forbidden`**.

---

### 6. Kenapa `dd()` tidak boleh masuk PR, sementara `Log::info()` boleh?

Perbedaan utamanya ada pada dampak ke pengguna dan keamanan data:
- `dd()` (Dilarang masuk PR): Perintah ini langsung menghentikan aplikasi (die) dan menampilkan isi data mentah ke layar pengguna. Jika lolos ke server produksi, web bakal error/macet dan berisiko membocorkan data rahasia (seperti password atau API key) ke publik. dd() cuma alat bantu sementara saat ngoding di laptop sendiri.
- `Log::info()` (Boleh masuk PR): Perintah ini mencatat informasi secara diam-diam ke dalam file log server (`storage/logs/laravel.log`), bukan ke layar pengguna. Jalannya aplikasi tidak terganggu sama sekali, tampilan web tetap rapi, dan catatannya aman karena hanya bisa dibuka oleh pengelola server.