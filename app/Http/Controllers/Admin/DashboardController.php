<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Services\PpdbStatisticsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(PpdbStatisticsService $statistics): View
    {
        $tahunAjaran = TahunAjaran::where('is_active', true)->first();

        return view('admin.admin.dashboard', [
            'stats' => $tahunAjaran ? $statistics->forYear($tahunAjaran) : null,
        ]);
    }
}