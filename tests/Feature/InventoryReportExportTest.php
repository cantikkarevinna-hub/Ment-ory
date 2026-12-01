<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryReportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_export_downloads_formal_spreadsheet_with_filtered_items_and_outgoing_total(): void
    {
        $user = User::create([
            'name' => 'Anggota QC',
            'email' => 'qc@example.test',
            'password' => 'password-anggota-123',
            'role' => 'member',
        ]);

        Item::create([
            'nama_barang' => 'Alat Ukur',
            'no_seri' => 'WO-001',
            'barcode' => 'BC-001',
            'jumlah' => 7,
            'keterangan' => 'Pemeriksaan dimensi komponen',
            'tanggal' => '2026-10-12',
            'status' => 'Siap Kirim',
        ]);
        Item::create([
            'nama_barang' => 'Alat Perbaikan',
            'no_seri' => 'WO-002',
            'barcode' => 'BC-002',
            'jumlah' => 3,
            'keterangan' => 'Menunggu pemeriksaan ulang',
            'tanggal' => '2026-10-20',
            'status' => 'Bermasalah',
        ]);
        Item::create([
            'nama_barang' => 'Barang Di Luar Periode',
            'no_seri' => 'WO-003',
            'jumlah' => 20,
            'tanggal' => '2026-11-02',
            'status' => 'Siap Kirim',
        ]);

        $response = $this->actingAs($user)->get(route('inventory.laporan.export', [
            'start_date' => '2026-10-01',
            'end_date' => '2026-10-31',
        ]));

        $response->assertDownload('laporan-ment-ory-2026-10-01-sd-2026-10-31.csv');

        $csv = $response->streamedContent();
        $this->assertStringContainsString('LAPORAN DATA INVENTARIS QUALITY CONTROL', $csv);
        $this->assertStringContainsString('01-10-2026 s.d. 31-10-2026', $csv);
        $this->assertStringContainsString('Deskripsi / Keterangan', $csv);
        $this->assertStringContainsString('Pemeriksaan dimensi komponen', $csv);
        $this->assertStringNotContainsString('Barang Di Luar Periode', $csv);

        $csv = preg_replace('/^\xEF\xBB\xBF/', '', $csv);
        $rows = array_map(
            fn (string $row): array => str_getcsv($row, ';', '"', '\\'),
            preg_split('/\r\n|\n|\r/', $csv)
        );
        $this->assertContains(['Total barang keluar (Siap Kirim)', '7'], $rows);
    }
}
