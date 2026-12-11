<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Employee;
use App\Models\Item;
use App\Models\Location;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\Supplier;
use App\Services\WarehouseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ReceiptController extends Controller
{
    public function __construct(private WarehouseService $warehouse)
    {
    }

    public function index()
    {
        $receipts = Receipt::with(['supplier', 'location'])
            ->withCount('items')
            ->withSum('items', 'qty')
            ->latest('receipt_date')
            ->latest('id')
            ->get();

        $suppliers = Supplier::orderBy('nama')->get();

        return view('admin-gudang.penerimaan.daftar', compact('receipts', 'suppliers'));
    }

    public function create()
    {
        $nextCode = $this->warehouse->nextCode(Receipt::class, 'RCV');
        $items = Item::with(['unit', 'category'])->where('status', 'aktif')->orderBy('kode')->get();
        $suppliers = Supplier::where('status', 'aktif')->orderBy('nama')->get();
        $locations = Location::where('status', 'aktif')->orderBy('id')->get();
        $warehouseStaff = Employee::where('status', 'aktif')
            ->where('peran', 'like', '%Gudang%')
            ->orderBy('nama')
            ->get();

        return view('admin-gudang.penerimaan.buat', compact('nextCode', 'items', 'suppliers', 'locations', 'warehouseStaff'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_sp' => ['nullable', 'string', 'max:100'],
            'order_date' => ['nullable', 'date'],
            'receipt_date' => ['required', 'date'],
            'pekerjaan' => ['required', 'string', 'max:255'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'lokasi_nama' => ['nullable', 'string', 'max:255'],
            'bagian' => ['nullable', 'string', 'max:120'],
            'receiver_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'submit_action' => ['nullable', 'in:draft,post'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['nullable'],
            'items.*.new_nama' => ['nullable', 'string', 'max:255'],
            'items.*.new_spek' => ['nullable', 'string', 'max:255'],
            'items.*.new_satuan' => ['nullable', 'string', 'max:50'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['nullable', 'numeric', 'min:0'],
            'items.*.condition' => ['nullable', 'string', 'max:60'],
            'attachments.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,xlsx', 'max:5120'],
        ]);

        foreach ($data['items'] as $idx => $row) {
            $rawId = $row['item_id'] ?? null;
            $hasNew = !empty(trim((string) ($row['new_nama'] ?? '')));
            if (($rawId === null || $rawId === '' || $rawId === '__new__') && !$hasNew) {
                return back()->withErrors(['items' => 'Baris barang ke-' . ($idx + 1) . ' harus memilih barang atau mengisi nama barang baru.'])->withInput();
            }
            if ($rawId !== null && $rawId !== '' && $rawId !== '__new__' && !Item::whereKey($rawId)->exists()) {
                return back()->withErrors(['items' => 'Barang pada baris ke-' . ($idx + 1) . ' tidak ditemukan di Master Barang.'])->withInput();
            }
        }

        $status = ($data['submit_action'] ?? 'post') === 'draft' ? 'draft' : 'diposting';
        $resolvedLocation = $this->warehouse->resolveLocation(
            !empty($data['location_id']) ? (int) $data['location_id'] : null,
            $data['lokasi_nama'] ?? null
        );
        $data['location_id'] = $resolvedLocation->id;

        $receipt = DB::transaction(function () use ($data, $status, $request) {
            $code = $this->warehouse->nextCode(Receipt::class, 'RCV');
            $nomorSp = !empty($data['nomor_sp']) ? trim($data['nomor_sp']) : null;
            $receipt = Receipt::create([
                'code' => $code,
                'nomor_sp' => $nomorSp,
                'order_date' => $data['order_date'] ?? null,
                'receipt_date' => $data['receipt_date'],
                'pekerjaan' => $data['pekerjaan'],
                'supplier_id' => $data['supplier_id'],
                'location_id' => $data['location_id'],
                'bagian' => $data['bagian'] ?? 'Gudang Utama BBPVP',
                'receiver_name' => $data['receiver_name'] ?? ($request->user()?->name ?? 'Jumadi'),
                'notes' => $data['notes'] ?? null,
                'status' => $status,
                'created_by' => $request->user()?->id,
            ]);

            $supplierName = Supplier::find($data['supplier_id'])?->nama ?? 'Penyedia';

            if ($nomorSp) {
                $this->warehouse->ensureSpChecklist($nomorSp, $data['pekerjaan'], $supplierName, $code);
            }

            foreach ($data['items'] as $row) {
                $rawId = $row['item_id'] ?? null;
                if ($rawId === null || $rawId === '' || $rawId === '__new__') {
                    $item = $this->warehouse->findOrCreateItem(
                        (string) $row['new_nama'],
                        $row['new_spek'] ?? null,
                        $row['new_satuan'] ?? null
                    );
                    $itemId = $item->id;
                } else {
                    $itemId = (int) $rawId;
                }

                ReceiptItem::create([
                    'receipt_id' => $receipt->id,
                    'item_id' => $itemId,
                    'qty' => $row['qty'],
                    'price' => !empty($row['price']) ? $row['price'] : null,
                    'condition' => !empty($row['condition']) ? $row['condition'] : 'Baik',
                ]);

                if ($status === 'diposting') {
                    $this->warehouse->adjustStock(
                        $itemId,
                        (int) $data['location_id'],
                        (int) $row['qty'],
                        'masuk',
                        $code,
                        'Barang masuk dari ' . $supplierName . ' (' . $data['pekerjaan'] . ')',
                        $data['receipt_date']
                    );
                }
            }

            if ($request->hasFile('attachments')) {
                $docLabels = [
                    'surat_pesanan' => 'Surat Pesanan',
                    'faktur' => 'Faktur Pengiriman',
                    'foto' => 'Dokumentasi pengiriman',
                    'bahp' => 'BAHP Gudang',
                ];
                foreach ($request->file('attachments') as $key => $file) {
                    if (!$file) continue;
                    $storedPath = $file->store('documents', 'public');
                    $docType = $docLabels[$key] ?? 'Lampiran Penerimaan';
                    $existingSlot = $nomorSp
                        ? Document::where('nomor_sp', $nomorSp)->where('doc_type', $docType)->first()
                        : null;

                    if ($existingSlot) {
                        $existingSlot->update([
                            'reference_code' => $code,
                            'status' => 'tersedia',
                            'file_name' => $file->getClientOriginalName(),
                            'file_path' => $storedPath,
                            'uploaded_by' => $request->user()?->name ?? 'Admin Gudang',
                            'uploaded_at' => $data['receipt_date'],
                        ]);
                    } else {
                        Document::create([
                            'doc_type' => $docType,
                            'process_type' => 'Penerimaan',
                            'process_label' => 'Penerimaan - ' . $data['pekerjaan'],
                            'title' => 'Barang Masuk - ' . $supplierName,
                            'reference_code' => $code,
                            'nomor_sp' => $nomorSp,
                            'status' => 'tersedia',
                            'file_name' => $file->getClientOriginalName(),
                            'file_path' => $storedPath,
                            'uploaded_by' => $request->user()?->name ?? 'Admin Gudang',
                            'uploaded_at' => $data['receipt_date'],
                        ]);
                    }
                }
            }

            $this->warehouse->log(
                'Barang Masuk',
                $status === 'diposting' ? 'Posting Transaksi' : 'Simpan Draft',
                'Penerimaan ' . $code . ' dari ' . $supplierName . ' (' . $data['pekerjaan'] . ')'
            );

            return $receipt;
        });

        $msg = $status === 'diposting'
            ? 'Penerimaan ' . $receipt->code . ' diposting. Stok gudang bertambah.'
            : 'Penerimaan ' . $receipt->code . ' disimpan sebagai Draft.';

        return redirect()->route('receipts.show', ['code' => $receipt->code])->with('success', $msg);
    }

    public function show(string $code = 'RCV-2026-0024')
    {
        $receipt = Receipt::with(['supplier', 'location', 'items.item.unit'])
            ->where('code', $code)
            ->first() ?? Receipt::with(['supplier', 'location', 'items.item.unit'])->firstOrFail();

        $documents = Document::where('reference_code', $receipt->code)
            ->orWhere(fn ($q) => $q->where('process_type', 'Penerimaan')->where('title', 'like', '%' . ($receipt->supplier?->nama ?? '') . '%'))
            ->get();

        return view('admin-gudang.penerimaan.detail', compact('receipt', 'documents'));
    }

    public function postDraft(string $code)
    {
        $receipt = Receipt::with('items')->where('code', $code)->firstOrFail();
        if ($receipt->status === 'diposting') {
            return back()->with('success', 'Transaksi ini sudah diposting.');
        }

        DB::transaction(function () use ($receipt) {
            $locationId = $receipt->location_id ?? Location::value('id');
            $supplierName = $receipt->supplier?->nama ?? 'Penyedia';

            foreach ($receipt->items as $row) {
                $this->warehouse->adjustStock(
                    $row->item_id,
                    $locationId,
                    $row->qty,
                    'masuk',
                    $receipt->code,
                    'Posting barang masuk dari ' . $supplierName,
                    $receipt->receipt_date->toDateString()
                );
            }

            $receipt->update(['status' => 'diposting']);
            $this->warehouse->log('Barang Masuk', 'Posting Transaksi', 'Posting draft penerimaan ' . $receipt->code);
        });

        return back()->with('success', 'Penerimaan ' . $receipt->code . ' diposting. Stok gudang bertambah.');
    }

    public function correct(Request $request, string $code)
    {
        $data = $request->validate([
            'receipt_item_id' => ['required', 'exists:receipt_items,id'],
            'qty' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $receipt = Receipt::where('code', $code)->firstOrFail();
        $row = ReceiptItem::where('receipt_id', $receipt->id)->whereKey($data['receipt_item_id'])->firstOrFail();

        try {
            DB::transaction(function () use ($receipt, $row, $data) {
                $oldQty = $row->qty;
                $delta = (int) $data['qty'] - $oldQty;

                if ($receipt->status === 'diposting' && $delta !== 0) {
                    $locationId = $receipt->location_id ?? Location::value('id');
                    $this->warehouse->adjustStock(
                        $row->item_id,
                        $locationId,
                        $delta,
                        $delta > 0 ? 'penyesuaian_tambah' : 'penyesuaian_kurang',
                        $receipt->code,
                        'Koreksi penerimaan ' . $receipt->code . ': ' . $data['reason'],
                        now()->toDateString()
                    );
                }

                $row->update(['qty' => $data['qty']]);
                $this->warehouse->log(
                    'Barang Masuk',
                    'Koreksi Penerimaan',
                    'Koreksi item pada ' . $receipt->code . ' (' . $data['reason'] . ')',
                    ['qty' => $oldQty],
                    ['qty' => (int) $data['qty']]
                );
            });
        } catch (Throwable $e) {
            return back()->withErrors(['qty' => $e->getMessage()]);
        }

        return back()->with('success', 'Koreksi penerimaan disimpan dan Kartu Stok diperbarui.');
    }

    public function destroy(string $code)
    {
        $receipt = Receipt::where('code', $code)->firstOrFail();
        if ($receipt->status !== 'draft') {
            return back()->withErrors(['receipt' => 'Transaksi penerimaan yang sudah diposting tidak dapat dihapus langsung. Gunakan menu Koreksi.']);
        }

        DB::transaction(function () use ($receipt) {
            $code = $receipt->code;
            $receipt->items()->delete();
            $receipt->delete();
            $this->warehouse->log('Barang Masuk', 'Hapus Draft Penerimaan', 'Menghapus draft penerimaan ' . $code);
        });

        return redirect()->route('receipts.index')->with('success', 'Draft penerimaan ' . $code . ' berhasil dihapus.');
    }
}
