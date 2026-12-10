<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\StockBalance;
use App\Models\StockMovement;
use App\Services\WarehouseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class StockController extends Controller
{
    public function __construct(private WarehouseService $warehouse)
    {
    }

    public function index()
    {
        $balances = StockBalance::with(['item.category', 'item.unit', 'location'])
            ->orderBy('item_id')
            ->get();

        $allItems = Item::with('unit')->where('status', 'aktif')->orderBy('kode')->get();
        $categories = Category::where('status', 'aktif')->orderBy('nama')->get();
        $locations = Location::where('status', 'aktif')->orderBy('nama')->get();

        return view('admin-gudang.stok.daftar', compact('balances', 'allItems', 'categories', 'locations'));
    }

    public function card(string $code = 'BRG-ATK-001')
    {
        $item = Item::with(['category', 'unit', 'location'])->where('kode', $code)->first()
            ?? Item::with(['category', 'unit', 'location'])->firstOrFail();

        $currentStock = (int) StockBalance::where('item_id', $item->id)->sum('qty');
        $movements = StockMovement::with('location')
            ->where('item_id', $item->id)
            ->latest('movement_date')
            ->latest('id')
            ->get();

        return view('admin-gudang.stok.kartu-stok', compact('item', 'currentStock', 'movements'));
    }

    public function storeOpeningBalance(Request $request)
    {
        $data = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'lokasi_nama' => ['nullable', 'string', 'max:255'],
            'qty' => ['required', 'integer', 'min:0'],
        ]);

        if ((int) $data['qty'] === 0) {
            return back()->withErrors(['qty' => 'Jumlah stok awal harus lebih dari 0.']);
        }

        $locationId = $this->warehouse->resolveLocation(
            !empty($data['location_id']) ? (int) $data['location_id'] : null,
            $data['lokasi_nama'] ?? null
        )->id;

        DB::transaction(function () use ($data, $locationId) {
            $item = Item::findOrFail($data['item_id']);
            $this->warehouse->adjustStock(
                (int) $data['item_id'],
                $locationId,
                (int) $data['qty'],
                'saldo_awal',
                'SLD-' . date('Ymd'),
                'Pencatatan stok awal barang ' . $item->nama,
                now()->toDateString()
            );
            $this->warehouse->log('Stok Gudang', 'Catat Stok Awal', 'Mencatat stok awal ' . $item->nama . ' sebanyak ' . $data['qty']);
        });

        return back()->with('success', 'Stok awal berhasil dicatat ke Kartu Stok.');
    }

    public function storeAdjustment(Request $request)
    {
        $data = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'lokasi_nama' => ['nullable', 'string', 'max:255'],
            'direction' => ['required', 'in:add,sub'],
            'qty' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $locationId = $this->warehouse->resolveLocation(
            !empty($data['location_id']) ? (int) $data['location_id'] : null,
            $data['lokasi_nama'] ?? null
        )->id;
        $delta = $data['direction'] === 'add' ? (int) $data['qty'] : -(int) $data['qty'];

        try {
            DB::transaction(function () use ($data, $locationId, $delta) {
                $item = Item::findOrFail($data['item_id']);
                $this->warehouse->adjustStock(
                    (int) $data['item_id'],
                    (int) $locationId,
                    $delta,
                    $delta > 0 ? 'penyesuaian_tambah' : 'penyesuaian_kurang',
                    'ADJ-' . date('YmdHis'),
                    'Penyesuaian stok: ' . $data['reason'],
                    now()->toDateString()
                );
                $this->warehouse->log('Stok Gudang', 'Penyesuaian Stok', 'Menyesuaikan stok ' . $item->nama . ' (' . ($delta > 0 ? '+' : '') . $delta . '): ' . $data['reason']);
            });
        } catch (Throwable $e) {
            return back()->withErrors(['qty' => $e->getMessage()]);
        }

        return back()->with('success', 'Penyesuaian stok berhasil disimpan.');
    }
}
