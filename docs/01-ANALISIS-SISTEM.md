# 01 — Analisis Sistem Ment-ory

## 1. Identitas Sistem

| Aspek | Keterangan |
|-------|------------|
| Nama sistem | **Ment-ory** |
| Jenis | Aplikasi web manajemen inventaris dan Quality Control (QC) |
| Framework | Laravel 13.17 (PHP 8.3+) |
| Pola arsitektur | MVC (Model–View–Controller) |
| Database | MySQL, nama database `ment_ory` |
| Tampilan | Blade Template + Bootstrap 5.3 + Bootstrap Icons (CDN) |
| Autentikasi | Session login bawaan Laravel, role `admin` dan `member` |
| Layanan eksternal | API Aladhan untuk jadwal shalat (koordinat Karawang Barat) |
| Build frontend | Tidak menggunakan Vite/npm; CSS dan JavaScript ditulis langsung pada layout/view |
| Pengujian | PHPUnit — jalankan `php artisan test` untuk hasil terkini |

Tujuan sistem: menyatukan pencatatan barang masuk, hasil pemeriksaan QC, laporan, riwayat barang terhapus, agenda QC, dan jadwal shalat dalam satu aplikasi berbasis web.

---

## 2. Struktur Folder dan Fungsinya

| Folder/File | Isi dan fungsi |
|-------------|----------------|
| `app/Console/Commands/CreateAdminUser.php` | Perintah `php artisan app:create-admin` untuk membuat akun admin atau menaikkan akun menjadi admin. |
| `app/Http/Controllers/AuthController.php` | Login, logout, dan pencatatan `last_login_at`. |
| `app/Http/Controllers/InventoryController.php` | Dashboard, data inventaris, audit CRUD barang, laporan, jadwal shalat, agenda QC, trash/restore, dan profil. |
| `app/Http/Controllers/AdminController.php` | Panel admin: statistik akun, filter role, daftar akun, membuat akun anggota, reset password anggota, dan jumlah agenda QC. |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Membatasi route panel admin hanya untuk role `admin`. |
| `app/Models/User.php` | Model pengguna: role, profil, foto, dan `last_login_at`. |
| `app/Models/Item.php` | Model barang inventaris. |
| `app/Models/QcEvent.php` | Model agenda/kegiatan QC. |
| `app/Models/DeletedItem.php` | Model snapshot barang yang dihapus (trash bin). |
| `app/Providers/AppServiceProvider.php` | Service provider bawaan Laravel. |
| `bootstrap/app.php` | Konfigurasi routing, alias middleware `admin`, dan render exception JSON. |
| `config/` | Konfigurasi bawaan Laravel (app, auth, cache, database, filesystem, logging, mail, queue, services, session). |
| `database/migrations/` | Skema `users`, `items`, `qc_events`, `deleted_items`, cache, dan jobs. |
| `database/factories/UserFactory.php` | Factory pengguna untuk kebutuhan pengujian/pengembangan. |
| `database/seeders/DatabaseSeeder.php` | Seeder kosong; akun dibuat lewat registrasi atau perintah admin. |
| `public/` | Entry point Laravel, `.htaccess`, `robots.txt`, dan favicon. |
| `resources/views/layouts/` | Layout utama aplikasi (`app`) dan layout autentikasi (`auth`). |
| `resources/views/auth/` | Halaman login. |
| `resources/views/inventory/` | Dashboard, data inventaris, detail, laporan, jadwal, trash, dan profil. |
| `resources/views/admin/` | Dashboard panel admin. |
| `resources/views/partials/` | Tombol profil yang dipakai ulang di beberapa halaman. |
| `routes/web.php` | Seluruh route web aplikasi. |
| `routes/console.php` | Route console bawaan Laravel. |
| `storage/` | Log, cache, session, dan view terkompilasi (runtime). |
| `tests/Feature/` | Test autentikasi, profil, inventaris, agenda, jadwal, dan restore. |
| `vendor/` | Dependensi Composer. |

---

## 3. Aktor dan Hak Akses

| Aktor | Hak akses |
|-------|-----------|
| **Guest** | Hanya dapat mengakses halaman login. |
| **Anggota (`member`)** | Dashboard, data inventaris, tambah/ubah/hapus barang, laporan, jadwal shalat, CRUD agenda QC, trash/restore, dan profil. |
| **Admin (`admin`)** | Semua hak anggota, ditambah Panel Admin untuk memantau akun, membuat akun anggota, dan mereset password anggota. |
| **Sistem eksternal (API Aladhan)** | Menyediakan jadwal shalat berdasarkan tanggal, koordinat Karawang Barat, dan timezone `Asia/Jakarta`. |

Catatan penting: **tidak ada kepemilikan data per barang**. Semua pengguna yang sudah login dapat mengubah atau menghapus semua barang. Role `admin` hanya membatasi akses ke Panel Admin.

---

## 4. Alur Sistem yang Berjalan

### 4.1 Autentikasi

1. Guest membuka `/` lalu diarahkan ke `/login` karena route memakai middleware `auth`.
2. Login memvalidasi email dan password. Jika gagal, pengguna kembali ke form dengan pesan error.
3. Jika berhasil, session diregenerasi dan kolom `last_login_at` diperbarui.
4. Admin diarahkan ke `/admin`; anggota diarahkan ke dashboard `/`.
5. Admin membuat akun anggota dari Panel Admin; role selalu ditetapkan server sebagai `member`.
6. Logout menghapus session dan mengembalikan pengguna ke halaman login.

### 4.2 Dashboard

- Menghitung total kuantitas barang (`sum(jumlah)`) dan mengelompokkannya per status: `Siap Kirim`, `Belum dicek`, dan `Bermasalah`.
- Menampilkan lima riwayat input terbaru.
- Menampilkan widget jadwal shalat berikutnya dan menghitungnya ulang setiap 15 detik.
- Menyediakan pencarian cepat berdasarkan nama barang atau nomor seri.
- Kartu statistik dan menu terhubung ke halaman laporan, data inventaris, dan jadwal.

### 4.3 Data Inventaris

- Pencarian berdasarkan `nama_barang` atau `no_seri`.
- Filter status dan pagination 10 data per halaman.
- Tambah barang memvalidasi nama, nomor seri unik, customer wajib (maksimal 255 karakter), jumlah minimal 1, tanggal, dan status.
- Customer ditampilkan pada tabel dashboard, data inventaris, laporan, trash, dan detail; customer kosong pada data lama ditampilkan sebagai `-`.
- Audit pembuat/pengubah disimpan sebagai foreign key nullable ke `users`; baris lama tanpa akun audit ditampilkan sebagai `-`.
- Klik baris membuka halaman detail; tombol hapus memindahkan barang ke trash.
- Detail barang dapat diubah atau dihapus.

### 4.4 Hapus dan Trash Bin

- Hapus barang tidak langsung menghapus permanen.
- Data termasuk customer disalin ke tabel `deleted_items`, lalu baris di `items` dihapus.
- Snapshot mempertahankan pembuat/pengubah dan mencatat akun penghapus; foreign key menjadi NULL jika akun terkait dihapus.
- Halaman trash menampilkan snapshot barang terhapus.
- Restore membuat ulang baris `items` beserta customer jika `no_seri` belum dipakai, lalu menghapus snapshot dari trash.
- Jika `no_seri` sudah dipakai, restore ditolak dan snapshot tetap tersimpan.
- Tidak ada fitur hapus permanen dari trash.

### 4.5 Laporan

- Filter berdasarkan status dan rentang tanggal (`start_date` sampai `end_date`).
- Menampilkan total barang masuk (`sum(jumlah)`) dan total barang keluar (jumlah berstatus `Siap Kirim`).
- Tabel laporan dapat diklik menuju detail barang.
- Tombol **Export Excel** saat ini menjalankan `window.print()`, belum menghasilkan file Excel asli.
- Ekspor CSV menempatkan customer setelah nama barang, memakai `-` jika kosong, serta memuat nama pembuat, pengubah terakhir, dan waktu pembaruan dalam WIB.
- Diagram donat pada halaman laporan masih memakai angka statis `89%` dan `1%`.

### 4.6 Jadwal Shalat dan Agenda QC

- Kalender mini dirender dengan JavaScript.
- Memilih tanggal akan memanggil endpoint `/jadwal-shalat/prayer-times`.
- Jadwal shalat diambil dari API Aladhan, lalu di-cache 30 hari per tanggal.
- Agenda QC dapat ditambah, diubah, dan dihapus permanen (tidak masuk trash).
- `created_by` dan `updated_by` menyimpan nama pengguna dalam bentuk string, bukan foreign key.
- Tombol alarm pada daftar jadwal shalat baru bersifat visual (belum ada notifikasi nyata).

### 4.7 Profil

- Menampilkan nama, email login, lokasi tugas, telepon, role, dan foto.
- Pengguna dapat mengubah nama, lokasi, telepon, dan foto.
- Email dan role tidak dapat diubah dari halaman profil.
- Foto disimpan di disk `public` (`storage/app/public/profiles`) dan disajikan melalui route aplikasi ber-middleware `auth`; symlink storage tidak diperlukan.
- Foto lama dihapus dari storage saat foto baru diunggah.

### 4.8 Panel Admin

- Menampilkan jumlah akun, jumlah admin, jumlah anggota, dan jumlah agenda QC.
- Daftar akun dapat difilter berdasarkan role dan dipaginasi 15 data.
- Menampilkan nama, email, role, lokasi tugas, telepon, waktu registrasi, dan login terakhir (WIB).
- Admin dapat membuat akun anggota dan mereset password anggota dengan panjang minimal 12 karakter serta konfirmasi. Ubah role dan nonaktifkan akun belum tersedia.

---

## 5. Peta Route Aplikasi

Seluruh route berikut berada di `routes/web.php`.

| No | Method | URI | Name | Controller | Middleware |
|----|--------|-----|------|------------|------------|
| 1 | GET | `/login` | `login` | `AuthController@loginForm` | `guest` |
| 2 | POST | `/login` | `login.store` | `AuthController@login` | `guest`, `throttle:5,1` |
| 3 | POST | `/logout` | `logout` | `AuthController@logout` | `auth` |
| 4 | GET | `/` | `inventory.index` | `InventoryController@index` | `auth` |
| 5 | GET | `/inventaris` | `inventory.data` | `InventoryController@data` | `auth` |
| 6 | GET | `/inventaris/{id}` | `inventory.show` | `InventoryController@show` | `auth` |
| 7 | POST | `/inventory/store` | `inventory.store` | `InventoryController@store` | `auth` |
| 8 | PUT | `/inventory/update/{id}` | `inventory.update` | `InventoryController@update` | `auth` |
| 9 | DELETE | `/inventory/destroy/{id}` | `inventory.destroy` | `InventoryController@destroy` | `auth` |
| 10 | GET | `/laporan` | `inventory.laporan` | `InventoryController@laporan` | `auth` |
| 11 | GET | `/laporan/export` | `inventory.laporan.export` | `InventoryController@exportLaporan` | `auth` |
| 12 | GET | `/jadwal-shalat` | `inventory.jadwal` | `InventoryController@jadwal` | `auth` |
| 13 | GET | `/jadwal-shalat/prayer-times` | `inventory.prayer-schedule` | `InventoryController@prayerSchedule` | `auth` |
| 14 | POST | `/qc-event/store` | `qc.store` | `InventoryController@storeQcEvent` | `auth` |
| 15 | PUT | `/qc-event/{event}` | `qc.update` | `InventoryController@updateQcEvent` | `auth` |
| 16 | DELETE | `/qc-event/{event}` | `qc.destroy` | `InventoryController@destroyQcEvent` | `auth` |
| 17 | GET | `/trash` | `inventory.trash` | `InventoryController@trash` | `auth` |
| 18 | POST | `/trash/{id}/restore` | `inventory.restore` | `InventoryController@restore` | `auth` |
| 19 | GET | `/profile` | `inventory.profile` | `InventoryController@profile` | `auth` |
| 20 | PUT | `/profile` | `inventory.profile.update` | `InventoryController@updateProfile` | `auth` |
| 21 | GET | `/foto-profil/{user}` | `profile.photo` | Route file response | `auth` |
| 22 | GET | `/admin` | `admin.dashboard` | `AdminController@index` | `auth`, `admin` |
| 23 | POST | `/admin/members` | `admin.members.store` | `AdminController@storeMember` | `auth`, `admin` |
| 24 | PUT | `/admin/members/{user}/password` | `admin.members.password.update` | `AdminController@resetMemberPassword` | `auth`, `admin` |

Tambahan: route health check `/up` disediakan otomatis oleh konfigurasi Laravel.

---

## 6. Aturan Bisnis dan Validasi

| Aturan | Implementasi |
|--------|--------------|
| Status barang | Enum database: `Belum dicek`, `Siap Kirim`, `Bermasalah`. |
| Nomor seri unik | Validasi `unique:items,no_seri` saat tambah/ubah. Belum ada unique constraint di database. |
| Jumlah barang | Integer minimal 1. |
| Customer | Wajib diisi, string maksimal 255 karakter; data lama yang kosong ditampilkan sebagai `-`. |
| Akun anggota | Dibuat admin, password minimal 12 karakter dan harus dikonfirmasi; role selalu `member`. |
| Akun admin | Dibuat/dipromosikan melalui `php artisan app:create-admin`; password minimal 12 karakter. |
| Throttle | Login dibatasi 5 percobaan per menit. |
| Restore | Ditolak jika `no_seri` sudah dipakai barang aktif. |
| Hapus barang | Selalu menjadi snapshot di `deleted_items`; tidak ada hapus permanen. |
| Agenda QC | Dihapus permanen; tidak masuk trash. |
| Email profil | Tidak dapat diubah dari halaman profil. |
| Foto profil | Maksimal 5 MB; format JPG, JPEG, PNG, atau WebP. |
| Jadwal shalat | Cache 30 hari per tanggal; jika API gagal, tampil pesan fallback. |

---

## 7. Alur Data Singkat

1. **Request** masuk melalui `public/index.php` → `bootstrap/app.php` → `routes/web.php`.
2. Middleware `auth` memeriksa session; middleware `admin` memeriksa role untuk Panel Admin.
3. Controller memanggil model Eloquent (`User`, `Item`, `QcEvent`, `DeletedItem`).
4. Data disimpan ke MySQL; jadwal shalat disimpan sementara di cache.
5. Controller mengirim data ke view Blade, lalu view dirender menjadi HTML.
6. Aksi tulis (tambah/ubah/hapus/restore/agenda/profil) memakai CSRF token dan redirect dengan pesan `success` atau `error`.

---

## 8. Temuan Teknis

Temuan berikut dicatat sebagai bahan perbaikan lanjutan dan **tidak mengubah fitur** pada pekerjaan ini:

1. **Input barcode pada form tambah diabaikan.** `InventoryController@store` mengisi `barcode = no_seri`, bukan nilai input `barcode`.
2. **Diagram laporan masih statis.** Persentase `89%` dan `1%` ditulis langsung di Blade.
3. **Tombol Export Excel hanya mencetak.** `window.print()` tidak menghasilkan file Excel.
4. **Tombol alarm jadwal shalat hanya visual.** Belum ada notifikasi/pengingat nyata.
5. **Pencarian + filter status.** Kondisi nama/nomor seri dikelompokkan agar filter tetap berlaku untuk seluruh hasil pencarian.
6. **`no_seri` belum unique di database.** Validasi hanya di level aplikasi sehingga duplikasi masih mungkin terjadi pada request bersamaan.
7. **Agenda QC menyimpan nama pembuat/pengubah sebagai teks.** `created_by` dan `updated_by` bukan foreign key sehingga perubahan nama pengguna tidak memperbarui riwayat.
8. **Trash tidak memiliki hapus permanen.** Data `deleted_items` akan terus bertambah.
9. **Belum ada otorisasi per data.** Semua user login dapat mengubah/menghapus semua barang.
10. **Panel admin mengelola akun anggota.** Admin dapat membuat akun anggota dan mengatur password baru; perubahan role dan penonaktifan akun belum tersedia.
11. **Ketergantungan API eksternal.** Jika Aladhan API gagal, jadwal shalat menampilkan pesan fallback.
12. **Tabel `profiles` sebelumnya tidak terpakai.** Tabel dan migrasinya sudah dihapus; profil kini konsisten memakai tabel `users`.

---

## 9. Pembersihan File Tidak Terpakai

### 9.1 Scaffolding Laravel dan tooling frontend

| File | Alasan dihapus |
|------|----------------|
| `resources/views/welcome.blade.php` | Halaman selamat datang bawaan Laravel; tidak memiliki route dan tidak pernah ditampilkan. |
| `resources/css/app.css` | Hanya berisi impor Tailwind dan hanya dipakai oleh `welcome.blade.php`/Vite. |
| `resources/js/app.js` | Hanya berisi komentar dan hanya dipakai oleh Vite/welcome. |
| `vite.config.js` | Build tool frontend tidak dipakai karena layout tidak memakai `@vite`. |
| `package.json`, `.npmrc` | Tooling npm/Vite tidak diperlukan setelah frontend build dihapus. |

### 9.2 Kode dan skema mati

| File | Alasan dihapus |
|------|----------------|
| `database/migrations/2026_10_17_000000_create_profiles_table.php` | Tabel `profiles` tidak memiliki model/controller dan tidak dipakai; profil memakai tabel `users`. |
| `tests/Feature/ExampleTest.php` | Test placeholder; pengecekan redirect guest sudah tercakup di `AuthenticationTest`. |
| `tests/Unit/ExampleTest.php` | Test placeholder `assertTrue(true)` tanpa nilai uji. |
| `database/database.sqlite` | Database SQLite bawaan yang tidak dipakai; aplikasi memakai MySQL dan test memakai SQLite `:memory:`. |

### 9.3 Artefak runtime

| Artefak | Tindakan |
|---------|----------|
| `.phpunit.result.cache` | Dihapus; hanya cache hasil PHPUnit. |
| `storage/framework/views/*.php` | Dibersihkan dengan `php artisan view:clear`; akan dibuat ulang otomatis. |
| `storage/framework/testing/disks/public/profiles/*` | Dihapus; sisa file dari test yang memakai `Storage::fake`. |
| `storage/logs/laravel.log` | Dihapus; log runtime akan dibuat ulang saat aplikasi berjalan. |

### 9.4 Penyesuaian pendukung

- `composer.json` — script `setup` tidak lagi memanggil `npm install` dan `npm run build`.
- `phpunit.xml` — testsuite `Unit` dihapus karena folder `tests/Unit` sudah tidak ada.
- `resources/views/inventory/trash.blade.php` — class `table-box`/`table-custom` yang tidak memiliki definisi CSS diganti dengan `table-responsive` bawaan Bootstrap.
- `app/Models/DeletedItem.php` — `deleted_at` dihapus dari `$fillable` karena diisi otomatis oleh default database, bukan melalui mass assignment.

Catatan: `database/factories/UserFactory.php` **dipertahankan** sebagai scaffolding pengujian/pengembangan. File ini tidak dipakai oleh fitur aplikasi, tetapi menjadi pendukung standar Laravel dan membuat dependensi `fakerphp/faker` tetap relevan.

---

## 10. Kesimpulan

Sistem Ment-ory sudah mencakup alur utama digitalisasi inventaris dan QC: autentikasi, pencatatan barang, perubahan status QC, laporan, trash/restore, agenda QC, jadwal shalat, profil, dan monitoring admin. Logika utama terkonsentrasi pada tiga controller dan empat model domain sehingga struktur kode relatif ringkas.

Setelah pembersihan, tidak ada lagi file aplikasi yang benar-benar mati. Sisa file hanya artefak runtime yang memang dibuat ulang otomatis oleh Laravel. Seluruh 20 test aplikasi lulus dan 22 route aplikasi tetap berjalan.
