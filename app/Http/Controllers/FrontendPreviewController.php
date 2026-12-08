<?php

namespace App\Http\Controllers;

use App\Support\ExcelReferenceData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class FrontendPreviewController extends Controller
{
    private function resolveRole(Request $request): string
    {
        $allowedRoles = ['super_admin', 'admin_gudang', 'panitia'];
        $requested = $request->query('role');

        if (in_array($requested, $allowedRoles, true)) {
            cookie()->queue('preview_role', $requested, 60 * 24);
            return $requested;
        }

        $fromCookie = $request->cookie('preview_role');

        return in_array($fromCookie, $allowedRoles, true) ? $fromCookie : 'super_admin';
    }

    private function render(Request $request, string $view, array $data = [])
    {
        $activeRole = $this->resolveRole($request);
        View::share('activeRole', $activeRole);

        return view($view, array_merge([
            'activeRole' => $activeRole,
            'excelSp' => ExcelReferenceData::spMetadata(),
        ], $data));
    }

    public function dashboard(Request $request)
    {
        $allowedPeriods = ['hari_ini', '7_hari', 'bulan_ini', 'tahun_ini'];
        $periode = in_array($request->query('periode'), $allowedPeriods, true)
            ? $request->query('periode')
            : 'bulan_ini';

        return $this->render($request, 'dashboard.index', [
            'periode' => $periode,
            'items' => ExcelReferenceData::items(),
            'employees' => ExcelReferenceData::employees(),
            'activities' => ExcelReferenceData::activities(),
        ]);
    }

    public function changePassword(Request $request)
    {
        return $this->render($request, 'auth.change-password');
    }

    // --- Master Data ---
    public function items(Request $request)
    {
        return $this->render($request, 'master.items.index', [
            'items' => ExcelReferenceData::items(),
            'units' => ExcelReferenceData::units(),
        ]);
    }

    public function categoriesUnits(Request $request)
    {
        return $this->render($request, 'master.categories-units.index', [
            'tab' => $request->query('tab', 'kategori'),
            'units' => ExcelReferenceData::units(),
        ]);
    }

    public function suppliers(Request $request)
    {
        return $this->render($request, 'master.suppliers.index', [
            'suppliers' => ExcelReferenceData::suppliers(),
        ]);
    }

    public function employees(Request $request)
    {
        return $this->render($request, 'master.employees.index', [
            'employees' => ExcelReferenceData::employees(),
        ]);
    }

    public function locations(Request $request)
    {
        return $this->render($request, 'master.locations.index');
    }

    public function activities(Request $request)
    {
        return $this->render($request, 'master.activities.index', [
            'activities' => ExcelReferenceData::activities(),
            'kajurs' => ExcelReferenceData::kajurs(),
        ]);
    }

    // --- Penerimaan Barang ---
    public function receiptsIndex(Request $request)
    {
        return $this->render($request, 'receipts.index');
    }

    public function receiptsCreate(Request $request)
    {
        return $this->render($request, 'receipts.create', [
            'items' => ExcelReferenceData::items(),
            'suppliers' => ExcelReferenceData::suppliers(),
            'warehouseStaff' => ExcelReferenceData::warehouseStaff(),
        ]);
    }

    public function receiptsShow(Request $request, string $code = 'RCV-2026-0024')
    {
        return $this->render($request, 'receipts.show', [
            'code' => $code,
            'items' => ExcelReferenceData::items(),
        ]);
    }

    // --- Kegiatan Pelatihan & Bahan ---
    public function trainingMaterialsIndex(Request $request)
    {
        return $this->render($request, 'training-materials.index', [
            'items' => ExcelReferenceData::items(),
            'activities' => ExcelReferenceData::activities(),
        ]);
    }

    public function trainingMaterialsActivityCard(Request $request, string $code = 'KEG-LSP-2026')
    {
        return $this->render($request, 'training-materials.card-activity', [
            'code' => $code,
            'items' => ExcelReferenceData::items(),
        ]);
    }

    public function trainingMaterialsItemCard(Request $request, string $code = 'BRG-ATK-001')
    {
        return $this->render($request, 'training-materials.card-item', [
            'code' => $code,
            'items' => ExcelReferenceData::items(),
        ]);
    }

    // --- Permintaan Barang ---
    public function requestsIndex(Request $request)
    {
        return $this->render($request, 'requests.index');
    }

    public function requestsCreate(Request $request)
    {
        return $this->render($request, 'requests.create', [
            'items' => ExcelReferenceData::items(),
            'activities' => ExcelReferenceData::activities(),
            'kajurs' => ExcelReferenceData::kajurs(),
        ]);
    }

    public function requestsShow(Request $request, string $code = 'REQ-2026-0038')
    {
        return $this->render($request, 'requests.show', [
            'code' => $code,
            'items' => ExcelReferenceData::items(),
        ]);
    }

    // --- Pengambilan Barang ---
    public function issuesIndex(Request $request)
    {
        return $this->render($request, 'issues.index');
    }

    public function issuesCreate(Request $request)
    {
        return $this->render($request, 'issues.create', [
            'requestCode' => $request->query('request', 'REQ-2026-0038'),
            'items' => ExcelReferenceData::items(),
            'warehouseStaff' => ExcelReferenceData::warehouseStaff(),
            'kajurs' => ExcelReferenceData::kajurs(),
        ]);
    }

    public function issuesShow(Request $request, string $code = 'ISS-2026-0031')
    {
        return $this->render($request, 'issues.show', [
            'code' => $code,
            'items' => ExcelReferenceData::items(),
        ]);
    }

    // --- Manajemen Stok ---
    public function stocksIndex(Request $request)
    {
        return $this->render($request, 'stocks.index', [
            'items' => ExcelReferenceData::items(),
        ]);
    }

    public function stocksCard(Request $request, string $code = 'BRG-ATK-001')
    {
        return $this->render($request, 'stocks.card', [
            'code' => $code,
            'items' => ExcelReferenceData::items(),
        ]);
    }

    // --- Dokumen & Checklist Administrasi ---
    public function documentsIndex(Request $request)
    {
        return $this->render($request, 'documents.index', [
            'documents' => ExcelReferenceData::checklistDocuments(),
        ]);
    }

    // --- Laporan ---
    public function reportsIndex(Request $request)
    {
        return $this->render($request, 'reports.index', [
            'kategori' => $request->query('kategori', 'stok'),
            'items' => ExcelReferenceData::items(),
        ]);
    }

    // --- Pengguna, Hak Akses & Audit Trail ---
    public function usersIndex(Request $request)
    {
        return $this->render($request, 'admin.users.index', [
            'tab' => $request->query('tab', 'pengguna'),
        ]);
    }

    public function auditLogsIndex(Request $request)
    {
        return $this->render($request, 'admin.audit-logs.index');
    }
}
