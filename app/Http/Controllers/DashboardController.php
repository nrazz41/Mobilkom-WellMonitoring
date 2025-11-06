<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WellData;
use App\Models\AssignmentReport;
use App\Models\AssignmentDetail; 
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        // Memastikan semua tanggal menggunakan Bahasa Indonesia
        Carbon::setLocale('id');
    }
    
    public function index()
    {
        // --- 1. Ambil Data Kunci & Tanggal/Waktu Terkini ---
        $latestDate = WellData::max('report_date');
        $latestDateString = $latestDate ? Carbon::parse($latestDate)->toDateString() : now()->toDateString();
        
        // TANGGAL DATA TERAKHIR (Statik, dari DB - Menunjukkan data yang sedang dihitung)
        $displayDate = $latestDate 
            ? Carbon::parse($latestDate)->isoFormat('dddd, D MMMM Y') 
            : Carbon::now()->isoFormat('dddd, D MMMM Y'); // Fallback jika DB kosong

        // --- 2. KPI Utama ---
        $totalWells = WellData::distinct('well_code')->count();

        // Data Hari Terbaru
        $latestDataForLowCount = WellData::whereDate('report_date', $latestDateString); 
        $lowAvailWellsCount = $latestDataForLowCount->where('availability', '<', 95.0)->count();

        $activeReportsCount = AssignmentReport::whereIn('status', ['Draft', 'In Progress'])->count();

        // --- 3. Data Chart (Top Clusters Low Availability) ---
        $clusterLowAvail = WellData::select('cluster', DB::raw('COUNT(well_code) as total_low'))
            ->whereDate('report_date', $latestDateString)
            ->where('availability', '<', 95.0)
            ->groupBy('cluster')
            ->orderByDesc('total_low')
            ->get();
            
        // --- 4. Aktivitas Terbaru ---
        $recentReports = AssignmentReport::withCount('assignments')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // --- 5. Top Common Remarks ---
        $topRemarks = AssignmentDetail::select('remarks', DB::raw('COUNT(*) as count'))
            ->whereNotNull('remarks')
            ->where('remarks', '!=', '')
            ->groupBy('remarks')
            ->orderByDesc('count')
            ->take(5)
            ->get();
        
        return view('dashboard.index', compact(
            'displayDate', 
            'totalWells',
            'lowAvailWellsCount',
            'activeReportsCount',
            'clusterLowAvail', 
            'recentReports',
            'topRemarks'
        ));
    }
}