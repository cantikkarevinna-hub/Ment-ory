# 04 — Use Case Diagram dan Skenario

## 1. Aktor

| Aktor | Jenis | Deskripsi |
|-------|-------|-----------|
| **Guest** | Primer | Pengguna yang belum login. Hanya dapat login atau mendaftar akun anggota. |
| **Anggota** | Primer | Pengguna dengan role `member`. Mengelola inventaris, laporan, jadwal, agenda, trash, dan profil. |
| **Admin** | Primer | Pengguna dengan role `admin`. Memiliki seluruh hak anggota ditambah Panel Admin. |
| **API Aladhan** | Sekunder | Layanan eksternal yang menyediakan jadwal shalat. |

## 2. Diagram Use Case

```mermaid
flowchart LR
    Guest((Guest))
    Anggota((Anggota))
    Admin((Admin))
    API[[API Aladhan]]

    subgraph SISTEM["Sistem Ment-ory"]
        direction TB
        UC01([UC-01 Login])
        UC02([UC-02 Registrasi anggota])
        UC03([UC-03 Logout])
        UC04([UC-04 Melihat dashboard])
        UC05([UC-05 Mencari & memfilter inventaris])
        UC06([UC-06 Menambah barang])
        UC07([UC-07 Melihat detail barang])
        UC08([UC-08 Mengubah barang & status QC])
        UC09([UC-09 Menghapus barang ke trash])
        UC10([UC-10 Melihat laporan])
        UC11([UC-11 Mencetak laporan])
        UC12([UC-12 Melihat jadwal shalat])
        UC13([UC-13 Mengelola agenda QC])
        UC14([UC-14 Memulihkan barang dari trash])
        UC15([UC-15 Mengubah profil & foto])
        UC16([UC-16 Memantau akun & statistik])
        UC17([UC-17 Memfilter akun berdasarkan role])
    end

    Guest --> UC01
    Guest --> UC02

    Anggota --> UC01
    Anggota --> UC03
    Anggota --> UC04
    Anggota --> UC05
    Anggota --> UC06
    Anggota --> UC07
    Anggota --> UC08
    Anggota --> UC09
    Anggota --> UC10
    Anggota --> UC11
    Anggota --> UC12
    Anggota --> UC13
    Anggota --> UC14
    Anggota --> UC15

    Admin -.->|mewarisi hak akses| Anggota
    Admin --> UC16
    Admin --> UC17

    UC12 --> API
```

![Diagram use case sistem Ment-ory](images/use-case.svg)

Catatan: garis putus-putus `Admin -.-> Anggota` menunjukkan **generalisasi aktor**. Admin mewarisi seluruh use case anggota, lalu menambah UC-16 dan UC-17.

## 3. Daftar Use Case

| ID | Use Case | Aktor | Deskripsi | Route/Halaman |
|----|----------|-------|-----------|---------------|
| UC-01 | Login | Guest, Anggota, Admin | Memvalidasi email/password, memperbarui `last_login_at`, lalu mengarahkan sesuai role. | `/login` |
| UC-02 | Registrasi anggota | Guest | Membuat akun baru dengan role `member`. | `/register` |
| UC-03 | Logout | Anggota, Admin | Mengakhiri session dan kembali ke login. | `POST /logout` |
| UC-04 | Melihat dashboard | Anggota, Admin | Melihat total stok, status, riwayat input, agenda, dan jadwal shalat berikutnya. | `/` |
| UC-05 | Mencari & memfilter inventaris | Anggota, Admin | Mencari berdasarkan nama/no_seri dan memfilter status. | `/inventaris` |
| UC-06 | Menambah barang | Anggota, Admin | Menyimpan barang baru ke tabel `items`. | `POST /inventory/store` |
| UC-07 | Melihat detail barang | Anggota, Admin | Menampilkan seluruh data barang dan status terakhir. | `/inventaris/{id}` |
| UC-08 | Mengubah barang & status QC | Anggota, Admin | Memperbarui data barang dan status QC. | `PUT /inventory/update/{id}` |
| UC-09 | Menghapus barang ke trash | Anggota, Admin | Menyalin barang ke `deleted_items` lalu menghapus dari `items`. | `DELETE /inventory/destroy/{id}` |
| UC-10 | Melihat laporan | Anggota, Admin | Menampilkan laporan berdasarkan status dan rentang tanggal. | `/laporan` |
| UC-11 | Mencetak laporan | Anggota, Admin | Membuka dialog cetak browser. | Tombol pada `/laporan` |
| UC-12 | Melihat jadwal shalat | Anggota, Admin | Mengambil jadwal dari API Aladhan dan menampilkannya per tanggal. | `/jadwal-shalat` |
| UC-13 | Mengelola agenda QC | Anggota, Admin | Menambah, mengubah, dan menghapus agenda QC. | `POST/PUT/DELETE /qc-event` |
| UC-14 | Memulihkan barang dari trash | Anggota, Admin | Mengembalikan snapshot ke inventaris jika nomor seri belum dipakai. | `POST /trash/{id}/restore` |
| UC-15 | Mengubah profil & foto | Anggota, Admin | Memperbarui nama, lokasi, telepon, dan foto profil. | `/profile` |
| UC-16 | Memantau akun & statistik | Admin | Melihat jumlah akun, admin, anggota, dan agenda QC. | `/admin` |
| UC-17 | Memfilter akun berdasarkan role | Admin | Menampilkan akun admin atau anggota saja. | `/admin?role=...` |

## 4. Relasi Include/Extend

| Use Case | Relasi | Keterangan |
|----------|--------|------------|
| UC-06, UC-08, UC-09 | `<<include>>` validasi input | Setiap aksi tulis memvalidasi field wajib, tipe data, dan aturan unik `no_seri`. |
| UC-14 | `<<include>>` cek `no_seri` | Restore hanya berhasil jika nomor seri belum dipakai barang aktif. |
| UC-12 | `<<include>>` cache & API | Sistem mengecek cache 30 hari; jika kosong, memanggil API Aladhan. |
| UC-16, UC-17 | `<<extend>>` Panel Admin | Keduanya hanya tersedia untuk role `admin`. |

## 5. Skenario Use Case

### 5.1 Skenario UC-01 — Login

| Bagian | Keterangan |
|--------|------------|
| Aktor | Guest, Anggota, Admin |
| Prakondisi | Pengguna belum login. |
| Pemicu | Pengguna membuka aplikasi atau halaman login. |
| Alur utama | 1. Sistem menampilkan form login. 2. Pengguna mengisi email dan password. 3. Sistem memvalidasi kredensial. 4. Sistem meregenerasi session dan memperbarui `last_login_at`. 5. Sistem mengarahkan admin ke `/admin` dan anggota ke `/`. |
| Alur alternatif | Jika kredensial salah, sistem menampilkan pesan "Email atau kata sandi tidak sesuai" dan mempertahankan input email. Jika percobaan melebihi 5 per menit, request ditolak oleh throttle. |
| Pascakondisi | Pengguna terautentikasi dan berada di halaman sesuai role. |

### 5.2 Skenario UC-06 — Menambah Barang

| Bagian | Keterangan |
|--------|------------|
| Aktor | Anggota, Admin |
| Prakondisi | Pengguna sudah login dan berada di halaman Data Inventaris. |
| Pemicu | Pengguna menekan tombol **+ Tambah**. |
| Alur utama | 1. Sistem menampilkan modal tambah barang. 2. Pengguna mengisi nama, nomor seri, jumlah, tanggal, status, dan keterangan. 3. Sistem memvalidasi input. 4. Sistem menyimpan data ke tabel `items`. 5. Sistem menampilkan pesan sukses. |
| Alur alternatif | Jika `no_seri` sudah ada, validasi gagal dan data tidak disimpan. Jika jumlah < 1 atau status tidak valid, validasi gagal. |
| Pascakondisi | Barang baru muncul di dashboard, data inventaris, dan laporan. |

### 5.3 Skenario UC-14 — Memulihkan Barang dari Trash

| Bagian | Keterangan |
|--------|------------|
| Aktor | Anggota, Admin |
| Prakondisi | Terdapat snapshot barang di `deleted_items`. |
| Pemicu | Pengguna menekan tombol **Pulihkan** pada halaman Trash Bin. |
| Alur utama | 1. Sistem mencari snapshot berdasarkan ID. 2. Sistem mengecek apakah `no_seri` sudah dipakai di `items`. 3. Jika belum, sistem membuat ulang baris `items`. 4. Sistem menghapus snapshot dari `deleted_items`. 5. Sistem menampilkan pesan sukses. |
| Alur alternatif | Jika `no_seri` sudah dipakai, sistem menolak restore, menampilkan pesan error, dan snapshot tetap tersimpan. |
| Pascakondisi | Barang kembali ke inventaris atau tetap berada di trash. |

### 5.4 Skenario UC-13 — Mengelola Agenda QC

| Bagian | Keterangan |
|--------|------------|
| Aktor | Anggota, Admin |
| Prakondisi | Pengguna sudah login dan membuka halaman Jadwal & Agenda. |
| Pemicu | Pengguna menekan **+ Acara QC**, tombol **Edit**, atau **Hapus** pada agenda. |
| Alur utama | 1. Sistem menampilkan modal agenda. 2. Pengguna mengisi judul, tanggal, dan jam (opsional). 3. Sistem memvalidasi input. 4. Sistem menyimpan perubahan ke `qc_events` dengan `created_by` berisi nama pengguna aktif. 5. Sistem kembali ke tanggal agenda dan menampilkan pesan sukses. |
| Alur alternatif | Jika validasi gagal, modal ditampilkan kembali dengan nilai sebelumnya. Hapus agenda meminta konfirmasi dan bersifat permanen. |
| Pascakondisi | Agenda QC muncul/hilang pada kalender dan daftar agenda tanggal terkait. |

## 6. Matriks Hak Akses

| Use Case | Guest | Anggota | Admin | API Aladhan |
|----------|:-----:|:-------:|:-----:|:-----------:|
| UC-01 Login | ✓ | ✓ | ✓ | — |
| UC-02 Registrasi anggota | ✓ | — | — | — |
| UC-03 Logout | — | ✓ | ✓ | — |
| UC-04 Dashboard | — | ✓ | ✓ | — |
| UC-05 Cari/filter inventaris | — | ✓ | ✓ | — |
| UC-06 Tambah barang | — | ✓ | ✓ | — |
| UC-07 Detail barang | — | ✓ | ✓ | — |
| UC-08 Ubah barang/status | — | ✓ | ✓ | — |
| UC-09 Hapus ke trash | — | ✓ | ✓ | — |
| UC-10 Laporan | — | ✓ | ✓ | — |
| UC-11 Cetak laporan | — | ✓ | ✓ | — |
| UC-12 Jadwal shalat | — | ✓ | ✓ | ✓ |
| UC-13 Agenda QC | — | ✓ | ✓ | — |
| UC-14 Restore | — | ✓ | ✓ | — |
| UC-15 Profil & foto | — | ✓ | ✓ | — |
| UC-16 Pantau akun/statistik | — | — | ✓ | — |
| UC-17 Filter akun per role | — | — | ✓ | — |
