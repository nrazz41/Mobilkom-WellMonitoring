<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\WellData;
use Illuminate\Http\Request;
use App\Models\AssignmentDetail;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class WellDataController extends Controller
{
    public function __construct()
    {
        // Memastikan semua tanggal menggunakan Bahasa Indonesia
        Carbon::setLocale('id');
    }

    /**
     * Menampilkan laporan well dan rekomendasi kunjungan (index).
     */
    public function index(Request $request)
    {
        $clusterFilter = $request->get('cluster');
        $search = $request->get('search');
        $inputDate = $request->get('date');

        $MAX_HISTORY_DAYS = 10;

        // --- Tentukan Tanggal Dasar ---
        $latestDbDate = WellData::max('report_date');
        $date = $inputDate
            ? Carbon::parse($inputDate)->toDateString()
            : ($latestDbDate ? Carbon::parse($latestDbDate)->toDateString() : now()->toDateString());

        $displayDate = Carbon::parse($date)->isoFormat('dddd, D MMMM Y');

        // --- 1. Ambil Semua Data Unik Well (Master Data) ---
        // ... (Logika pengambilan $uniqueWells dan $wellCodes tetap sama) ...

        $wellQuery = WellData::select('well_name', 'well_code', 'area', 'cluster')
            ->distinct()
            ->orderBy('well_name');

        if ($search) {
            $wellQuery->where(function ($q) use ($search) {
                $q->where('well_name', 'like', '%' . $search . '%')
                    ->orWhere('well_code', 'like', '%' . $search . '%');
            });
        }

        if ($clusterFilter) {
            $wellQuery->where('cluster', $clusterFilter);
        }

        $uniqueWells = $wellQuery->get();
        $wellCodes = $uniqueWells->pluck('well_code');

        // --- 2. Ambil Data Historis dan Susun (untuk tampilan awal non-AJAX) ---
        // ... (Logika pengambilan $dateHeaders dan $wellReports tetap sama) ...

        $allDateHeaders = WellData::select('report_date')
            ->distinct()
            ->whereDate('report_date', '<=', $date)
            ->orderBy('report_date', 'desc')
            ->pluck('report_date');

        $dateHeaders = $allDateHeaders->take($MAX_HISTORY_DAYS)
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
            ->sort()
            ->values()
            ->toArray();

        $wellReports = [];
        $allWellData = WellData::whereIn('well_code', $wellCodes)
            ->whereIn(DB::raw('DATE(report_date)'), $dateHeaders)
            ->get()
            ->groupBy('well_code')
            ->map(function ($items) {
                return $items->keyBy(fn($item) => Carbon::parse($item->report_date)->format('Y-m-d'));
            });

        foreach ($uniqueWells as $well) {
            $data = [
                'well_name' => $well->well_name,
                'well_code' => $well->well_code,
                'area' => $well->area,
                'cluster' => $well->cluster,
                'history' => []
            ];

            $currentWellDataByDate = $allWellData->get($well->well_code) ?? collect();

            foreach ($dateHeaders as $d) {
                $record = $currentWellDataByDate->get($d);
                $data['history'][$d] = $record ? $record->availability : null;
            }

            // FILTER DI SINI UNTUK HISTORICAL DATA: Hanya tampilkan well yang pernah bad avail
            $hasLowAvailInHistory = collect($data['history'])->filter(fn($avail) => $avail !== null && $avail < 95.0)->isNotEmpty();
            if ($hasLowAvailInHistory) {
                $wellReports[] = $data;
            } else {
                // Jika tidak ada masalah historis, hanya tampilkan jika ada di $uniqueWells dan tidak difilter
                // Kita biarkan wellReports tetap seperti di atas, dan filter di AJAX/JS.
                // Jika Anda ingin memfilter wellReports hanya yang bermasalah di hari ini, gunakan logika di bawah.
            }
        }

        // RE-ASSIGN wellReports untuk memastikan hanya well yang ditampilkan di tabel historical (tab 3) 
        // adalah well yang unik (wellReports di atas sudah benar untuk logic di view).

        // --- 3. LOGIKA PEMISAHAN: Bad Availability vs Mati Total ---
        $yesterday = Carbon::parse($date)->subDay()->toDateString();
        $toVisit = []; // Bad Availability (Avail > 1.0% dan < 95%)
        $deadWells = []; // Mati Total (Avail <= 1.0% hari ini)

        // Ambil well yang sudah ditugaskan untuk tanggal ini
        $assignedWellCodes = AssignmentDetail::whereHas('report', function ($q) use ($date) {
            $q->whereDate('report_date', $date);
        })->pluck('well_code');

        $reportsToday = WellData::whereDate('report_date', $date)
            ->whereIn('well_code', $wellCodes)
            ->get()
            ->keyBy('well_code');

        $reportsYesterday = WellData::whereDate('report_date', $yesterday)
            ->whereIn('well_code', $wellCodes)
            ->get()
            ->keyBy('well_code');

        foreach ($uniqueWells as $well) {
            $todayData = $reportsToday->get($well->well_code);

            // Skip jika well sudah ditugaskan
            if ($assignedWellCodes->contains($well->well_code)) {
                continue;
            }

            // Skip jika tidak ada data hari ini
            if (!$todayData) {
                continue;
            }

            $todayAvail = $todayData->availability ?? 100.0;
            $prevData = $reportsYesterday->get($well->well_code);
            $prevAvail = $prevData ? $prevData->availability : 100.0;

            // === LOGIC STATUS FINAL ===
            $isDead = ($todayAvail <= 1.0) && ($prevAvail <= 1.0);
            $isLowAvailToday = $todayAvail < 95.0;

            $wellStatusData = [
                'well_data' => $todayData,
                'prev_availability' => $prevAvail,
                // Tambahkan flag untuk menentukan alasan well mati
                'is_dead_total' => $isDead,
                'is_recovering_or_old' => $todayAvail <= 1.0 && $prevAvail > 1.0
            ];

            // Pisahkan Well Berdasarkan Status:
            if ($todayAvail <= 1.0) {
                // Kategori Mati Total mencakup Dead Total dan Recovering/Old Issue (karena hari ini 0%)
                $deadWells[] = $wellStatusData;
            } elseif ($isLowAvailToday) {
                // Kategori Bad Availability ( > 1.0% dan < 95%)
                $toVisit[] = $wellStatusData;
            }
            // Well dengan Avail >= 95.0% di-skip
        }

        $clusters = WellData::select('cluster')
            ->distinct()
            ->whereNotNull('cluster')
            ->pluck('cluster');

        return view('well_data.index', compact(
            'wellReports',
            'date',
            'displayDate',
            'clusters',
            'toVisit',
            'deadWells', // Sekarang deadWells mencakup semua yang Avail <= 1.0%
            'dateHeaders',
            'search'
        ));
    }




    /**
     * Import CSV ke database (LOGIC TIDAK BERUBAH)
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('file')->getPathname();
        $delimiter = ',';
        $handle = fopen($file, 'r');

        if (!$handle) {
            return redirect()->route('welldata.index')->withErrors('Gagal membuka file CSV.');
        }

        DB::beginTransaction();
        try {
            // Logic deteksi delimiter: Coba koma, jika gagal, coba semicolon
            $tempRow = fgetcsv($handle, 0, ',');
            if ($tempRow && count($tempRow) < 4) {
                rewind($handle);
                $tempRow = fgetcsv($handle, 0, ';');
                if ($tempRow && count($tempRow) > 4) {
                    $delimiter = ';';
                }
            }
            rewind($handle);

            $header = fgetcsv($handle, 0, $delimiter);

            if (!$header || count($header) < 4) {
                throw new \Exception("Gagal membaca header atau file tidak memiliki kolom yang cukup.");
            }

            $dateColumns = array_slice($header, 4);

            while (($row = fgetcsv($handle, 0, $delimiter)) !== FALSE) {
                if (count($row) < 4)
                    continue;

                $wellName = $row[0];
                $wellCode = $row[1];
                $area = $row[2];
                $cluster = $row[3];

                foreach ($dateColumns as $i => $dateCol) {
                    $availability = isset($row[$i + 4]) ? trim($row[$i + 4]) : null;

                    if ($availability !== null && $availability !== '') {

                        // LOGIC PEMBERSHAN ANGKA FINAL:
                        $cleanedValue = $availability;

                        if (strpos($cleanedValue, ',') !== false) {
                            if (substr_count($cleanedValue, '.') > 0 && substr_count($cleanedValue, ',') == 1) {
                                $cleanedValue = str_replace('.', '', $cleanedValue);
                                $cleanedValue = str_replace(',', '.', $cleanedValue);
                            } else {
                                $cleanedValue = str_replace(',', '.', $cleanedValue);
                            }
                        }

                        $availability = (float) $cleanedValue;

                        try {
                            $rawDateCol = trim($dateCol);
                            $dateDbFormat = Carbon::parse($rawDateCol)->toDateString();
                        } catch (\Exception $e) {
                            try {
                                $dateDbFormat = Carbon::createFromFormat('d/m/Y', $rawDateCol)->toDateString();
                            } catch (\Exception $e) {
                                $dateDbFormat = Carbon::createFromFormat('d-m-Y', $rawDateCol)->toDateString();
                            }
                        }

                        WellData::updateOrCreate(
                            [
                                'well_code' => $wellCode,
                                'report_date' => $dateDbFormat
                            ],
                            [
                                'well_name' => $wellName,
                                'area' => $area,
                                'cluster' => $cluster,
                                'availability' => $availability,
                            ]
                        );
                    }
                }
            }

            DB::commit();
            fclose($handle);

            return redirect()->route('welldata.index')
                ->with('success', 'Import CSV selesai. Data historis telah diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            fclose($handle);
            return redirect()->route('welldata.index')
                ->withErrors('Import CSV gagal: ' . $e->getMessage());
        }
    }
    public function deleteDate(Request $request)
    {
        $request->validate([
            'delete_date' => 'required|date'
        ]);

        $dateToDelete = Carbon::parse($request->delete_date)->toDateString();

        // Cek apakah ada laporan penugasan aktif untuk tanggal ini (untuk mencegah penghapusan data yang sedang digunakan)
        $hasActiveAssignment = AssignmentDetail::whereHas('report', function ($q) use ($dateToDelete) {
            $q->whereDate('report_date', $dateToDelete)
                ->where('status', '!=', 'Completed');
        })->exists();

        if ($hasActiveAssignment) {
            return redirect()->back()->withErrors("Tidak dapat menghapus data tanggal {$dateToDelete}. Masih ada laporan penugasan yang aktif.");
        }

        DB::beginTransaction();
        try {
            // Hapus detail penugasan yang sudah selesai (agar laporan terkait bisa dihapus atau diabaikan)
            AssignmentDetail::whereHas('report', function ($q) use ($dateToDelete) {
                $q->whereDate('report_date', $dateToDelete)
                    ->where('status', 'Completed'); // Hanya hapus detail dari laporan yang selesai
            })->delete();

            // Hapus data availability
            $count = WellData::whereDate('report_date', $dateToDelete)->delete();

            DB::commit();

            return redirect()->route('welldata.index')
                ->with('success', "Berhasil menghapus {$count} data WellData untuk tanggal {$dateToDelete}.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors('Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Menangani permintaan AJAX untuk filter data historis (AJAX).
     */
    public function getHistoricalAjax(Request $request)
    {
        $clusterFilter = $request->get('cluster');
        $search = $request->get('search');
        $dateStart = $request->get('date_start');
        $dateEnd = $request->get('date_end');
        $activeDate = $request->get('active_date');

        // --- 1. Ambil Semua Data Unik Well (Master Data) ---
        $wellQuery = WellData::select('well_name', 'well_code', 'area', 'cluster')->distinct()->orderBy('well_name');
        if ($search) {
            $wellQuery->where(fn($q) => $q->where('well_name', 'like', '%' . $search . '%')->orWhere('well_code', 'like', '%' . $search . '%'));
        }
        if ($clusterFilter) {
            $wellQuery->where('cluster', $clusterFilter);
        }
        $uniqueWells = $wellQuery->get();
        $wellCodes = $uniqueWells->pluck('well_code');

        // --- 2. Logika Penentuan Tanggal Header (Fleksibel) ---
        $allDateHeadersQuery = WellData::select('report_date')->distinct();

        $hasDateRangeFilter = ($dateStart && $dateEnd);

        if ($hasDateRangeFilter) {
            // Jika rentang dipilih: Filter DB berdasarkan rentang
            $dateStartFormatted = Carbon::parse($dateStart)->toDateString();
            $dateEndFormatted = Carbon::parse($dateEnd)->toDateString();
            $allDateHeadersQuery->whereDate('report_date', '>=', $dateStartFormatted)
                ->whereDate('report_date', '<=', $dateEndFormatted);
        } elseif ($activeDate) {
            // Jika TIDAK ada rentang, gunakan Tanggal Aktif Utama sebagai filter tunggal
            $activeDateFormatted = Carbon::parse($activeDate)->toDateString();
            $allDateHeadersQuery->whereDate('report_date', $activeDateFormatted);
        }

        $dateHeaders = $allDateHeadersQuery->orderBy('report_date', 'asc')
            ->pluck('report_date')
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();

        // Jika tidak ada data tanggal setelah filter, kirim array kosong
        if (empty($dateHeaders)) {
            return response()->json(['wellReports' => [], 'dateHeaders' => [], 'reportDateDisplay' => 'N/A', 'totalReports' => 0]);
        }

        // --- 3. Ambil Data Availability untuk Rentang yang Ditetapkan ---
        $wellReports = [];
        $allWellData = WellData::whereIn('well_code', $wellCodes)
            ->whereIn(DB::raw('DATE(report_date)'), $dateHeaders)
            ->get()
            ->groupBy('well_code')
            ->map(fn($items) => $items->keyBy(fn($item) => Carbon::parse($item->report_date)->format('Y-m-d')));

        // --- 4. FILTER: Hanya ambil well dengan BAD AVAILABILITY pada tanggal aktif ---
        $activeDateForFilter = $activeDate ? Carbon::parse($activeDate)->toDateString() : end($dateHeaders);

        foreach ($uniqueWells as $well) {
            $currentWellDataByDate = $allWellData->get($well->well_code) ?? collect();
            $todayData = $currentWellDataByDate->get($activeDateForFilter);

            // Perubahan: Hapus filter 95% di sini. Biarkan Historical AJAX menampilkan semua data.
            // Filtering di AJAX menyebabkan data historis hanya muncul jika hari ini sedang bermasalah.
            // Historical Tab seharusnya menunjukkan semua well yang di-filter oleh filter general.
            // Kecuali Anda memang ingin historical data hanya menampilkan well yang bad avail di TANGGAL TERTENTU.

            // Saya asumsikan Anda ingin Historical Tab menampilkan *semua* well yang ter-filter, 
            // tanpa mempedulikan availability-nya HARI INI (activeDateForFilter), 
            // asalkan dia memiliki data historis dalam range.

            // Revert filter untuk Historical Tab:
            if (!$todayData) {
                // Skip jika tidak ada data di tanggal aktif untuk well ini
                continue;
            }

            $data = [
                'well_name' => $well->well_name,
                'well_code' => $well->well_code,
                'area' => $well->area,
                'cluster' => $well->cluster,
                'history' => []
            ];

            foreach ($dateHeaders as $d) {
                $record = $currentWellDataByDate->get($d);
                $data['history'][$d] = $record ? $record->availability : null;
            }

            $wellReports[] = $data;
        }

        $latestDisplayDate = end($dateHeaders);

        return response()->json([
            'wellReports' => $wellReports,
            'dateHeaders' => $dateHeaders,
            'reportDateDisplay' => Carbon::parse($latestDisplayDate)->isoFormat('dddd, D MMMM Y'),
            'totalReports' => count($wellReports),
        ]);
    }


    public function history(Request $request)
    {
        Carbon::setLocale('id');

        // Menggunakan 'search_term' sebagai variabel yang lebih generik
        $searchTerm = $request->get('well_code');
        $dateFilter = $request->get('date_filter');

        $log = [];
        $wellName = null;

        // 1. Dapatkan daftar Well yang pernah bermasalah (untuk tampilan default)
        $problematicWellsQuery = WellData::select('well_code', 'well_name', 'cluster')
            ->selectRaw('MAX(report_date) as last_issue_date')
            ->where('availability', '<', 95.0)
            ->groupBy('well_code', 'well_name', 'cluster')
            ->orderBy('well_code');

        // 🚨 REVISI LOGIC: Jika searchTerm ada, filter Well Bermasalah berdasarkan 3 kolom
        if ($searchTerm) {
            $problematicWellsQuery->where(function ($q) use ($searchTerm) {
                $q->where('well_code', 'like', '%' . $searchTerm . '%')
                    ->orWhere('cluster', 'like', '%' . $searchTerm . '%')
                    ->orWhere('well_name', 'like', '%' . $searchTerm . '%');
            });
        }

        $problematicWells = $problematicWellsQuery->get();

        // Ambil Well Code yang paling relevan dari hasil pencarian (jika pencarian dilakukan)
        // Jika user mencari spesifik RTU ID (misal: 3000), maka kita fokus pada Well tersebut.
        $wellCode = null;
        if ($searchTerm) {
            $firstMatch = $problematicWells->firstWhere('well_code', $searchTerm)
                ?? $problematicWells->first(); // Ambil match pertama jika tidak ada match persis

            $wellCode = $firstMatch ? $firstMatch->well_code : null;
        }

        if ($wellCode) {
            // Tampilan detail log (hanya jika Well Code dicari)
            $firstRecord = WellData::where('well_code', $wellCode)->first();
            $wellName = $firstRecord ? $firstRecord->well_name : "Well Code: $wellCode";

            // ... (Logika pengambilan data WellDataHistoryQuery dan AssignmentHistoryQuery tetap sama) ...

            if ($firstRecord) {
                // Ambil semua data Availability historis
                $wellDataHistoryQuery = WellData::where('well_code', $wellCode);

                // Ambil semua Assignment Details terkait
                $assignmentHistoryQuery = AssignmentDetail::where('well_code', $wellCode)
                    ->with('report');

                // 🚨 LOGIC FILTER TANGGAL BERDASARKAN INPUT USER DI HALAMAN HISTORY
                if ($dateFilter) {
                    $dateDbFormat = Carbon::parse($dateFilter)->toDateString();
                    $wellDataHistoryQuery->whereDate('report_date', $dateDbFormat);
                    $assignmentHistoryQuery->whereHas('report', function ($q) use ($dateDbFormat) {
                        $q->whereDate('report_date', $dateDbFormat);
                    });
                }

                $wellDataHistory = $wellDataHistoryQuery->orderBy('report_date', 'asc')->get();
                $assignmentHistory = $assignmentHistoryQuery->orderBy('created_at', 'asc')->get();


                // Kelompokkan assignments berdasarkan tanggal report
                $assignmentByDate = $assignmentHistory->groupBy(function ($item) {
                    return $item->report->report_date->toDateString();
                });

                // Gabungkan data Availability dan Assignment Detail
                $tempLog = [];
                foreach ($wellDataHistory as $data) {
                    $dateKey = $data->report_date->toDateString();

                    $entry = [
                        'date' => $data->report_date,
                        'availability' => $data->availability,
                        'status' => $data->availability < 95.0 ? 'RENDAH' : 'NORMAL',
                        'assignments' => $assignmentByDate->get($dateKey) ?? collect(),
                    ];

                    $tempLog[] = $entry;
                }

                // FILTER: HANYA SIMPAN ENTRI YANG MEMILIKI ASSIGNMENT
                $log = collect($tempLog)
                    ->filter(fn($entry) => $entry['assignments']->isNotEmpty())
                    ->sortBy('date')
                    ->values()
                    ->all();
            }
        }

        // Perubahan: Mengirimkan searchTerm kembali ke view
        return view('well_data.history', compact('log', 'searchTerm', 'wellCode', 'wellName', 'problematicWells', 'dateFilter'));
    }

}