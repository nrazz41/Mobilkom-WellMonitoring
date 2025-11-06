@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-xl font-semibold mb-4">
        {{ isset($laporan) ? 'Edit Laporan' : 'Tambah Laporan Baru' }}
    </h2>

    {{-- Form --}}
    @if(isset($laporan))
        <form action="{{ route('laporan.update', $laporan->id) }}" method="POST">
            @csrf
            @method('PUT')
    @else
        <form action="{{ route('laporan.store') }}" method="POST">
            @csrf
    @endif

        {{-- Report Date --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Tanggal Laporan</label>
            <input type="date" name="report_date" value="{{ old('report_date', $laporan->report_date ?? '') }}"
                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            @error('report_date')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>

        {{-- Well Name --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Nama Well</label>
            <input type="text" name="well_name" value="{{ old('well_name', $laporan->well_name ?? '') }}"
                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            @error('well_name')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>

        {{-- ID Well --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">ID Well</label>
            <input type="text" name="id_well" value="{{ old('id_well', $laporan->id_well ?? '') }}"
                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            @error('id_well')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>

        {{-- FOD --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">FOD</label>
            <input type="number" name="fod" value="{{ old('fod', $laporan->fod ?? '') }}"
                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            @error('fod')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>

        {{-- PmCOW --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">PmCOW</label>
            <select name="pmcow_id" class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Pilih PmCOW --</option>
                @foreach($pmcows as $pmcow)
                    <option value="{{ $pmcow->id }}"
                        {{ old('pmcow_id', $laporan->pmcow_id ?? '') == $pmcow->id ? 'selected' : '' }}>
                        {{ $pmcow->name }}
                    </option>
                @endforeach
            </select>
            <p class="text-gray-500 text-xs mt-1">Jika tidak ada, isi nama baru di bawah</p>
            <input type="text" name="pmcow_name" value="{{ old('pmcow_name') }}"
                placeholder="Isi nama baru jika belum ada"
                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        {{-- Remarks --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Remarks</label>
            <select name="remarks" class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Pilih Remarks --</option>
                @foreach($remarks as $remark)
                    <option value="{{ $remark->name }}"
                        {{ old('remarks', $laporan->remarks ?? '') == $remark->name ? 'selected' : '' }}>
                        {{ $remark->name }}
                    </option>
                @endforeach
            </select>
            <input type="text" name="remarks_new" value="{{ old('remarks_new') }}"
                placeholder="Isi remarks baru jika belum ada"
                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        {{-- Finding --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Finding</label>
            <select name="finding" class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Pilih Finding --</option>
                @foreach($findings as $finding)
                    <option value="{{ $finding->name }}"
                        {{ old('finding', $laporan->finding ?? '') == $finding->name ? 'selected' : '' }}>
                        {{ $finding->name }}
                    </option>
                @endforeach
            </select>
            <input type="text" name="finding_new" value="{{ old('finding_new') }}"
                placeholder="Isi finding baru jika belum ada"
                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        {{-- Action --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Action</label>
            <select name="action" class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Pilih Action --</option>
                @foreach($actions as $action)
                    <option value="{{ $action->name }}"
                        {{ old('action', $laporan->action ?? '') == $action->name ? 'selected' : '' }}>
                        {{ $action->name }}
                    </option>
                @endforeach
            </select>
            <input type="text" name="action_new" value="{{ old('action_new') }}"
                placeholder="Isi action baru jika belum ada"
                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        {{-- Result --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Result</label>
            <input type="text" name="result" value="{{ old('result', $laporan->result ?? '') }}"
                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        {{-- Note --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Note</label>
            <textarea name="note" rows="3"
                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('note', $laporan->note ?? '') }}</textarea>
        </div>

        {{-- Button --}}
        <div class="flex justify-end">
            <a href="{{ route('laporan.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded mr-2">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                {{ isset($laporan) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
@endsection
