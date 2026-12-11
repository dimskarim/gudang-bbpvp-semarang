<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Document;
use App\Models\Employee;
use App\Models\Item;
use App\Models\MaterialRequest;
use App\Models\MaterialRequestItem;
use App\Models\Receipt;
use App\Models\StockBalance;
use App\Services\WarehouseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequestController extends Controller
{
    public function __construct(private WarehouseService $warehouse) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $isPanitia = $user->isPegawai();

        $requests = MaterialRequest::with(['activity'])
            ->withCount('items')
            ->withSum('items', 'requested_qty')
            ->withSum('items', 'fulfilled_qty')
            ->when($isPanitia, fn($q) => $q->where(function ($sub) use ($user) {
                $sub->where('created_by', $user->id)
                    ->orWhere('requester_name', $user->name);
            }))
            ->latest('request_date')
            ->latest('id')
            ->get();

        return view('pegawai.permintaan.daftar', compact('requests'));
    }

    public function create()
    {
        $nextCode = $this->warehouse->nextCode(MaterialRequest::class, 'REQ');
        $stocks = StockBalance::selectRaw('item_id, SUM(qty) as total_qty')
            ->groupBy('item_id')
            ->pluck('total_qty', 'item_id');

        $items = Item::with('unit')->where('status', 'aktif')->orderBy('kode')->get()->map(function ($it) use ($stocks) {
            $it->available_stock = (int) ($stocks[$it->id] ?? 0);
            return $it;
        });

        $activities = Activity::with('materials')->orderBy('id')->get();
        $spReceiptsAll = Receipt::with('items')
            ->whereNotNull('nomor_sp')
            ->where('nomor_sp', '!=', '')
            ->latest('receipt_date')
            ->get();

        $spReceipts = $spReceiptsAll->unique('nomor_sp')->values();

        $spPackages = $spReceiptsAll->groupBy('nomor_sp')->map(function ($group) {
            return $group->flatMap->items
                ->groupBy('item_id')
                ->map(fn($rows, $itemId) => [
                    'item_id' => (int) $itemId,
                    'qty' => max(1, (int) $rows->sum('qty')),
                    'ket' => 'Paket SP (' . ($group->first()?->pekerjaan ?? 'Pengadaan') . ')',
                ])
                ->values();
        });

        $activityPackages = $activities->mapWithKeys(function ($act) {
            $rows = $act->materials->map(function ($m) {
                $rem = max(0, (int) $m->planned_qty - (int) $m->used_qty);
                return [
                    'item_id' => (int) $m->item_id,
                    'qty' => $rem > 0 ? $rem : max(1, (int) $m->planned_qty),
                    'ket' => $m->ket ?? '',
                ];
            })->values();
            return [$act->id => $rows];
        });

        $kajurs = Employee::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('pegawai.permintaan.buat', compact('nextCode', 'items', 'activities', 'spReceipts', 'spPackages', 'activityPackages', 'kajurs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'request_date' => ['required', 'date'],
            'jenis' => ['required', 'in:pelatihan,umum'],
            'activity_id' => ['nullable', 'exists:activities,id'],
            'kegiatan_nama' => ['nullable', 'string', 'max:255'],
            'nomor_sp' => ['nullable', 'string', 'max:100'],
            'requester_name' => ['required', 'string', 'max:255'],
            'bagian' => ['required', 'string', 'max:100'],
            'keperluan' => ['required', 'string', 'max:500'],
            'submit_action' => ['nullable', 'in:draft,submit'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['nullable', 'exists:items,id'],
            'items.*.item_name' => ['required_without:items.*.item_id', 'nullable', 'string', 'max:255'],
            'items.*.spek' => ['nullable', 'string', 'max:255'],
            'items.*.satuan' => ['nullable', 'string', 'max:50'],
            'items.*.requested_qty' => ['required', 'integer', 'min:1'],
            'items.*.ket' => ['nullable', 'string', 'max:255'],
        ]);

        $status = ($data['submit_action'] ?? 'submit') === 'draft' ? 'draft' : 'diajukan';

        $matRequest = DB::transaction(function () use ($data, $status, $request) {
            $code = $this->warehouse->nextCode(MaterialRequest::class, 'REQ');
            $activity = $data['jenis'] === 'pelatihan'
                ? $this->warehouse->resolveActivity(
                    !empty($data['activity_id']) ? (int) $data['activity_id'] : null,
                    $data['kegiatan_nama'] ?? null,
                    $data['bagian'] ?? null,
                    $data['nomor_sp'] ?? null,
                    $data['requester_name'] ?? null
                )
                : null;
            $nomorSp = !empty($data['nomor_sp']) ? trim($data['nomor_sp']) : $activity?->nomor_sp;

            $matRequest = MaterialRequest::create([
                'code' => $code,
                'request_date' => $data['request_date'],
                'jenis' => $data['jenis'],
                'activity_id' => $data['jenis'] === 'pelatihan' ? $activity?->id : null,
                'nomor_sp' => $nomorSp,
                'requester_name' => $data['requester_name'],
                'bagian' => $data['bagian'],
                'keperluan' => $data['keperluan'],
                'status' => $status,
                'created_by' => $request->user()?->id,
            ]);

            if ($nomorSp) {
                $this->warehouse->ensureSpChecklist($nomorSp, $activity?->nama ?? $data['keperluan'], 'Penyedia');
                Document::where('nomor_sp', $nomorSp)
                    ->where('doc_type', 'Permohonan pengambilan (Bagian/Kejuruan)')
                    ->whereNull('reference_code')
                    ->update(['reference_code' => $code]);
            }

            foreach ($data['items'] as $row) {
                $itemId = !empty($row['item_id'])
                    ? (int) $row['item_id']
                    : $this->warehouse->findOrCreateItem(
                        (string) $row['item_name'],
                        $row['spek'] ?? null,
                        $row['satuan'] ?? null
                    )->id;

                MaterialRequestItem::create([
                    'material_request_id' => $matRequest->id,
                    'item_id' => $itemId,
                    'requested_qty' => $row['requested_qty'],
                    'fulfilled_qty' => 0,
                    'ket' => $row['ket'] ?? null,
                ]);
            }

            $this->warehouse->log(
                'Permintaan Barang',
                $status === 'diajukan' ? 'Ajukan Permintaan' : 'Simpan Draft',
                'Permintaan ' . $code . ' oleh ' . $data['requester_name'] . ' (' . $data['bagian'] . ')'
            );

            return $matRequest;
        });

        $msg = $status === 'diajukan'
            ? 'Permintaan ' . $matRequest->code . ' berhasil diajukan ke petugas gudang.'
            : 'Permintaan ' . $matRequest->code . ' disimpan sebagai Draft.';

        return redirect()->route('requests.show', ['code' => $matRequest->code])->with('success', $msg);
    }

    public function show(string $code = 'REQ-2026-0038')
    {
        $matRequest = MaterialRequest::with(['activity', 'items.item.unit', 'issues.items'])
            ->where('code', $code)
            ->first() ?? MaterialRequest::with(['activity', 'items.item.unit', 'issues.items'])->firstOrFail();

        $stocks = StockBalance::selectRaw('item_id, SUM(qty) as total_qty')
            ->groupBy('item_id')
            ->pluck('total_qty', 'item_id');

        $documents = Document::where('reference_code', $matRequest->code)
            ->orWhere(fn($q) => $q->where('process_type', 'Permintaan'))
            ->get();

        return view('pegawai.permintaan.detail', compact('matRequest', 'stocks', 'documents'));
    }

    public function submit(string $code)
    {
        $matRequest = MaterialRequest::where('code', $code)->firstOrFail();
        if ($matRequest->status !== 'draft') {
            return back();
        }

        $matRequest->update(['status' => 'diajukan']);
        $this->warehouse->log('Permintaan Barang', 'Perubahan Status', 'Mengajukan permintaan ' . $matRequest->code . ' (Draft ke Diajukan)', ['status' => 'draft'], ['status' => 'diajukan']);

        return back()->with('success', 'Permintaan ' . $matRequest->code . ' berhasil diajukan ke gudang.');
    }

    public function cancel(Request $request, string $code)
    {
        $data = $request->validate([
            'cancel_reason' => ['required', 'string', 'max:500'],
        ]);

        $matRequest = MaterialRequest::with('items')->where('code', $code)->firstOrFail();
        $before = ['status' => $matRequest->status];
        $hasFulfilled = $matRequest->items->sum('fulfilled_qty') > 0;
        $newStatus = $hasFulfilled ? 'selesai' : 'dibatalkan';

        $matRequest->update([
            'status' => $newStatus,
            'cancel_reason' => $data['cancel_reason'],
        ]);

        $this->warehouse->log(
            'Permintaan Barang',
            'Pembatalan Sisa',
            'Menutup sisa permintaan ' . $matRequest->code . ': ' . $data['cancel_reason'],
            $before,
            ['status' => $newStatus]
        );

        return back()->with('success', 'Sisa permintaan ditutup dengan status ' . $newStatus . '.');
    }

    public function destroy(Request $request, string $code)
    {
        $matRequest = MaterialRequest::with('items')->withCount('issues')->where('code', $code)->firstOrFail();
        $user = $request->user();

        if ($user && $user->isPegawai()) {
            $isOwner = $matRequest->created_by === $user->id || $matRequest->requester_name === $user->name;
            if (!$isOwner) {
                abort(403, 'Anda hanya dapat menghapus permintaan milik Anda sendiri.');
            }
        }

        $hasFulfilled = $matRequest->items->sum('fulfilled_qty') > 0;
        if (!in_array($matRequest->status, ['draft', 'diajukan'], true) || $matRequest->issues_count > 0 || $hasFulfilled) {
            return back()->withErrors(['request' => 'Permintaan yang sudah diproses atau memiliki pengambilan tidak dapat dihapus.']);
        }

        DB::transaction(function () use ($matRequest) {
            $code = $matRequest->code;
            $matRequest->items()->delete();
            $matRequest->delete();
            $this->warehouse->log('Permintaan Barang', 'Hapus Permintaan', 'Menghapus permintaan ' . $code);
        });

        return redirect()->route('requests.index')->with('success', 'Permintaan ' . $code . ' berhasil dihapus.');
    }
}
