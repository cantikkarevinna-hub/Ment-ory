# Dokumentasi Sistem Ment-ory

Dokumentasi ini merupakan hasil analisis kode dan alur sistem **Ment-ory**, aplikasi manajemen inventaris dan Quality Control (QC) berbasis Laravel. Guest hanya dapat login; akun anggota dibuat oleh admin dari Panel Admin.

Dokumen dipisah per kebutuhan agar mudah dilampirkan pada laporan PKL:

| No | Dokumen | Isi |
|----|---------|-----|
| 1 | [01-ANALISIS-SISTEM.md](01-ANALISIS-SISTEM.md) | Ringkasan sistem, struktur folder, aktor, alur sistem, peta route, aturan bisnis, temuan teknis, dan catatan pembersihan. |
| 2 | [02-FLOWMAP-BERJALAN.md](02-FLOWMAP-BERJALAN.md) | Flowmap proses yang berjalan saat ini (manual/konvensional). |
| 3 | [03-FLOWMAP-TERDIGITALISASI.md](03-FLOWMAP-TERDIGITALISASI.md) | Flowmap sistem setelah didigitalkan dengan Ment-ory. |
| 4 | [04-USE-CASE.md](04-USE-CASE.md) | Aktor, diagram use case, daftar use case, skenario, dan matriks hak akses. |
| 5 | [05-ERD.md](05-ERD.md) | Entity Relationship Diagram, relasi, kamus data, dan aturan integritas. |

## Cara Melihat Diagram

Setiap dokumen menyediakan dua bentuk diagram:

- **Gambar SVG** di folder [`docs/images/`](images/) — dapat langsung dibuka, dicetak, atau disisipkan ke laporan.
- **Kode Mermaid** di dalam blok `mermaid` — dapat diedit ulang.

Diagram juga dapat dilihat dengan cara berikut:

- Buka file di GitHub atau GitLab (Mermaid dirender otomatis).
- Buka folder ini di VS Code, lalu gunakan ekstensi **Markdown Preview Mermaid Support**.
- Salin isi blok `mermaid` ke <https://mermaid.live> untuk diekspor menjadi PNG/SVG.

## Daftar Gambar

| Gambar | SVG | PNG |
|--------|-----|-----|
| Flowmap berjalan | [`flowmap-berjalan.svg`](images/flowmap-berjalan.svg) | [`flowmap-berjalan.png`](images/flowmap-berjalan.png) |
| Flowmap terdigitalisasi | [`flowmap-terdigitalisasi.svg`](images/flowmap-terdigitalisasi.svg) | [`flowmap-terdigitalisasi.png`](images/flowmap-terdigitalisasi.png) |
| Alur inventaris & QC | [`alur-inventaris.svg`](images/alur-inventaris.svg) | [`alur-inventaris.png`](images/alur-inventaris.png) |
| Alur laporan | [`alur-laporan.svg`](images/alur-laporan.svg) | [`alur-laporan.png`](images/alur-laporan.png) |
| Alur jadwal & agenda | [`alur-jadwal.svg`](images/alur-jadwal.svg) | [`alur-jadwal.png`](images/alur-jadwal.png) |
| Alur profil & panel admin | [`alur-profil-admin.svg`](images/alur-profil-admin.svg) | [`alur-profil-admin.png`](images/alur-profil-admin.png) |
| Perpindahan status barang | [`status-barang.svg`](images/status-barang.svg) | [`status-barang.png`](images/status-barang.png) |
| Use case | [`use-case.svg`](images/use-case.svg) | [`use-case.png`](images/use-case.png) |
| ERD | [`erd.svg`](images/erd.svg) | [`erd.png`](images/erd.png) |

## Ringkasan Singkat

**Ment-ory** mencatat barang masuk beserta audit pembuat/pengubah, status QC (`Belum dicek`, `Siap Kirim`, `Bermasalah`), laporan, barang terhapus beserta audit penghapus, agenda QC, jadwal shalat, profil pengguna, dan pengelolaan akun oleh admin. Semua halaman utama memerlukan login. Akun `member` dibuat admin di Panel Admin; akun `admin` dibuat melalui perintah CLI `php artisan app:create-admin`.
