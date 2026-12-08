# Catatan Minggu 15

**Nama:** Zalfa Putri Sopyandi  
**NIM:** 10241076  
**Kelompok:** Kelompok 07 (Kelas B)  
Pasangan Walkthrough: Wahyu Ramadan (NIM 10241074)
**Fitur Review:** Laravel Event, Listener, Queue, dan Database Notification  

---

## Fitur yang Dipelajari

Saya mempelajari alur notifikasi tugas baru yang menghubungkan controller, event, listener, queue, dan notification.

### 1. Controller memicu event

Ketika dosen membuat tugas baru, controller menyimpan data assignment terlebih dahulu lalu menjalankan:

```php
AssignmentPublished::dispatch($assignment);
```

Pada implementasi web, pemicu berada di app/Http/Controllers/AssignmentController.php baris 63. Pada API, pemicu berada di app/Http/Controllers/Api/AssignmentController.php baris 106.

### 2. Event membawa assignment

AssignmentPublished menyimpan instance Assignment dalam event:

```php
<?php
public function __construct(
    public Assignment $assignment
) {}
```

File: app/Events/AssignmentPublished.php baris 17-28.

### 3. Listener memproses tugas di background

SendAssignmentPublishedNotification adalah listener yang:
- Mengimplementasikan ShouldQueue.
- Memuat relasi course.students.
- Memeriksa apakah mata kuliah memiliki mahasiswa.
- Mengirim notification secara massal menggunakan Notification::send().
- Melakukan tiga percobaan dengan backoff 10, 30, dan 60 detik.
- Menulis log ketika tidak ada mahasiswa atau seluruh percobaan gagal.

File: app/Listeners/SendAssignmentPublishedNotification.php baris 20-72.

### 4. Notification menentukan isi dan channel

NewAssignmentNotification memakai channel database:

```php
<?php
public function via(object $notifiable): array
{
    return ['database'];
}
```

Metode toArray() membentuk payload yang disimpan ke tabel notifications, misalnya assignment_id, assignment_title, course_name, due_at, dan pesan notifikasi.

File: app/Notifications/NewAssignmentNotification.php baris 42-66.

### 5. Alur lengkap tugas baru

1. Dosen mengirim form membuat tugas.
2. Assignment disimpan ke database.
3. Controller menjalankan AssignmentPublished.
4. Laravel menemukan listener terkait event.
5. Listener dimasukkan ke queue karena ShouldQueue.
6. Worker membaca job.
7. Listener mengambil mahasiswa terdaftar.
8. Notification::send() membuat record database untuk tiap mahasiswa.
9. Mahasiswa membuka halaman Notifikasi dan menandai notifikasi sebagai dibaca.

### 6. Alur penilaian

Alur penilaian menggunakan pola yang sama:

1. SubmissionController menyimpan grade.
2. GradeSubmitted::dispatch($grade) dijalankan.
3. SendGradeSubmittedNotification diproses oleh queue.
4. Listener mencari mahasiswa pemilik submission.
5. GradeSubmittedNotification dikirim hanya kepada mahasiswa 6. tersebut.
6. Data disimpan ke tabel notifications.
7. Notifikasi mengarahkan mahasiswa ke halaman detail submission.

File utama:
- app/Http/Controllers/SubmissionController.php
- app/Events/GradeSubmitted.php
- app/Listeners/SendGradeSubmittedNotification.php
- app/Notifications/GradeSubmittedNotification.php
- app/Http/Controllers/NotificationController.php
- resources/views/notifications/index.blade.php

---

## Pertanyaan yang Belum Terjawab

1. Apakah notifikasi dapat digandakan saat worker diproses ulang atau dijalankan paralel?
2. Siapa penerima jika status pendaftaran mahasiswa berubah sebelum queue diproses?
3. Apa yang terjadi jika pengiriman berhasil untuk sebagian mahasiswa dan gagal untuk mahasiswa lain?
4. Apakah queue worker produksi benar-benar aktif dan selalu memakai kode versi terbaru setelah deployment?