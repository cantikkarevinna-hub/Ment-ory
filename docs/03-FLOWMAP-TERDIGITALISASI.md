# 03 — Flowmap Terdigitalisasi (Sistem Ment-ory)

Dokumen ini menggambarkan proses **to-be**, yaitu alur kerja setelah menggunakan sistem Ment-ory. Diagram utama menunjukkan perpindahan kendali antara pengguna, sistem, dan data. Diagram detail memecah alur per modul agar mudah dibaca.

## 1. Flowmap Utama

```mermaid
flowchart TD
    subgraph AKTOR["Pengguna"]
        A([Mulai]) --> B[Buka aplikasi]
        B --> C{Sudah punya akun?}
        C -- Belum --> D[Isi form registrasi]
        C -- Sudah --> E[Isi email & password]
        D --> F[Login]
        E --> F
        F --> G{Role?}
        G -- Admin --> H[Panel Admin]
        G -- Anggota --> I[Dashboard]
        H --> J[Pilih menu]
        I --> J
        J --> K[Data Inventaris]
        J --> L[Laporan]
        J --> M[Jadwal & Agenda]
        J --> N[Trash Bin]
        J --> O[Profil]
        J --> P[Logout]
    end

    subgraph SISTEM["Sistem Ment-ory"]
        F --> Q{Validasi kredensial}
        Q -- Gagal --> R[Tampilkan error] --> E
        Q -- Berhasil --> S[Regenerasi session<br/>update last_login_at]
        S --> G
        K --> T[CRUD barang]
        L --> U[Filter & rekap]
        M --> V[Kalender & agenda QC]
        N --> W[Restore barang]
        O --> X[Update profil & foto]
        H --> Y[Monitoring akun]
    end

    subgraph DATA["Data & Layanan"]
        T --> DB[(MySQL)]
        U --> DB
        V --> DB
        W --> DB
        X --> DB
        Y --> DB
        V --> API[[API Aladhan]]
        API --> CACHE[(Cache 30 hari)]
    end

    P --> Z([Selesai])
```

![Flowmap utama terdigitalisasi](images/flowmap-terdigitalisasi.svg)

## 2. Detail Alur Inventaris dan QC

```mermaid
flowchart TD
    A[Data Inventaris] --> B[Cari berdasarkan<br/>nama / no_seri]
    A --> C[Filter status]
    A --> D[Tambah barang]
    A --> E[Detail barang]

    D --> F{Validasi input}
    F -- Gagal --> G[Tampilkan pesan error]
    F -- Berhasil --> H[(items)]

    E --> I[Update data<br/>dan status QC]
    I --> H
    E --> J[Hapus barang]
    J --> K[(deleted_items)]

    K --> L[Trash Bin]
    L --> M{Restore?}
    M -- no_seri tersedia --> H
    M -- no_seri sudah dipakai --> N[Tolak restore<br/>snapshot tetap ada]
```

![Alur inventaris dan QC](images/alur-inventaris.svg)

## 3. Detail Alur Laporan

```mermaid
flowchart LR
    A[Laporan] --> B[Filter status]
    A --> C[Filter rentang tanggal]
    B --> D[(items)]
    C --> D
    D --> E[Hitung total barang masuk<br/>dan total Siap Kirim]
    E --> F[Tampilkan tabel<br/>dan ringkasan]
    F --> G[Cetak laporan /<br/>Export Excel]
```

![Alur laporan](images/alur-laporan.svg)

Catatan: tombol **Export Excel** saat ini menjalankan `window.print()` (cetak browser), belum membuat file `.xlsx`.

## 4. Detail Alur Jadwal Shalat dan Agenda QC

```mermaid
flowchart TD
    A[Jadwal & Agenda] --> B[Render kalender]
    B --> C[Pilih tanggal]
    C --> D[Request endpoint prayer-times]
    D --> E{Cache tersedia?}
    E -- Ya --> F[Tampilkan jadwal shalat]
    E -- Tidak --> G[API Aladhan]
    G --> H{Request berhasil?}
    H -- Ya --> I[Simpan cache 30 hari] --> F
    H -- Tidak --> J[Tampilkan pesan fallback]

    B --> K[CRUD agenda QC]
    K --> L[(qc_events)]
```

![Alur jadwal shalat dan agenda QC](images/alur-jadwal.svg)

## 5. Detail Alur Profil dan Panel Admin

```mermaid
flowchart TD
    A[Profil] --> B[Lihat data profil]
    A --> C[Edit nama / lokasi / telepon]
    A --> D[Upload foto]
    C --> E[(users)]
    D --> E
    D --> F[Hapus foto lama]

    G[Panel Admin] --> H[Statistik akun & agenda]
    G --> I[Filter role]
    G --> J[Daftar akun]
    H --> K[(users)]
    I --> K
    J --> K
```

![Alur profil dan panel admin](images/alur-profil-admin.svg)

## 6. Perpindahan Status Barang

Status barang dapat diubah melalui form detail/update. Alur perpindahan status yang didukung:

```mermaid
stateDiagram-v2
    [*] --> BelumDicek
    BelumDicek: Belum dicek
    SiapKirim: Siap Kirim
    Bermasalah: Bermasalah

    BelumDicek --> SiapKirim
    BelumDicek --> Bermasalah
    SiapKirim --> Bermasalah
    Bermasalah --> SiapKirim

    SiapKirim --> [*] : dihapus ke trash
    Bermasalah --> [*] : dihapus ke trash
```

![Perpindahan status barang](images/status-barang.svg)

## 7. Uraian Alur Terdigitalisasi

1. **Autentikasi** — pengguna membuka aplikasi, login, dan diarahkan sesuai role. Registrasi hanya untuk anggota; admin dibuat melalui CLI.
2. **Dashboard** — pengguna melihat ringkasan stok, status QC, riwayat input terbaru, agenda, dan jadwal shalat berikutnya.
3. **Data Inventaris** — barang dicari/difilter, ditambah, dilihat detailnya, diperbarui status QC-nya, atau dihapus ke trash.
4. **Hapus dan Restore** — penghapusan menyimpan snapshot; restore mengembalikan barang jika nomor seri masih tersedia.
5. **Laporan** — data difilter berdasarkan status dan tanggal, lalu total serta tabel laporan ditampilkan dan dapat dicetak.
6. **Jadwal dan Agenda** — kalender memilih tanggal; jadwal shalat diambil dari API dan di-cache; agenda QC dikelola pada halaman yang sama.
7. **Profil** — pengguna memperbarui data diri dan foto; email serta role tetap.
8. **Panel Admin** — admin memantau jumlah akun, komposisi role, dan daftar akun terdaftar.
9. **Logout** — session dihapus dan pengguna kembali ke halaman login.

## 8. Perbandingan Proses Manual dan Digital

| Aspek | Manual | Terdigitalisasi (Ment-ory) |
|-------|--------|----------------------------|
| Media pencatatan | Buku, Excel, kalender terpisah | Satu database MySQL |
| Pencarian data | Membuka catatan satu per satu | Pencarian nama/no_seri dan filter status |
| Update status QC | Ditulis ulang saat rekap | Langsung tersimpan saat update |
| Riwayat hapus | Tidak ada | Trash bin + restore |
| Laporan | Rekap dan hitung manual | Filter otomatis, total dihitung sistem |
| Agenda QC | Kalender terpisah | Terintegrasi dengan jadwal shalat |
| Jadwal shalat | Sumber terpisah | API Aladhan + cache |
| Keamanan akses | Tidak ada | Login, role, dan middleware admin |
| Monitoring akun | Tidak ada | Panel Admin |
