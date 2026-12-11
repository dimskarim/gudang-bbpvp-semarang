<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Receipt;
use App\Services\WarehouseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function __construct(private WarehouseService $warehouse)
    {
    }

    public function index(Request $request)
    {
        $selectedSp = trim((string) $request->query('sp', ''));

        $allDocs = Document::orderBy('id')->get();
        $receiptsBySp = Receipt::with('supplier')
            ->whereNotNull('nomor_sp')
            ->where('nomor_sp', '!=', '')
            ->latest('receipt_date')
            ->get()
            ->keyBy('nomor_sp');

        $spCodes = $receiptsBySp->keys()
            ->merge($allDocs->pluck('nomor_sp')->filter())
            ->unique()
            ->values();

        $mandatoryTypes = [
            'Surat Pesanan',
            'Faktur Pengiriman',
            'Dokumentasi pengiriman',
            'Permohonan pengambilan (Bagian/Kejuruan)',
            'Berita Acara Pengambilan',
            'Daftar Bahan',
            'Dokumentasi pengambilan',
            'BAHP Gudang',
        ];

        $spSummaries = $spCodes->map(function (string $sp) use ($allDocs, $receiptsBySp, $mandatoryTypes) {
            $docsForSp = $allDocs->where('nomor_sp', $sp);
            $rec = $receiptsBySp->get($sp);
            $doneCount = collect($mandatoryTypes)->filter(function ($type) use ($docsForSp) {
                $match = $docsForSp->first(fn ($d) => mb_strtolower($d->doc_type) === mb_strtolower($type));
                return $match && in_array($match->status, ['tersedia', 'tidak_wajib'], true);
            })->count();

            return [
                'nomor_sp' => $sp,
                'pekerjaan' => $rec?->pekerjaan ?? ($docsForSp->first()?->process_label ?? 'Paket Pengadaan SP'),
                'supplier' => $rec?->supplier?->nama ?? '-',
                'done' => $doneCount,
                'total' => count($mandatoryTypes),
                'percent' => (int) round(($doneCount / max(1, count($mandatoryTypes))) * 100),
            ];
        })->values();

        $documents = $selectedSp !== ''
            ? $allDocs->where('nomor_sp', $selectedSp)->values()
            : $allDocs;

        return view('admin-gudang.dokumen.daftar', compact('documents', 'spSummaries', 'selectedSp', 'mandatoryTypes'));
    }

    public function upload(Request $request)
    {
        $data = $request->validate([
            'document_id' => ['nullable', 'exists:documents,id'],
            'nomor_sp' => ['nullable', 'string', 'max:100'],
            'title' => ['nullable', 'string', 'max:255'],
            'doc_type' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,xlsx,xls', 'max:5120'],
        ]);

        $uploadedFile = $request->file('file');
        $originalName = $uploadedFile->getClientOriginalName();
        $path = $uploadedFile->store('documents', 'public');
        $userName = $request->user()?->name ?? 'Admin Gudang';
        $nomorSp = !empty($data['nomor_sp']) ? trim($data['nomor_sp']) : null;

        $doc = null;
        if (!empty($data['document_id'])) {
            $doc = Document::find($data['document_id']);
        }
        if (!$doc && $nomorSp) {
            $rec = Receipt::with('supplier')->where('nomor_sp', $nomorSp)->first();
            $this->warehouse->ensureSpChecklist($nomorSp, $rec?->pekerjaan ?? 'Paket SP', $rec?->supplier?->nama ?? 'Penyedia', $rec?->code);
            $doc = Document::where('nomor_sp', $nomorSp)
                ->whereRaw('LOWER(doc_type) = ?', [mb_strtolower($data['doc_type'])])
                ->first();
        }
        if (!$doc) {
            $doc = Document::where('doc_type', $data['doc_type'])
                ->when(!empty($data['title']), fn ($q) => $q->where('title', $data['title']))
                ->first();
        }

        if ($doc) {
            $before = ['status' => $doc->status, 'file_name' => $doc->file_name];
            $doc->update([
                'nomor_sp' => $nomorSp ?? $doc->nomor_sp,
                'status' => 'tersedia',
                'file_name' => $originalName,
                'file_path' => $path,
                'uploaded_by' => $userName,
                'uploaded_at' => now()->toDateString(),
                'notes' => $data['notes'] ?? $doc->notes,
            ]);
            $this->warehouse->log('Dokumen Administrasi', 'Upload Dokumen', 'Mengunggah ' . $doc->doc_type . ' (' . $originalName . ')', $before, ['status' => 'tersedia', 'file_name' => $originalName]);
        } else {
            $procTitle = $data['title'] ?? 'Barang Masuk - CV. Setia';
            $procType = str_contains($procTitle, 'Pengambilan') ? 'Pengambilan' : (str_contains($procTitle, 'Permintaan') ? 'Permintaan' : 'Penerimaan');
            $doc = Document::create([
                'doc_type' => $data['doc_type'],
                'process_type' => $procType,
                'process_label' => $procType . ($nomorSp ? ' - ' . $nomorSp : ' - Paket SP'),
                'title' => $procTitle,
                'nomor_sp' => $nomorSp,
                'status' => 'tersedia',
                'file_name' => $originalName,
                'file_path' => $path,
                'uploaded_by' => $userName,
                'uploaded_at' => now()->toDateString(),
                'notes' => $data['notes'] ?? null,
            ]);
            $this->warehouse->log('Dokumen Administrasi', 'Upload Dokumen', 'Menambahkan berkas ' . $doc->doc_type . ' (' . $originalName . ')');
        }

        return back()->with('success', 'Dokumen ' . $originalName . ' berhasil diunggah dan status diperbarui.');
    }

    public function download(Document $document)
    {
        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            return back()->withErrors(['file' => 'Berkas "' . ($document->file_name ?? $document->doc_type) . '" adalah referensi arsip Excel. Unggah file PDF/foto/XLSX untuk mengunduh salinan digital.']);
        }

        return Storage::disk('public')->download($document->file_path, $document->file_name ?? basename($document->file_path));
    }

    public function destroyFile(Document $document)
    {
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $oldName = $document->file_name;
        $document->update([
            'status' => 'belum_tersedia',
            'file_name' => null,
            'file_path' => null,
            'uploaded_by' => null,
            'uploaded_at' => null,
        ]);

        $this->warehouse->log('Dokumen Administrasi', 'Hapus Berkas', 'Menghapus file ' . ($oldName ?? $document->doc_type) . ' dari checklist SP ' . ($document->nomor_sp ?? '-'));

        return back()->with('success', 'File dokumen berhasil dihapus dari slot checklist.');
    }
}
