<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Pmcow;
use App\Models\Finding;
use App\Models\WellData;
use App\Models\Remark;
use App\Models\VehicleCode;
use App\Models\ActionItem;
use App\Models\Result;
use App\Models\FodCode;
use Illuminate\Http\Request;
use App\Models\AssignmentDetail;
use App\Models\AssignmentReport;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::now()->toDateString();

        $start_date_param = $request->get('start_date');
        $end_date_param = $request->get('end_date');

        $isFiltering = $start_date_param && $end_date_param;

        $inputStart = $today;
        $inputEnd = $today;

        if ($isFiltering) {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            $currentStart = Carbon::parse($start_date_param)->startOfDay();
            $currentEnd = Carbon::parse($end_date_param)->endOfDay();

            $inputStart = $start_date_param;
            $inputEnd = $end_date_param;

        } else {
            $currentStart = AssignmentReport::min('report_date');
            $currentEnd = Carbon::now()->endOfDay();

            if (!$currentStart) {
                $currentStart = Carbon::now();
            }
        }

        $query = AssignmentReport::withCount('assignments');

        if ($isFiltering) {
            $query->whereBetween('report_date', [$currentStart, $currentEnd]);
        }

        $reports = $query->orderBy('report_date', 'desc')
            ->paginate(15)
            ->withQueryString();

            // 🚨 START LOGIKA BARU: HITUNG STATISTIK PER PMCOW 
    
    // Ambil semua Laporan ID dalam periode filter
    $filteredReportIds = $reports->pluck('id')->toArray();

    // Ambil semua Assignment Detail yang relevan
    $allDetails = AssignmentDetail::whereIn('report_id', $filteredReportIds)
        ->join('assignment_reports', 'assignment_details.report_id', '=', 'assignment_reports.id')
        ->select('cluster_lead', 'is_visited')
        ->get();
        
    $pmcowStats = $allDetails
        ->groupBy('cluster_lead')
        ->map(function ($detailsByPmcow) {
            $totalWells = $detailsByPmcow->count();
            $visitedWells = $detailsByPmcow->where('is_visited', true)->count();
            
            // Hitung Persentase
            $percentage = ($totalWells > 0) ? round(($visitedWells / $totalWells) * 100, 1) : 0;

            return [
                'total_well' => $totalWells,
                'visited_well' => $visitedWells,
                'percentage' => $percentage,
            ];
        })
        ->sortByDesc('percentage')
        ->toArray();

    // 🚨 AKHIR LOGIKA BARU

        return view('assignment.index', compact('reports', 'currentStart', 'currentEnd', 'inputStart', 'inputEnd', 'today', 'isFiltering', 'pmcowStats'));
    }

    private function getAssignedWellCodes($reportDate)
    {
        return AssignmentDetail::whereHas('report', function ($query) use ($reportDate) {
            $query->whereDate('report_date', $reportDate);
        })->pluck('well_code')->toArray();
    }

    public function quickAddWell(Request $request, AssignmentReport $report)
    {
        $request->validate([
            'well_name' => 'required|string|max:255',
            'well_code' => 'required|string|max:255',
            'cluster' => 'nullable|string|max:100',
            'fod' => 'required|string|max:50',
        ]);

        $isAlreadyInReport = $report->assignments()
            ->where('well_code', $request->well_code)
            ->exists();

        if ($isAlreadyInReport) {
            return response()->json([
                'success' => false,
                'message' => 'Well dengan RTU ID ini sudah ada dalam laporan.'
            ], 422);
        }

        DB::beginTransaction();
        try {
            $detail = AssignmentDetail::create([
                'report_id' => $report->id,
                'well_code' => $request->well_code,
                'well_name' => $request->well_name,
                'cluster' => $request->cluster ?: 'MANUAL',
                'fod' => $request->fod,
                'availability_today' => 100.00,
                'previous_availability' => 100.00,
                'is_manual' => true,
            ]);

            $totalWells = $report->assignments()->count();
            $visitedWells = $report->assignments()->where('is_visited', true)->count();

            if ($totalWells > 0 && $totalWells == $visitedWells) {
                $report->update(['status' => 'Completed']);
            } else {
                $report->update(['status' => 'In Progress']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Well berhasil ditambahkan ke laporan.',
                'detail' => $detail
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan well: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getInitialWellList($reportDate)
    {
        $assignedWellCodes = $this->getAssignedWellCodes($reportDate);
        $allUniqueWells = WellData::select('well_code', 'well_name', 'cluster', 'area')
            ->whereNotIn('well_code', $assignedWellCodes)
            ->distinct('well_code')
            ->get();
        $finalWellList = [];

        if (!$allUniqueWells->isEmpty()) {
            $wellCodes = $allUniqueWells->pluck('well_code');
            $yesterday = \Carbon\Carbon::parse($reportDate)->subDay()->toDateString();

            $reportsToday = WellData::whereDate('report_date', $reportDate)->whereIn('well_code', $wellCodes)->get()->keyBy('well_code');
            $reportsYesterday = WellData::whereDate('report_date', $yesterday)->whereIn('well_code', $wellCodes)->get()->keyBy('well_code');

            foreach ($allUniqueWells as $well) {
                $todayData = $reportsToday->get($well->well_code);
                $prevData = $reportsYesterday->get($well->well_code);

                if ($todayData) {
                    $todayAvail = $todayData->availability ?? 0.0;
                    $prevAvail = $prevData->availability ?? 100.00;
                    $isDead = ($todayAvail <= 1.0) && ($prevAvail <= 1.0);
                    $isRecoveringOrOldIssue = ($todayAvail <= 1.0) && ($prevAvail > 1.0);
                    $isUrgent = false;

                    if ($todayAvail < 95.0) {
                        if (!$isDead && !$isRecoveringOrOldIssue) {
                            $isUrgent = true;
                        }
                    }

                    if ($isUrgent) {
                        $finalWellList[] = [
                            'well_data' => $well,
                            'availability_today' => $todayAvail,
                            'prev_availability' => $prevAvail,
                            'is_critical' => $isUrgent,
                            'is_dead' => $isDead,
                        ];
                    }
                }
            }
        }
        return $finalWellList;
    }

    // AssignmentController.php

    public function create(Request $request)
    {
        $reportDate = $request->get('date', now()->format('Y-m-d'));
        $displayDate = \Carbon\Carbon::parse($reportDate)->translatedFormat('d F Y');
        $pmcows = Pmcow::orderBy('name')->pluck('name')->toArray();
        $vehicleCodes = VehicleCode::orderBy('code')->pluck('code')->toArray();
        $finalWellList = $this->getInitialWellList($reportDate);
        $clusterPrefixes = collect(WellData::distinct()->pluck('cluster'))->filter()->map(fn($c) => substr($c, 0, 3))->unique()->sort()->values()->toArray();
        $manualWells = Session::get("manual_wells_{$reportDate}", []);
        $assignedWellCodes = $this->getAssignedWellCodes($reportDate);

        // <<< PERBAIKAN: Ambil data FOD Codes
        $fodCodes = FodCode::orderBy('name')->pluck('name')->toArray();
        // >>>

        return view('assignment.create', compact(
            'pmcows',
            'vehicleCodes',
            'reportDate',
            'displayDate',
            'finalWellList',
            'clusterPrefixes',
            'manualWells',
            'assignedWellCodes',
            'fodCodes' // <<< Tambahkan variabel ini di compact
        ));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cluster_lead' => 'required|string|max:255',
            'vehicle_code' => 'required|string|max:255',
            'report_date' => 'required|date',
            'wells_to_assign' => 'required|array|min:1',
            'wells_to_assign.*' => 'required|json',
        ]);

        DB::beginTransaction();
        try {
            Pmcow::firstOrCreate(['name' => $validated['cluster_lead']]);
            VehicleCode::firstOrCreate(['code' => $validated['vehicle_code']]);

            $report = AssignmentReport::create([
                'report_date' => $validated['report_date'],
                'cluster_lead' => $validated['cluster_lead'],
                'vehicle_code' => $validated['vehicle_code'],
                'status' => 'In Progress',
            ]);

            $wellsData = array_map('json_decode', $validated['wells_to_assign']);
            $detailsToInsert = [];

            foreach ($wellsData as $well) {
                $isManual = ($well->source ?? 'auto') === 'manual';
                $detailsToInsert[] = [
                    'report_id' => $report->id,
                    'well_code' => $well->well_code,
                    'well_name' => $well->well_name,
                    'cluster' => $well->cluster ?? ($isManual ? 'AD-HOC' : 'N/A'),
                    'fod' => $well->area ?? ($isManual ? 'AD-HOC' : 'N/A'),
                    'availability_today' => $well->availability_today ?? ($isManual ? 100.00 : 0.00),
                    'previous_availability' => $well->previous_availability ?? ($isManual ? 100.00 : 0.00),
                    'is_manual' => $isManual,
                    'is_visited' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            AssignmentDetail::insert($detailsToInsert);
            Session::forget("manual_wells_{$validated['report_date']}");

            DB::commit();

            return redirect()->route('assignment.index')->with('success', 'Penugasan berhasil dibuat untuk ' . count($wellsData) . ' well.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menyimpan penugasan: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors('Gagal menyimpan penugasan: ' . $e->getMessage());
        }
    }

    // ... (method addManualWell, removeManualWell, addWells, storeWells, clearManualWells tetap sama)

    public function show(AssignmentReport $report)
    {
        $report->load('assignments');
        return view('assignment.show', compact('report'));
    }

    public function addManualWell(Request $request)
    {
        $request->validate([
            'report_date' => 'required|date',
            'well_name' => 'required|string|max:255',
            'well_code' => 'required|string|max:255',
            'cluster' => 'nullable|string|max:100',
            'fod' => 'required|string|max:50',
        ]);

        $reportDate = $request->report_date;

        $isAlreadyAssigned = AssignmentDetail::whereHas('report', function ($query) use ($reportDate) {
            $query->whereDate('report_date', $reportDate);
        })->where('well_code', $request->well_code)->exists();

        if ($isAlreadyAssigned) {
            return response()->json([
                'success' => false,
                'message' => 'RTU ID sudah ditugaskan pada tanggal ini.'
            ], 422);
        }

        $sessionKey = 'manual_wells_' . $reportDate;
        $manualWells = session($sessionKey, []);

        $existingWell = collect($manualWells)->first(function ($well) use ($request) {
            return $well['well_code'] === $request->well_code;
        });

        if ($existingWell) {
            return response()->json([
                'success' => false,
                'message' => 'RTU ID sudah ada di daftar penugasan.'
            ], 422);
        }

        $newWell = [
            'well_name' => $request->well_name,
            'well_code' => $request->well_code,
            'cluster' => $request->cluster ?: 'MANUAL',
            'fod' => $request->fod,
            'area' => $request->fod,
            'availability_today' => 100.00,
            'previous_availability' => 100.00,
            'source' => 'manual',
            'is_critical' => true,
            'is_dead' => false,
            'is_manual' => true,
            'timestamp' => now()->timestamp
        ];

        $manualWells[] = $newWell;
        session([$sessionKey => $manualWells]);

        return response()->json([
            'success' => true,
            'message' => 'Well Ad-Hoc berhasil ditambahkan.',
            'well' => $newWell
        ]);
    }

    public function removeManualWell(Request $request)
    {
        $request->validate([
            'report_date' => 'required|date',
            'well_code' => 'required|string',
        ]);

        $reportDate = $request->report_date;
        $sessionKey = 'manual_wells_' . $reportDate;
        $wellCode = $request->well_code;

        $manualWells = session($sessionKey, []);
        $manualWells = array_filter($manualWells, function ($well) use ($wellCode) {
            return $well['well_code'] !== $wellCode;
        });

        session([$sessionKey => array_values($manualWells)]);

        return response()->json([
            'success' => true,
            'message' => 'Well Ad-Hoc berhasil dihapus.'
        ]);
    }

    // app/Http/Controllers/AssignmentController.php

    public function addWells(AssignmentReport $report)
    {
        $reportDate = $report->report_date->toDateString();
        $displayDate = $report->report_date->isoFormat('dddd, D MMMM Y');

        $assignedWellCodes = $report->assignments->pluck('well_code')->toArray();
        $allUniqueWells = WellData::select('well_code', 'well_name', 'cluster', 'area')
            ->whereNotIn('well_code', $assignedWellCodes)
            ->distinct('well_code')
            ->get();

        // Pastikan $finalWellList DIIINISIALISASI di sini, walau mungkin kosong
        $finalWellList = []; // <<< INI PENTING

        $availableWellCount = 0;

        if (!$allUniqueWells->isEmpty()) {
            $wellCodes = $allUniqueWells->pluck('well_code');
            $yesterday = Carbon::parse($reportDate)->subDay()->toDateString();

            $reportsToday = WellData::whereDate('report_date', $reportDate)
                ->whereIn('well_code', $wellCodes)
                ->get()
                ->keyBy('well_code');

            $reportsYesterday = WellData::whereDate('report_date', $yesterday)
                ->whereIn('well_code', $wellCodes)
                ->get()
                ->keyBy('well_code');

            foreach ($allUniqueWells as $well) {
                $todayData = $reportsToday->get($well->well_code);
                $prevData = $reportsYesterday->get($well->well_code);

                if ($todayData) {
                    // ... (logic penentuan isUrgent dan pengisian $finalWellList)
                    $todayAvail = $todayData->availability ?? 0.0;
                    $prevAvail = $prevData->availability ?? 100.00;
                    $isDead = ($todayAvail <= 1.0) && ($prevAvail <= 1.0);
                    $isRecoveringOrOldIssue = ($todayAvail <= 1.0) && ($prevAvail > 1.0);
                    $isUrgent = false;

                    if ($todayAvail < 95.0) {
                        if (!$isDead && !$isRecoveringOrOldIssue) {
                            $isUrgent = true;
                        }
                    }

                    if ($isUrgent) {
                        $finalWellList[] = [
                            'well_data' => $well,
                            'availability_today' => $todayAvail,
                            'prev_availability' => $prevAvail,
                            'is_assigned' => false,
                            'is_critical' => $isUrgent,
                            'is_dead' => $isDead,
                        ];
                        $availableWellCount++;
                    }
                }
            }
        }

        $manualWells = session('manual_wells_' . $reportDate, []);
        $manualWells = array_filter($manualWells, function ($manualWell) use ($assignedWellCodes) {
            return !in_array($manualWell['well_code'], $assignedWellCodes);
        });
        $fodCodes = \App\Models\FodCode::orderBy('name')->pluck('name')->toArray();
        $availableWellCount += count($manualWells);

        $clusterPrefixes = collect(WellData::distinct()->pluck('cluster'))
            ->filter()
            ->map(fn($c) => substr($c, 0, 3))
            ->unique()
            ->sort()
            ->values();

        // Pastikan semua variabel yang digunakan dalam view disertakan di compact
        return view('assignment.add-wells', compact(
            'report',
            'finalWellList', // <<< Dipastikan ada
            'reportDate',
            'displayDate',
            'clusterPrefixes',
            'availableWellCount',
            'manualWells',
            'assignedWellCodes',
            'fodCodes' // <<< Tambahkan variabel ini di compact 
            // Jika Anda memuat $fodCodes, pastikan juga disertakan di sini!
        ));
    }

    public function storeWells(Request $request, AssignmentReport $report)
    {
        $request->validate([
            'wells_to_assign' => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            $details = [];
            foreach ($request->wells_to_assign as $wellJson) {
                $well = json_decode($wellJson, true);

                $isAlreadyInReport = $report->assignments()
                    ->where('well_code', $well['well_code'])
                    ->exists();

                if ($isAlreadyInReport) {
                    continue;
                }

                $isManual = ($well['source'] ?? 'auto') === 'manual';

                $details[] = [
                    'report_id' => $report->id,
                    'well_code' => $well['well_code'],
                    'well_name' => $well['well_name'],
                    'cluster' => $well['cluster'] ?? ($isManual ? 'MANUAL' : 'N/A'),
                    'fod' => $well['fod'] ?? ($well['area'] ?? ($isManual ? 'AD-HOC' : 'N/A')),
                    'availability_today' => $well['availability_today'] ?? ($isManual ? 100.00 : 0.00),
                    'previous_availability' => $well['previous_availability'] ?? ($isManual ? 100.00 : 0.00),
                    'is_manual' => $isManual,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($details)) {
                AssignmentDetail::insert($details);
            }

            $totalWells = $report->assignments()->count();
            $visitedWells = $report->assignments()->where('is_visited', true)->count();

            if ($totalWells > 0 && $totalWells == $visitedWells) {
                $report->update(['status' => 'Completed']);
            } else {
                $report->update(['status' => 'In Progress']);
            }

            $sessionKey = 'manual_wells_' . $report->report_date->toDateString();
            session()->forget($sessionKey);

            DB::commit();

            return redirect()->route('assignment.show', $report->id)
                ->with('success', 'Berhasil menambahkan ' . count($details) . ' well ke laporan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->withErrors('Gagal menambahkan well: ' . $e->getMessage());
        }
    }

    public function clearManualWells(Request $request)
    {
        $request->validate([
            'report_date' => 'required|date',
        ]);

        $reportDate = $request->report_date;
        $sessionKey = 'manual_wells_' . $reportDate;

        session()->forget($sessionKey);

        return response()->json(['success' => true]);
    }

    public function storePmcow(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:pmcows,name|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Nama PMCOW wajib diisi dan harus unik.'], 422);
        }

        Pmcow::create(['name' => $request->name]);

        return response()->json(['success' => true, 'message' => 'PMCOW berhasil disimpan.']);
    }

    public function deletePmcow(Request $request)
    {
        $pmcowName = $request->input('name');
        $deleted = Pmcow::where('name', $pmcowName)->delete();

        if ($deleted) {
            return response()->json(['success' => true, 'message' => 'PMCOW berhasil dihapus.']);
        }

        return response()->json(['success' => false, 'message' => 'PMCOW tidak ditemukan.'], 404);
    }

    public function storeVehicleCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:vehicle_codes,code|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Vehicle Code wajib diisi dan harus unik.'], 422);
        }

        VehicleCode::create(['code' => $request->code]);

        return response()->json(['success' => true, 'message' => 'Vehicle Code berhasil disimpan.']);
    }

    public function deleteVehicleCode(Request $request)
    {
        $vehicleCode = $request->input('code');
        $deleted = VehicleCode::where('code', $vehicleCode)->delete();

        if ($deleted) {
            return response()->json(['success' => true, 'message' => 'Vehicle Code berhasil dihapus.']);
        }

        return response()->json(['success' => false, 'message' => 'Vehicle Code tidak ditemukan.'], 404);
    }



    public function edit(AssignmentReport $report)
    {
        $report->load('assignments');

        try {
            $remarksFromDB = Remark::orderBy('value')->get();
            $findingFromDB = Finding::orderBy('value')->get();
            $actionFromDB = ActionItem::orderBy('value')->get();
            $resultFromDB = Result::orderBy('value')->get();

            $remarksList = $this->formatDBData($remarksFromDB);
            $findingList = $this->formatDBData($findingFromDB);
            $actionList = $this->formatDBData($actionFromDB);
            $resultList = $this->formatDBData($resultFromDB);

        } catch (\Exception $e) {
            Log::error("Error loading master data in edit(): " . $e->getMessage());
            $remarksList = [];
            $findingList = [];
            $actionList = [];
            $resultList = [];
        }

        $pmcows = Pmcow::orderBy('name')->pluck('name')->toArray();
        $vehicleCodes = VehicleCode::orderBy('code')->pluck('code')->toArray();

        $masterData = compact('remarksList', 'findingList', 'actionList', 'resultList', 'pmcows', 'vehicleCodes');

        return view('assignment.edit', compact('report') + $masterData);
    }

    private function formatDefaultData(array $data, $isCustom = false)
    {
        return array_map(function ($item) use ($isCustom) {
            return [
                'value' => $item,
                'is_custom' => $isCustom,
                'id' => null
            ];
        }, $data);
    }

    private function formatDBData($data)
    {
        return $data->map(function ($item) {
            return [
                'value' => $item->value,
                'is_custom' => $item->is_custom,
                'id' => $item->id
            ];
        })->toArray();
    }

    public function update(Request $request, AssignmentReport $report)
{
    $request->validate([
        'cluster_lead' => 'required|string|max:255',
        'vehicle_code' => 'required|string|max:20',
        'details' => 'required|array',
        'details.*.id' => 'required|exists:assignment_details,id',
        'details.*.remarks_input' => 'nullable|array',
        'details.*.remarks_input.*' => 'nullable|string|max:255',
        'details.*.finding_input' => 'nullable|array',
        'details.*.finding_input.*' => 'nullable|string|max:255',
        'details.*.action_input' => 'nullable|array',
        'details.*.action_input.*' => 'nullable|string',
        'details.*.result_input' => 'nullable|string|max:255',
        'details.*.note_input' => 'nullable|string',
        'details.*.is_visited' => 'nullable|boolean',
    ]);

    DB::beginTransaction();
    try {
        // 1. Update data utama report
        $report->update([
            'cluster_lead' => $request->cluster_lead,
            'vehicle_code' => $request->vehicle_code
        ]);

        // 2. Update detail assignment
        foreach ($request->details as $detailData) {
            $detail = AssignmentDetail::findOrFail($detailData['id']);

            // Process multiple selections (join with | separator)
            $remarks = !empty($detailData['remarks_input']) 
                ? implode('|', array_filter(array_map('trim', $detailData['remarks_input'])))
                : null;
                
            $finding = !empty($detailData['finding_input']) 
                ? implode('|', array_filter(array_map('trim', $detailData['finding_input'])))
                : null;
                
            $action = !empty($detailData['action_input']) 
                ? implode('|', array_filter(array_map('trim', $detailData['action_input'])))
                : null;

            $updateData = [
                'remarks' => $remarks,
                'finding' => $finding,
                'action' => $action,
                'result' => trim($detailData['result_input'] ?? '') ?: null,
                'note' => trim($detailData['note_input'] ?? '') ?: null,
                'is_visited' => $detailData['is_visited'] ?? false,
            ];

            $detail->update($updateData);
        }

        // 3. Update status laporan
        $totalWells = $report->assignments()->count();
        $visitedWells = $report->assignments()->where('is_visited', true)->count();

        if ($totalWells > 0 && $totalWells == $visitedWells) {
            $report->update(['status' => 'Completed']);
        } else {
            $report->update(['status' => 'In Progress']);
        }

        DB::commit();

        return redirect()->route('assignment.show', $report->id)
            ->with('success', 'Laporan berhasil diperbarui dengan data lapangan.');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('DB Transaction Failed during Assignment Update: ' . $e->getMessage());
        return redirect()->back()->withErrors('Gagal menyimpan perubahan: ' . $e->getMessage());
    }
}

    private function getMasterTable($type)
    {
        return match ($type) {
            'remarks' => 'remarks',
            'finding' => 'findings',
            'action' => 'action_items',
            'result' => 'results',
            default => throw new \Exception("Invalid master data type: $type"),
        };
    }

    protected function getValueForDB($data, $key)
    {
        $value = $data[$key] ?? '';
        $trimmedValue = trim($value);
        return $trimmedValue === '' ? null : $trimmedValue;
    }



    public function addMasterData(Request $request)
    {
        $request->validate([
            'type' => 'required|in:remarks,finding,action,result',
            'value' => 'required|string|max:255',
        ]);

        $tableName = $this->getMasterTable($request->type);

        try {
            $existing = DB::table($tableName)->where('value', $request->value)->first();
            if ($existing) {
                return response()->json(['success' => false, 'message' => 'Data sudah ada.'], 409);
            }

            $id = DB::table($tableName)->insertGetId([
                'value' => $request->value,
                'is_custom' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil ditambahkan ke database',
                'data' => [
                    'id' => $id,
                    'value' => $request->value,
                    'is_custom' => true
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error adding master data: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menambahkan data: ' . $e->getMessage()], 500);
        }
    }

    public function deleteMasterData(Request $request, $id)
    {
        try {
            $masterData = \App\Models\MasterData::findOrFail($id);

            if (!$masterData->is_custom) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus data default sistem'
                ], 403);
            }

            $masterData->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting master data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteManualData(Request $request, $id)
    {
        $request->validate(['type' => 'required|in:remarks,finding,action,result']);
        $tableName = $this->getMasterTable($request->type);

        try {
            $data = DB::table($tableName)->where('id', $id)->first();

            if (!$data) {
                return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
            }

            if (!$data->is_custom) {
                return response()->json(['success' => false, 'message' => 'Tidak dapat menghapus data default sistem'], 403);
            }

            DB::table($tableName)->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data manual berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting manual data: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
        }
    }

    public function export(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ], [
            'start_date.required' => 'Tanggal Awal harus diisi.',
            'end_date.required' => 'Tanggal Akhir harus diisi.',
            'end_date.after_or_equal' => 'Tanggal Akhir tidak boleh mendahului Tanggal Awal.',
        ]);

        $start = Carbon::parse($request->start_date)->startOfDay();
        $end = Carbon::parse($request->end_date)->endOfDay();

        $reports = AssignmentReport::with('assignments')
            ->whereBetween('report_date', [$start, $end])
            ->orderBy('report_date', 'asc')
            ->orderBy('cluster_lead', 'asc')
            ->get();

        if ($reports->isEmpty()) {
            return back()->withErrors('Tidak ada data laporan yang ditemukan dalam rentang tanggal tersebut.');
        }

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        $groupedByDate = $reports->groupBy(fn($report) => $report->report_date->toDateString());
        $sheetIndex = 0;

        $columns = [
            'No',
            'Well Name',
            'ID',
            'FOD',
            'Remarks',
            'Finding',
            'Action',
            'Result',
            'Note'
        ];

        foreach ($groupedByDate as $dateString => $reportsPerDate) {
            $sheet = $spreadsheet->createSheet($sheetIndex);
            $sheet->setTitle(date('d M Y', strtotime($dateString)));

            $row = 1;

            $sheet->mergeCells("A{$row}:I{$row}");
            $sheet->setCellValue("A{$row}", "ASSIGNMENT REPORT - " . date('d F Y', strtotime($dateString)));
            $sheet->getStyle("A{$row}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
            $row += 2;

            foreach ($reportsPerDate as $report) {
                $sheet->setCellValue("A{$row}", 'Pelaksana:');
                $sheet->setCellValue("B{$row}", $report->cluster_lead);
                $sheet->setCellValue("C{$row}", 'Vehicle:');
                $sheet->setCellValue("D{$row}", $report->vehicle_code);
                $row++;

                $sheet->setCellValue("A{$row}", 'Status:');
                $sheet->setCellValue("B{$row}", $report->status);
                $row += 2;

                $headerRow = $row;
                $col = 'A';
                foreach ($columns as $header) {
                    $sheet->setCellValue("{$col}{$headerRow}", $header);
                    $col++;
                }

                $sheet->getStyle("A{$headerRow}:I{$headerRow}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER
                    ],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FF1F4E78']
                    ]
                ]);

                $sheet->getRowDimension($headerRow)->setRowHeight(25);
                $row++;

                $no = 1;
                foreach ($report->assignments as $detail) {
                    $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                    ]);

                    $sheet->setCellValue("A{$row}", $no++);
                    $sheet->setCellValue("B{$row}", $detail->well_name);
                    $sheet->setCellValue("C{$row}", $detail->well_code);

                    $fodNumeric = preg_replace('/[^0-9]/', '', $detail->fod ?? '');
                    $sheet->setCellValue("D{$row}", $fodNumeric);

                    $sheet->setCellValue("E{$row}", $detail->remarks);
                    $sheet->setCellValue("F{$row}", $detail->finding);
                    $sheet->setCellValue("G{$row}", $detail->action);
                    $sheet->setCellValue("H{$row}", $detail->result);
                    $sheet->setCellValue("I{$row}", $detail->note);

                    $row++;
                }

                $row += 2;
            }

            foreach (range('A', 'I') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $sheetIndex++;
        }

        $fileName = 'Assignment_Report_' . Carbon::parse($request->start_date)->format('Ymd') . '_to_' . Carbon::parse($request->end_date)->format('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function exportComprehensive(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ], [
            'start_date.required' => 'Tanggal Awal harus diisi.',
            'end_date.required' => 'Tanggal Akhir harus diisi.',
            'end_date.after_or_equal' => 'Tanggal Akhir tidak boleh mendahului Tanggal Awal.',
        ]);

        $start = Carbon::parse($request->start_date)->startOfDay();
        $end = Carbon::parse($request->end_date)->endOfDay();

        $reports = AssignmentReport::with('assignments')
            ->whereBetween('report_date', [$start, $end])
            ->orderBy('report_date', 'asc')
            ->orderBy('cluster_lead', 'asc')
            ->get();

        if ($reports->isEmpty()) {
            return back()->withErrors('Tidak ada data laporan yang ditemukan dalam rentang tanggal tersebut.');
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('REKAP LAPORAN PENUGASAN');

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF1F4E78']
            ]
        ];

        $subHeaderStyle = [
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF2E75B6']
            ]
        ];

        $sheet->mergeCells('A1:L1');
        $sheet->setCellValue('A1', 'REKAP LAPORAN PENUGASAN LAPANGAN');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 16],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $sheet->mergeCells('A2:L2');
        $sheet->setCellValue('A2', 'Periode: ' . $start->isoFormat('D MMMM Y') . ' - ' . $end->isoFormat('D MMMM Y'));
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['bold' => true, 'size' => 12],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $currentRow = 4;

        $headers = [
            'No',
            'Tanggal Tugas',
            'Pelaksana (PMCOW)',
            'Kode Kendaraan',
            'Nama Well',
            'RTU ID',
            'Cluster',
            'FOD',
            'Remarks',
            'Finding',
            'Action',
            'Result',
            'Note',
            'Status Kunjungan'
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue("{$col}{$currentRow}", $header);
            $col++;
        }
        $sheet->getStyle("A{$currentRow}:N{$currentRow}")->applyFromArray($headerStyle);
        $sheet->getRowDimension($currentRow)->setRowHeight(25);

        $currentRow++;
        $no = 1;

        foreach ($reports as $report) {
            foreach ($report->assignments as $detail) {
                $sheet->setCellValue("A{$currentRow}", $no++);
                $sheet->setCellValue("B{$currentRow}", $report->report_date->isoFormat('D MMM Y'));
                $sheet->setCellValue("C{$currentRow}", $report->cluster_lead);
                $sheet->setCellValue("D{$currentRow}", $report->vehicle_code);
                $sheet->setCellValue("E{$currentRow}", $detail->well_name);
                $sheet->setCellValue("F{$currentRow}", $detail->well_code);
                $sheet->setCellValue("G{$currentRow}", $detail->cluster);

                $fodNumeric = preg_replace('/[^0-9]/', '', $detail->fod ?? '');
                $sheet->setCellValue("H{$currentRow}", $fodNumeric);

                $sheet->setCellValue("I{$currentRow}", $detail->remarks);
                $sheet->setCellValue("J{$currentRow}", $detail->finding);
                $sheet->setCellValue("K{$currentRow}", $detail->action);
                $sheet->setCellValue("L{$currentRow}", $detail->result);
                $sheet->setCellValue("M{$currentRow}", $detail->note);
                $sheet->setCellValue("N{$currentRow}", $detail->is_visited ? 'Dikunjungi' : 'Belum Dikunjungi');

                $sheet->getStyle("A{$currentRow}:N{$currentRow}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_TOP,
                        'wrapText' => true
                    ]
                ]);

                $currentRow++;
            }
        }

        foreach (range('A', 'N') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(25);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->getColumnDimension('J')->setWidth(25);
        $sheet->getColumnDimension('K')->setWidth(25);
        $sheet->getColumnDimension('L')->setWidth(15);
        $sheet->getColumnDimension('M')->setWidth(30);

        $fileName = 'Rekap_Penugasan_' . $start->format('Ymd') . '_to_' . $end->format('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    // app/Http/Controllers/AssignmentController.php

    public function destroyDetail($detailId)
    {
        $detail = AssignmentDetail::find($detailId);

        if (!$detail) {
            return back()->with('error', 'Detail Well tidak ditemukan.');
        }

        $report = $detail->report;
        $reportId = $report->id; // Ambil ID Report sebelum transaksi
        $wellName = $detail->well_name;

        DB::beginTransaction();
        try {
            // ... (Logic penghapusan detail) ...
            $detail->delete();
            // ... (Logic update status Completed/In Progress/Empty) ...

            DB::commit();

            // 🎯 FIX: Kirim $reportId ke route assignment.show
            return redirect()->route('assignment.show', $reportId)
                ->with('success', "Well {$wellName} berhasil dihapus dari laporan penugasan.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('DB Transaction Failed during Assignment Detail Deletion: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghapus well: ' . $e->getMessage());
        }
    }

    /**
     * METHOD UNTUK MENGHAPUS LAPORAN UTAMA (harus dipanggil secara eksplisit)
     */
    public function destroyReport(Request $request, AssignmentReport $report)
    {
        DB::beginTransaction();
        try {
            $reportId = $report->id;
            $reportDate = $report->report_date->isoFormat('D MMMM Y');

            // Hapus semua detail terlebih dahulu
            $report->assignments()->delete();
            // Hapus laporan utama
            $report->delete();

            DB::commit();

            return redirect()->route('assignment.index')
                ->with('success', "Laporan Penugasan #{$reportId} untuk tanggal {$reportDate} berhasil dihapus.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('DB Transaction Failed during Assignment Report Deletion: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghapus laporan penugasan: ' . $e->getMessage());
        }
    }

    public function storeFodCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:fod_codes,name|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Nama FOD wajib diisi dan harus unik.'], 422);
        }

        // Simpan ke tabel FOD Codes
        FodCode::create(['name' => $request->name]);

        // Mengambil semua FOD code baru untuk update dropdown di frontend
        $newFodCodes = FodCode::orderBy('name')->pluck('name')->toArray();

        return response()->json([
            'success' => true,
            'message' => 'FOD Code berhasil disimpan.',
            'fod_codes' => $newFodCodes // Kirim daftar FOD baru
        ]);
    }

    public function deleteFodCode(Request $request)
    {
        $fodName = $request->input('name');

        // Hapus dari tabel FOD Codes
        $deleted = FodCode::where('name', $fodName)->delete();

        if ($deleted) {
            // Mengambil semua FOD code baru
            $newFodCodes = FodCode::orderBy('name')->pluck('name')->toArray();

            return response()->json([
                'success' => true,
                'message' => 'FOD Code berhasil dihapus.',
                'fod_codes' => $newFodCodes // Kirim daftar FOD baru
            ]);
        }

        return response()->json(['success' => false, 'message' => 'FOD Code tidak ditemukan.'], 404);
    }

}