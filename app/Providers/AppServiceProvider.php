<?php

namespace App\Providers;

use App\Models\Document;
use App\Models\MaterialRequest;
use App\Support\ExcelReferenceData;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $user = Auth::user();
            $view->with('authUser', $user);
            $view->with('activeRole', $user?->role ?? 'admin_gudang');
            $view->with('excelSp', ExcelReferenceData::spMetadata());

            static $counts = null;
            if ($counts === null) {
                try {
                    $counts = [
                        'req' => Schema::hasTable('material_requests')
                            ? MaterialRequest::whereIn('status', ['diajukan', 'diproses', 'sebagian'])->count()
                            : 0,
                        'doc' => Schema::hasTable('documents')
                            ? Document::where('status', 'belum_tersedia')->count()
                            : 0,
                    ];
                } catch (\Throwable) {
                    $counts = ['req' => 0, 'doc' => 0];
                }
            }

            $view->with('sidebarOpenRequestsCount', $counts['req']);
            $view->with('sidebarPendingDocsCount', $counts['doc']);
        });
    }
}
