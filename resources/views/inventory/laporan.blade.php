@extends('layouts.app')

@section('title', 'History Report')

@section('content')
<style>
    .clickable-row > td {
        transition: background-color 0.18s ease;
    }
    .clickable-row:hover > td {
        background-color: #eef0f2 !important;
    }
</style>

<!-- Header Banner Utama -->
<div class="main-banner d-flex justify-content-between align-items-center mb-4 p-4 rounded-4" style="background-color: #557cb8;">
    <h2 class="fw-bold m-0 text-white text-decoration-underline" style="text-underline-offset: 8px;">History Report</h2>
    
    @include('partials.profile-button')
</div>

<!-- 1. Controls Bar (DI LUAR Box Abu-abu) -->
<form action="{{ route('inventory.laporan') }}" method="GET" class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3 report-filters">
    <!-- Filter Status Kapsul -->
    <div class="d-flex gap-3 align-items-center report-status-filters">
        <a href="{{ route('inventory.laporan') }}" class="btn btn-sm px-4 py-2 rounded-pill fw-semibold shadow-sm {{ !request('status') ? 'text-white' : 'btn-light text-dark border' }}" style="font-size: 14px; {{ !request('status') ? 'background-color: #0284c7; border: none;' : '' }}">Semua</a>
        <a href="{{ route('inventory.laporan', ['status' => 'Belum dicek']) }}" class="btn btn-sm px-4 py-2 rounded-pill fw-semibold shadow-sm {{ request('status') == 'Belum dicek' ? 'text-white' : 'btn-light text-dark border' }}" style="font-size: 14px; {{ request('status') == 'Belum dicek' ? 'background-color: #0284c7; border: none;' : '' }}">Belum di Cek</a>
        <a href="{{ route('inventory.laporan', ['status' => 'Bermasalah']) }}" class="btn btn-sm px-4 py-2 rounded-pill fw-semibold shadow-sm {{ request('status') == 'Bermasalah' ? 'text-white' : 'btn-light text-dark border' }}" style="font-size: 14px; {{ request('status') == 'Bermasalah' ? 'background-color: #0284c7; border: none;' : '' }}">Bermasalah</a>
        <a href="{{ route('inventory.laporan', ['status' => 'Siap Kirim']) }}" class="btn btn-sm px-4 py-2 rounded-pill fw-semibold shadow-sm {{ request('status') == 'Siap Kirim' ? 'text-white' : 'btn-light text-dark border' }}" style="font-size: 14px; {{ request('status') == 'Siap Kirim' ? 'background-color: #0284c7; border: none;' : '' }}">Siap Kirim</a>
    </div>

    <!-- Filter Tanggal (Date Picker) & Tombol Filter -->
    <div class="d-flex align-items-center gap-2 report-date-filters">
        <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control rounded-pill px-3 py-2 bg-white border shadow-sm text-secondary" style="font-size: 13px; width: 155px; border-color: #d1d5db !important;">
        <span class="fw-bold text-secondary px-1" style="font-size: 13px;">TO</span>
        <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control rounded-pill px-3 py-2 bg-white border shadow-sm text-secondary" style="font-size: 13px; width: 155px; border-color: #d1d5db !important;">
        <button type="submit" class="btn text-white rounded-pill px-3 py-2 shadow-sm d-flex align-items-center justify-content-center" style="background-color: #0284c7; width: 38px; height: 38px;"><i class="bi bi-filter fs-6"></i></button>
    </div>
</form>

<!-- 2. Box Abu-abu Utama (Hanya Membungkus Tabel & Header Kolom) -->
<div class="px-4 pt-2 pb-4 rounded-4 mb-4" style="background-color: #d1d5db; min-height: 480px;">
    <div class="table-responsive inventory-card-table">
        <table class="table table-borderless align-middle mb-0 tabel-barang">
            <colgroup>
                <col class="kolom-nama">
                <col class="kolom-customer">
                <col class="kolom-wo">
                <col class="kolom-barcode">
                <col class="kolom-jumlah">
                <col class="kolom-keterangan">
                <col class="kolom-tanggal">
                <col class="kolom-status">
            </colgroup>
            <thead style="background: transparent !important;">
                <tr class="text-dark fw-bold" style="background: transparent !important;">
                    <th class="kolom-nama">Nama Barang</th>
                    <th class="kolom-customer">Customer</th>
                    <th class="kolom-wo">Nomor WO</th>
                    <th class="kolom-barcode">Barcode</th>
                    <th class="kolom-jumlah">Jumlah</th>
                    <th class="kolom-keterangan">Keterangan</th>
                    <th class="kolom-tanggal">Tanggal</th>
                    <th class="kolom-status">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr class="bg-white shadow-sm clickable-row" style="border-radius: 10px; cursor: pointer;" onclick="window.location='{{ route('inventory.show', $item->id) }}'">
                    <td class="kolom-nama fw-bold" data-label="Nama Barang">{{ $item->nama_barang }}</td>
                    <td class="kolom-customer" data-label="Customer">{{ $item->customer ?? '-' }}</td>
                    <td class="kolom-wo" data-label="Nomor WO">{{ $item->no_seri }}</td>
                    <td class="kolom-barcode" data-label="Barcode">{{ $item->barcode }}</td>
                    <td class="kolom-jumlah" data-label="Jumlah">{{ $item->jumlah }}</td>
                    <td class="kolom-keterangan" data-label="Keterangan">{{ $item->keterangan ?? '-' }}</td>
                    <td class="kolom-tanggal" data-label="Tanggal">{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td class="kolom-status" data-label="Status">
                        @if($item->status == 'Siap Kirim')
                            <span class="badge px-3 py-2 fw-bold" style="background-color: #dcfce7; color: #15803d !important; border-radius: 6px; font-size: 12px;">Siap Kirim</span>
                        @elseif($item->status == 'Bermasalah')
                            <span class="badge px-3 py-2 fw-bold" style="background-color: #fee2e2; color: #b91c1c !important; border-radius: 6px; font-size: 12px;">Bermasalah</span>
                        @else
                            <span class="badge px-3 py-2 fw-bold" style="background-color: #fef08a; color: #a16207 !important; border-radius: 6px; font-size: 12px;">Belum dicek</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr class="bg-white shadow-sm" data-empty-row>
                    <td colspan="8" class="py-4 text-muted">Belum ada data laporan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="text-end mt-4">
        <a href="{{ route('inventory.laporan.export', request()->query()) }}" class="btn px-4 py-2 text-white fw-bold shadow-sm" style="background-color: #557cb8; border-radius: 10px;">
            Ekspor Spreadsheet
        </a>
    </div>
</div>

<!-- Bottom Section Diagram & Total -->
<div class="row g-3">
    <div class="col-md-7">
        <div class="p-4 rounded-4 h-100 d-flex flex-column justify-content-between shadow-sm" style="background-color: #d1d5db;">
            <h5 class="fw-bold text-dark mb-4">Inventory Diagram</h5>
            <div class="d-flex align-items-center justify-content-between px-3 report-chart-content">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle d-inline-block" style="width: 14px; height: 14px; background-color: #2563eb;"></span>
                        <span class="text-secondary fw-semibold">Siap Kirim</span>
                        <strong class="text-dark fs-5 ms-2">89%</strong>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle d-inline-block" style="width: 14px; height: 14px; background-color: #f87171;"></span>
                        <span class="text-secondary fw-semibold">Bermasalah</span>
                        <strong class="text-dark fs-5 ms-2">1%</strong>
                    </div>
                </div>
                <div class="position-relative d-flex align-items-center justify-content-center me-4">
                    <div style="width: 140px; height: 140px; border-radius: 50%; background: conic-gradient(#2563eb 0% 89%, #f87171 89% 90%, #cbd5e1 90% 100%); display: flex; align-items: center; justify-content: center;">
                        <div style="width: 85px; height: 85px; background: #d1d5db; border-radius: 50%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-5 d-flex flex-column gap-3">
        <div class="p-4 text-white rounded-4 d-flex justify-content-between align-items-center shadow-sm" style="background-color: #557cb8;">
            <div class="fw-bold small text-uppercase tracking-wider">TOTAL BARANG MASUK</div>
            <div class="display-5 fw-bold">{{ $items->sum('jumlah') }}</div>
        </div>
        <div class="p-4 text-white rounded-4 d-flex justify-content-between align-items-center shadow-sm" style="background-color: #557cb8;">
            <div class="fw-bold small text-uppercase tracking-wider">TOTAL BARANG KELUAR</div>
            <div class="display-5 fw-bold">{{ $items->where('status', 'Siap Kirim')->sum('jumlah') }}</div>
        </div>
    </div>
</div>
@endsection