<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Document;
use App\Models\Employee;
use App\Models\Issue;
use App\Models\Item;
use App\Models\MaterialRequest;
use App\Models\Receipt;
use App\Models\StockBalance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $allowedPeriods = ['hari_ini', '7_hari', 'bulan_ini', 'tahun_ini'];
        $periode = in_array($request->query('periode'), $allowedPeriods, true)
            ? $request->query('periode')
            : 'bulan_ini';

        $since = match ($periode) {
            'hari_ini' => Carbon::today(),
            '7_hari' => Carbon::today()->subDays(7),
            'bulan_ini' => Carbon::now()->startOfMonth(),
            default => Carbon::now()->startOfYear(),
        };

        $user = $request->user();
        $isPanitia = $user->isPegawai();

        $postedRequestStatuses = ['diajukan', 'diproses', 'sebagian', 'selesai'];

        $stats = [
            'total_items' => Item::where('status', 'aktif')->count(),
            'total_stock_qty' => (int) StockBalance::sum('qty'),
            'total_in_qty' => (int) StockBalance::sum('total_in'),
            'receipts_count' => Receipt::where('status', 'diposting')->count(),
            'requests_count' => MaterialRequest::whereIn('status', $postedRequestStatuses)->count(),
            'issues_count' => Issue::where('status', 'diposting')->count(),
            'employees_count' => Employee::where('status', 'aktif')->count(),
            'docs_ready' => Document::where('status', 'tersedia')->count(),
            'docs_total' => Document::count(),
        ];

        $myRequests = MaterialRequest::withCount('items')
            ->whereIn('status', $postedRequestStatuses)
            ->when($isPanitia, fn ($q) => $q->where(function ($sub) use ($user) {
                $sub->where('created_by', $user->id)
                    ->orWhere('requester_name', $user->name);
            }))
            ->latest('request_date')
            ->latest('id')
            ->take(5)
            ->get();

        $recentTransactions = collect()
            ->merge(Issue::with('activity')->withCount('items')->where('status', 'diposting')->latest('issue_date')->take(3)->get()->map(fn ($i) => [
                'date' => $i->issue_date,
                'jenis' => 'Pengambilan',
                'ket' => ($i->activity?->nama ?? $i->bagian ?? 'Pengambilan') . ' - diserahkan ke ' . $i->pihak_pertama_nama,
                'status' => $i->status,
                'url' => route('issues.show', ['code' => $i->code]),
            ]))
            ->merge(MaterialRequest::with('activity')->withCount('items')->whereIn('status', $postedRequestStatuses)->latest('request_date')->take(3)->get()->map(fn ($r) => [
                'date' => $r->request_date,
                'jenis' => 'Permintaan',
                'ket' => ($r->activity?->nama ?? $r->keperluan) . ' (' . $r->items_count . ' item, ' . $r->bagian . ')',
                'status' => $r->status,
                'url' => route('requests.show', ['code' => $r->code]),
            ]))
            ->merge(Receipt::with('supplier')->withCount('items')->where('status', 'diposting')->latest('receipt_date')->take(3)->get()->map(fn ($r) => [
                'date' => $r->receipt_date,
                'jenis' => 'Barang Masuk',
                'ket' => ($r->supplier?->nama ?? 'Penyedia') . ' - ' . ($r->pekerjaan ?? $r->code) . ' (' . $r->items_count . ' item)',
                'status' => $r->status,
                'url' => route('receipts.show', ['code' => $r->code]),
            ]))
            ->sortByDesc(fn ($row) => optional($row['date'])->timestamp ?? 0)
            ->take(6)
            ->values();

        $pendingRequests = MaterialRequest::with('activity')
            ->whereIn('status', $postedRequestStatuses)
            ->latest('request_date')
            ->latest('id')
            ->take(4)
            ->get();

        $missingDocs = Document::where('status', 'belum_tersedia')->take(5)->get();
        $activities = Activity::orderByDesc('id')->take(4)->get();

        $isPegawaiPortal = $user->isPegawai()
            && !$user->canAccessModule('receipts')
            && !$user->canAccessModule('issues')
            && !$user->canAccessModule('documents_reports')
            && !$user->canAccessModule('master')
            && !$user->canAccessModule('admin');

        if ($isPegawaiPortal) {
            $myTotalCount = MaterialRequest::query()
                ->whereIn('status', $postedRequestStatuses)
                ->where(fn ($sub) => $sub->where('created_by', $user->id)->orWhere('requester_name', $user->name))
                ->count();
            $myPendingCount = MaterialRequest::query()
                ->where(fn ($sub) => $sub->where('created_by', $user->id)->orWhere('requester_name', $user->name))
                ->whereIn('status', ['diajukan', 'diproses', 'sebagian'])
                ->count();
            $myDoneCount = MaterialRequest::query()
                ->where(fn ($sub) => $sub->where('created_by', $user->id)->orWhere('requester_name', $user->name))
                ->where('status', 'selesai')
                ->count();

            return view('pegawai.beranda.index', compact(
                'myRequests',
                'activities',
                'myTotalCount',
                'myPendingCount',
                'myDoneCount'
            ));
        }

        return view('admin-gudang.dasbor.index', compact(
            'periode',
            'since',
            'stats',
            'myRequests',
            'recentTransactions',
            'pendingRequests',
            'missingDocs',
            'activities'
        ));
    }
}
