<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\QcEvent;
use App\Models\DeletedItem;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InventoryController extends Controller
{
    // 1. Halaman Dashboard Utama
    public function index(Request $request)
    {
        $query = Item::query();

        if ($request->has('search') && $request->search != '') {
            $query->where(function ($query) use ($request) {
                $query->where('nama_barang', 'like', '%' . $request->search . '%')
                    ->orWhere('no_seri', 'like', '%' . $request->search . '%');
            });
        }

        $items = $query->with(['creator', 'updater'])->latest()->get();
        $qcEvents = QcEvent::orderBy('event_date', 'asc')->get();
        $now = Carbon::now('Asia/Jakarta');
        $prayerSchedule = $this->getPrayerSchedule($now);

        return view('inventory.index', compact('items', 'qcEvents', 'now', 'prayerSchedule'));
    }

    // 2. Halaman Data Inventaris (Figma Kanan)
    public function data(Request $request)
    {
        $query = Item::query();

        if ($request->has('search') && $request->search != '') {
            $query->where(function ($query) use ($request) {
                $query->where('nama_barang', 'like', '%' . $request->search . '%')
                    ->orWhere('no_seri', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $items = $query->with(['creator', 'updater'])->latest()->paginate(10);

        return view('inventory.data', compact('items'));
    }

    // 3. Halaman Laporan (History Report)
    public function laporan(Request $request)
    {
        $query = Item::query();

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $items = $query->with(['creator', 'updater'])->latest()->get();

        return view('inventory.laporan', compact('items'));
    }

    public function exportLaporan(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:Belum dicek,Siap Kirim,Bermasalah'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        $query = Item::query();

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (!empty($validated['start_date']) && !empty($validated['end_date'])) {
            $query->whereBetween('tanggal', [$validated['start_date'], $validated['end_date']]);
        }

        $items = $query->with(['creator', 'updater'])->latest()->get();
        $hasDateRange = !empty($validated['start_date']) && !empty($validated['end_date']);
        $period = $hasDateRange
            ? Carbon::parse($validated['start_date'])->format('d-m-Y').' s.d. '.Carbon::parse($validated['end_date'])->format('d-m-Y')
            : 'Semua tanggal';
        $filename = $hasDateRange
            ? 'laporan-ment-ory-'.$validated['start_date'].'-sd-'.$validated['end_date'].'.csv'
            : 'laporan-ment-ory-semua-tanggal.csv';

        return response()->streamDownload(function () use ($items, $period, $validated): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                throw new \RuntimeException('Gagal membuka output laporan.');
            }

            fwrite($output, "\xEF\xBB\xBF");

            $writeRow = static function (array $row) use ($output): void {
                $row = array_map(static function ($value): string {
                    $value = (string) ($value ?? '');

                    return preg_match('/^[\s]*[=+\-@]/u', $value) === 1 ? "'".$value : $value;
                }, $row);

                fputcsv($output, $row, ';', '"', '\\');
            };

            $writeRow(['MENT-ORY']);
            $writeRow(['LAPORAN DATA INVENTARIS QUALITY CONTROL']);
            $writeRow(['Periode laporan', $period]);
            $writeRow(['Filter status', $validated['status'] ?? 'Semua status']);
            $writeRow(['Tanggal ekspor', Carbon::now('Asia/Jakarta')->format('d-m-Y H:i:s').' WIB']);
            $writeRow([]);
            $writeRow([
                'No.',
                'Nama Barang',
                'Customer',
                'Nomor WO',
                'Barcode',
                'Jumlah',
                'Deskripsi / Keterangan',
                'Tanggal Masuk',
                'Status',
                'Dicatat Oleh',
                'Terakhir Diperbarui Oleh',
                'Terakhir Diperbarui',
            ]);

            foreach ($items as $index => $item) {
                $writeRow([
                    $index + 1,
                    $item->nama_barang,
                    $item->customer ?? '-',
                    $item->no_seri,
                    $item->barcode,
                    $item->jumlah,
                    $item->keterangan,
                    Carbon::parse($item->tanggal)->format('d-m-Y'),
                    $item->status,
                    $item->creator?->name ?? '-',
                    $item->updater?->name ?? '-',
                    $item->updated_at?->copy()->setTimezone('Asia/Jakarta')->format('d-m-Y H:i:s') . ($item->updated_at ? ' WIB' : ''),
                ]);
            }

            $writeRow([]);
            $writeRow(['RINGKASAN LAPORAN']);
            $writeRow(['Jumlah data barang', $items->count()]);
            $writeRow(['Total seluruh kuantitas', $items->sum('jumlah')]);
            $writeRow(['Total barang keluar (Siap Kirim)', $items->where('status', 'Siap Kirim')->sum('jumlah')]);
            $writeRow(['Periode perhitungan barang keluar', $period]);

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // 4. Halaman Jadwal Shalat & Agenda QC
    public function jadwal(Request $request)
    {
        $qcEvents = QcEvent::orderBy('event_date', 'asc')->get();
        $now = Carbon::now('Asia/Jakarta');
        $validated = $request->validate([
            'date' => ['sometimes', 'date_format:Y-m-d'],
        ]);
        $selectedDate = $validated['date'] ?? $now->toDateString();
        $prayerSchedule = $this->getPrayerSchedule(Carbon::createFromFormat('Y-m-d', $selectedDate, 'Asia/Jakarta'));

        return view('inventory.jadwal', compact('qcEvents', 'now', 'prayerSchedule', 'selectedDate'));
    }

    public function prayerSchedule(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ]);
        $date = Carbon::createFromFormat('Y-m-d', $validated['date'], 'Asia/Jakarta');
        $schedule = $this->getPrayerSchedule($date);

        if ($schedule === null) {
            return response()->json([
                'message' => 'Jadwal shalat untuk tanggal ini tidak tersedia. Silakan coba lagi.',
            ], 503);
        }

        return response()->json([
            'date' => $date->toDateString(),
            ...$schedule,
        ]);
    }

    // 5. Halaman Data Sampah (Trash Bin)
    public function trash()
    {
        $deletedItems = DeletedItem::with(['creator', 'updater', 'deleter'])->latest()->get();
        return view('inventory.trash', compact('deletedItems'));
    }

    public function restore(Request $request, $id)
    {
        $restored = DB::transaction(function () use ($request, $id) {
            $deletedItem = DeletedItem::findOrFail($id);

            if (Item::where('no_seri', $deletedItem->no_seri)->exists()) {
                return false;
            }

            $item = new Item($deletedItem->only([
                'nama_barang',
                'no_seri',
                'customer',
                'barcode',
                'jumlah',
                'keterangan',
                'tanggal',
                'status',
            ]));
            $item->created_by = $deletedItem->created_by;
            $item->updated_by = $request->user()->id;
            $item->save();

            $deletedItem->delete();

            return true;
        });

        if (!$restored) {
            return redirect()->route('inventory.trash')->with('error', 'Barang tidak dapat dipulihkan karena nomor seri tersebut sudah digunakan.');
        }

        return redirect()->route('inventory.trash')->with('success', 'Data barang berhasil dipulihkan!');
    }

    // 6. Halaman Profil Akun
    public function profile(Request $request)
    {
        $profile = $request->user();

        return view('inventory.profile', compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'location' => ['sometimes', 'nullable', 'string', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'photo' => ['sometimes', 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if (! $request->hasAny(['name', 'location', 'phone']) && ! $request->hasFile('photo')) {
            abort(422, 'Tidak ada perubahan profil yang dikirim.');
        }

        $profile = $request->user();
        $oldPhotoPath = $profile->photo_path;
        $updates = collect($validated)->only(['name', 'location', 'phone'])->all();

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('profiles', 'public');
            if ($photoPath === false) {
                throw new \RuntimeException('Foto profil gagal disimpan.');
            }
            $updates['photo_path'] = $photoPath;
        }

        $profile->update($updates);

        if (isset($updates['photo_path']) && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()->route('inventory.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    // 7. Simpan Barang Baru (Tambah)
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'no_seri'     => 'required|string|unique:items,no_seri',
            'customer'    => 'required|string|max:255',
            'jumlah'      => 'required|integer|min:1',
            'tanggal'     => 'required|date',
            'status'      => 'required|in:Belum dicek,Siap Kirim,Bermasalah',
        ]);

        $item = new Item([
            'nama_barang' => $request->nama_barang,
            'no_seri'     => $request->no_seri,
            'customer'    => $request->customer,
            'barcode'     => $request->no_seri,
            'jumlah'      => $request->jumlah,
            'keterangan'  => $request->keterangan,
            'tanggal'     => $request->tanggal,
            'status'      => $request->status,
        ]);
        $item->created_by = $request->user()->id;
        $item->updated_by = $request->user()->id;
        $item->save();

        return redirect()->back()->with('success', 'Barang berhasil ditambahkan!');
    }

    // 8. Update Barang
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'no_seri'     => 'required|string|unique:items,no_seri,' . $id,
            'customer'    => 'required|string|max:255',
            'barcode'     => 'nullable|string|max:255',
            'jumlah'      => 'required|integer|min:1',
            'tanggal'     => 'required|date',
            'status'      => 'required|in:Belum dicek,Siap Kirim,Bermasalah',
            'keterangan'  => 'nullable|string',
        ]);

        $item->fill($validated);
        $item->updated_by = $request->user()->id;
        $item->save();

        return redirect()->route('inventory.data')->with('success', 'Data barang berhasil diperbarui!');
    }

    // 9. Hapus Barang (Pindah ke Trash)
    public function destroy(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id): void {
            $item = Item::findOrFail($id);
            $deletedItem = new DeletedItem($item->only([
                'nama_barang',
                'no_seri',
                'customer',
                'barcode',
                'jumlah',
                'keterangan',
                'tanggal',
                'status',
            ]));
            $deletedItem->created_by = $item->created_by;
            $deletedItem->updated_by = $item->updated_by;
            $deletedItem->deleted_by = $request->user()->id;
            $deletedItem->save();
            $item->delete();
        });

        return redirect()->route('inventory.data')->with('success', 'Barang berhasil dihapus dan dipindahkan ke riwayat sampah!');
    }

    // 10. Simpan Agenda QC
    public function storeQcEvent(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'event_date' => 'required|date',
            'event_time' => 'nullable|date_format:H:i',
        ]);

        $event = new QcEvent($validated);
        $event->created_by = $request->user()->name;
        $event->save();

        return redirect()->route('inventory.jadwal', ['date' => $validated['event_date']])
            ->with('success', 'Agenda QC berhasil ditambahkan!');
    }

    public function updateQcEvent(Request $request, QcEvent $event)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date_format:Y-m-d'],
            'event_time' => ['nullable', 'date_format:H:i'],
        ]);

        $event->fill($validated);
        $event->updated_by = $request->user()->name;
        $event->save();

        return redirect()->route('inventory.jadwal', ['date' => $validated['event_date']])
            ->with('success', 'Agenda QC berhasil diperbarui!');
    }

    public function destroyQcEvent(QcEvent $event)
    {
        $eventDate = $event->event_date;
        $event->delete();

        return redirect()->route('inventory.jadwal', ['date' => $eventDate])
            ->with('success', 'Agenda QC berhasil dihapus.');
    }

    public function show($id)
    {
        $item = Item::with(['creator', 'updater'])->findOrFail($id);

        return view('inventory.show', compact('item'));
    }

    private function getPrayerSchedule(Carbon $date): ?array
    {
        $cacheKey = 'prayer-times-karawang-' . $date->toDateString();

        return Cache::remember($cacheKey, now('Asia/Jakarta')->addDays(30), function () use ($date) {
            try {
                $response = Http::acceptJson()
                    ->timeout(5)
                    ->get('https://api.aladhan.com/v1/timings/' . $date->format('d-m-Y'), [
                        'latitude' => -6.3063,
                        'longitude' => 107.3025,
                        'method' => 20,
                        'timezonestring' => 'Asia/Jakarta',
                    ]);
            } catch (ConnectionException) {
                return null;
            }

            if (!$response->successful()) {
                return null;
            }

            $data = $response->json('data');
            $apiTimings = $data['timings'] ?? null;
            if (!is_array($apiTimings)) {
                return null;
            }

            $timeKeys = [
                'Imsak' => 'Imsak',
                'Subuh' => 'Fajr',
                'Dzuhur' => 'Dhuhr',
                'Ashar' => 'Asr',
                'Maghrib' => 'Maghrib',
                'Isya' => 'Isha',
            ];
            $times = [];

            foreach ($timeKeys as $label => $key) {
                $time = preg_replace('/\s*\([^)]*\)/', '', (string) ($apiTimings[$key] ?? ''));
                if (!preg_match('/^\d{2}:\d{2}$/', $time)) {
                    return null;
                }

                $times[$label] = $time;
            }

            return [
                'times' => $times,
                'hijri_date' => $data['date']['hijri']['date'] ?? null,
            ];
        });
    }
}