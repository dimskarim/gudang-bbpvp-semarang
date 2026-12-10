<?php

namespace App\Http\Controllers;

use App\Models\ActivityMaterial;
use App\Models\Document;
use App\Models\Employee;
use App\Models\Issue;
use App\Models\IssueItem;
use App\Models\Location;
use App\Models\MaterialRequest;
use App\Models\MaterialRequestItem;
use App\Models\StockBalance;
use App\Services\WarehouseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class IssueController extends Controller
{
    public function __construct(private WarehouseService $warehouse)
    {
    }

    public function index()
    {
        $issues = Issue::with(['materialRequest', 'activity'])
            ->withCount('items')
            ->withSum('items', 'qty')
            ->latest('issue_date')
            ->latest('id')
            ->get();

        return view('admin-gudang.pengambilan.daftar', compact('issues'));
    }

    public function create(Request $request)
    {
        $nextCode = $this->warehouse->nextCode(Issue::class, 'ISS');
        $openRequests = MaterialRequest::with(['activity', 'items.item.unit'])
            ->orderByDesc('id')
            ->get();

        $selectedReqCode = $request->query('request');
        $selectedRequest = $selectedReqCode
            ? $openRequests->firstWhere('code', $selectedReqCode)
            : ($openRequests->first(fn ($r) => in_array($r->status, ['diajukan', 'diproses', 'sebagian'], true)) ?? $openRequests->first());

        $stocks = StockBalance::selectRaw('item_id, SUM(qty) as total_qty')
            ->groupBy('item_id')
            ->pluck('total_qty', 'item_id');

        $locations = Location::where('status', 'aktif')->orderBy('id')->get();
        $warehouseStaff = Employee::where('status', 'aktif')
            ->where('peran', 'like', '%Gudang%')
            ->orderBy('nama')
            ->get();
        $kajurs = Employee::where('status', 'aktif')
            ->where(fn ($q) => $q->where('peran', 'like', '%Kajur%')->orWhere('jabatan', 'like', '%Instruktur%'))
            ->orderBy('nama')
            ->get();

        return view('admin-gudang.pengambilan.buat', compact(
            'nextCode',
            'openRequests',
            'selectedRequest',
            'stocks',
            'locations',
            'warehouseStaff',
            'kajurs'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'issue_date' => ['required', 'date'],
            'material_request_id' => ['required', 'exists:material_requests,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'lokasi_nama' => ['nullable', 'string', 'max:255'],
            'pihak_kedua_id' => ['nullable', 'exists:employees,id'],
            'pihak_kedua_nama' => ['required_without:pihak_kedua_id', 'nullable', 'string', 'max:255'],
            'pihak_pertama_id' => ['nullable', 'exists:employees,id'],
            'pihak_pertama_nama' => ['required_without:pihak_pertama_id', 'nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.request_item_id' => ['required', 'exists:material_request_items,id'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.qty' => ['required', 'integer', 'min:0'],
            'items.*.ket' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $nonZeroRows = collect($data['items'])->filter(fn ($r) => (int) $r['qty'] > 0);
        if ($nonZeroRows->isEmpty()) {
            return back()->withErrors(['items' => 'Minimal satu barang harus memiliki jumlah diambil lebih dari 0.'])->withInput();
        }

        $resolvedLocation = $this->warehouse->resolveLocation(
            !empty($data['location_id']) ? (int) $data['location_id'] : null,
            $data['lokasi_nama'] ?? null
        );
        $data['location_id'] = $resolvedLocation->id;

        try {
            $issue = DB::transaction(function () use ($data, $nonZeroRows, $request) {
                $matRequest = MaterialRequest::with('items')->whereKey($data['material_request_id'])->lockForUpdate()->firstOrFail();
                $code = $this->warehouse->nextCode(Issue::class, 'ISS');

                $pihakKeduaEmp = !empty($data['pihak_kedua_id']) ? Employee::find($data['pihak_kedua_id']) : null;
                $pihakPertamaEmp = !empty($data['pihak_pertama_id']) ? Employee::find($data['pihak_pertama_id']) : null;

                $pihakPertamaNama = $pihakPertamaEmp?->nama ?? $data['pihak_pertama_nama'] ?? $matRequest->requester_name;
                $pihakKeduaNama = $pihakKeduaEmp?->nama ?? $data['pihak_kedua_nama'] ?? ($request->user()?->name ?? 'Jumadi');

                $issue = Issue::create([
                    'code' => $code,
                    'issue_date' => $data['issue_date'],
                    'material_request_id' => $matRequest->id,
                    'activity_id' => $matRequest->activity_id,
                    'nomor_sp' => $matRequest->nomor_sp,
                    'bagian' => $matRequest->bagian,
                    'pihak_pertama_nama' => $pihakPertamaNama,
                    'pihak_pertama_nip' => $pihakPertamaEmp?->nip,
                    'pihak_pertama_jabatan' => $pihakPertamaEmp?->jabatan ?? 'Kajur / Instruktur',
                    'pihak_kedua_nama' => $pihakKeduaNama,
                    'pihak_kedua_nip' => $pihakKeduaEmp?->nip,
                    'pihak_kedua_jabatan' => $pihakKeduaEmp?->jabatan ?? 'Tim Pendukung PPK',
                    'notes' => $data['notes'] ?? ($matRequest->activity?->nama ?? $matRequest->keperluan),
                    'status' => 'diposting',
                    'created_by' => $request->user()?->id,
                ]);

                foreach ($nonZeroRows as $row) {
                    $qty = (int) $row['qty'];
                    $reqItem = MaterialRequestItem::where('material_request_id', $matRequest->id)
                        ->whereKey($row['request_item_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $remaining = $reqItem->remainingQty();
                    if ($qty > $remaining) {
                        throw new \RuntimeException('Jumlah diambil melebihi sisa permintaan (' . $remaining . ').');
                    }

                    $this->warehouse->adjustStock(
                        (int) $row['item_id'],
                        (int) $data['location_id'],
                        -$qty,
                        'keluar',
                        $code,
                        'Diambil untuk ' . ($matRequest->activity?->nama ?? $matRequest->bagian) . ' (' . $pihakPertamaNama . ')',
                        $data['issue_date'],
                        $pihakKeduaNama
                    );

                    IssueItem::create([
                        'issue_id' => $issue->id,
                        'material_request_item_id' => $reqItem->id,
                        'item_id' => $row['item_id'],
                        'qty' => $qty,
                        'ket' => $row['ket'] ?? null,
                    ]);

                    $reqItem->increment('fulfilled_qty', $qty);

                    if ($matRequest->activity_id) {
                        $actMat = ActivityMaterial::firstOrCreate(
                            ['activity_id' => $matRequest->activity_id, 'item_id' => $row['item_id']],
                            ['planned_qty' => $reqItem->requested_qty, 'used_qty' => 0]
                        );
                        $actMat->increment('used_qty', $qty);
                    }
                }

                $matRequest->load('items');
                $allFulfilled = $matRequest->items->every(fn ($ri) => $ri->remainingQty() === 0);
                $matRequest->update(['status' => $allFulfilled ? 'selesai' : 'sebagian']);

                if ($matRequest->nomor_sp) {
                    $this->warehouse->ensureSpChecklist($matRequest->nomor_sp, $matRequest->activity?->nama ?? $matRequest->keperluan, 'Penyedia');
                    Document::where('nomor_sp', $matRequest->nomor_sp)
                        ->whereIn('doc_type', ['Berita Acara Pengambilan', 'Daftar Bahan'])
                        ->whereNull('reference_code')
                        ->update(['reference_code' => $code]);
                }

                if ($request->hasFile('photo')) {
                    $file = $request->file('photo');
                    $storedPath = $file->store('documents', 'public');
                    $existingSlot = $matRequest->nomor_sp
                        ? Document::where('nomor_sp', $matRequest->nomor_sp)->where('doc_type', 'Dokumentasi pengambilan')->first()
                        : null;

                    if ($existingSlot) {
                        $existingSlot->update([
                            'reference_code' => $code,
                            'status' => 'tersedia',
                            'file_name' => $file->getClientOriginalName(),
                            'file_path' => $storedPath,
                            'uploaded_by' => $pihakKeduaNama,
                            'uploaded_at' => $data['issue_date'],
                        ]);
                    } else {
                        Document::create([
                            'doc_type' => 'Dokumentasi pengambilan',
                            'process_type' => 'Pengambilan',
                            'process_label' => 'Pengambilan - ' . $data['issue_date'],
                            'title' => 'Pengambilan - ' . ($matRequest->activity?->nama ?? $matRequest->bagian),
                            'reference_code' => $code,
                            'nomor_sp' => $matRequest->nomor_sp,
                            'status' => 'tersedia',
                            'file_name' => $file->getClientOriginalName(),
                            'file_path' => $storedPath,
                            'uploaded_by' => $pihakKeduaNama,
                            'uploaded_at' => $data['issue_date'],
                        ]);
                    }
                }

                $this->warehouse->log(
                    'Pengambilan Barang',
                    'Posting Transaksi',
                    'Penyerahan ' . $code . ' kepada ' . $pihakPertamaNama . ' (Permintaan ' . $matRequest->code . ')'
                );

                return $issue;
            });
        } catch (Throwable $e) {
            return back()->withErrors(['items' => $e->getMessage()])->withInput();
        }

        return redirect()
            ->route('issues.show', ['code' => $issue->code])
            ->with('success', 'Pengambilan barang ' . $issue->code . ' diposting. Stok berkurang & Berita Acara siap dicetak.');
    }

    public function show(string $code = 'ISS-2026-0031')
    {
        $issue = Issue::with(['materialRequest', 'activity', 'items.item.unit'])
            ->where('code', $code)
            ->first() ?? Issue::with(['materialRequest', 'activity', 'items.item.unit'])->firstOrFail();

        $spelledDate = $this->warehouse->spelledIndonesianDate($issue->issue_date);

        return view('admin-gudang.pengambilan.detail', compact('issue', 'spelledDate'));
    }
}
