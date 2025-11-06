<?php

namespace App\Http\Controllers;

use App\Models\VisitLog;
use App\Models\WellData;
use Illuminate\Http\Request;

class VisitLogController extends Controller
{
    public function create($wellDataId)
    {
        $well = WellData::findOrFail($wellDataId);
        return view('visit_logs.create', compact('well'));
    }

    public function store(Request $request, $wellDataId)
    {
        $request->validate([
            'employee_name' => 'required|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $well = WellData::findOrFail($wellDataId);

        VisitLog::create([
            'well_data_id' => $well->id,
            'employee_name' => $request->employee_name,
            'notes' => $request->notes,
        ]);

        return redirect()->route('welldata.index', ['date' => $well->report_date->toDateString()])
            ->with('success', 'Kunjungan berhasil dicatat.');
    }
}
