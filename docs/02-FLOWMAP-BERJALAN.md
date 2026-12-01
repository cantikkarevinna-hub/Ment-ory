# 02 — Flowmap Berjalan (Manual / Konvensional)

Dokumen ini menggambarkan proses **as-is**, yaitu cara kerja sebelum atau di luar sistem Ment-ory. Pencatatan masih tersebar di buku, spreadsheet, dan kalender terpisah.

## 1. Diagram Flowmap Berjalan

```mermaid
flowchart TD
    subgraph SUPPLIER["Supplier / Produksi"]
        A([Barang masuk]) --> B[Serah terima barang<br/>dan dokumen]
    end

    subgraph GUDANG["Bagian Gudang"]
        B --> C[Pemeriksaan fisik<br/>dan kecocokan dokumen]
        C --> D[Pencatatan manual<br/>di buku / Excel]
        D --> E[Penyimpanan dokumen]
    end

    subgraph QC["Bagian Quality Control"]
        D --> F[Pengecekan kualitas barang]
        F --> G{Lolos QC?}
        G -- Ya --> H[Tandai / catat<br/>Siap Kirim]
        G -- Tidak --> I[Tandai / catat<br/>Bermasalah]
    end

    subgraph ADMIN["Administrasi"]
        H --> J[Rekap laporan manual]
        I --> J
        J --> K[Perhitungan total<br/>dan persentase manual]
        K --> L[Cetak / arsip laporan]
        D --> M[Agenda QC dicatat<br/>di kalender terpisah]
        M --> L
        N[Sumber jadwal shalat<br/>terpisah] -.-> L
    end

    L --> Z([Selesai])
```

![Flowmap berjalan (manual/konvensional)](images/flowmap-berjalan.svg)

## 2. Uraian Langkah

| No | Aktor/Bagian | Aktivitas | Input | Output |
|----|--------------|-----------|-------|--------|
| 1 | Supplier/Produksi | Menyerahkan barang dan dokumen | Barang, surat jalan, dokumen | Barang diterima |
| 2 | Gudang | Memeriksa fisik dan kecocokan dokumen | Barang, dokumen | Hasil pemeriksaan |
| 3 | Gudang | Mencatat barang di buku/Excel | Data barang | Catatan manual |
| 4 | Gudang | Menyimpan dokumen | Dokumen | Arsip dokumen |
| 5 | QC | Memeriksa kualitas barang | Barang | Hasil QC |
| 6 | QC | Menentukan lolos/tidak lolos | Hasil QC | Status `Siap Kirim` atau `Bermasalah` |
| 7 | Administrasi | Merekap seluruh barang dan status | Catatan gudang/QC | Rekap laporan |
| 8 | Administrasi | Menghitung total dan persentase | Rekap | Angka laporan |
| 9 | Administrasi | Mencetak dan mengarsipkan laporan | Rekap | Laporan tercetak |
| 10 | Administrasi | Mencatat agenda QC di kalender terpisah | Jadwal kegiatan | Agenda |
| 11 | Administrasi | Melihat jadwal shalat dari sumber terpisah | Tanggal | Jadwal shalat |

## 3. Karakteristik Proses Berjalan

- Data barang, status QC, dan dokumen tersebar di beberapa media.
- Rekap laporan dilakukan manual sehingga rawan salah hitung dan selisih data.
- Pencarian dan filter data masih dilakukan dengan melihat catatan satu per satu.
- Riwayat barang yang dihapus tidak terlacak.
- Agenda QC dan jadwal shalat tidak terhubung dengan data inventaris.
- Tidak ada pembatasan akses berbasis akun; siapa pun yang memegang catatan dapat mengubahnya.
- Update status QC baru terlihat setelah rekap ulang, bukan secara langsung.

## 4. Permasalahan Utama

| Masalah | Dampak |
|---------|--------|
| Pencatatan ganda di buku dan Excel | Data tidak konsisten dan sulit dicari |
| Rekap manual | Rawan salah hitung dan memakan waktu |
| Tidak ada riwayat hapus | Barang yang dihapus tidak dapat dipulihkan atau dilacak |
| Agenda dan jadwal shalat terpisah | Informasi tidak terintegrasi dengan pekerjaan QC |
| Tidak ada autentikasi | Perubahan data tidak dapat dipertanggungjawabkan |
| Laporan statis/manual | Keputusan berdasarkan data yang mungkin sudah usang |
