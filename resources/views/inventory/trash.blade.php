@extends('layouts.app')

@section('title', 'Data Sampah (Terhapus)')

@section('content')
<style>
    .trash-banner {
        background-color: #b45309 !important;
    }

    .trash-bin-btn[href="{{ route('inventory.trash') }}"] {
        background-color: #ffffff;
        color: #b45309;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.25);
    }

</style>

<!-- Header Banner Data Sampah -->
<div class="main-banner trash-banner d-flex justify-content-between align-items-center mb-4 p-4 rounded-4">
    <div>
        <h2 class="fw-bold m-0 text-white text-decoration-underline" style="text-underline-offset: 8px;">Data Sampah (Terhapus)</h2>
        <div class="small text-white-50 mt-1">* Data di halaman ini disimpan sebagai riwayat barang yang telah dihapus.</div>
    </div>
    <a href="{{ route('inventory.index') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-bold text-primary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
    </a>
</div>

<!-- Section Table Barang Terhapus -->
<div class="px-4 pt-2 pb-4 rounded-4" style="background-color: #d1d5db; min-height: 480px;">
    <div class="table-responsive inventory-card-table">
        <table class="table table-borderless align-middle mb-0 tabel-barang tabel-barang--aksi">
            <colgroup>
                <col class="kolom-nama">
                <col class="kolom-customer">
                <col class="kolom-wo">
                <col class="kolom-barcode">
                <col class="kolom-jumlah">
                <col class="kolom-keterangan">
                <col class="kolom-tanggal">
                <col class="kolom-deleter">
                <col class="kolom-aksi">
            </colgroup>
            <thead>
                <tr class="text-dark fw-bold">
                    <th class="kolom-nama">Nama Barang</th>
                    <th class="kolom-customer">Customer</th>
                    <th class="kolom-wo">Nomor WO</th>
                    <th class="kolom-barcode">Barcode</th>
                    <th class="kolom-jumlah">Jumlah</th>
                    <th class="kolom-keterangan">Keterangan</th>
                    <th class="kolom-tanggal">Tanggal</th>
                    <th class="kolom-deleter">Dihapus oleh</th>
                    <th class="kolom-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deletedItems as $item)
                <tr class="bg-white shadow-sm inventory-trash-row">
                    <td class="kolom-nama fw-bold" data-label="Nama Barang">{{ $item->nama_barang }}</td>
                    <td class="kolom-customer" data-label="Customer">{{ $item->customer ?? '-' }}</td>
                    <td class="kolom-wo" data-label="Nomor WO">{{ $item->no_seri }}</td>
                    <td class="kolom-barcode" data-label="Barcode">{{ $item->barcode }}</td>
                    <td class="kolom-jumlah" data-label="Jumlah">{{ $item->jumlah }}</td>
                    <td class="kolom-keterangan" data-label="Keterangan">{{ $item->keterangan ?? '-' }}</td>
                    <td class="kolom-tanggal" data-label="Tanggal">{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td class="kolom-deleter" data-label="Dihapus oleh">
                        <div>{{ $item->deleter?->name ?? '-' }}</div>
                        <small class="text-muted">{{ $item->deleted_at ? \Illuminate\Support\Carbon::parse($item->deleted_at)->setTimezone('Asia/Jakarta')->format('d-m-Y H:i:s').' WIB' : '-' }}</small>
                    </td>
                    <td class="kolom-aksi" data-label="Aksi">
                        <form action="{{ route('inventory.restore', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Pulihkan
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr class="bg-white shadow-sm" data-empty-row>
                    <td colspan="9" class="py-5 text-muted">Belum ada data barang yang dihapus.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
