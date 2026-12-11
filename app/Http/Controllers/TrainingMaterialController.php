<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityMaterial;
use App\Models\Employee;
use App\Models\Issue;
use App\Models\Item;
use App\Models\Receipt;
use App\Models\StockBalance;
use App\Services\WarehouseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainingMaterialController extends Controller
{
    public function __construct(private WarehouseService $warehouse)
    {
    }

    public function index(Request $request)
    {
        $activities = Activity::withCount('materials')
            ->withSum('materials', 'planned_qty')
            ->withSum('materials', 'used_qty')
            ->withMax('materials', 'recorded_at')
            ->orderByDesc('id')
            ->get();

        $selectedCode = $request->query('activity', $activities->first()?->kode ?? 'KEG-LSP-2026');
        $selectedActivity = $activities->firstWhere('kode', $selectedCode) ?? $activities->first();

        $materials = $selectedActivity
            ? ActivityMaterial::with('item.unit')->where('activity_id', $selectedActivity->id)->orderBy('id')->get()
            : collect();

        $allItems = Item::with('unit')->where('status', 'aktif')->orderBy('nama')->get();
        $kajurs = Employee::where('peran', 'like', '%Kajur%')->orderBy('nama')->get();
        $bmnOperators = Employee::where('peran', 'like', '%BMN%')->orderBy('nama')->get();

        return view('pegawai.bahan-pelatihan.daftar', compact(
            'activities',
            'selectedActivity',
            'materials',
            'allItems',
            'kajurs',
            'bmnOperators'
        ));
    }

    public function show(string $code)
    {
        $activity = Activity::where('kode', $code)->firstOrFail();
        $activities = Activity::orderBy('nama')->get();
        $materials = ActivityMaterial::with(['item.unit', 'activity'])
            ->where('activity_id', $activity->id)
            ->orderBy('id')
            ->get();

        $allItems = Item::with('unit')->where('status', 'aktif')->orderBy('nama')->get();
        $kajurs = Employee::where('peran', 'like', '%Kajur%')->orderBy('nama')->get();
        $bmnOperators = Employee::where('peran', 'like', '%BMN%')->orderBy('nama')->get();

        return view('pegawai.bahan-pelatihan.detail', compact(
            'activity',
            'activities',
            'materials',
            'allItems',
            'kajurs',
            'bmnOperators'
        ));
    }

    public function storePlan(Request $request)
    {
        if ($request->has('items') && is_array($request->input('items'))) {
            $data = $request->validate([
                'activity_id' => ['nullable', 'exists:activities,id'],
                'kegiatan_nama' => ['required_without:activity_id', 'nullable', 'string', 'max:255'],
                'recorded_at' => ['nullable', 'date'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.item_id' => ['nullable'],
                'items.*.new_nama' => ['nullable', 'string', 'max:255'],
                'items.*.new_spek' => ['nullable', 'string', 'max:255'],
                'items.*.new_satuan' => ['nullable', 'string', 'max:50'],
                'items.*.planned_qty' => ['required', 'integer', 'min:1'],
                'items.*.ket' => ['nullable', 'string', 'max:255'],
            ]);

            $activity = $this->warehouse->resolveActivity(
                !empty($data['activity_id']) ? (int) $data['activity_id'] : null,
                $data['kegiatan_nama'] ?? null
            );
            if (!$activity) {
                return back()->withErrors(['kegiatan_nama' => 'Nama kegiatan pelatihan wajib diisi.'])->withInput();
            }
            $savedCount = DB::transaction(function () use ($data, $activity) {
                $count = 0;
                foreach ($data['items'] as $row) {
                    $rawId = $row['item_id'] ?? null;
                    $hasNew = !empty(trim((string) ($row['new_nama'] ?? '')));
                    if (($rawId === null || $rawId === '' || $rawId === '__new__') && !$hasNew) {
                        continue;
                    }
                    if ($rawId === null || $rawId === '' || $rawId === '__new__') {
                        $item = $this->warehouse->findOrCreateItem(
                            (string) $row['new_nama'],
                            $row['new_spek'] ?? null,
                            $row['new_satuan'] ?? null
                        );
                        $itemId = $item->id;
                    } else {
                        $itemId = (int) $rawId;
                        if (!Item::whereKey($itemId)->exists()) {
                            continue;
                        }
                    }

                    ActivityMaterial::updateOrCreate(
                        ['activity_id' => $activity->id, 'item_id' => $itemId],
                        [
                            'planned_qty' => $row['planned_qty'],
                            'recorded_at' => $data['recorded_at'] ?? now()->toDateString(),
                            'ket' => $row['ket'] ?? null,
                        ]
                    );
                    $count++;
                }
                return $count;
            });

            if ($savedCount === 0) {
                return back()->withErrors(['items' => 'Minimal satu baris barang rencana bahan harus valid.'])->withInput();
            }

            $this->warehouse->log(
                'Kegiatan & Bahan',
                'Simpan Rencana Bahan',
                'Mencatat Form 1 (' . $savedCount . ' jenis barang) untuk ' . $activity->nama
            );

            return redirect()
                ->route('training-materials.show', ['code' => $activity->kode])
                ->with('success', $savedCount . ' item rencana kebutuhan bahan (Form 1) disimpan.');
        }

        $data = $request->validate([
            'activity_id' => ['nullable', 'exists:activities,id'],
            'kegiatan_nama' => ['required_without:activity_id', 'nullable', 'string', 'max:255'],
            'item_id' => ['required', 'exists:items,id'],
            'planned_qty' => ['required', 'integer', 'min:1'],
            'recorded_at' => ['nullable', 'date'],
            'ket' => ['nullable', 'string', 'max:255'],
        ]);

        $activity = $this->warehouse->resolveActivity(
            !empty($data['activity_id']) ? (int) $data['activity_id'] : null,
            $data['kegiatan_nama'] ?? null
        );
        if (!$activity) {
            return back()->withErrors(['kegiatan_nama' => 'Nama kegiatan pelatihan wajib diisi.'])->withInput();
        }

        $material = ActivityMaterial::updateOrCreate(
            ['activity_id' => $activity->id, 'item_id' => $data['item_id']],
            [
                'planned_qty' => $data['planned_qty'],
                'recorded_at' => $data['recorded_at'] ?? now()->toDateString(),
                'ket' => $data['ket'] ?? null,
            ]
        );

        $item = Item::find($data['item_id']);
        $this->warehouse->log(
            'Kegiatan & Bahan',
            'Simpan Rencana Bahan',
            'Mencatat Form 1 ' . ($item?->nama ?? '') . ' (' . $material->planned_qty . ') untuk ' . ($activity?->nama ?? '')
        );

        return redirect()
            ->route('training-materials.show', ['code' => $activity->kode])
            ->with('success', 'Rencana kebutuhan bahan (Form 1) disimpan (stok gudang tidak berkurang).');
    }

    public function storeRemaining(Request $request)
    {
        if ($request->has('items') && is_array($request->input('items'))) {
            $data = $request->validate([
                'activity_id' => ['required', 'exists:activities,id'],
                'kajur_name' => ['nullable', 'string', 'max:255'],
                'bmn_operator_name' => ['nullable', 'string', 'max:255'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.item_id' => ['required', 'exists:items,id'],
                'items.*.sisa_baik' => ['required', 'integer', 'min:0'],
                'items.*.sisa_rusak' => ['required', 'integer', 'min:0'],
                'items.*.sisa_usang' => ['required', 'integer', 'min:0'],
            ]);

            $activity = $this->warehouse->resolveActivity(
                !empty($data['activity_id']) ? (int) $data['activity_id'] : null,
                $data['kegiatan_nama'] ?? null
            );
            if (!$activity) {
                return back()->withErrors(['kegiatan_nama' => 'Nama kegiatan pelatihan wajib diisi.'])->withInput();
            }
            DB::transaction(function () use ($data, $activity) {
                foreach ($data['items'] as $row) {
                    $material = ActivityMaterial::firstOrCreate(
                        ['activity_id' => $activity->id, 'item_id' => $row['item_id']],
                        ['planned_qty' => 0, 'used_qty' => 0]
                    );
                    $material->update([
                        'sisa_baik' => $row['sisa_baik'],
                        'sisa_rusak' => $row['sisa_rusak'],
                        'sisa_usang' => $row['sisa_usang'],
                        'kajur_name' => $data['kajur_name'] ?? $material->kajur_name,
                        'bmn_operator_name' => $data['bmn_operator_name'] ?? $material->bmn_operator_name,
                        'recorded_at' => now()->toDateString(),
                    ]);
                }
            });

            $this->warehouse->log(
                'Kegiatan & Bahan',
                'Posting Laporan Sisa',
                'Catat sisa bahan massal Form 4 (' . count($data['items']) . ' barang) pada ' . $activity->nama
            );

            return redirect()
                ->route('training-materials.show', ['code' => $activity->kode])
                ->with('success', 'Laporan sisa bahan (Form 4) untuk ' . count($data['items']) . ' barang berhasil dicatat.');
        }

        $data = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'item_id' => ['required', 'exists:items,id'],
            'sisa_baik' => ['required', 'integer', 'min:0'],
            'sisa_rusak' => ['required', 'integer', 'min:0'],
            'sisa_usang' => ['required', 'integer', 'min:0'],
            'kajur_name' => ['nullable', 'string', 'max:255'],
            'bmn_operator_name' => ['nullable', 'string', 'max:255'],
        ]);

        $material = ActivityMaterial::firstOrCreate(
            ['activity_id' => $data['activity_id'], 'item_id' => $data['item_id']],
            ['planned_qty' => 0, 'used_qty' => 0]
        );

        $before = $material->only(['sisa_baik', 'sisa_rusak', 'sisa_usang']);
        $material->update([
            'sisa_baik' => $data['sisa_baik'],
            'sisa_rusak' => $data['sisa_rusak'],
            'sisa_usang' => $data['sisa_usang'],
            'kajur_name' => $data['kajur_name'],
            'bmn_operator_name' => $data['bmn_operator_name'],
            'recorded_at' => now()->toDateString(),
        ]);

        $activity = Activity::find($data['activity_id']);
        $item = Item::find($data['item_id']);
        $this->warehouse->log(
            'Kegiatan & Bahan',
            'Posting Laporan Sisa',
            'Catat sisa bahan (Form 4) ' . ($item?->nama ?? '') . ' pada ' . ($activity?->nama ?? ''),
            $before,
            $material->only(['sisa_baik', 'sisa_rusak', 'sisa_usang'])
        );

        return redirect()
            ->route('training-materials.show', ['code' => $activity->kode])
            ->with('success', 'Laporan sisa bahan (Form 4) berhasil dicatat.');
    }

    public function cardActivity(string $code = 'KEG-LSP-2026')
    {
        $activity = Activity::where('kode', $code)->first() ?? Activity::firstOrFail();
        $materials = ActivityMaterial::with('item.unit')->where('activity_id', $activity->id)->orderBy('id')->get();
        $issues = Issue::withCount('items')->where('activity_id', $activity->id)->latest('issue_date')->get();
        $spReceipts = $activity->nomor_sp
            ? Receipt::with(['supplier', 'items'])->where('nomor_sp', $activity->nomor_sp)->where('status', 'diposting')->get()
            : collect();
        $bmnOperator = Employee::where('peran', 'like', '%BMN%')->first();

        return view('pegawai.bahan-pelatihan.kartu-kegiatan', compact('activity', 'materials', 'issues', 'spReceipts', 'bmnOperator'));
    }

    public function cardItem(string $code = 'BRG-ATK-001')
    {
        $item = Item::with(['category', 'unit'])->where('kode', $code)->first() ?? Item::with(['category', 'unit'])->firstOrFail();
        $stockQty = (int) StockBalance::where('item_id', $item->id)->sum('qty');
        $usages = ActivityMaterial::with('activity')->where('item_id', $item->id)->get();

        return view('pegawai.bahan-pelatihan.kartu-barang', compact('item', 'stockQty', 'usages'));
    }

    public function destroyMaterial(ActivityMaterial $material)
    {
        if ($material->used_qty > 0) {
            return back()->withErrors(['material' => 'Bahan yang sudah memiliki riwayat pengambilan tidak dapat dihapus.']);
        }

        $activityCode = $material->activity?->kode;
        $itemName = $material->item?->nama ?? 'barang';
        $material->delete();
        $this->warehouse->log('Kegiatan & Bahan', 'Hapus Rencana Bahan', 'Menghapus item ' . $itemName . ' dari Form 1');

        return redirect()
            ->route('training-materials.show', ['code' => $activityCode])
            ->with('success', 'Item ' . $itemName . ' berhasil dihapus dari rencana bahan.');
    }

    public function destroyActivity(string $code)
    {
        $activity = Activity::where('kode', $code)->firstOrFail();
        $hasUsed = ActivityMaterial::where('activity_id', $activity->id)->where('used_qty', '>', 0)->exists();
        $hasRequests = \App\Models\MaterialRequest::where('activity_id', $activity->id)->exists();
        $hasIssues = Issue::where('activity_id', $activity->id)->exists();

        if ($hasUsed || $hasRequests || $hasIssues) {
            return back()->withErrors(['activity' => 'Pengajuan kegiatan yang sudah terhubung ke permintaan/pengambilan tidak dapat dihapus.']);
        }

        $nama = $activity->nama;
        DB::transaction(function () use ($activity) {
            ActivityMaterial::where('activity_id', $activity->id)->delete();
            $activity->delete();
        });
        $this->warehouse->log('Kegiatan & Bahan', 'Hapus Pengajuan Rencana', 'Menghapus pengajuan rencana bahan ' . $nama);

        return redirect()->route('training-materials.index')->with('success', 'Pengajuan rencana bahan ' . $nama . ' berhasil dihapus.');
    }
}
