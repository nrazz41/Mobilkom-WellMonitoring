@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-6 lg:p-10 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-2xl rounded-xl border border-gray-100 p-8 lg:p-10">

            {{-- Header Section --}}
            <header class="mb-8 border-b-2 border-gray-200 pb-4">
                <h1 class="text-3xl font-extrabold text-gray-900 flex items-center">
                    <svg class="w-7 h-7 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    Edit Laporan Lapangan #{{ $report->id }}
                </h1>
                <p class="text-md text-gray-600 mt-2">
                    Tanggal Tugas: <span
                        class="font-bold text-indigo-700">{{ $report->report_date->isoFormat('D MMMM Y') }}</span>
                </p>
            </header>

            {{-- Notifications --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg border-l-4 border-red-500 shadow-sm">
                    <span class="font-bold">Gagal Menyimpan:</span> {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg border-l-4 border-green-500 shadow-sm">
                    <span class="font-bold">Sukses:</span> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg border-l-4 border-red-500 shadow-sm">
                    <span class="font-bold">Error:</span> {{ session('error') }}
                </div>
            @endif

            {{-- FORM UPDATE LAPORAN --}}
            <form method="POST" action="{{ route('assignment.update', $report->id) }}" class="space-y-8"
                id="assignmentForm">
                @csrf
                @method('PUT')

                {{-- 1. Detail Penugasan Editable --}}
                <div class="p-6 bg-gray-50 rounded-xl shadow-inner border border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5 5 0 019.288 0M12 10a3 3 0 100-6 3 3 0 000 6zm-7 9a3 3 0 116 0H5zm14 0a3 3 0 11-6 0h6z">
                            </path>
                        </svg>
                        Informasi Pelaksana
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="cluster_lead" class="block text-sm font-semibold text-gray-700 mb-1">PMCOW</label>
                            <input type="text" name="cluster_lead" id="cluster_lead"
                                value="{{ old('cluster_lead', $report->cluster_lead) }}" required list="pmcows-list"
                                class="mt-1 block w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">

                            <datalist id="pmcows-list">
                                @foreach ($pmcows as $pmcow)
                                    <option value="{{ $pmcow }}">
                                @endforeach
                            </datalist>

                            <button type="button" onclick="showMasterModal('pmcow')"
                                class="mt-2 w-full text-xs text-indigo-600 hover:text-indigo-800 font-semibold text-left flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Kelola Daftar PMCOW
                            </button>
                        </div>
                        <div>
                            <label for="vehicle_code" class="block text-sm font-semibold text-gray-700 mb-1">Vehicle
                                Code</label>
                            <input type="text" name="vehicle_code" id="vehicle_code"
                                value="{{ old('vehicle_code', $report->vehicle_code) }}" required list="vehicle-codes-list"
                                class="mt-1 block w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">

                            <datalist id="vehicle-codes-list">
                                @foreach ($vehicleCodes as $code)
                                    <option value="{{ $code }}">
                                @endforeach
                            </datalist>

                            <button type="button" onclick="showMasterModal('vehicle-code')"
                                class="mt-2 w-full text-xs text-indigo-600 hover:text-indigo-800 font-semibold text-left flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Kelola Daftar Vehicle Code
                            </button>
                        </div>
                        <div class="border-l-4 border-yellow-600 pl-4 bg-yellow-50 rounded-lg p-3">
                            <label class="block text-sm font-semibold text-gray-700">Status Laporan Saat Ini</label>
                            <p class="text-3xl font-extrabold text-yellow-800 mt-1">{{ $report->status }}</p>
                            <p class="text-xs text-yellow-600 mt-1">
                                {{ $report->assignments->where('is_visited', true)->count() }} /
                                {{ $report->assignments->count() }} well dikunjungi
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 2. Tabel Input Lapangan --}}
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2m-9 0V3h4m-4 2l-.422 1.055M15 5h2m-2 0l.422 1.055M10 16h4m-2-4v4">
                            </path>
                        </svg>
                        Temuan & Tindak Lanjut Well
                    </h2>
                    {{-- TOMBOL KELOLA MASTER DATA --}}
                    <div class="flex space-x-3">
                        <button type="button" onclick="showMasterModal('master-data')"
                            class="px-4 py-2 bg-indigo-500 text-white text-sm font-semibold rounded-lg shadow-md hover:bg-indigo-600 transition duration-150 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Kelola Master Dropdown
                        </button>
                        <button type="button" id="clearAllDropdowns"
                            class="px-4 py-2 bg-red-500 text-white text-sm font-semibold rounded-lg shadow-md hover:bg-red-600 transition duration-150 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                            Hapus Semua Input
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto shadow-xl rounded-lg border border-gray-200 bg-white">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-800 sticky top-0 shadow-md z-10">
                            <tr>
                                <th class="px-3 py-3 text-left text-xs font-bold text-white uppercase w-[120px]">WELL
                                    (AVAIL. %)</th>
                                <th class="px-3 py-3 text-left text-xs font-bold text-white uppercase w-[200px]">REMARKS
                                </th>
                                <th class="px-3 py-3 text-left text-xs font-bold text-white uppercase w-[200px]">FINDING
                                </th>
                                <th class="px-3 py-3 text-left text-xs font-bold text-white uppercase w-[250px]">ACTION
                                </th>
                                <th class="px-3 py-3 text-left text-xs font-bold text-white uppercase w-[160px]">RESULT /
                                    NOTE</th>
                                <th class="px-3 py-3 text-center text-xs font-bold text-white uppercase w-[80px]">VISITED
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100" id="wells-table-body">
                            @foreach ($report->assignments as $index => $detail)
                                @php
                                    // Helper function untuk multiple selection
                                    $getSelectedValues = function ($value) {
                                        if (empty($value)) {
                                            return [];
                                        }
                                        if (is_string($value)) {
                                            return array_filter(array_map('trim', explode('|', $value)));
                                        }
                                        return $value;
                                    };

                                    $selectedRemarks = $getSelectedValues(
                                        old("details.{$index}.remarks_input", $detail->remarks),
                                    );
                                    $selectedFinding = $getSelectedValues(
                                        old("details.{$index}.finding_input", $detail->finding),
                                    );
                                    $selectedAction = $getSelectedValues(
                                        old("details.{$index}.action_input", $detail->action),
                                    );

                                    // Result tetap single selection
                                    $selectedResult = old("details.{$index}.result_input", $detail->result);
                                @endphp

                                <tr class="{{ $detail->is_visited ? 'bg-green-50/50 hover:bg-green-100' : 'hover:bg-gray-50' }} transition-colors duration-200"
                                    id="row-{{ $index }}">
                                    <input type="hidden" name="details[{{ $index }}][id]"
                                        value="{{ $detail->id }}">

                                    {{-- Well Info --}}
                                    <td class="px-3 py-3 font-semibold text-gray-900">
                                        <div class="flex flex-col">
                                            <span class="text-sm">{{ $detail->well_name }}</span>
                                            <span
                                                class="{{ $detail->availability_today < 95 ? 'text-red-600' : 'text-green-600' }} text-xs font-bold mt-1">
                                                ({{ number_format($detail->availability_today, 2) }}%)
                                            </span>
                                            @if ($detail->is_manual)
                                                <span class="text-xs text-blue-600 font-medium mt-1">(Manual)</span>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- REMARKS Multiple Select --}}
                                    <td class="px-3 py-2 input-cell">
                                        <div class="multiple-select-container">
                                            <select name="details[{{ $index }}][remarks_input][]" multiple
                                                class="multiple-select w-full border border-gray-300 rounded-md text-sm p-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                                                data-placeholder="Pilih remarks...">
                                                <option value="">-- Pilih Remarks --</option>
                                                @foreach ($remarksList as $remark)
                                                    <option value="{{ $remark['value'] }}"
                                                        {{ in_array($remark['value'], $selectedRemarks) ? 'selected' : '' }}>
                                                        {{ $remark['value'] }}
                                                        @if ($remark['is_custom'])
                                                            <span class="text-red-600 text-xs">**(Manual)**</span>
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </td>

                                    {{-- FINDING Multiple Select --}}
                                    <td class="px-3 py-2 input-cell">
                                        <div class="multiple-select-container">
                                            <select name="details[{{ $index }}][finding_input][]" multiple
                                                class="multiple-select w-full border border-gray-300 rounded-md text-sm p-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                                                data-placeholder="Pilih finding...">
                                                <option value="">-- Pilih Finding --</option>
                                                @foreach ($findingList as $finding)
                                                    <option value="{{ $finding['value'] }}"
                                                        {{ in_array($finding['value'], $selectedFinding) ? 'selected' : '' }}>
                                                        {{ $finding['value'] }}
                                                        @if ($finding['is_custom'])
                                                            <span class="text-red-600 text-xs">**(Manual)**</span>
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </td>

                                    {{-- ACTION Multiple Select --}}
                                    <td class="px-3 py-2 input-cell">
                                        <div class="multiple-select-container">
                                            <select name="details[{{ $index }}][action_input][]" multiple
                                                class="multiple-select w-full border border-gray-300 rounded-md text-sm p-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                                                data-placeholder="Pilih action...">
                                                <option value="">-- Pilih Action --</option>
                                                @foreach ($actionList as $action)
                                                    <option value="{{ $action['value'] }}"
                                                        {{ in_array($action['value'], $selectedAction) ? 'selected' : '' }}>
                                                        {{ $action['value'] }}
                                                        @if ($action['is_custom'])
                                                            <span class="text-red-600 text-xs">**(Manual)**</span>
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </td>

                                    {{-- RESULT Single Select + NOTE Input --}}
                                    <td class="px-3 py-2 input-cell">
                                        {{-- Result Single Dropdown --}}
                                        <select name="details[{{ $index }}][result_input]"
                                            class="w-full border border-gray-300 rounded-md text-sm p-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm mb-2">
                                            <option value="">-- Pilih Result --</option>
                                            @foreach ($resultList as $result)
                                                <option value="{{ $result['value'] }}"
                                                    {{ $selectedResult == $result['value'] ? 'selected' : '' }}>
                                                    {{ $result['value'] }}
                                                    @if ($result['is_custom'])
                                                        <span class="text-red-600 text-xs">**(Manual)**</span>
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>

                                        {{-- Text input for NOTE --}}
                                        <input type="text" name="details[{{ $index }}][note_input]"
                                            value="{{ old("details.{$index}.note_input", $detail->note) }}"
                                            class="w-full border border-gray-300 rounded-md text-xs p-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                                            placeholder="Catatan tambahan...">
                                    </td>

                                    {{-- VISITED (Checkbox) --}}
                                    <td class="text-center px-3 py-2">
                                        <label class="flex justify-center items-center h-full cursor-pointer">
                                            <input type="checkbox" name="details[{{ $index }}][is_visited]"
                                                value="1" @checked(old("details.{$index}.is_visited", $detail->is_visited))
                                                class="rounded text-green-600 focus:ring-green-500 h-5 w-5 border-gray-300 visited-checkbox"
                                                data-well="{{ $detail->well_name }}">
                                        </label>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Sticky Footer/Submit Buttons --}}
                <div
                    class="mt-8 flex justify-between items-center p-4 bg-gray-100 rounded-lg shadow-inner border-t border-gray-200">
                    <div class="flex space-x-3">
                        <a href="{{ route('assignment.show', $report->id) }}"
                            class="px-6 py-3 bg-gray-500 text-white font-bold rounded-lg shadow-md hover:bg-gray-600 transition duration-150 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali
                        </a>
                        <a href="{{ route('assignment.add-wells', $report->id) }}"
                            class="px-6 py-3 bg-green-500 text-white font-bold rounded-lg shadow-md hover:bg-green-600 transition duration-150 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Tambah Well
                        </a>
                    </div>
                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white font-bold text-lg rounded-lg shadow-xl hover:bg-indigo-700 transition duration-150 transform hover:scale-[1.02] flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Simpan Perubahan Lapangan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Include modals yang sama seperti sebelumnya --}}

    {{-- MODAL PENGELOLAAN MASTER DATA (REMARKS, FINDING, ACTION, RESULT) --}}
    @php
        $masterOptions = [
            'remarks' => ['title' => 'Remarks', 'list' => $remarksList, 'type_param' => 'remarks'],
            'finding' => ['title' => 'Finding', 'list' => $findingList, 'type_param' => 'finding'],
            'action' => ['title' => 'Action', 'list' => $actionList, 'type_param' => 'action'],
            'result' => ['title' => 'Result', 'list' => $resultList, 'type_param' => 'result'],
        ];
    @endphp
    <div id="master-data-manager-modal"
        class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-10 mx-auto p-5 border w-full max-w-5xl shadow-lg rounded-md bg-white">
            <h3 class="text-2xl font-bold text-gray-900 mb-4 border-b pb-2">Kelola Master Data Dropdown</h3>
            <p class="text-sm text-gray-600 mb-4">Hanya data yang ditandai <span
                    class="font-bold text-red-600">**(Manual)**</span> yang dapat ditambahkan atau dihapus.</p>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($masterOptions as $type => $data)
                    <div class="border p-4 rounded-lg shadow-md bg-white/70">
                        <h4 class="text-lg font-bold text-indigo-700 mb-3">{{ $data['title'] }}</h4>

                        {{-- Form Tambah --}}
                        <div class="mb-4 p-3 bg-green-50 rounded-lg border border-green-200">
                            <label class="block text-xs font-semibold mb-1 text-green-700">Tambah <span
                                    class="font-bold">Manual</span>:</label>
                            <input type="text" id="new_master_value_{{ $type }}"
                                placeholder="{{ $data['title'] }} Baru"
                                class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm focus:ring-green-500 focus:border-green-500">
                            <button type="button" onclick="addMasterValue('{{ $data['type_param'] }}')"
                                class="mt-2 w-full px-3 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition duration-150 text-sm flex items-center justify-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Simpan {{ $data['title'] }}
                            </button>
                            <div id="master-add-error-{{ $type }}" class="text-red-500 text-xs mt-1 hidden">
                            </div>
                        </div>

                        {{-- Daftar Hapus --}}
                        <h5 class="text-sm font-semibold mb-2 text-gray-700">Daftar Manual Saat Ini:</h5>
                        <div class="max-h-40 overflow-y-auto border rounded-lg p-2 bg-gray-50">
                            <ul id="master-list-for-delete-{{ $type }}" class="space-y-1">
                                @forelse (collect($data['list'])->where('is_custom', true) as $item)
                                    <li id="master-item-{{ $type }}-{{ $item['id'] }}"
                                        class="flex justify-between items-center text-xs p-2 border-b last:border-b-0 hover:bg-gray-100 rounded">
                                        <span class="truncate pr-2 font-medium">{{ $item['value'] }}</span>
                                        <button type="button"
                                            onclick="deleteManualData('{{ $item['id'] }}', '{{ $data['type_param'] }}', '{{ $item['value'] }}')"
                                            class="text-red-500 hover:text-red-700 text-xs font-semibold ml-2 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                            Hapus
                                        </button>
                                    </li>
                                @empty
                                    <li class="text-gray-500 italic text-xs p-2">Tidak ada data manual.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" onclick="hideMasterModal('master-data')"
                    class="px-4 py-2 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transition duration-150">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL PENGELOLAAN PMCOW --}}
    <div id="pmcow-manager-modal"
        class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Kelola Daftar PMCOW</h3>

            {{-- Form Tambah PMCOW --}}
            <div class="mb-6 border p-4 rounded-lg bg-green-50">
                <h4 class="text-lg font-semibold mb-2 text-green-700">Tambah PMCOW Baru</h4>
                <input type="text" id="new_pmcow_name" placeholder="Nama PMCOW (Wajib Diisi)"
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm focus:ring-green-500 focus:border-green-500">
                <button type="button" onclick="addPmcow()"
                    class="mt-3 px-4 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition duration-150 text-sm flex items-center justify-center w-full">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Simpan PMCOW
                </button>
                <div id="pmcow-add-error" class="text-red-500 text-sm mt-1 hidden"></div>
            </div>

            {{-- Daftar PMCOW (Untuk Hapus) --}}
            <h4 class="text-lg font-semibold mb-2">Daftar PMCOW Saat Ini</h4>
            <div class="max-h-60 overflow-y-auto border rounded-lg p-3 bg-gray-50">
                <ul id="pmcow-list-for-delete" class="space-y-2">
                    @forelse ($pmcows as $pmcow)
                        <li id="pmcow-item-{{ Str::slug($pmcow) }}"
                            class="flex justify-between items-center text-sm p-2 border-b last:border-b-0 hover:bg-gray-100 rounded">
                            <span class="font-medium">{{ $pmcow }}</span>
                            <button type="button" onclick="deletePmcow('{{ $pmcow }}')"
                                class="text-red-500 hover:text-red-700 text-xs font-semibold flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                                Hapus
                            </button>
                        </li>
                    @empty
                        <p class="text-gray-500 text-sm italic p-2">Tidak ada PMCOW di database.</p>
                    @endforelse
                </ul>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" onclick="hideMasterModal('pmcow')"
                    class="px-4 py-2 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transition duration-150">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL PENGELOLAAN VEHICLE CODE --}}
    <div id="vehicle-code-manager-modal"
        class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Kelola Daftar Vehicle Code</h3>

            {{-- Form Tambah Vehicle Code --}}
            <div class="mb-6 border p-4 rounded-lg bg-green-50">
                <h4 class="text-lg font-semibold mb-2 text-green-700">Tambah Vehicle Code Baru</h4>
                <input type="text" id="new_vehicle_code" placeholder="Vehicle Code (Contoh: LV-06)"
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm focus:ring-green-500 focus:border-green-500">
                <button type="button" onclick="addVehicleCode()"
                    class="mt-3 px-4 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition duration-150 text-sm flex items-center justify-center w-full">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Simpan Code
                </button>
                <div id="vehicle-code-add-error" class="text-red-500 text-sm mt-1 hidden"></div>
            </div>

            {{-- Daftar Vehicle Code (Untuk Hapus) --}}
            <h4 class="text-lg font-semibold mb-2">Daftar Vehicle Code Saat Ini</h4>
            <div class="max-h-60 overflow-y-auto border rounded-lg p-3 bg-gray-50">
                <ul id="vehicle-code-list-for-delete" class="space-y-2">
                    @forelse ($vehicleCodes as $code)
                        <li id="vehicle-code-item-{{ Str::slug($code) }}"
                            class="flex justify-between items-center text-sm p-2 border-b last:border-b-0 hover:bg-gray-100 rounded">
                            <span class="font-medium">{{ $code }}</span>
                            <button type="button" onclick="deleteVehicleCode('{{ $code }}')"
                                class="text-red-500 hover:text-red-700 text-xs font-semibold flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                                Hapus
                            </button>
                        </li>
                    @empty
                        <p class="text-gray-500 text-sm italic p-2">Tidak ada Vehicle Code di database.</p>
                    @endforelse
                </ul>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" onclick="hideMasterModal('vehicle-code')"
                    class="px-4 py-2 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transition duration-150">
                    Tutup
                </button>
            </div>
        </div>
    </div>
 {{-- Script dan Style untuk Select2 --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        const CUSTOM_VALUE = 'CUSTOM_INPUT';

        // --- FUNGSI MODAL UTAMA ---
        function showMasterModal(type) {
            let modalId = '';
            if (type === 'master-data') {
                modalId = 'master-data-manager-modal';
            } else if (type === 'pmcow') {
                modalId = 'pmcow-manager-modal';
            } else if (type === 'vehicle-code') {
                modalId = 'vehicle-code-manager-modal';
            }

            if (modalId) {
                document.getElementById(modalId).classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function hideMasterModal(type) {
            let modalId = '';
            if (type === 'master-data') {
                modalId = 'master-data-manager-modal';
            } else if (type === 'pmcow') {
                modalId = 'pmcow-manager-modal';
            } else if (type === 'vehicle-code') {
                modalId = 'vehicle-code-manager-modal';
            }

            if (modalId) {
                document.getElementById(modalId).classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }

        // --- FUNGSI HAPUS WELL INDIVIDUAL ---
        async function deleteWellIndividual(detailId, wellName) {
            if (!confirm(`Apakah Anda yakin ingin menghapus well "${wellName}" dari penugasan ini?`)) {
                return;
            }

            try {
                const response = await fetch(`/assignment/wells/${detailId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    alert(`Well "${wellName}" berhasil dihapus!`);
                    // Mengarahkan ulang ke halaman yang sama agar tabel diperbarui
                    window.location.reload();
                } else {
                    alert('Gagal menghapus well: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus well. Silakan refresh halaman dan coba lagi.');
            }
        }

        // --- FUNGSI CRUD MASTER DATA ---
        async function addMasterValue(type) {
            const inputId = `new_master_value_${type}`;
            const errorId = `master-add-error-${type}`;
            const value = document.getElementById(inputId).value.trim();
            const errorDiv = document.getElementById(errorId);
            errorDiv.classList.add('hidden');

            if (!value) {
                errorDiv.innerText = `Nilai ${type} wajib diisi.`;
                errorDiv.classList.remove('hidden');
                return;
            }

            try {
                const response = await fetch('{{ route('assignment.add-master-data') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        type: type,
                        value: value
                    })
                });

                const result = await response.json();

                if (result.success) {
                    alert(`${result.data.value} berhasil ditambahkan! Halaman akan dimuat ulang.`);
                    window.location.reload();
                } else {
                    errorDiv.innerText = result.message || 'Gagal menyimpan data. Mungkin sudah ada.';
                    errorDiv.classList.remove('hidden');
                }
            } catch (error) {
                errorDiv.innerText = 'Terjadi kesalahan jaringan/server.';
                errorDiv.classList.remove('hidden');
                console.error('Error:', error);
            }
        }

        async function deleteManualData(id, type, value) {
            if (!confirm(
                    `Hapus "${value}" dari daftar ${type}? Tindakan ini akan menghapus data dari database dan akan reload halaman.`
                )) {
                return;
            }

            try {
                const response = await fetch(`/api/delete-manual-data/${id}?type=${type}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    alert(`Data "${value}" berhasil dihapus dari master data. Halaman akan dimuat ulang.`);
                    window.location.reload();
                } else {
                    alert(result.message || 'Gagal menghapus data');
                }
            } catch (error) {
                console.error('Error deleting manual data:', error);
                alert('Terjadi kesalahan saat menghapus data. Silakan refresh halaman dan coba lagi.');
            }
        }

        // --- FUNGSI CRUD PMCOW & VEHICLE CODE ---
        async function addPmcow() {
            const name = document.getElementById('new_pmcow_name').value.trim();
            const errorDiv = document.getElementById('pmcow-add-error');
            errorDiv.classList.add('hidden');

            if (!name) {
                errorDiv.innerText = 'Nama PMCOW wajib diisi.';
                errorDiv.classList.remove('hidden');
                return;
            }

            try {
                const response = await fetch('{{ route('api.pmcow.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        name: name
                    })
                });

                const result = await response.json();

                if (result.success) {
                    alert('PMCOW berhasil ditambahkan! Halaman akan dimuat ulang.');
                    window.location.reload();
                } else {
                    errorDiv.innerText = result.message || 'Gagal menambahkan PMCOW. Mungkin sudah ada.';
                    errorDiv.classList.remove('hidden');
                }
            } catch (error) {
                errorDiv.innerText = 'Terjadi kesalahan jaringan/server.';
                errorDiv.classList.remove('hidden');
                console.error('Error:', error);
            }
        }

        async function deletePmcow(name) {
            if (!confirm(`Apakah Anda yakin ingin menghapus PMCOW "${name}"? Ini akan me-reload halaman.`)) return;

            try {
                const response = await fetch('{{ route('api.pmcow.delete') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        name: name
                    })
                });

                const result = await response.json();

                if (result.success) {
                    alert('PMCOW berhasil dihapus. Halaman akan dimuat ulang.');
                    window.location.reload();
                } else {
                    alert('Gagal menghapus PMCOW: ' + result.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan saat menghapus PMCOW.');
                console.error('Error:', error);
            }
        }

        async function addVehicleCode() {
            const code = document.getElementById('new_vehicle_code').value.trim();
            const errorDiv = document.getElementById('vehicle-code-add-error');
            errorDiv.classList.add('hidden');

            if (!code) {
                errorDiv.innerText = 'Vehicle Code wajib diisi.';
                errorDiv.classList.remove('hidden');
                return;
            }

            try {
                const response = await fetch('{{ route('api.vehicle-code.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        code: code
                    })
                });

                const result = await response.json();

                if (result.success) {
                    alert('Vehicle Code berhasil ditambahkan! Halaman akan dimuat ulang.');
                    window.location.reload();
                } else {
                    errorDiv.innerText = result.message || 'Gagal menambahkan Code. Mungkin sudah ada.';
                    errorDiv.classList.remove('hidden');
                }
            } catch (error) {
                errorDiv.innerText = 'Terjadi kesalahan jaringan/server.';
                errorDiv.classList.remove('hidden');
                console.error('Error:', error);
            }
        }

        async function deleteVehicleCode(code) {
            if (!confirm(`Apakah Anda yakin ingin menghapus Vehicle Code "${code}"? Ini akan me-reload halaman.`))
                return;

            try {
                const response = await fetch('{{ route('api.vehicle-code.delete') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        code: code
                    })
                });

                const result = await response.json();

                if (result.success) {
                    alert('Vehicle Code berhasil dihapus. Halaman akan dimuat ulang.');
                    window.location.reload();
                } else {
                    alert('Gagal menghapus Vehicle Code: ' + result.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan saat menghapus Vehicle Code.');
                console.error('Error:', error);
            }
        }

        // --- FUNGSI UTILITY DROPDOWN/INPUT ---
        function toggleCustomInput(selectElement, customInputId) {
            const customInput = document.getElementById(customInputId);

            if (!customInput) return;

            if (selectElement.value === CUSTOM_VALUE) {
                customInput.style.display = 'block';
                const textInput = customInput.querySelector('.custom-text-input, textarea');
                if (textInput) {
                    textInput.focus();
                }
            } else {
                customInput.style.display = 'none';
            }
        }

        // Clear all dropdown inputs
        function clearAllDropdowns() {
            if (!confirm(
                    'Apakah Anda yakin ingin menghapus semua input remarks, finding, action, result, dan note? Tindakan ini tidak dapat dibatalkan.'
                )) {
                return;
            }

            document.querySelectorAll('.dynamic-dropdown').forEach(select => {
                select.selectedIndex = 0;
            });

            document.querySelectorAll('.custom-text-input').forEach(input => {
                input.value = '';
            });

            document.querySelectorAll('.custom-input-container').forEach(container => {
                container.style.display = 'none';
            });

            document.querySelectorAll('input[name$="[note_input]"]').forEach(input => {
                input.value = '';
            });

            alert('Semua input telah dihapus. Jangan lupa klik "Simpan Perubahan Lapangan" untuk menyimpan perubahan.');
        }

        function initializeSelect2() {
            $('.multiple-select').select2({
                placeholder: function() {
                    return $(this).data('placeholder');
                },
                allowClear: true,
                width: '100%',
                closeOnSelect: false
            });
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            initializeSelect2();
            
            // Setup visited checkboxes
            setupVisitedCheckboxes();

            // Clear all dropdowns functionality
            document.getElementById('clearAllDropdowns').addEventListener('click', function() {
                if (!confirm('Apakah Anda yakin ingin menghapus semua input?')) return;
                
                $('.multiple-select').val(null).trigger('change');
                $('select[name$="[result_input]"]').val('');
                $('input[name$="[note_input]"]').val('');
            });
        });

        function setupVisitedCheckboxes() {
            document.querySelectorAll('.visited-checkbox').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const row = this.closest('tr');
                    if (this.checked) {
                        row.classList.add('bg-green-50/50', 'hover:bg-green-100');
                        row.classList.remove('hover:bg-gray-50');
                    } else {
                        row.classList.remove('bg-green-50/50', 'hover:bg-green-100');
                        row.classList.add('hover:bg-gray-50');
                    }
                });
            });
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Setup clear all dropdowns button
            document.getElementById('clearAllDropdowns').addEventListener('click', clearAllDropdowns);

            // Setup visited checkboxes
            setupVisitedCheckboxes();

            // Close modals when clicking outside
            document.querySelectorAll(
                '#master-data-manager-modal, #pmcow-manager-modal, #vehicle-code-manager-modal').forEach(
                modal => {
                    modal.addEventListener('click', function(e) {
                        if (e.target === this) {
                            this.classList.add('hidden');
                            document.body.style.overflow = 'auto';
                        }
                    });
                });

            // Close modals with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll(
                            '#master-data-manager-modal, #pmcow-manager-modal, #vehicle-code-manager-modal')
                        .forEach(modal => {
                            modal.classList.add('hidden');
                            document.body.style.overflow = 'auto';
                        });
                }
            });
        });
    </script>
    <style>
        .select2-container--default .select2-selection--multiple {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            min-height: 42px;
        }

        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #6366f1;
            ring-width: 2px;
            ring-color: #6366f1;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #6366f1;
            border-color: #6366f1;
            color: white;
            padding: 2px 8px;
            margin: 2px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: white;
            margin-right: 4px;
        }
    </style>
@endsection
