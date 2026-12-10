<?php

namespace App\Http\Controllers;

use App\Models\ActivityMaterial;
use App\Models\Category;
use App\Models\IssueItem;
use App\Models\MaterialRequestItem;
use App\Models\ReceiptItem;
use App\Models\StockBalance;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'stok');
        $from = $request->query('from');
        $to = $request->query('to');
        $categoryFilter = $request->query('category_id');
        $supplierFilter = $request->query('supplier_id');

        $rows = $this->buildRows($kategori, $from, $to, $categoryFilter, $supplierFilter);
        $categories = Category::where('status', 'aktif')->orderBy('nama')->get();
        $suppliers = Supplier::where('status', 'aktif')->orderBy('nama')->get();

        return view('admin-gudang.laporan.daftar', compact('kategori', 'from', 'to', 'categoryFilter', 'supplierFilter', 'rows', 'categories', 'suppliers'));
    }

    public function exportCsv(Request $request)
    {
        $kategori = $request->query('kategori', 'stok');
        $rows = $this->buildRows(
            $kategori,
            $request->query('from'),
            $request->query('to'),
            $request->query('category_id'),
            $request->query('supplier_id')
        );

        $filename = 'laporan-' . $kategori . '-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nomor', 'Nama Barang / Uraian', 'Spesifikasi', 'Kategori', 'Satuan', 'Masuk / Diminta', 'Keluar / Terpenuhi', 'Sisa']);
            foreach ($rows as $idx => $r) {
                fputcsv($out, [$idx + 1, $r['nama'], $r['spek'], $r['kat'], $r['satuan'], $r['masuk'], $r['keluar'], $r['sisa']]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildRows(string $kategori, ?string $from, ?string $to, $categoryFilter, $supplierFilter): array
    {
        if ($kategori === 'penerimaan') {
            return ReceiptItem::with(['receipt.supplier', 'item.category', 'item.unit'])
                ->whereHas('receipt', function ($q) use ($from, $to, $supplierFilter) {
                    $q->when($from, fn ($qq) => $qq->whereDate('receipt_date', '>=', $from))
                        ->when($to, fn ($qq) => $qq->whereDate('receipt_date', '<=', $to))
                        ->when($supplierFilter, fn ($qq) => $qq->where('supplier_id', $supplierFilter));
                })
                ->when($categoryFilter, fn ($q) => $q->whereHas('item', fn ($iq) => $iq->where('category_id', $categoryFilter)))
                ->get()
                ->map(fn ($r) => [
                    'nama' => $r->item->nama,
                    'spek' => $r->item->spek ?? '-',
                    'kat' => $r->receipt->supplier?->nama ?? '-',
                    'satuan' => $r->item->unit?->simbol ?? '-',
                    'masuk' => $r->qty,
                    'keluar' => 0,
                    'sisa' => $r->qty,
                ])->all();
        }

        if ($kategori === 'pelatihan') {
            return ActivityMaterial::with(['activity', 'item.unit'])
                ->when($categoryFilter, fn ($q) => $q->whereHas('item', fn ($iq) => $iq->where('category_id', $categoryFilter)))
                ->get()
                ->map(fn ($m) => [
                    'nama' => $m->item->nama,
                    'spek' => $m->item->spek ?? '-',
                    'kat' => $m->activity?->nama ?? '-',
                    'satuan' => $m->item->unit?->simbol ?? '-',
                    'masuk' => $m->planned_qty,
                    'keluar' => $m->used_qty,
                    'sisa' => max(0, $m->planned_qty - $m->used_qty),
                ])->all();
        }

        if ($kategori === 'permintaan') {
            return MaterialRequestItem::with(['request', 'item.unit'])
                ->whereHas('request', fn ($q) => $q->when($from, fn ($qq) => $qq->whereDate('request_date', '>=', $from))->when($to, fn ($qq) => $qq->whereDate('request_date', '<=', $to)))
                ->get()
                ->map(fn ($ri) => [
                    'nama' => $ri->item->nama,
                    'spek' => $ri->item->spek ?? '-',
                    'kat' => $ri->request->code . ' (' . $ri->request->bagian . ')',
                    'satuan' => $ri->item->unit?->simbol ?? '-',
                    'masuk' => $ri->requested_qty,
                    'keluar' => $ri->fulfilled_qty,
                    'sisa' => $ri->remainingQty(),
                ])->all();
        }

        if ($kategori === 'pengambilan') {
            return IssueItem::with(['issue', 'item.unit'])
                ->whereHas('issue', fn ($q) => $q->when($from, fn ($qq) => $qq->whereDate('issue_date', '>=', $from))->when($to, fn ($qq) => $qq->whereDate('issue_date', '<=', $to)))
                ->get()
                ->map(fn ($ii) => [
                    'nama' => $ii->item->nama,
                    'spek' => $ii->item->spek ?? '-',
                    'kat' => $ii->issue->code . ' (' . $ii->issue->pihak_pertama_nama . ')',
                    'satuan' => $ii->item->unit?->simbol ?? '-',
                    'masuk' => 0,
                    'keluar' => $ii->qty,
                    'sisa' => $ii->qty,
                ])->all();
        }

        return StockBalance::with(['item.category', 'item.unit'])
            ->when($categoryFilter, fn ($q) => $q->whereHas('item', fn ($iq) => $iq->where('category_id', $categoryFilter)))
            ->orderBy('item_id')
            ->get()
            ->map(fn ($b) => [
                'nama' => $b->item->nama,
                'spek' => $b->item->spek ?? '-',
                'kat' => $b->item->category?->nama ?? '-',
                'satuan' => $b->item->unit?->simbol ?? '-',
                'masuk' => $b->total_in,
                'keluar' => $b->total_out,
                'sisa' => $b->qty,
            ])->all();
    }
}
