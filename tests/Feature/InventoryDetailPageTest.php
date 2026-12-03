<?php

namespace Tests\Feature;

use App\Models\DeletedItem;
use App\Models\Item;
use App\Models\QcEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InventoryDetailPageTest extends TestCase
{
    use RefreshDatabase;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();

        $this->member = User::create([
            'name' => 'Anggota Uji',
            'email' => 'anggota@example.test',
            'password' => 'password-anggota-uji',
            'role' => 'member',
        ]);

        $this->actingAs($this->member);
    }

    public function test_inventory_detail_page_loads_for_existing_item(): void
    {
        $item = Item::create([
            'nama_barang' => 'Laptop Test',
            'no_seri' => 'SN-001',
            'customer' => 'Customer Test',
            'barcode' => 'BC-001',
            'jumlah' => 3,
            'keterangan' => 'Barang uji coba',
            'tanggal' => '2026-10-06',
            'status' => 'Siap Kirim',
        ]);

        $response = $this->get(route('inventory.show', $item->id));

        $response->assertOk();
        $response->assertSee('Laptop Test');
        $response->assertSee('Customer Test');
    }

    public function test_customer_is_required_when_creating_and_updating_and_validation_keeps_old_value(): void
    {
        $item = Item::create([
            'nama_barang' => 'Barang Customer',
            'no_seri' => 'SN-CUSTOMER-001',
            'customer' => 'Customer Tersimpan',
            'jumlah' => 1,
            'tanggal' => '2026-10-06',
            'status' => 'Belum dicek',
        ]);

        $this->from(route('inventory.data'))
            ->post(route('inventory.store'), [
                'nama_barang' => 'Barang Tanpa Customer',
                'no_seri' => 'SN-CUSTOMER-002',
                'jumlah' => 1,
                'tanggal' => '2026-10-06',
                'status' => 'Belum dicek',
            ])
            ->assertRedirect(route('inventory.data'))
            ->assertSessionHasErrors(['customer']);
        $this->assertDatabaseMissing('items', ['no_seri' => 'SN-CUSTOMER-002']);

        $this->from(route('inventory.show', $item))
            ->put(route('inventory.update', $item), [
                'nama_barang' => 'Barang Customer',
                'no_seri' => 'SN-CUSTOMER-001',
                'customer' => '',
                'jumlah' => 1,
                'tanggal' => '2026-10-06',
                'status' => 'Belum dicek',
            ])
            ->assertRedirect(route('inventory.show', $item))
            ->assertSessionHasErrors(['customer']);

        $this->from(route('inventory.show', $item))
            ->put(route('inventory.update', $item), [
                'nama_barang' => '',
                'no_seri' => 'SN-CUSTOMER-001',
                'customer' => 'Customer Input Lama',
                'jumlah' => 1,
                'tanggal' => '2026-10-06',
                'status' => 'Belum dicek',
            ])
            ->assertSessionHasErrors(['nama_barang']);

        $this->get(route('inventory.show', $item))
            ->assertOk()
            ->assertSee('value="Customer Input Lama"', false);
    }

    public function test_customer_is_shown_on_inventory_dashboard_detail_report_and_trash(): void
    {
        $customer = 'Customer Tampilan';
        $item = Item::create([
            'nama_barang' => 'Barang Tampilan',
            'no_seri' => 'SN-DISPLAY-001',
            'customer' => $customer,
            'jumlah' => 1,
            'tanggal' => '2026-10-06',
            'status' => 'Belum dicek',
        ]);
        DeletedItem::create([
            'nama_barang' => 'Barang Trash',
            'no_seri' => 'SN-DISPLAY-TRASH-001',
            'customer' => $customer,
            'jumlah' => 1,
            'tanggal' => '2026-10-06',
            'status' => 'Belum dicek',
        ]);

        Cache::forget('prayer-times-karawang-'.now('Asia/Jakarta')->toDateString());
        Http::fake(['api.aladhan.com/*' => Http::response([], 503)]);

        $this->get(route('inventory.index'))->assertOk()->assertSee($customer);
        $this->get(route('inventory.data'))->assertOk()->assertSee($customer);
        $this->get(route('inventory.show', $item))->assertOk()->assertSee($customer);
        $this->get(route('inventory.laporan'))->assertOk()->assertSee($customer);
        $this->get(route('inventory.trash'))->assertOk()->assertSee($customer);
    }

    public function test_deleting_item_from_detail_redirects_to_inventory_data_page(): void
    {
        $item = Item::create([
            'nama_barang' => 'Barang Hapus dari Detail',
            'no_seri' => 'SN-DELETE-DETAIL-001',
            'customer' => 'Customer Delete',
            'jumlah' => 1,
            'tanggal' => '2026-10-06',
            'status' => 'Belum dicek',
        ]);

        $response = $this->from(route('inventory.show', $item))
            ->delete(route('inventory.destroy', $item));

        $response->assertStatus(302)
            ->assertRedirect(route('inventory.data'));
        $this->get(route('inventory.data'))
            ->assertOk()
            ->assertDontSee('Barang Hapus dari Detail');
    }

    public function test_profile_page_shows_profile_and_working_edit_controls(): void
    {
        $response = $this->get(route('inventory.profile'));

        $response->assertOk();
        $response->assertSee('Anggota Uji');
        $response->assertSee(route('inventory.profile.update'));
        $response->assertSee('profile-photo');
        $response->assertSee('Email Login (tidak dapat diubah)');
        $response->assertSee('data-bs-target="#editProfileModal"', false);
        $response->assertSee('id="editProfileModal"', false);
        $response->assertSee('bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', false);
        $response->assertDontSee('name="email"', false);
    }

    public function test_profile_can_be_updated_with_a_photo(): void
    {
        Storage::fake('public');

        $response = $this->put(route('inventory.profile.update'), [
            'name' => 'Nama Profil Baru',
            'location' => 'Plant 2',
            'phone' => '+628123456789',
            'email' => 'email-lain@example.com',
            'role' => 'admin',
            'photo' => UploadedFile::fake()->createWithContent(
                'profile.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/n1sAAAAASUVORK5CYII=')
            ),
        ]);

        $response->assertRedirect(route('inventory.profile'));
        $response->assertSessionHas('success', 'Profil berhasil diperbarui.');
        $profile = $this->member->fresh();

        $this->assertSame('Nama Profil Baru', $profile->name);
        $this->assertSame('anggota@example.test', $profile->email);
        $this->assertSame('member', $profile->role);
        $this->assertSame('Plant 2', $profile->location);
        $this->assertSame('+628123456789', $profile->phone);
        $this->assertNotNull($profile->photo_path);
        Storage::disk('public')->assertExists($profile->photo_path);
        $this->get(route('profile.photo', $profile))->assertOk();

        $this->get(route('inventory.index'))
            ->assertOk()
            ->assertSee(route('profile.photo', $this->member));
    }

    public function test_calendar_page_loads_with_qc_events(): void
    {
        $today = now('Asia/Jakarta');
        Cache::forget('prayer-times-karawang-'.$today->toDateString());
        Http::fake([
            'api.aladhan.com/*' => Http::response([
                'code' => 200,
                'data' => [
                    'timings' => [
                        'Imsak' => '04:20 (+07)',
                        'Fajr' => '04:30 (+07)',
                        'Dhuhr' => '11:57 (+07)',
                        'Asr' => '15:16 (+07)',
                        'Maghrib' => '17:55 (+07)',
                        'Isha' => '19:05 (+07)',
                    ],
                    'date' => ['hijri' => ['date' => '14-04-1448']],
                ],
            ]),
        ]);

        QcEvent::create([
            'title' => 'QC Final Produk',
            'event_date' => $today->format('Y-m-d'),
            'event_time' => '09:00:00',
            'created_by' => 'Pembuat Lama',
        ]);

        $response = $this->get(route('inventory.jadwal'));

        $response->assertOk();
        $response->assertSee('Jadwal Shalat');
        $response->assertSee('Agenda QC');
        $response->assertSee('11:57');
        $response->assertSee('14-04-1448');
        $response->assertSee('onclick="bukaModalAcara()"', false);
        $response->assertSee('id="modalAcara"', false);
        $response->assertSee(route('qc.store'));
        $response->assertSee('Edit Agenda QC');
        $response->assertSee('Hapus');

        $dashboard = $this->get(route('inventory.index'));
        $dashboard->assertOk();
        $dashboard->assertSee('11:57');
        Http::assertSent(fn ($request) => str_contains($request->url(), 'api.aladhan.com/v1/timings/'));
    }

    public function test_qc_event_can_be_created_from_the_calendar_form(): void
    {
        $response = $this->post(route('qc.store'), [
            'title' => 'Pengecekan Stok Gudang',
            'event_date' => '2026-10-30',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Agenda QC berhasil ditambahkan!');
        $this->assertDatabaseHas('qc_events', [
            'title' => 'Pengecekan Stok Gudang',
            'event_date' => '2026-10-30',
            'created_by' => 'Anggota Uji',
            'updated_by' => null,
        ]);
    }

    public function test_qc_event_can_be_updated_and_permanently_deleted(): void
    {
        $event = QcEvent::create([
            'title' => 'Agenda Lama',
            'event_date' => '2026-10-30',
            'event_time' => '09:00:00',
            'created_by' => 'Anggota Uji',
        ]);

        $this->put(route('qc.update', $event), [
            'title' => 'Agenda Diperbarui',
            'event_date' => '2026-10-31',
            'event_time' => '10:30',
        ])->assertRedirect(route('inventory.jadwal', ['date' => '2026-10-31']))
            ->assertSessionHas('success', 'Agenda QC berhasil diperbarui!');

        $this->assertDatabaseHas('qc_events', [
            'id' => $event->id,
            'title' => 'Agenda Diperbarui',
            'event_date' => '2026-10-31',
            'event_time' => '10:30',
            'updated_by' => 'Anggota Uji',
        ]);

        $this->delete(route('qc.destroy', $event))
            ->assertRedirect(route('inventory.jadwal', ['date' => '2026-10-31']))
            ->assertSessionHas('success', 'Agenda QC berhasil dihapus.');

        $this->assertDatabaseMissing('qc_events', ['id' => $event->id]);
        $this->assertDatabaseCount('deleted_items', 0);
    }

    public function test_prayer_schedule_endpoint_uses_the_requested_calendar_date(): void
    {
        Cache::forget('prayer-times-karawang-2026-10-30');
        Http::fake([
            'api.aladhan.com/*' => Http::response([
                'code' => 200,
                'data' => [
                    'timings' => [
                        'Imsak' => '04:10 (+07)',
                        'Fajr' => '04:20 (+07)',
                        'Dhuhr' => '11:45 (+07)',
                        'Asr' => '15:10 (+07)',
                        'Maghrib' => '17:50 (+07)',
                        'Isha' => '19:00 (+07)',
                    ],
                    'date' => ['hijri' => ['date' => '18-04-1448']],
                ],
            ]),
        ]);

        $response = $this->getJson(route('inventory.prayer-schedule', ['date' => '2026-10-30']));

        $response->assertOk()
            ->assertJsonPath('date', '2026-10-30')
            ->assertJsonPath('times.Dzuhur', '11:45')
            ->assertJsonPath('hijri_date', '18-04-1448');
        Http::assertSent(fn ($request) => str_contains($request->url(), '/timings/30-10-2026'));
    }

    public function test_update_item_redirects_to_inventory_list_with_updated_data_and_success_message(): void
    {
        $item = Item::create([
            'nama_barang' => 'Laptop Lama',
            'no_seri' => 'SN-010',
            'customer' => 'Customer Lama',
            'barcode' => 'BC-010',
            'jumlah' => 2,
            'keterangan' => 'Awal',
            'tanggal' => '2026-10-06',
            'status' => 'Belum dicek',
        ]);

        $response = $this->from(route('inventory.show', $item->id))
            ->put(route('inventory.update', $item->id), [
                'nama_barang' => 'Laptop Baru',
                'no_seri' => 'WO-001',
                'customer' => 'Customer Baru',
                'jumlah' => 4,
                'tanggal' => '2026-10-06',
                'status' => 'Siap Kirim',
                'keterangan' => 'Sudah diperbarui',
            ]);

        $response->assertRedirect(route('inventory.data'));
        $response->assertSessionHas('success', 'Data barang berhasil diperbarui!');
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'nama_barang' => 'Laptop Baru',
            'no_seri' => 'WO-001',
            'customer' => 'Customer Baru',
            'jumlah' => 4,
            'keterangan' => 'Sudah diperbarui',
        ]);

        $this->get(route('inventory.data'))
            ->assertOk()
            ->assertSee('Laptop Baru')
            ->assertSee('WO-001');
    }

    public function test_item_audit_fields_are_written_from_authenticated_user_not_request_input(): void
    {
        $otherUser = User::create([
            'name' => 'Pengguna Lain',
            'email' => 'lain@example.test',
            'password' => 'password-lain-123',
            'role' => 'member',
        ]);

        $this->post(route('inventory.store'), [
            'nama_barang' => 'Barang Audit',
            'no_seri' => 'AUDIT-001',
            'customer' => 'Customer Audit',
            'jumlah' => 1,
            'tanggal' => '2026-10-06',
            'status' => 'Belum dicek',
            'created_by' => $otherUser->id,
            'updated_by' => $otherUser->id,
        ])->assertSessionHasNoErrors();

        $item = Item::where('no_seri', 'AUDIT-001')->firstOrFail();
        $this->assertSame('Customer Audit', $item->customer);
        $this->assertSame($this->member->id, $item->created_by);
        $this->assertSame($this->member->id, $item->updated_by);
        $this->get(route('inventory.show', $item))
            ->assertOk()
            ->assertSee('Dicatat oleh:')
            ->assertSee('Terakhir diperbarui oleh:')
            ->assertSee('Anggota Uji');

        $this->put(route('inventory.update', $item), [
            'nama_barang' => 'Barang Audit Diubah',
            'no_seri' => 'AUDIT-001',
            'customer' => 'Customer Audit Diubah',
            'jumlah' => 2,
            'tanggal' => '2026-10-06',
            'status' => 'Siap Kirim',
            'updated_by' => $otherUser->id,
        ])->assertSessionHasNoErrors();

        $this->assertSame($this->member->id, $item->fresh()->updated_by);
        $this->assertSame('Customer Audit Diubah', $item->fresh()->customer);
    }

    public function test_destroy_and_restore_preserve_original_creator_and_record_each_actor(): void
    {
        $creator = User::create([
            'name' => 'Pembuat Barang',
            'email' => 'pembuat@example.test',
            'password' => 'password-pembuat-123',
            'role' => 'member',
        ]);
        $updater = User::create([
            'name' => 'Pengubah Barang',
            'email' => 'pengubah@example.test',
            'password' => 'password-pengubah-123',
            'role' => 'member',
        ]);
        $item = new Item([
            'nama_barang' => 'Barang Audit Pulih',
            'no_seri' => 'AUDIT-RESTORE-001',
            'customer' => 'Customer Pulih',
            'jumlah' => 3,
            'tanggal' => '2026-10-06',
            'status' => 'Siap Kirim',
        ]);
        $item->created_by = $creator->id;
        $item->updated_by = $updater->id;
        $item->save();

        $this->delete(route('inventory.destroy', $item))->assertRedirect();
        $deletedItem = DeletedItem::where('no_seri', 'AUDIT-RESTORE-001')->firstOrFail();
        $this->assertSame('Customer Pulih', $deletedItem->customer);
        $this->assertSame($creator->id, $deletedItem->created_by);
        $this->assertSame($updater->id, $deletedItem->updated_by);
        $this->assertSame($this->member->id, $deletedItem->deleted_by);

        $this->post(route('inventory.restore', $deletedItem))->assertRedirect(route('inventory.trash'));
        $restoredItem = Item::where('no_seri', 'AUDIT-RESTORE-001')->firstOrFail();
        $this->assertSame('Customer Pulih', $restoredItem->customer);
        $this->assertSame($creator->id, $restoredItem->created_by);
        $this->assertSame($this->member->id, $restoredItem->updated_by);
    }

    public function test_inventory_search_is_grouped_with_status_filter(): void
    {
        Item::create([
            'nama_barang' => 'Barang Dicari',
            'no_seri' => 'WO-SEARCH-001',
            'customer' => 'Customer Dicari',
            'jumlah' => 1,
            'tanggal' => '2026-10-06',
            'status' => 'Belum dicek',
        ]);
        Item::create([
            'nama_barang' => 'Barang Dicari Lain',
            'no_seri' => 'WO-SEARCH-002',
            'customer' => 'Customer Lain',
            'jumlah' => 1,
            'tanggal' => '2026-10-06',
            'status' => 'Siap Kirim',
        ]);

        $response = $this->get(route('inventory.data', [
            'search' => 'Barang Dicari',
            'status' => 'Belum dicek',
        ]));

        $response->assertOk()
            ->assertSee('WO-SEARCH-001')
            ->assertDontSee('WO-SEARCH-002');
    }

    public function test_item_detail_shows_last_updated_at_in_western_indonesia_time(): void
    {
        $item = Item::create([
            'nama_barang' => 'Barang Bertanggal',
            'no_seri' => 'SN-DATE-001',
            'customer' => 'Customer Tanggal',
            'jumlah' => 1,
            'tanggal' => '2026-10-06',
            'status' => 'Belum dicek',
        ]);
        $item->forceFill([
            'created_at' => Carbon::parse('2026-10-06 07:52:32', 'UTC'),
            'updated_at' => Carbon::parse('2026-10-06 07:52:32', 'UTC'),
        ])->saveQuietly();

        $response = $this->get(route('inventory.show', $item->id));

        $response->assertOk();
        $response->assertSee('Terakhir diperbarui:');
        $response->assertSee('06-10-2026 14:52:32 WIB');
        $response->assertSee('value="2026-10-06"', false);
    }

    public function test_deleted_item_can_be_restored_to_inventory(): void
    {
        $deletedItem = DeletedItem::create([
            'nama_barang' => 'Barang Pulih',
            'no_seri' => 'SN-RESTORE-001',
            'customer' => 'Customer Pulih',
            'barcode' => 'BC-RESTORE-001',
            'jumlah' => 2,
            'keterangan' => 'Catatan pemulihan',
            'tanggal' => '2026-10-06',
            'status' => 'Siap Kirim',
        ]);

        $this->get(route('inventory.trash'))
            ->assertOk()
            ->assertSee(route('inventory.restore', $deletedItem->id))
            ->assertSee('Pulihkan');

        $response = $this->post(route('inventory.restore', $deletedItem->id));

        $response->assertRedirect(route('inventory.trash'));
        $response->assertSessionHas('success', 'Data barang berhasil dipulihkan!');
        $this->assertDatabaseHas('items', [
            'nama_barang' => 'Barang Pulih',
            'no_seri' => 'SN-RESTORE-001',
            'customer' => 'Customer Pulih',
            'barcode' => 'BC-RESTORE-001',
            'jumlah' => 2,
            'status' => 'Siap Kirim',
        ]);
        $this->assertDatabaseMissing('deleted_items', ['id' => $deletedItem->id]);
    }

    public function test_restore_keeps_deleted_item_when_serial_number_is_already_used(): void
    {
        Item::create([
            'nama_barang' => 'Barang Aktif',
            'no_seri' => 'SN-DUPLICATE-001',
            'customer' => 'Customer Aktif',
            'jumlah' => 1,
            'tanggal' => '2026-10-06',
            'status' => 'Belum dicek',
        ]);
        $deletedItem = DeletedItem::create([
            'nama_barang' => 'Barang Terhapus',
            'no_seri' => 'SN-DUPLICATE-001',
            'customer' => 'Customer Terhapus',
            'jumlah' => 2,
            'tanggal' => '2026-10-06',
            'status' => 'Belum dicek',
        ]);

        $response = $this->post(route('inventory.restore', $deletedItem->id));

        $response->assertRedirect(route('inventory.trash'));
        $response->assertSessionHas('error', 'Barang tidak dapat dipulihkan karena nomor seri tersebut sudah digunakan.');
        $this->assertDatabaseHas('deleted_items', ['id' => $deletedItem->id]);
        $this->assertDatabaseCount('items', 1);
    }
}
