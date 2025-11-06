<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssignmentReport;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ExportController extends Controller
{
    public function export(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        $reports = AssignmentReport::with('details')
            ->whereBetween('report_date', [$start, $end])
            ->orderBy('report_date')
            ->orderBy('cluster_lead')
            ->get();

        if ($reports->isEmpty()) {
            return back()->with('error', 'Tidak ada data pada rentang tanggal tersebut.');
        }

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        $groupedByDate = $reports->groupBy('report_date');

        foreach ($groupedByDate as $date => $reportsPerDate) {
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle(date('Y-m-d', strtotime($date)));

            $row = 1;

            // === Judul Tengah ===
            $sheet->mergeCells("A{$row}:I{$row}");
            $sheet->setCellValue("A{$row}", "Assignment Report - " . date('d F Y', strtotime($date)));
            $sheet->getStyle("A{$row}")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 20,
                    'color' => ['argb' => 'FF1F4E78']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(35);
            $row += 2;

            foreach ($reportsPerDate as $report) {
                // Info PMCOW
                $sheet->setCellValue("A{$row}", 'Nama PMCOW:');
                $sheet->setCellValue("B{$row}", $report->cluster_lead);
                $sheet->setCellValue("C{$row}", 'Vehicle Code:');
                $sheet->setCellValue("D{$row}", $report->vehicle_code);
                $row += 2;

                // Header Kolom
                $headers = [
                    'No', 'Well Name', 'ID', 'FOD', 'Remarks', 'Finding', 'Action', 'Result', 'Note'
                ];

                $col = 'A';
                foreach ($headers as $header) {
                    $sheet->setCellValue("{$col}{$row}", $header);
                    $col++;
                }

                // Style Header
                $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FF4F81BD']
                    ]
                ]);
                $sheet->getRowDimension($row)->setRowHeight(25);
                $row++;

                // === Isi Data ===
                $no = 1;
                $isAlternate = false;
                foreach ($report->details as $detail) {
                    $fillColor = $isAlternate ? 'FFF2F2F2' : 'FFFFFFFF';

                    $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['argb' => $fillColor]
                        ]
                    ]);

                    // Ambil angka saja dari kolom FOD (misal: "FOD3" -> "3")
                    $fodNumber = preg_replace('/[^0-9]/', '', $detail->fod);

                    // Isi sel
                    $sheet->setCellValue("A{$row}", $no++);
                    $sheet->setCellValue("B{$row}", $detail->well_name);
                    $sheet->setCellValue("C{$row}", $detail->well_code);
                    $sheet->setCellValue("D{$row}", $fodNumber);
                    $sheet->setCellValue("E{$row}", $detail->remarks);
                    $sheet->setCellValue("F{$row}", $detail->finding);
                    $sheet->setCellValue("G{$row}", $detail->action);
                    $sheet->setCellValue("H{$row}", $detail->result);
                    $sheet->setCellValue("I{$row}", $detail->note);

                    $isAlternate = !$isAlternate;
                    $row++;
                }

                $row += 2;
            }

            // Auto width + wrap text
            foreach (range('A', 'I') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            $sheet->getStyle("A1:I{$row}")->getAlignment()->setWrapText(true);
        }

        // Simpan & Download
        $fileName = 'Assignment_Report_' . $start . '_to_' . $end . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $filePath = storage_path("app/public/{$fileName}");
        $writer->save($filePath);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}
