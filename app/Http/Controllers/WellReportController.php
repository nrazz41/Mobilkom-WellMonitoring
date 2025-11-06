<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class WellReportController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $reports = [];
        $toVisit = [];

        $filePath = storage_path('app/wellreports.csv');

        if (file_exists($filePath)) {
            $lines = array_map('str_getcsv', file($filePath));

            if (count($lines) > 1) {
                $header = array_map('trim', array_shift($lines));

                foreach ($lines as $row) {
                    if (count($row) < count($header)) continue;

                    $data = array_combine($header, $row);

                    $wellName = $data['WELL_NAME'] ?? $data['well_name'] ?? null;
                    $wellId   = $data['ID'] ?? $data['id'] ?? null;

                    // Cari kolom tanggal otomatis
                    $dateCol = $data['DATE'] ?? $data['date'] ?? $data['Tanggal'] ?? null;

                    if (!$dateCol) {
                        // coba cek apakah ada header berbentuk tanggal
                        foreach ($data as $key => $val) {
                            if ($this->isDateHeader($key)) {
                                $dateCol = $key;
                                $availability = $val;
                                break;
                            }
                        }
                    } else {
                        // Kalau ada kolom availability standar
                        $availability = $data['FOD'] ?? $data['AVAILABILITY'] ?? $data['availability'] ?? 0;
                    }

                    if ($wellName && $dateCol) {
                        $reportDate = $this->normalizeDate($dateCol);

                        $reports[] = [
                            'well_name'    => $wellName,
                            'well_id'      => $wellId,
                            'report_date'  => $reportDate,
                            'availability' => (float) $availability,
                        ];
                    }
                }
            }
        }

        // Tentukan well yang harus dikunjungi
        foreach ($reports as $report) {
            if ($report['report_date'] === $date && $report['availability'] < 95) {
                // Cari report sebelumnya (hari -1)
                $prevDate = Carbon::parse($date)->subDay()->toDateString();
                $prev = collect($reports)->first(function ($r) use ($report, $prevDate) {
                    return $r['well_name'] === $report['well_name'] && $r['report_date'] === $prevDate;
                });

                if ($prev && $prev['availability'] > 0) {
                    $toVisit[] = $report;
                }
            }
        }

        return view('well_data.index', compact('reports', 'toVisit', 'date'));
    }

    private function isDateHeader($header)
    {
        // Cek apakah header berbentuk tanggal (misal 22/09/2025 atau 2025-09-22)
        return preg_match('/\d{2}\/\d{2}\/\d{4}/', $header) ||
               preg_match('/\d{4}-\d{2}-\d{2}/', $header);
    }

    private function normalizeDate($dateStr)
    {
        try {
            return Carbon::parse($dateStr)->toDateString();
        } catch (\Exception $e) {
            return now()->toDateString();
        }
    }
}
