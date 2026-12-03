# 05 — ERD (Entity Relationship Diagram)

## 1. Ruang Lingkup

ERD ini hanya menampilkan **tabel domain aplikasi** yang aktif:

- `users`
- `items`
- `qc_events`
- `deleted_items`

Tabel bawaan framework tidak ditampilkan karena tidak memiliki relasi bisnis langsung: `sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, dan `failed_jobs`.

## 2. Diagram ERD

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string remember_token
        string role
        string location
        string phone
        string photo_path
        timestamp last_login_at
        timestamp created_at
        timestamp updated_at
    }

    ITEMS {
        bigint id PK
        string nama_barang
        string no_seri
        string customer
        string barcode
        int jumlah
        string keterangan
        date tanggal
        string status
        bigint created_by FK
        bigint updated_by FK
        timestamp created_at
        timestamp updated_at
    }

    QC_EVENTS {
        bigint id PK
        string title
        date event_date
        time event_time
        string created_by
        string updated_by
        timestamp created_at
        timestamp updated_at
    }

    DELETED_ITEMS {
        bigint id PK
        string nama_barang
        string no_seri
        string customer
        string barcode
        int jumlah
        string keterangan
        date tanggal
        string status
        bigint created_by FK
        bigint updated_by FK
        bigint deleted_by FK
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }

    USERS ||..o{ ITEMS : "mencatat (created_by)"
    USERS ||..o{ ITEMS : "memperbarui (updated_by)"
    USERS ||..o{ DELETED_ITEMS : "mencatat (created_by)"
    USERS ||..o{ DELETED_ITEMS : "memperbarui (updated_by)"
    USERS ||..o{ DELETED_ITEMS : "menghapus (deleted_by)"
    USERS ||..o{ QC_EVENTS : "mencatat/memperbarui (nama)"
    ITEMS ||..o| DELETED_ITEMS : "disalin saat dihapus"
```

![ERD sistem Ment-ory](images/erd.svg)

## 3. Relasi dan Kardinalitas

| Relasi | Kardinalitas | Jenis | Implementasi |
|--------|--------------|-------|--------------|
| `users` → `qc_events` | Konseptual, non-identifying | — | `qc_events.created_by` dan `updated_by` menyimpan nama pengguna (string), bukan `user_id`. |
| `items` → `deleted_items` | 1 : 0..1 | Konseptual, non-identifying | Saat barang dihapus, seluruh atributnya disalin sebagai snapshot. Tidak ada foreign key. |
| `users` → `items` | 1 : 0..* | Foreign key nullable | `created_by` dan `updated_by` mengacu ke `users.id`, dengan `ON DELETE SET NULL`. |
| `users` → `deleted_items` | 1 : 0..* | Foreign key nullable | `created_by`, `updated_by`, dan `deleted_by` mengacu ke `users.id`, dengan `ON DELETE SET NULL`. |

### Penjelasan Kardinalitas

- **Satu user dapat mencatat atau memperbarui banyak barang**, dan dapat menghapus banyak snapshot trash. Audit foreign key dihapus menjadi `NULL` jika user terkait dihapus.
- **Agenda QC** menyimpan nama pembuat dan pengubah sebagai teks, bukan `user_id`.
- **Satu barang dapat memiliki nol atau satu snapshot trash pada satu waktu.** Saat dihapus, barang hilang dari `items` dan snapshot muncul di `deleted_items`. Saat restore, snapshot dihapus dan barang kembali ke `items`. Jika barang dihapus lagi, snapshot baru akan dibuat.
- Relasi audit user–barang tidak membentuk kepemilikan. Semua pengguna yang login tetap dapat mengelola seluruh barang.

## 4. Kamus Data

### 4.1 Tabel `users`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|:--------:|---------|------------|
| `id` | BIGINT UNSIGNED | Tidak | Auto increment | Primary key. |
| `name` | VARCHAR(255) | Tidak | — | Nama pengguna. |
| `email` | VARCHAR(255) | Tidak | — | Email login, unique. |
| `email_verified_at` | TIMESTAMP | Ya | NULL | Tidak digunakan pada alur aktif. |
| `password` | VARCHAR(255) | Tidak | — | Hash password (cast `hashed`). |
| `remember_token` | VARCHAR(100) | Ya | NULL | Token "Ingat saya". |
| `role` | VARCHAR(255) | Tidak | `member` | Nilai `admin` atau `member`. |
| `location` | VARCHAR(255) | Ya | NULL | Lokasi tugas. |
| `phone` | VARCHAR(50) | Ya | NULL | Nomor telepon. |
| `photo_path` | VARCHAR(255) | Ya | NULL | Path foto di disk `public`. |
| `last_login_at` | TIMESTAMP | Ya | NULL | Diperbarui setiap login berhasil. |
| `created_at` | TIMESTAMP | Ya | NULL | Waktu registrasi. |
| `updated_at` | TIMESTAMP | Ya | NULL | Waktu perubahan terakhir. |

### 4.2 Tabel `items`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|:--------:|---------|------------|
| `id` | BIGINT UNSIGNED | Tidak | Auto increment | Primary key. |
| `nama_barang` | VARCHAR(255) | Tidak | — | Nama barang. |
| `no_seri` | VARCHAR(255) | Tidak | — | Nomor seri; unik di level aplikasi, belum unique di database. |
| `customer` | VARCHAR(255) | Ya | NULL | Nama customer barang; wajib diisi saat barang baru dibuat atau diperbarui. Data lama dapat tetap NULL. |
| `barcode` | VARCHAR(255) | Ya | NULL | Nilai barcode; saat tambah diisi sama dengan `no_seri`. |
| `jumlah` | INT | Tidak | — | Kuantitas barang, minimal 1. |
| `keterangan` | VARCHAR(255) | Ya | NULL | Catatan/deskripsi barang. |
| `tanggal` | DATE | Tidak | — | Tanggal barang masuk. |
| `status` | ENUM | Tidak | `Belum dicek` | `Belum dicek`, `Siap Kirim`, atau `Bermasalah`. |
| `created_by` | BIGINT UNSIGNED | Ya | NULL | FK ke `users.id`, akun pencatat; menjadi NULL saat user dihapus. |
| `updated_by` | BIGINT UNSIGNED | Ya | NULL | FK ke `users.id`, akun pengubah terakhir; menjadi NULL saat user dihapus. |
| `created_at` | TIMESTAMP | Ya | NULL | Waktu input. |
| `updated_at` | TIMESTAMP | Ya | NULL | Waktu update terakhir. |

### 4.3 Tabel `qc_events`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|:--------:|---------|------------|
| `id` | BIGINT UNSIGNED | Tidak | Auto increment | Primary key. |
| `title` | VARCHAR(255) | Tidak | — | Judul agenda/kegiatan QC. |
| `event_date` | DATE | Tidak | — | Tanggal agenda. |
| `event_time` | TIME | Ya | NULL | Jam agenda (opsional). |
| `created_by` | VARCHAR(255) | Ya | NULL | Nama pembuat agenda (string, bukan FK). |
| `updated_by` | VARCHAR(255) | Ya | NULL | Nama pengubah terakhir agenda (string, bukan FK). |
| `created_at` | TIMESTAMP | Ya | NULL | Waktu input. |
| `updated_at` | TIMESTAMP | Ya | NULL | Waktu update terakhir. |

### 4.4 Tabel `deleted_items`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|:--------:|---------|------------|
| `id` | BIGINT UNSIGNED | Tidak | Auto increment | Primary key. |
| `nama_barang` | VARCHAR(255) | Tidak | — | Salinan nama barang. |
| `no_seri` | VARCHAR(255) | Tidak | — | Salinan nomor seri. |
| `customer` | VARCHAR(255) | Ya | NULL | Salinan customer; dapat NULL untuk snapshot data lama. |
| `barcode` | VARCHAR(255) | Ya | NULL | Salinan barcode. |
| `jumlah` | INT | Tidak | — | Salinan kuantitas. |
| `keterangan` | VARCHAR(255) | Ya | NULL | Salinan keterangan. |
| `tanggal` | DATE | Tidak | — | Salinan tanggal masuk. |
| `status` | VARCHAR(255) | Tidak | — | Salinan status saat dihapus. |
| `created_by` | BIGINT UNSIGNED | Ya | NULL | Salinan akun pencatat, FK ke `users.id` dengan `ON DELETE SET NULL`. |
| `updated_by` | BIGINT UNSIGNED | Ya | NULL | Salinan akun pengubah terakhir, FK ke `users.id` dengan `ON DELETE SET NULL`. |
| `deleted_by` | BIGINT UNSIGNED | Ya | NULL | Akun yang memindahkan barang ke trash, FK ke `users.id` dengan `ON DELETE SET NULL`. |
| `deleted_at` | TIMESTAMP | Tidak | CURRENT_TIMESTAMP | Waktu barang dipindahkan ke trash. Bukan fitur `SoftDeletes` Laravel. |
| `created_at` | TIMESTAMP | Ya | NULL | Waktu snapshot dibuat. |
| `updated_at` | TIMESTAMP | Ya | NULL | Waktu snapshot diubah. |

## 5. Aturan Integritas dan Catatan Implementasi

1. Tabel `items` dan `deleted_items` memiliki foreign key audit nullable ke `users` dengan `ON DELETE SET NULL`; relasi ke `qc_events` dan snapshot `items`–`deleted_items` tetap konseptual.
2. **`items.no_seri` belum memiliki unique constraint** di database. Validasi `unique:items,no_seri` hanya berjalan di level aplikasi.
3. **`deleted_items` adalah arsip snapshot, bukan soft delete.** Baris asli di `items` benar-benar dihapus.
4. **`qc_events.created_by` dan `updated_by` menyimpan nama, bukan ID.** Jika nama pengguna berubah, riwayat agenda lama tidak ikut berubah.
5. **`deleted_items.deleted_by` menyimpan akun penghapus**, sementara audit akun yang dihapus menjadi `NULL` sesuai foreign key `ON DELETE SET NULL`.
6. **Relasi audit tidak membatasi kepemilikan data.** Semua pengguna login tetap dapat mengelola seluruh barang.
7. **Role disimpan sebagai string**, bukan enum database. Nilai yang dipakai aplikasi: `admin` dan `member`.
8. **`status` pada `items` memakai enum**, sedangkan `status` pada `deleted_items` memakai string agar snapshot tetap fleksibel.
9. **`photo_path` hanya menyimpan path**, bukan binary file. File fisik berada di `storage/app/public/profiles` dan disajikan melalui route aplikasi ber-middleware `auth`; symlink tidak diperlukan.
10. **Tidak ada index tambahan** pada `no_seri`, `status`, `event_date`, atau `deleted_at`. Untuk data besar, index pada kolom filter tersebut dapat dipertimbangkan.

## 6. Normalisasi dan Denormalisasi

- Tabel `users`, `items`, dan `qc_events` berada pada bentuk normal ketiga (3NF) untuk kebutuhan aplikasi saat ini.
- `deleted_items` **sengaja didenormalisasi** karena berfungsi sebagai snapshot historis. Tujuannya agar isi trash tidak berubah walaupun data asal berubah atau dihapus.
- `qc_events.created_by` juga didenormalisasi (menyimpan nama) agar agenda tetap terbaca meskipun akun pengguna berubah.
- Tidak diperlukan tabel pivot karena belum ada relasi many-to-many pada fitur yang aktif.

## 7. Ringkasan Hubungan

```text
users (1) ──audit────────> (0..*) items / deleted_items
users (1) ──konseptual───> (0..*) qc_events
items (1) ──snapshot────> (0..1) deleted_items
```
