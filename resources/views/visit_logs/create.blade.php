@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl mx-auto">
    <h1 class="text-xl font-bold mb-4">Catat Kunjungan: {{ $well->well_name }} ({{ $well->report_date->format('d-m-Y') }})</h1>

    <form action="{{ route('visitlogs.store', $well->id) }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1">Nama Karyawan</label>
            <input type="text" name="employee_name" required class="w-full border px-3 py-2 rounded" value="{{ old('employee_name') }}">
            @error('employee_name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Catatan / Hasil Pemeriksaan</label>
            <textarea name="notes" rows="6" class="w-full border px-3 py-2 rounded">{{ old('notes') }}</textarea>
        </div>

        <div class="flex space-x-2">
            <button class="px-4 py-2 bg-green-600 text-white rounded">Simpan Kunjungan</button>
            <a href="{{ route('welldata.index', ['date' => $well->report_date->toDateString()]) }}" class="px-4 py-2 bg-gray-400 text-white rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
