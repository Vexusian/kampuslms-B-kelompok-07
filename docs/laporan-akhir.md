# LAPORAN AKHIR PROYEK PEMROGRAMAN WEB
## KampusLMS

**Mata Kuliah:** SI2514024 — Pemrograman Web  
**Kelas / Kelompok:** B / Kelompok 07

**Anggota Kelompok:**
1. Vanessa Marie Tandiarru (10251118)
2. Wahyu Ramadan (10241074)
3. Zalfa Putri Sopyandi (10241076)
4. Tresia Uyang (10241072)

**Tautan Aplikasi:** https://kampuslms-b-kelompok-07-production.up.railway.app  
**Repositori:** https://github.com/Vexusian/kampuslms-B-kelompok-07

---

## 1. Pendahuluan

### 1.1 Latar Belakang

Kegiatan pembelajaran di perguruan tinggi melibatkan berbagai aktivitas yang perlu dikelola secara terstruktur, mulai dari pengelolaan mata kuliah, distribusi materi, pemberian tugas, pengumpulan pekerjaan mahasiswa, hingga proses penilaian. Apabila aktivitas tersebut dilakukan melalui media yang terpisah, pengelolaan informasi dapat menjadi kurang terpusat dan menyulitkan pengguna dalam memperoleh informasi yang dibutuhkan.

Learning Management System (LMS) merupakan salah satu solusi berbasis teknologi informasi yang dapat digunakan untuk mendukung pengelolaan kegiatan pembelajaran. Melalui LMS, dosen dapat mengelola materi dan tugas, sedangkan mahasiswa dapat mengakses materi, mengumpulkan tugas, serta melihat hasil penilaian melalui satu platform.

Berdasarkan kebutuhan tersebut, kelompok mengembangkan **KampusLMS**, yaitu aplikasi Learning Management System berbasis web menggunakan Laravel 12. Aplikasi ini dirancang dengan tiga jenis pengguna, yaitu admin, dosen, dan mahasiswa. Setiap pengguna memiliki hak akses dan fungsi yang disesuaikan dengan tanggung jawabnya dalam kegiatan pembelajaran.

Pengembangan KampusLMS juga memperhatikan aspek keamanan akses, pengelolaan berkas, pengujian otomatis, dan ketersediaan aplikasi secara daring. Selain fitur utama pembelajaran, aplikasi dilengkapi fitur impor dan ekspor data dalam format CSV dan XLSX sebagai fitur diferensiasi.

### 1.2 Tujuan

Pengembangan KampusLMS bertujuan untuk:

1. Menghasilkan aplikasi LMS berbasis web yang dapat mendukung pengelolaan kegiatan pembelajaran secara terpusat.
2. Menyediakan fitur pengelolaan akun, mata kuliah, materi, tugas, pengumpulan tugas, dan penilaian sesuai dengan peran pengguna.
3. Menerapkan pembatasan hak akses agar setiap pengguna hanya dapat mengakses fungsi dan data sesuai kewenangannya.
4. Menerapkan pengelolaan berkas secara privat untuk melindungi materi dan hasil pengumpulan tugas.
5. Menguji fungsionalitas dan keamanan aplikasi melalui pengujian otomatis serta pengujian integrasi.
6. Melakukan deployment aplikasi sehingga dapat diakses secara daring.
7. Menambahkan fitur impor dan ekspor data mahasiswa serta nilai untuk mempermudah pengelolaan data pembelajaran.

### 1.3 Ruang Lingkup

KampusLMS dikembangkan dengan cakupan fungsi utama yang mendukung aktivitas pembelajaran, meliputi:

- Pengelolaan akun pengguna dan pembagian peran.
- Pengelolaan data mata kuliah dan dosen pengampu.
- Pendaftaran mahasiswa ke mata kuliah.
- Pengelolaan dan distribusi materi pembelajaran.
- Pembuatan dan pengelolaan tugas.
- Pengumpulan berkas tugas oleh mahasiswa.
- Pemeriksaan dan pemberian nilai oleh dosen.
- Penyajian rekap nilai mahasiswa.
- Pengiriman notifikasi terkait tugas dan hasil penilaian.
- Penyediaan dashboard sesuai peran pengguna.
- Impor dan ekspor data mahasiswa serta nilai dalam format CSV dan XLSX.

Sistem memiliki tiga peran utama, yaitu admin, dosen, dan mahasiswa. Admin bertanggung jawab terhadap pengelolaan data pengguna dan mata kuliah, dosen mengelola aktivitas pembelajaran pada mata kuliah yang diampu, sedangkan mahasiswa menggunakan sistem untuk mengikuti kegiatan pembelajaran.

Pengembangan dibatasi pada fungsi utama pengelolaan pembelajaran. Fitur seperti video conference, pembayaran, dan obrolan langsung tidak termasuk dalam ruang lingkup proyek.

---

## 2. Analisis Kebutuhan

### 2.1 Peran Pengguna

KampusLMS memiliki tiga jenis pengguna dengan hak akses yang berbeda. Pemisahan peran ini bertujuan agar setiap aktivitas dalam sistem dilakukan oleh pihak yang memiliki kewenangan.

**1. Admin**

Admin bertanggung jawab terhadap pengelolaan data utama aplikasi. Fitur yang dapat digunakan oleh admin meliputi:

- Mengelola akun pengguna, termasuk membuat dan mengatur peran pengguna.
- Mengelola data mata kuliah.
- Menetapkan dosen sebagai pengampu mata kuliah.
- Mendaftarkan mahasiswa ke mata kuliah.
- Mengimpor dan mengekspor data mahasiswa.
- Mengakses dashboard pengelolaan sistem.

Admin tidak memiliki kewenangan untuk memberikan nilai terhadap pengumpulan tugas mahasiswa. Proses penilaian menjadi tanggung jawab dosen pengampu mata kuliah.

**2. Dosen**

Dosen bertanggung jawab terhadap pengelolaan aktivitas pembelajaran pada mata kuliah yang diampu. Fitur yang tersedia meliputi:

- Melihat mata kuliah yang diampu.
- Mengelola materi pembelajaran berupa berkas maupun tautan eksternal.
- Membuat dan mengelola tugas beserta tenggat waktu.
- Melihat pengumpulan tugas mahasiswa.
- Memeriksa dan memberikan nilai serta catatan evaluasi.
- Mengelola peserta kelas sesuai kewenangan yang tersedia.
- Mengimpor dan mengekspor rekap nilai dalam format CSV dan XLSX.
- Menerima informasi terkait aktivitas pembelajaran.

**3. Mahasiswa**

Mahasiswa menggunakan sistem untuk mengikuti kegiatan pembelajaran pada mata kuliah yang telah didaftarkan. Fitur yang tersedia meliputi:

- Melihat daftar mata kuliah yang diikuti.
- Mengakses dan mengunduh materi pembelajaran.
- Melihat daftar tugas beserta tenggat waktu.
- Mengumpulkan berkas tugas.
- Melihat status pengumpulan tugas.
- Menerima notifikasi tugas baru dan hasil penilaian.
- Melihat rekap nilai miliknya sendiri.

Pembagian peran tersebut diterapkan pada sisi aplikasi dan server. Dengan demikian, pembatasan akses tidak hanya dilakukan melalui tampilan antarmuka, tetapi juga melalui pemeriksaan hak akses pada setiap proses yang memerlukan perlindungan.

### 2.2 Batasan Sistem

Untuk menjaga ruang lingkup dan keamanan aplikasi, diterapkan beberapa batasan sebagai berikut:

1. **Pendaftaran akun:** Pembuatan akun pengguna hanya dapat dilakukan oleh admin. Sistem tidak menyediakan fitur pendaftaran mandiri bagi pengguna publik.
2. **Akses mata kuliah:** Mahasiswa hanya dapat melihat mata kuliah tempat dirinya terdaftar.
3. **Privasi pengumpulan tugas:** Mahasiswa tidak dapat mengakses berkas pengumpulan tugas milik mahasiswa lain.
4. **Privasi nilai:** Mahasiswa hanya dapat melihat nilai miliknya sendiri.
5. **Kewenangan penilaian:** Admin tidak diperbolehkan memberikan nilai tugas. Penilaian dilakukan oleh dosen yang berwenang.
6. **Pengumpulan tugas:** Pengumpulan tugas bersifat final sehingga mahasiswa tidak dapat melakukan perubahan atau pengumpulan ulang setelah proses pengumpulan selesai.
7. **Penyimpanan berkas:** Berkas materi dan pengumpulan tugas disimpan pada penyimpanan privat agar tidak dapat diakses secara langsung melalui tautan publik.
8. **Fitur di luar ruang lingkup:** Sistem tidak mencakup video conference, pembayaran, dan komunikasi langsung melalui fitur obrolan.

Batasan tersebut menjadi dasar dalam menentukan fungsi aplikasi, pembagian hak akses, serta skenario pengujian yang dilakukan selama pengembangan.

---

## 3. Perancangan

### 3.1 Struktur Basis Data

KampusLMS menggunakan basis data relasional untuk menyimpan informasi pengguna, mata kuliah, materi, tugas, pengumpulan, penilaian, dan notifikasi. Struktur basis data dirancang agar data dapat saling terhubung dan mendukung kebutuhan setiap fitur.

Tabel utama yang digunakan adalah sebagai berikut:

| Tabel | Fungsi |
|---|---|
| `users` | Menyimpan informasi pengguna, termasuk identitas, kredensial, dan peran pengguna seperti admin, dosen, atau mahasiswa. |
| `courses` | Menyimpan informasi mata kuliah serta dosen yang bertanggung jawab sebagai pengampu melalui kolom `lecturer_id`. |
| `course_user` | Menghubungkan mahasiswa dengan mata kuliah yang diikuti. Tabel ini menggunakan pembatasan unik agar mahasiswa tidak terdaftar lebih dari satu kali pada mata kuliah yang sama. |
| `materials` | Menyimpan informasi materi pembelajaran yang dapat berupa berkas maupun tautan eksternal. |
| `assignments` | Menyimpan informasi tugas, termasuk tenggat waktu (`due_at`), nilai maksimal, dan pengaturan penerimaan keterlambatan (`allow_late`). |
| `submissions` | Menyimpan data pengumpulan tugas mahasiswa, termasuk lokasi penyimpanan berkas secara privat. |
| `grades` | Menyimpan hasil penilaian dan catatan evaluasi dosen terhadap pengumpulan tugas. |
| `notifications` | Menyimpan informasi notifikasi yang ditujukan kepada pengguna. |
| `jobs` | Menyimpan pekerjaan yang diproses melalui mekanisme antrean, termasuk pengiriman notifikasi. |
| `import_logs` | Mencatat riwayat proses impor data sebagai bagian dari fitur diferensiasi. |

Relasi antartabel disesuaikan dengan alur kegiatan pembelajaran. Tabel `users` menjadi bagian utama dalam pengelolaan identitas dan peran pengguna. Relasi antara mahasiswa dan mata kuliah dikelola melalui tabel penghubung `course_user`, sedangkan data materi dan tugas dikaitkan dengan mata kuliah yang bersangkutan.

Pada proses pengumpulan tugas, tabel `submissions` digunakan untuk mencatat pekerjaan mahasiswa terhadap tugas tertentu. Informasi penilaian kemudian disimpan pada tabel `grades`, sehingga hasil evaluasi dapat ditampilkan kepada mahasiswa yang bersangkutan.

**Tabel `course_user`** memiliki pembatasan unik untuk kombinasi mahasiswa dan mata kuliah. Pembatasan ini mencegah terjadinya pendaftaran ganda pada kelas yang sama.

Sementara itu, **tabel `submissions`** memiliki pembatasan satu pengumpulan untuk setiap kombinasi tugas dan mahasiswa. Ketentuan tersebut disesuaikan dengan kebijakan bahwa pengumpulan tugas bersifat final.

Struktur basis data ini mendukung pemisahan data berdasarkan pengguna dan aktivitas pembelajaran, sekaligus menjadi dasar penerapan pembatasan akses pada aplikasi.

### 3.2 Alur Rute dan API

Pengelompokan rute pada KampusLMS dilakukan berdasarkan jenis pengguna. Pendekatan ini bertujuan untuk memisahkan fungsi aplikasi sesuai dengan hak akses masing-masing peran.

Rute aplikasi web dibagi menjadi tiga kelompok utama:

| Kelompok Rute | Pengguna | Fungsi |
|---|---|---|
| `/admin/*` | Admin | Pengelolaan akun, mata kuliah, dosen pengampu, pendaftaran mahasiswa, serta impor dan ekspor data mahasiswa. |
| `/dosen/*` | Dosen | Pengelolaan materi, tugas, pengumpulan tugas, penilaian, serta pengelolaan data kelas sesuai kewenangan. |
| `/mahasiswa/*` | Mahasiswa | Akses mata kuliah, materi, tugas, pengumpulan tugas, notifikasi, dan rekap nilai pribadi. |

Rute web menggunakan autentikasi berbasis sesi. Setelah pengguna berhasil login, sistem mengidentifikasi peran pengguna dan membatasi akses terhadap halaman maupun fungsi yang tidak sesuai dengan kewenangannya.

Selain antarmuka web, KampusLMS juga menyediakan REST API melalui kelompok rute `/api/*`. API digunakan untuk menyediakan akses terhadap beberapa fungsi aplikasi melalui mekanisme komunikasi berbasis HTTP.

Autentikasi API menggunakan Laravel Sanctum dengan token. Fungsi API yang tersedia mencakup login, daftar mata kuliah, penugasan, pengumpulan tugas, penilaian, dan notifikasi.

Dokumentasi mengenai endpoint, kebutuhan autentikasi, dan penggunaan API disediakan dalam berkas `docs/api.md` pada repositori proyek.

---

## 4. Implementasi

### 4.1 Teknologi yang Digunakan

Pengembangan KampusLMS menggunakan beberapa teknologi berikut:

| Komponen | Teknologi | Penggunaan |
|---|---|---|
| Bahasa pemrograman backend | PHP 8.2+ | Menjalankan logika aplikasi pada sisi server. |
| Framework | Laravel 12 | Mendukung pengembangan aplikasi, pengelolaan rute, autentikasi, validasi, dan akses basis data. |
| Basis data produksi | MySQL 8.0 | Menyimpan data pengguna dan aktivitas pembelajaran pada server produksi. |
| Basis data pengujian | SQLite `:memory:` | Menjalankan pengujian otomatis menggunakan basis data sementara. |
| Antarmuka | Laravel Blade | Membangun halaman aplikasi berdasarkan peran pengguna. |
| Autentikasi API | Laravel Sanctum | Mengelola autentikasi API menggunakan token. |
| Antrean | Database Queue | Memproses pekerjaan latar belakang, termasuk pengiriman notifikasi. |
| Cache | Database Cache | Menyimpan data cache menggunakan basis data. |
| Deployment | Railway dan Docker | Menjalankan aplikasi pada lingkungan produksi. |

Pemilihan teknologi tersebut mempertimbangkan kebutuhan pengembangan aplikasi, kemudahan integrasi antarfungsi, serta kemampuan untuk melakukan pengujian dan deployment.

Laravel digunakan sebagai framework utama karena menyediakan komponen yang mendukung pengembangan aplikasi web secara terstruktur. Sementara itu, Blade digunakan untuk membangun antarmuka tanpa memerlukan pemisahan proyek frontend dan backend.

### 4.2 Keputusan Penting dan Alasannya

Selama proses pengembangan, terdapat beberapa keputusan teknis yang diambil untuk menyesuaikan kebutuhan aplikasi dan kondisi pengerjaan kelompok.

**1. Menggunakan Laravel Blade untuk Antarmuka**

Seluruh tampilan aplikasi dibangun menggunakan Laravel Blade. Pemilihan ini dilakukan agar pengembangan antarmuka dapat dilakukan dalam satu proyek bersama backend, tanpa harus memelihara aplikasi frontend dan backend secara terpisah.

Blade juga memudahkan integrasi antara tampilan dengan data yang diproses oleh Laravel. Selain itu, tampilan dapat disesuaikan berdasarkan peran pengguna sehingga admin, dosen, dan mahasiswa memperoleh halaman sesuai kebutuhan masing-masing.

**2. Menyimpan Berkas pada Penyimpanan Privat**

Berkas materi dan pengumpulan tugas disimpan pada direktori privat, yaitu `storage/app/private`, bukan pada direktori publik.

Keputusan ini diambil karena berkas yang disimpan dapat mengandung informasi pembelajaran maupun hasil pekerjaan mahasiswa yang tidak seharusnya dapat diakses oleh pengguna lain secara bebas.

Akses terhadap berkas dilakukan melalui mekanisme aplikasi yang memeriksa autentikasi, hak akses, dan kepemilikan data. Dengan demikian, pengguna tidak cukup hanya mengetahui lokasi berkas untuk dapat mengaksesnya.

**3. Menggunakan Database Queue untuk Notifikasi**

Pengiriman notifikasi tugas baru dan hasil penilaian menggunakan mekanisme antrean berbasis database.

Melalui mekanisme ini, proses pengiriman notifikasi dapat dijalankan sebagai pekerjaan latar belakang. Hal tersebut membantu mengurangi ketergantungan proses utama pada penyelesaian seluruh pengiriman notifikasi, terutama ketika suatu tugas perlu diinformasikan kepada banyak mahasiswa.

Tabel `jobs` digunakan untuk menyimpan pekerjaan yang menunggu diproses. Agar mekanisme ini berjalan pada server produksi, aplikasi juga perlu menjalankan proses queue worker.

**4. Mengembangkan Fitur Impor dan Ekspor Tanpa Paket Eksternal Berat**

Fitur diferensiasi berupa impor dan ekspor data mahasiswa serta nilai dikembangkan menggunakan kemampuan bawaan PHP, yaitu pemrosesan CSV dan `ZipArchive` untuk kebutuhan format XLSX.

Pendekatan ini dipilih untuk menjaga implementasi tetap ringan dan mengurangi ketergantungan terhadap paket eksternal tambahan.

Fitur tersebut mendukung pengelolaan data dalam jumlah banyak sehingga pengguna tidak harus memasukkan atau memindahkan setiap data secara manual melalui formulir aplikasi.

**5. Memisahkan Rute Berdasarkan Peran Pengguna**

Rute web dikelompokkan berdasarkan peran melalui prefiks `/admin`, `/dosen`, dan `/mahasiswa`.

Pemisahan ini membantu pengelolaan fungsi aplikasi dan memudahkan proses pemeriksaan hak akses. Setiap kelompok rute memiliki fungsi yang disesuaikan dengan tanggung jawab pengguna.

Namun, pemisahan rute saja tidak cukup untuk menjamin keamanan. Oleh karena itu, pemeriksaan hak akses juga diterapkan pada sisi server melalui mekanisme otorisasi.

---

## 5. Pengujian

Pengujian dilakukan untuk memastikan bahwa fitur aplikasi berjalan sesuai kebutuhan serta pembatasan akses diterapkan dengan benar. Pengujian mencakup pengujian otomatis dan pengujian integrasi pada server produksi.

### 5.1 Pengujian Otomatis

Pengujian otomatis dijalankan menggunakan perintah:

`php artisan test`

Berdasarkan hasil pengujian yang tercatat, terdapat **86 pengujian otomatis dengan 298 asersi**.

Pengujian mencakup beberapa bagian utama berikut:

| Aspek Pengujian | Tujuan |
|---|---|
| Autentikasi dan pembatasan login | Memastikan proses login berjalan dan percobaan login yang gagal dibatasi. |
| Hak akses mata kuliah | Memastikan operasi pengelolaan mata kuliah hanya dapat dilakukan oleh pengguna yang berwenang. |
| Akses berkas privat | Memastikan pengguna tidak dapat mengunduh berkas milik pengguna lain tanpa hak akses. |
| Tenggat pengumpulan tugas | Memastikan sistem menerapkan aturan batas waktu dan penerimaan keterlambatan. |
| Notifikasi antrean | Memastikan proses notifikasi dapat dijalankan melalui mekanisme queue. |
| Impor dan ekspor CSV/XLSX | Memastikan proses pengolahan data melalui format CSV dan XLSX berjalan sesuai kebutuhan. |
| Status keterlambatan | Memastikan status pengumpulan tugas sesuai dengan waktu pengumpulan dan ketentuan tugas. |

Pengujian otomatis membantu mendeteksi kesalahan pada proses pengembangan, terutama pada bagian yang berkaitan dengan hak akses, validasi, dan aturan bisnis aplikasi.

Selain dijalankan secara lokal, pengujian juga diintegrasikan dengan GitHub Actions. Workflow `Laravel CI` dijalankan secara otomatis ketika terdapat perubahan pada branch utama. Hasil pengujian dapat digunakan sebagai salah satu pemeriksaan sebelum perubahan kode dianggap siap digunakan.

### 5.2 Pengujian Integrasi di Server Produksi

Selain pengujian otomatis, dilakukan pengujian integrasi untuk memastikan bahwa beberapa fitur dapat bekerja secara berurutan pada lingkungan produksi.

Skenario pengujian mencakup:

1. Membuat mata kuliah melalui akun yang memiliki kewenangan.
2. Mengimpor data sebanyak 20 mahasiswa.
3. Membuat tugas pada mata kuliah tersebut.
4. Memproses antrean notifikasi untuk mahasiswa yang terdaftar.
5. Melakukan pengumpulan tugas menggunakan akun mahasiswa.
6. Melakukan pemeriksaan dan pemberian nilai melalui akun dosen.

Pengujian ini digunakan untuk memeriksa keterhubungan antarfungsi, mulai dari pengelolaan kelas hingga proses penilaian. Pengujian pada server produksi juga penting karena kondisi lingkungan deployment dapat berbeda dengan lingkungan lokal.

Dokumentasi skenario dan hasil pengujian integrasi tersedia pada `docs/integrasi.md`.

---

## 6. Keamanan

Keamanan menjadi salah satu aspek yang diperhatikan dalam pengembangan KampusLMS. Hal ini berkaitan dengan adanya perbedaan kewenangan antarperan serta data pembelajaran yang hanya boleh diakses oleh pengguna tertentu.

Beberapa mekanisme pengamanan yang diterapkan adalah sebagai berikut.

**1. Pembatasan Hak Akses Berdasarkan Peran**

Sistem menerapkan pembatasan akses untuk admin, dosen, dan mahasiswa. Setiap pengguna hanya dapat menjalankan fungsi sesuai dengan perannya.

Pemeriksaan dilakukan pada sisi server menggunakan mekanisme Policy. Dengan demikian, keamanan tidak hanya bergantung pada tampilan antarmuka atau penyembunyian tombol tertentu.

**2. Perlindungan terhadap IDOR**

IDOR (*Insecure Direct Object Reference*) merupakan kondisi ketika pengguna dapat mengakses data milik pihak lain dengan memanipulasi referensi objek, seperti ID pada URL atau parameter permintaan.

Untuk mengurangi risiko tersebut, aplikasi memeriksa kewenangan dan kepemilikan data pada setiap aksi yang memerlukan perlindungan. Contohnya, mahasiswa tidak dapat mengakses berkas pengumpulan atau nilai milik mahasiswa lain hanya dengan mengganti ID pada permintaan.

Penerapan Policy pada sisi server menjadi bagian penting dalam perlindungan ini.

**3. Perlindungan Mass Assignment**

Mass assignment merupakan kondisi ketika atribut model dapat diisi secara massal melalui data permintaan. Apabila tidak dibatasi, pengguna berpotensi mengubah atribut sensitif yang seharusnya tidak dapat diubah secara langsung.

Pada model `User`, kolom sensitif seperti `role` tidak dimasukkan ke dalam daftar atribut yang dapat diisi secara massal. Penetapan peran dilakukan secara eksplisit oleh admin melalui proses yang telah ditentukan.

**4. Keamanan Autentikasi dan Sesi**

Kata sandi pengguna disimpan dalam bentuk hash menggunakan Bcrypt, sehingga kata sandi asli tidak disimpan secara langsung dalam basis data.

Selain itu, pesan kesalahan login dibuat seragam agar sistem tidak memberikan informasi apakah suatu alamat email terdaftar atau tidak. Percobaan login yang gagal juga dibatasi maksimal lima kali per menit untuk mengurangi risiko percobaan login berulang.

**5. Perlindungan Berkas**

Berkas materi dan pengumpulan tugas disimpan pada direktori privat. Akses terhadap berkas dilakukan melalui aplikasi sehingga sistem dapat memeriksa hak akses pengguna sebelum memberikan berkas.

Pendekatan ini mencegah akses langsung terhadap berkas melalui direktori publik dan membantu menjaga privasi data mahasiswa.

**6. Konfigurasi Lingkungan Produksi**

Beberapa pengaturan keamanan juga diterapkan pada lingkungan produksi, antara lain:

- Menonaktifkan mode debug melalui `APP_DEBUG=false`.
- Menggunakan HTTPS untuk komunikasi dengan aplikasi.
- Memastikan berkas `.env` tidak dapat diakses melalui browser.
- Memastikan log sistem tidak dapat diakses secara langsung dari browser.
- Membatasi tampilan kredensial akun demo agar hanya tersedia pada lingkungan lokal.

Dokumentasi pemeriksaan keamanan dan konfigurasi deployment tersedia pada `docs/keamanan.md` dan `docs/deployment.md`.

---

## 7. Deployment

Aplikasi KampusLMS telah di-deploy menggunakan layanan Railway sehingga dapat diakses secara daring melalui tautan:

https://kampuslms-b-kelompok-07-production.up.railway.app

Proses deployment menggunakan Docker dengan lingkungan berbasis PHP 8.4 dan Apache. Aplikasi kemudian dihubungkan dengan layanan basis data MySQL terkelola.

Penggunaan Docker bertujuan untuk menyediakan lingkungan eksekusi aplikasi yang lebih konsisten dan memudahkan proses deployment. Sementara itu, Railway digunakan sebagai platform untuk menjalankan aplikasi dan menghubungkannya dengan layanan basis data produksi.

Selama proses deployment, terdapat beberapa kendala yang ditemukan dan diselesaikan.

**1. Seeder Berjalan Ulang Saat Startup**

Pada konfigurasi awal, proses startup container menjalankan perintah `db:seed` setiap kali aplikasi dinyalakan ulang.

Kondisi tersebut berpotensi menyebabkan data pada basis data produksi dimasukkan kembali atau berubah ketika container melakukan restart. Hal ini tidak sesuai dengan kebutuhan aplikasi yang telah memiliki data operasional.

Untuk mengatasinya, perintah `db:seed` dihapus dari proses startup pada `Dockerfile`. Dengan demikian, proses startup tidak lagi menjalankan seeder secara otomatis setiap kali container dijalankan.

**2. Queue Worker Belum Berjalan di Container**

Pada pengujian awal di server produksi, notifikasi tidak masuk kepada mahasiswa meskipun proses pembuatan tugas telah berhasil dilakukan.

Setelah diperiksa, container hanya menjalankan web server Apache dan belum menjalankan proses queue worker. Akibatnya, pekerjaan yang tersimpan pada antrean database tidak diproses.

Perbaikan dilakukan dengan menambahkan proses `php artisan queue:work` pada konfigurasi `Dockerfile`. Setelah proses tersebut dijalankan, pekerjaan yang tersimpan dalam antrean dapat diproses oleh aplikasi.

**3. Panel Akun Demo pada Halaman Login**

Pada tahap awal deployment, informasi kredensial akun demo sempat ditampilkan pada halaman login aplikasi produksi.

Kondisi tersebut perlu diperbaiki karena informasi akun demo yang ditampilkan secara terbuka dapat digunakan oleh pihak yang tidak berkepentingan.

Perbaikan dilakukan dengan membatasi tampilan informasi akun demo agar hanya muncul pada lingkungan lokal dan tidak ditampilkan pada aplikasi produksi.

Secara keseluruhan, proses deployment memberikan pengalaman dalam menyesuaikan konfigurasi aplikasi terhadap lingkungan server. Beberapa fungsi yang berjalan dengan baik di lingkungan lokal ternyata membutuhkan konfigurasi tambahan ketika dijalankan pada container produksi, terutama terkait proses antrean dan pengelolaan data.

---

## 8. Refleksi

### 8.1 Hal yang Berhasil

Selama proses pengembangan KampusLMS, terdapat beberapa hal yang berjalan dengan baik.

Pertama, pembagian pekerjaan berdasarkan fitur membantu setiap anggota kelompok memiliki tanggung jawab yang jelas. Setiap anggota dapat mengembangkan bagian tertentu secara paralel, kemudian menggabungkan hasil pekerjaan melalui repositori bersama.

Kedua, penggunaan Git dengan branch terpisah untuk setiap anggota dan Pull Request membantu proses integrasi kode. Pendekatan ini membuat perubahan dapat ditinjau sebelum digabungkan ke branch utama.

Ketiga, pengujian otomatis membantu kelompok menemukan kesalahan lebih awal, khususnya pada bagian autentikasi, hak akses, dan validasi proses pembelajaran. Keberadaan pengujian juga membantu memastikan bahwa perubahan pada suatu fitur tidak langsung merusak fungsi lain yang sebelumnya telah berjalan.

Keempat, aplikasi berhasil di-deploy sehingga dapat diakses secara daring. Hal ini memungkinkan pengujian dilakukan tidak hanya pada lingkungan lokal, tetapi juga pada lingkungan produksi.

### 8.2 Kendala dan Hal yang Tidak Berjalan Mulus

Dalam proses pengembangan, kelompok menghadapi beberapa kendala teknis maupun koordinasi.

**1. Perbedaan Lingkungan Pengembangan**

Pada awal hingga pertengahan pengerjaan, terdapat perbedaan konfigurasi lingkungan lokal antaranggota. Salah satu kendala yang muncul adalah ekstensi SQLite yang belum aktif pada PHP lokal, sehingga pengujian otomatis tidak dapat langsung dijalankan.

Perbedaan lingkungan tersebut menunjukkan pentingnya menyamakan konfigurasi pengembangan sejak awal agar proses pengerjaan dan pengujian dapat berjalan lebih konsisten.

**2. Integrasi Kode Antaranggota**

Perbedaan pemahaman terhadap implementasi fitur menyebabkan beberapa kesalahan baru ditemukan ketika proses integrasi berlangsung.

Contohnya adalah perbedaan logika penentuan status keterlambatan antara controller dan tampilan, serta kendala ketika menambahkan pengguna dosen melalui web yang sempat menyebabkan peran pengguna tidak sesuai.

Kondisi ini menunjukkan bahwa pembagian pekerjaan perlu diikuti dengan komunikasi dan pemahaman bersama terhadap struktur aplikasi. Pengembangan secara paralel tetap membutuhkan kesepakatan mengenai aturan bisnis dan cara implementasi setiap fitur.

**3. Penyesuaian pada Lingkungan Produksi**

Proses deployment membutuhkan beberapa kali penyesuaian karena perilaku aplikasi pada container Railway tidak sepenuhnya sama dengan lingkungan lokal.

Kendala yang ditemukan antara lain proses seeder yang berjalan saat startup, queue worker yang belum aktif, serta pengaturan tampilan akun demo. Selain itu, pengelolaan berkas dan proses antrean membutuhkan perhatian khusus agar fitur tetap berjalan sesuai kebutuhan pada server produksi.

### 8.3 Hal yang Akan Dilakukan Berbeda

Berdasarkan pengalaman selama pengembangan, terdapat beberapa hal yang dapat diperbaiki apabila proyek serupa dikerjakan kembali.

1. **Menyamakan konfigurasi pengembangan sejak awal.** Setiap anggota perlu menggunakan versi teknologi dan konfigurasi lingkungan yang disepakati agar perbedaan konfigurasi tidak menghambat proses pengujian.
2. **Menetapkan aturan implementasi bersama.** Struktur kode, penamaan, validasi, dan aturan bisnis perlu disepakati sebelum fitur dikembangkan secara paralel.
3. **Melakukan integrasi secara berkala.** Penggabungan kode dan pengujian antarfungsi sebaiknya dilakukan secara rutin, bukan hanya menjelang akhir pengerjaan.
4. **Meningkatkan pemahaman lintas fitur.** Setiap anggota perlu memahami bagian utama aplikasi yang dikembangkan oleh anggota lain agar proses integrasi dan perbaikan masalah dapat dilakukan lebih cepat.
5. **Menguji aplikasi pada server produksi secara bertahap.** Pengujian deployment sebaiknya dilakukan setelah fitur utama selesai dikembangkan, sehingga perbedaan lingkungan dapat ditemukan lebih awal.

Pengalaman tersebut memberikan pemahaman bahwa keberhasilan pengembangan aplikasi tidak hanya ditentukan oleh selesainya setiap fitur, tetapi juga oleh konsistensi implementasi, koordinasi kelompok, pengujian, dan kesiapan aplikasi ketika dijalankan pada lingkungan produksi.

---

## 9. Pembagian Kerja

Pengembangan KampusLMS dilakukan secara berkelompok dengan pembagian tanggung jawab berdasarkan bagian aplikasi. Setiap anggota bertanggung jawab terhadap fitur yang dikerjakan, kemudian melakukan integrasi dengan bagian lain melalui repositori bersama.

| Nama | NIM | Bagian yang Dikerjakan |
|---|---|---|
| Vanessa Marie Tandiarru | 10251118 | Inisialisasi proyek, autentikasi dan otorisasi, fitur impor/ekspor data, serta konfigurasi deployment produksi. |
| Wahyu Ramadan | 10241074 | Sistem notifikasi berbasis antrean, pengelolaan materi, dan penyempurnaan fitur diferensiasi. |
| Zalfa Putri Sopyandi | 10241076 | Perancangan skema basis data dan migrasi, pengujian keamanan dan fitur, validasi materi, serta tampilan mata kuliah. |
| Tresia Uyang | 10241072 | Pengembangan antarmuka pengguna menggunakan Blade, responsivitas tampilan mobile, pengujian akun demo, dan dokumentasi. |

Pembagian tersebut digunakan sebagai pembagian tanggung jawab utama selama pengerjaan. Dalam pelaksanaannya, beberapa bagian tetap memerlukan koordinasi dan integrasi antaranggota, terutama pada proses pengujian, perbaikan bug, dan deployment aplikasi.

---

## 10. Lampiran

Dokumentasi pendukung disediakan dalam repositori proyek untuk menunjukkan hasil implementasi, pengujian, serta proses pengembangan KampusLMS.

Lampiran yang tersedia meliputi:

1. **Tangkapan Layar Pengujian Mobile**

   Dokumentasi tampilan aplikasi pada perangkat mobile tersedia melalui berkas:
   - `docs/mobile-vanessa.png`
   - `docs/mobile-tresia.png`
   - `docs/mobile-wahyu.png`

2. **Hasil Pengujian Otomatis**

   Pengujian otomatis menghasilkan 86 pengujian yang berhasil dijalankan dengan total 298 asersi melalui perintah `php artisan test`.

3. **Hasil Continuous Integration**

   Workflow `Laravel CI` pada GitHub Actions digunakan untuk menjalankan pemeriksaan otomatis pada branch utama. Hasil pemeriksaan tercatat dengan status Success.

4. **Dokumentasi API**

   Berkas `docs/api.md` berisi dokumentasi penggunaan REST API yang tersedia pada aplikasi.

5. **Dokumentasi Keamanan**

   Berkas `docs/keamanan.md` berisi dokumentasi terkait penerapan keamanan dan titik rawan akses data yang diperiksa pada aplikasi.

6. **Dokumentasi Performa**

   Berkas `docs/performa.md` berisi dokumentasi pendukung terkait aspek performa aplikasi.

7. **Dokumentasi Deployment**

   Berkas `docs/deployment.md` berisi informasi konfigurasi dan proses deployment aplikasi pada Railway.

8. **Dokumentasi Debugging**

   Berkas `docs/debugging.md` berisi catatan mengenai kendala teknis dan proses penanganan masalah selama pengembangan.

9. **Dokumentasi Pengujian Integrasi**

   Berkas `docs/integrasi.md` berisi skenario pengujian integrasi aplikasi pada server produksi.

Seluruh dokumentasi tersebut menjadi pelengkap laporan dan dapat digunakan untuk meninjau implementasi serta hasil pengerjaan proyek.