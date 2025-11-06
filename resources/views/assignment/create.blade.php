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
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2m-9 0V3h4m-4 2l-.422 1.055M15 5h2m-2 0l.422 1.055M10 16h4m-2-4v4">
                        </path>
                    </svg>
                    Buat Penugasan Lapangan Baru
                </h1>
                <p class="text-md text-gray-600 mt-2">
                    Data Kinerja berdasarkan: <span class="font-bold text-indigo-700">{{ $displayDate }}</span>
                </p>
            </header>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg border-l-4 border-red-500 shadow-md">
                    <span class="font-bold">Gagal:</span> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('assignment.store') }}" id="assignment-form">
                @csrf
                <input type="hidden" name="report_date" value="{{ $reportDate }}">

                {{-- Container untuk hidden input Well --}}
                <div id="wells-to-submit-container"></div>

                {{-- 1. DETAIL PENUGASAN & COUNTER --}}
                <div
                    class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 p-6 bg-indigo-50 rounded-xl border border-indigo-200 shadow-md">
                    <div>
                        <label for="cluster_lead" class="block text-sm font-semibold text-gray-700 mb-1">Cluster Lead /
                            Pelaksana (PMCOW) <span class="text-red-500">*</span></label>
                        {{-- PMCOW INPUT DENGAN DATALIST --}}
                        <input type="text" name="cluster_lead" id="cluster_lead" value="{{ old('cluster_lead') }}"
                            required list="pmcows-list"
                            class="mt-1 block w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 shadow-sm text-sm"
                            placeholder="Ketik atau pilih nama PMCOW">

                        {{-- DATALIST PMCOW --}}
                        <datalist id="pmcows-list">
                            @foreach ($pmcows as $pmcow)
                                <option value="{{ $pmcow }}">
                            @endforeach
                        </datalist>

                        <button type="button" onclick="showPmcowManagerModal()"
                            class="mt-2 w-full text-xs text-indigo-600 hover:text-indigo-800 font-semibold text-left">
                            Kelola Daftar PMCOW (Tambah/Hapus)
                        </button>
                    </div>
                    <div>
                        <label for="vehicle_code" class="block text-sm font-semibold text-gray-700 mb-1">Vehicle Code
                            (LV-xx) <span class="text-red-500">*</span></label>
                        {{-- VEHICLE CODE INPUT DENGAN DATALIST --}}
                        <input type="text" name="vehicle_code" id="vehicle_code" value="{{ old('vehicle_code') }}"
                            required list="vehicle-codes-list"
                            class="mt-1 block w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 shadow-sm text-sm"
                            placeholder="Ketik atau pilih Vehicle Code">

                        {{-- DATALIST VEHICLE CODE --}}
                        <datalist id="vehicle-codes-list">
                            @foreach ($vehicleCodes as $code)
                                <option value="{{ $code }}">
                            @endforeach
                        </datalist>

                        <button type="button" onclick="showVehicleCodeManagerModal()"
                            class="mt-2 w-full text-xs text-indigo-600 hover:text-indigo-800 font-semibold text-left">
                            Kelola Daftar Vehicle Code (Tambah/Hapus)
                        </button>
                    </div>
                    <div class="text-center border-l-4 border-indigo-600 pl-4 bg-indigo-100 rounded-lg p-3">
                        <label class="block text-sm font-semibold text-gray-700">Total Well Terpilih</label>
                        {{-- NILAI AWAL DISET 0, KARENA TIDAK ADA YANG AUTO-SELECT --}}
                        <p id="total-wells" class="text-5xl font-extrabold text-indigo-700 mt-0.5">
                            0</p>
                    </div>
                </div>

                {{-- 2. FILTER & SELEKSI WELL --}}
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Daftar Well Penugasan
                </h2>

                <div
                    class="mb-6 p-4 bg-gray-50 rounded-xl shadow-inner grid grid-cols-1 md:grid-cols-5 gap-4 border border-gray-200 items-end">

                    {{-- INPUT TANGGAL --}}
                    <div>
                        <label for="date-filter" class="block text-sm font-semibold text-gray-700 mb-1">Filter Tanggal
                            Data:</label>
                        <input type="date" id="date-filter" value="{{ $reportDate }}"
                            onchange="changeDateFilter(this.value)"
                            class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-indigo-500 shadow-sm">
                    </div>

                    {{-- SEARCH --}}
                    <div class="md:col-span-2">
                        <label for="well-filter" class="block text-sm font-semibold text-gray-700 mb-1">Cari Well
                            (Nama/ID/Cluster):</label>
                        <input type="text" id="well-filter" onkeyup="filterWells()"
                            class="mt-1 block w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 shadow-sm"
                            placeholder="Ketik Well Name, ID, atau Cluster Code...">
                    </div>

                    {{-- PREFIX FILTER --}}
                    <div>
                        <label for="prefix-filter" class="block text-sm font-semibold text-gray-700 mb-1">Filter Berdasarkan
                            Awalan Cluster:</label>
                        <select id="prefix-filter" onchange="filterWells()"
                            class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-indigo-500 shadow-sm">
                            <option value="">-- Semua Awalan --</option>
                            @foreach ($clusterPrefixes as $prefix)
                                <option value="{{ $prefix }}" @selected(request('prefix') == $prefix)>
                                    {{ $prefix }}
                                    <span class="text-gray-500">({{ $prefix }}xx)</span>
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- TOMBOL TAMBAH MANUAL --}}
                    <div class="w-full">
                        <button type="button" onclick="showManualWellModal()"
                            class="w-full px-4 py-2 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 transition duration-150 text-sm flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Ad-Hoc Well</span>
                        </button>
                    </div>
                </div>

                {{-- 3. TABEL PEMILIHAN WELL --}}
                <div class="relative shadow-lg rounded-xl overflow-hidden border border-gray-200">
                    <div class="overflow-x-auto max-h-[500px]">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-800 sticky top-0 z-10 shadow-sm">
                                <tr>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-white uppercase"
                                        style="width: 5%;">
                                        <input type="checkbox" id="check-all"
                                            class="rounded text-green-500 focus:ring-green-400 h-4 w-4"
                                            {{-- TIDAK ADA CHECKED ATTRIBUTE SECARA DEFAULT --}} onchange="toggleAllWells(this)">
                                        PILIH
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-white uppercase"
                                        style="width: 25%;">Well Name (RTU ID)</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-white uppercase"
                                        style="width: 15%;">Cluster</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-white uppercase"
                                        style="width: 15%;">Status</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-white uppercase"
                                        style="width: 10%;">FOD</th>

                                    <th class="px-4 py-3 text-center text-xs font-bold text-white uppercase"
                                        style="width: 20%;">Avail. Hari Ini</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-white uppercase"
                                        style="width: 20%;">Aksi/Hapus</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100" id="well-list-body">
                                {{-- Baris Well Otomatis (Urgent) --}}
                                @forelse ($finalWellList as $w)
                                    @php
                                        $well = $w['well_data'];

                                        $isDead = $w['is_dead'];
                                        $isCritical = $w['is_critical'];

                                        if ($isDead) {
                                            $statusText = 'MATI TOTAL';
                                            $statusClass = 'bg-gray-700 text-white border-gray-800';
                                            $rowClass = 'bg-gray-50 border-l-4 border-red-700';
                                            $availColor = 'text-red-700 font-extrabold';
                                        } else {
                                            $statusText = 'BAD AVAILABILITY';
                                            $statusClass = 'bg-red-100 text-red-700 border-red-300';
                                            $rowClass = 'bg-white border-l-4 border-amber-500';
                                            $availColor = 'text-amber-700 font-extrabold';
                                        }

                                        $wellDataJson = json_encode([
                                            'well_code' => $well->well_code,
                                            'well_name' => $well->well_name,
                                            'cluster' => $well->cluster,
                                            'area' => $well->area,
                                            'availability_today' => (float) $w['availability_today'],
                                            'previous_availability' => (float) $w['prev_availability'],
                                            'source' => 'auto',
                                        ]);
                                    @endphp

                                    <tr class="well-row {{ $rowClass }} hover:bg-gray-100 transition duration-100"
                                        data-cluster="{{ $well->cluster }}"
                                        data-well="{{ strtolower($well->well_name . ' ' . $well->well_code . ' ' . $well->cluster) }}"
                                        data-source="auto" data-json="{{ $wellDataJson }}">

                                        <td class="px-4 py-3 text-center">
                                            <input type="checkbox"
                                                class="well-checkbox rounded text-indigo-600 focus:ring-indigo-500 h-5 w-5"
                                                {{-- HILANGKAN @checked($isPreSelected) --}} onchange="updateTotalWells()">
                                        </td>

                                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $well->well_name }} (<span
                                                class="text-gray-500 text-sm">{{ $well->well_code }}</span>)</td>
                                        <td class="px-4 py-3 text-center text-indigo-600 font-medium">{{ $well->cluster }}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="inline-block px-3 py-1 text-xs font-bold rounded-full {{ $statusClass }}">
                                                {{ $statusText }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="inline-block px-3 py-1 text-xs font-bold rounded-full">
                                                {{ $well->area }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-center {{ $availColor }}">
                                            {{ number_format($w['availability_today'], 2, '.', '') }}%
                                            <span class="block text-xs text-gray-400">
                                                (Prev: {{ number_format($w['prev_availability'], 2, '.', '') }}%)
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="text-gray-400 text-xs">Otomatis</span>
                                        </td>
                                    </tr>
                                @empty
                                    {{-- Baris pesan kosong --}}
                                @endforelse

                                {{-- Well Manual (Ad-Hoc) akan ditambahkan oleh JavaScript (initializeManualWells) --}}

                                @if (count($finalWellList) == 0 && count($manualWells) == 0)
                                    <tr class="bg-white" id="empty-row-message">
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">
                                            @if (count($assignedWellCodes) > 0)
                                                Semua well bermasalah sudah ditugaskan untuk tanggal {{ $displayDate }}.
                                                Well akan muncul kembali jika dihapus dari laporan penugasan.
                                            @else
                                                Tidak ada well bermasalah yang ditemukan untuk tanggal {{ $displayDate }}.
                                                Tambahkan Well Ad-Hoc secara manual.
                                            @endif
                                        </td>
                                    </tr>
                                @endif

                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- 4. TOMBOL SIMPAN --}}
                <div class="mt-8 text-right p-4 bg-gray-100 rounded-lg shadow-inner border-t border-gray-200">
                    <button type="submit" id="submit-button"
                        class="px-8 py-3 bg-indigo-600 text-white font-bold text-lg rounded-xl shadow-xl hover:bg-indigo-700 transition duration-150 transform hover:scale-[1.01] focus:ring-4 focus:ring-indigo-300"
                        disabled> {{-- Set disabled by default --}}
                        <span id="submit-text">Simpan & Buat Laporan Penugasan (0 Well)</span>
                    </button>
                    <p class="text-sm text-red-500 mt-2 hidden" id="disabled-message">Tombol dinonaktifkan. Pilih minimal
                        satu Well.</p>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL TAMBAH WELL MANUAL (AD-HOC) --}}
    {{-- MODAL TAMBAH WELL MANUAL (AD-HOC) --}}
    {{-- MODAL TAMBAH WELL MANUAL (AD-HOC) --}}
    <div id="manual-well-modal" class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">

            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Tambah Well Ad-Hoc</h3>

            <div id="manual-form-container" class="space-y-4">

                {{-- FIELD YANG HILANG: WELL NAME --}}
                <div>
                    <label for="manual_well_name" class="block text-sm font-medium text-gray-700">Well Name <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="manual_well_name"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm"
                        placeholder="Contoh: Well ABC-123">
                </div>

                {{-- FIELD YANG HILANG: RTU ID (WELL CODE) --}}
                <div>
                    <label for="manual_well_code" class="block text-sm font-medium text-gray-700">RTU ID (Well Code) <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="manual_well_code"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm"
                        placeholder="Contoh: RTU12345">
                </div>

                {{-- FIELD CLUSTER & FOD --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="manual_cluster" class="block text-sm font-medium text-gray-700">Cluster</label>
                        <input type="text" id="manual_cluster" placeholder="Opsional"
                            class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm">
                    </div>
                    <div>
                        {{-- FOD DROPDOWN DINAMIS --}}
                        <label for="manual_fod" class="block text-sm font-medium text-gray-700">FOD <span
                                class="text-red-500">*</span></label>
                        <select id="manual_fod" class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm">
                            <option value="">Pilih FOD</option>
                            @foreach ($fodCodes as $fodCode)
                                <option value="{{ $fodCode }}">{{ $fodCode }}</option>
                            @endforeach
                        </select>
                        {{-- Tombol Kelola FOD --}}
                        <button type="button" onclick="showFodModal()"
                            class="mt-2 w-full text-xs text-indigo-600 hover:text-indigo-800 font-semibold text-left flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Kelola Daftar FOD
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="hideManualWellModal()"
                    class="px-4 py-2 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transition duration-150">Batal</button>
                <button type="button" onclick="addManualWell()"
                    class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition duration-150">Tambahkan
                    ke List</button>
            </div>

            <div id="manual-error" class="text-red-500 text-sm mt-3 hidden"></div>
        </div>
    </div>

    {{-- MODAL PENGELOLAAN PMCOW (TAMBAH/HAPUS) --}}
    <div id="pmcow-manager-modal"
        class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Kelola Daftar PMCOW</h3>

            {{-- Form Tambah PMCOW --}}
            <div class="mb-6 border p-4 rounded-lg bg-green-50">
                <h4 class="text-lg font-semibold mb-2 text-green-700">Tambah PMCOW Baru</h4>
                <input type="text" id="new_pmcow_name" placeholder="Nama PMCOW (Wajib Diisi)"
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm">
                <button type="button" onclick="addPmcow()"
                    class="mt-3 px-4 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition duration-150 text-sm">
                    Simpan PMCOW
                </button>
                <div id="pmcow-add-error" class="text-red-500 text-sm mt-1 hidden"></div>
            </div>

            {{-- Daftar PMCOW (Untuk Hapus) --}}
            <h4 class="text-lg font-semibold mb-2">Daftar PMCOW Saat Ini (Hapus)</h4>
            <div class="max-h-60 overflow-y-auto border rounded-lg p-3 bg-gray-50">
                <ul id="pmcow-list-for-delete" class="space-y-2">
                    @forelse ($pmcows as $pmcow)
                        <li id="pmcow-item-{{ Str::slug($pmcow) }}"
                            class="flex justify-between items-center text-sm p-2 border-b last:border-b-0">
                            <span>{{ $pmcow }}</span>
                            <button type="button" onclick="deletePmcow('{{ $pmcow }}')"
                                class="text-red-500 hover:text-red-700 text-xs font-semibold">
                                Hapus
                            </button>
                        </li>
                    @empty
                        <p id="pmcow-empty-message" class="text-gray-500 text-sm italic">Tidak ada PMCOW di database.</p>
                    @endforelse
                </ul>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" onclick="hidePmcowManagerModal()"
                    class="px-4 py-2 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transition duration-150">Tutup</button>
            </div>
        </div>
    </div>

    {{-- MODAL PENGELOLAAN VEHICLE CODE (TAMBAH/HAPUS) --}}
    <div id="vehicle-code-manager-modal"
        class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Kelola Daftar Vehicle Code</h3>

            {{-- Form Tambah Vehicle Code --}}
            <div class="mb-6 border p-4 rounded-lg bg-green-50">
                <h4 class="text-lg font-semibold mb-2 text-green-700">Tambah Vehicle Code Baru</h4>
                <input type="text" id="new_vehicle_code" placeholder="Vehicle Code (Contoh: LV-06)"
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm">
                <button type="button" onclick="addVehicleCode()"
                    class="mt-3 px-4 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition duration-150 text-sm">
                    Simpan Code
                </button>
                <div id="vehicle-code-add-error" class="text-red-500 text-sm mt-1 hidden"></div>
            </div>

            {{-- Daftar Vehicle Code (Untuk Hapus) --}}
            <h4 class="text-lg font-semibold mb-2">Daftar Vehicle Code Saat Ini (Hapus)</h4>
            <div class="max-h-60 overflow-y-auto border rounded-lg p-3 bg-gray-50">
                <ul id="vehicle-code-list-for-delete" class="space-y-2">
                    @forelse ($vehicleCodes as $code)
                        <li id="vehicle-code-item-{{ Str::slug($code) }}"
                            class="flex justify-between items-center text-sm p-2 border-b last:border-b-0">
                            <span>{{ $code }}</span>
                            <button type="button" onclick="deleteVehicleCode('{{ $code }}')"
                                class="text-red-500 hover:text-red-700 text-xs font-semibold">
                                Hapus
                            </button>
                        </li>
                    @empty
                        <p id="vehicle-code-empty-message" class="text-gray-500 text-sm italic">Tidak ada Vehicle Code di
                            database.</p>
                    @endforelse
                </ul>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" onclick="hideVehicleCodeManagerModal()"
                    class="px-4 py-2 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transition duration-150">Tutup</button>
            </div>
        </div>
    </div>

    {{-- MODAL PENGELOLAAN FOD CODE --}}
    <div id="fod-manager-modal" class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Kelola Daftar FOD Code (Ad-Hoc)</h3>

            {{-- Form Tambah FOD Code --}}
            <div class="mb-6 border p-4 rounded-lg bg-green-50">
                <h4 class="text-lg font-semibold mb-2 text-green-700">Tambah FOD Code Baru</h4>
                <input type="text" id="new_fod_name" placeholder="Nama FOD (Contoh: FOD6)"
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm focus:ring-green-500 focus:border-green-500">
                <button type="button" onclick="addFodCode()"
                    class="mt-3 px-4 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition duration-150 text-sm flex items-center justify-center w-full">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Simpan FOD Code
                </button>
                <div id="fod-add-error" class="text-red-500 text-sm mt-1 hidden"></div>
            </div>

            {{-- Daftar FOD Code (Untuk Hapus) --}}
            <h4 class="text-lg font-semibold mb-2">Daftar FOD Code Saat Ini</h4>
            <div class="max-h-60 overflow-y-auto border rounded-lg p-3 bg-gray-50">
                <ul id="fod-list-for-delete" class="space-y-2">
                    {{-- Daftar akan diisi oleh PHP/JS --}}
                    @forelse ($fodCodes as $fodCode)
                        <li id="fod-item-{{ Str::slug($fodCode) }}"
                            class="flex justify-between items-center text-sm p-2 border-b last:border-b-0 hover:bg-gray-100 rounded">
                            <span class="font-medium">{{ $fodCode }}</span>
                            <button type="button" onclick="deleteFodCode('{{ $fodCode }}')"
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
                        <p id="fod-empty-message" class="text-gray-500 text-sm italic p-2">Tidak ada FOD Code di database.
                        </p>
                    @endforelse
                </ul>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" onclick="hideFodModal()"
                    class="px-4 py-2 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transition duration-150">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            initializeManualWells();
            filterWells();
            // PENTING: Panggil fungsi ini untuk menginisialisasi counter ke 0 dan menonaktifkan tombol submit
            updateTotalWells();
            document.getElementById('assignment-form').addEventListener('submit', prepareFormSubmission);
        });

        // --- FUNGSI UTILITY & COUNTER ---
        function updateTotalWells() {
            // Hanya hitung yang dicentang DAN terlihat
            const checkedVisibleCount = document.querySelectorAll(
                '.well-row:not([style*="display: none"]) .well-checkbox:checked').length;
            // Hitung semua yang terlihat
            const totalVisibleRows = document.querySelectorAll('.well-row:not([style*="display: none"]) .well-checkbox')
                .length;

            document.getElementById('total-wells').innerText = checkedVisibleCount;
            document.getElementById('submit-text').innerText =
                `Simpan & Buat Laporan Penugasan (${checkedVisibleCount} Well)`;

            const submitButton = document.getElementById('submit-button');
            submitButton.disabled = checkedVisibleCount === 0;

            const disabledMessage = document.getElementById('disabled-message');
            if (disabledMessage) {
                disabledMessage.style.display = checkedVisibleCount === 0 ? 'block' : 'none';
            }

            const checkAllControl = document.getElementById('check-all');
            if (totalVisibleRows > 0) {
                // Set status checkbox master (check/uncheck/indeterminate)
                checkAllControl.checked = checkedVisibleCount === totalVisibleRows;
                checkAllControl.indeterminate = checkedVisibleCount > 0 && checkedVisibleCount < totalVisibleRows;
            } else {
                checkAllControl.checked = false;
                checkAllControl.indeterminate = false;
            }

            const emptyRow = document.getElementById('empty-row-message');
            if (emptyRow) {
                const hasVisibleRow = document.querySelectorAll('.well-row:not([style*="display: none"])').length > 0;
                emptyRow.style.display = hasVisibleRow ? 'none' : 'table-row';
            }
        }

        function toggleAllWells(source) {
            // Hanya targetkan checkbox yang sedang visible
            const checkboxes = document.querySelectorAll('.well-row:not([style*="display: none"]) .well-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = source.checked;
            });
            updateTotalWells();
        }

        // --- CORE FILTER LOGIC ---
        function filterWells() {
            const textInput = document.getElementById('well-filter').value.toLowerCase();
            const prefixSelect = document.getElementById('prefix-filter').value;
            const rows = document.querySelectorAll('.well-row');

            rows.forEach(row => {
                const rowData = row.getAttribute('data-well');
                const clusterFullCode = row.getAttribute('data-cluster');

                const matchesText = rowData.includes(textInput);

                let matchesPrefix = true;
                if (prefixSelect !== '') {
                    if (row.getAttribute('data-source') !== 'manual') {
                        matchesPrefix = clusterFullCode.startsWith(prefixSelect);
                    } else {
                        // Untuk manual well, check cluster value
                        const clusterCell = row.querySelector('td:nth-child(3)');
                        if (clusterCell) {
                            const clusterText = clusterCell.textContent.trim();
                            matchesPrefix = clusterText.startsWith(prefixSelect);
                        }
                    }
                }

                const isVisible = matchesText && matchesPrefix;
                row.style.display = isVisible ? '' : 'none';
            });

            updateTotalWells();
        }

        function changeDateFilter(newDate) {
            const url = new URL(window.location.href);
            url.searchParams.set('date', newDate);
            url.searchParams.delete('search');
            url.searchParams.delete('cluster');
            window.location.href = url.toString();
        }

        // --- PMCOW MANAGEMENT LOGIC ---

        function showPmcowManagerModal() {
            document.getElementById('pmcow-manager-modal').classList.remove('hidden');
            document.getElementById('pmcow-add-error').classList.add('hidden');
        }

        function hidePmcowManagerModal() {
            document.getElementById('pmcow-manager-modal').classList.add('hidden');
        }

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
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        name: name
                    })
                });

                const result = await response.json();

                if (result.success) {
                    // Update datalist
                    const datalist = document.getElementById('pmcows-list');
                    datalist.innerHTML += `<option value="${name}">`;

                    // Update list delete
                    const deleteList = document.getElementById('pmcow-list-for-delete');
                    const newListItem = document.createElement('li');
                    newListItem.id = `pmcow-item-${name.toLowerCase().replace(/[^a-z0-9]+/g, '-')}`;
                    newListItem.className = 'flex justify-between items-center text-sm p-2 border-b last:border-b-0';
                    newListItem.innerHTML = `
                        <span>${name}</span>
                        <button type="button" onclick="deletePmcow('${name}')"
                            class="text-red-500 hover:text-red-700 text-xs font-semibold">
                            Hapus
                        </button>
                    `;
                    deleteList.appendChild(newListItem);
                    const emptyMsg = document.getElementById('pmcow-empty-message');
                    if (emptyMsg) emptyMsg.classList.add('hidden');
                    document.getElementById('new_pmcow_name').value = '';
                    alert('PMCOW berhasil ditambahkan!');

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
            if (!confirm(`Apakah Anda yakin ingin menghapus PMCOW "${name}"?`)) {
                return;
            }

            try {
                const response = await fetch('{{ route('api.pmcow.delete') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        name: name
                    })
                });

                const result = await response.json();

                if (result.success) {
                    // Hapus dari tampilan delete list
                    document.getElementById(`pmcow-item-${name.toLowerCase().replace(/[^a-z0-9]+/g, '-')}`).remove();

                    // Update datalist (Hapus opsi yang cocok)
                    const datalist = document.getElementById('pmcows-list');
                    datalist.querySelectorAll(`option[value="${name}"]`).forEach(option => option.remove());

                    // Tampilkan pesan kosong jika list kosong
                    const deleteList = document.getElementById('pmcow-list-for-delete');
                    const emptyMsg = document.getElementById('pmcow-empty-message');
                    if (deleteList.children.length === 0 && emptyMsg) {
                        emptyMsg.classList.remove('hidden');
                    }

                    alert('PMCOW berhasil dihapus.');

                } else {
                    alert('Gagal menghapus PMCOW: ' + result.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan saat menghapus PMCOW.');
                console.error('Error:', error);
            }
        }

        // --- VEHICLE CODE MANAGEMENT LOGIC ---

        function showVehicleCodeManagerModal() {
            document.getElementById('vehicle-code-manager-modal').classList.remove('hidden');
            document.getElementById('vehicle-code-add-error').classList.add('hidden');
        }

        function hideVehicleCodeManagerModal() {
            document.getElementById('vehicle-code-manager-modal').classList.add('hidden');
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
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        code: code
                    })
                });

                const result = await response.json();

                if (result.success) {
                    // Update datalist
                    const datalist = document.getElementById('vehicle-codes-list');
                    datalist.innerHTML += `<option value="${code}">`;

                    // Update list delete
                    const deleteList = document.getElementById('vehicle-code-list-for-delete');
                    const newListItem = document.createElement('li');
                    newListItem.id = `vehicle-code-item-${code.toLowerCase().replace(/[^a-z0-9]+/g, '-')}`;
                    newListItem.className = 'flex justify-between items-center text-sm p-2 border-b last:border-b-0';
                    newListItem.innerHTML = `
                        <span>${code}</span>
                        <button type="button" onclick="deleteVehicleCode('${code}')"
                            class="text-red-500 hover:text-red-700 text-xs font-semibold">
                            Hapus
                        </button>
                    `;
                    deleteList.appendChild(newListItem);
                    const emptyMsg = document.getElementById('vehicle-code-empty-message');
                    if (emptyMsg) emptyMsg.classList.add('hidden');
                    document.getElementById('new_vehicle_code').value = '';
                    alert('Vehicle Code berhasil ditambahkan!');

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
            if (!confirm(`Apakah Anda yakin ingin menghapus Vehicle Code "${code}"?`)) {
                return;
            }

            try {
                const response = await fetch('{{ route('api.vehicle-code.delete') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        code: code
                    })
                });

                const result = await response.json();

                if (result.success) {
                    // Hapus dari tampilan delete list
                    document.getElementById(`vehicle-code-item-${code.toLowerCase().replace(/[^a-z0-9]+/g, '-')}`)
                        .remove();

                    // Update datalist (Hapus opsi yang cocok)
                    const datalist = document.getElementById('vehicle-codes-list');
                    datalist.querySelectorAll(`option[value="${code}"]`).forEach(option => option.remove());

                    // Tampilkan pesan kosong jika list kosong
                    const deleteList = document.getElementById('vehicle-code-list-for-delete');
                    const emptyMsg = document.getElementById('vehicle-code-empty-message');
                    if (deleteList.children.length === 0 && emptyMsg) {
                        emptyMsg.classList.remove('hidden');
                    }

                    alert('Vehicle Code berhasil dihapus.');
                } else {
                    alert('Gagal menghapus Vehicle Code: ' + result.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan saat menghapus Vehicle Code.');
                console.error('Error:', error);
            }
        }

        // --- MANUAL WELL LOGIC DENGAN SESSION ---
        function showManualWellModal() {
            document.getElementById('manual-well-modal').classList.remove('hidden');
            document.getElementById('manual-error').classList.add('hidden');
            document.getElementById('manual_well_name').value = '';
            document.getElementById('manual_well_code').value = '';
            document.getElementById('manual_cluster').value = '';
            document.getElementById('manual_fod').value = ''; // Reset FOD
            document.getElementById('manual_well_name').focus();
        }

        function hideManualWellModal() {
            document.getElementById('manual-well-modal').classList.add('hidden');
        }

        async function addManualWell() {
            const name = document.getElementById('manual_well_name').value.trim();
            const code = document.getElementById('manual_well_code').value.trim();
            const cluster = document.getElementById('manual_cluster').value.trim();
            const fod = document.getElementById('manual_fod').value; // Ambil nilai FOD
            const errorDiv = document.getElementById('manual-error');
            const reportDate = document.querySelector('input[name="report_date"]').value;

            errorDiv.classList.add('hidden');

            if (!name || !code) {
                errorDiv.innerText = 'Nama Well dan RTU ID wajib diisi.';
                errorDiv.classList.remove('hidden');
                return;
            }

            if (!fod) {
                errorDiv.innerText = 'FOD wajib dipilih.';
                errorDiv.classList.remove('hidden');
                return;
            }

            try {
                const response = await fetch('{{ route('assignment.add-manual-well') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        report_date: reportDate,
                        well_name: name,
                        well_code: code,
                        cluster: cluster,
                        fod: fod // Kirim FOD ke server
                    })
                });

                const result = await response.json();

                if (result.success) {
                    // Tambahkan well ke tampilan
                    addManualWellToTable(result.well);
                    hideManualWellModal();
                    filterWells(); // Panggil filter untuk update hitungan
                } else {
                    errorDiv.innerText = result.message;
                    errorDiv.classList.remove('hidden');
                }
            } catch (error) {
                errorDiv.innerText = 'Terjadi kesalahan saat menambahkan well.';
                errorDiv.classList.remove('hidden');
                console.error('Error:', error);
            }
        }

        function showFodModal() {
            document.getElementById('fod-manager-modal').classList.remove('hidden');
        }

        function hideFodModal() {
            document.getElementById('fod-manager-modal').classList.add('hidden');
        }

        function updateFodDropdown(fodCodes) {
            const select = document.getElementById('manual_fod');
            select.innerHTML = '<option value="">Pilih FOD</option>'; // Reset
            fodCodes.forEach(code => {
                const option = document.createElement('option');
                option.value = code;
                option.innerText = code;
                select.appendChild(option);
            });
        }

        function updateFodDeleteList(fodCodes) {
            const list = document.getElementById('fod-list-for-delete');
            list.innerHTML = ''; // Reset
            const emptyMsg = document.getElementById('fod-empty-message');

            if (fodCodes.length === 0) {
                if (emptyMsg) emptyMsg.classList.remove('hidden');
                return;
            } else {
                if (emptyMsg) emptyMsg.classList.add('hidden');
            }

            fodCodes.forEach(code => {
                const listItem = document.createElement('li');
                const slug = code.toLowerCase().replace(/[^a-z0-9]+/g, '-');

                listItem.id = `fod-item-${slug}`;
                listItem.className =
                    'flex justify-between items-center text-sm p-2 border-b last:border-b-0 hover:bg-gray-100 rounded';

                listItem.innerHTML = `
            <span class="font-medium">${code}</span>
            <button type="button" onclick="deleteFodCode('${code}')"
                class="text-red-500 hover:text-red-700 text-xs font-semibold flex items-center">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                    </path>
                </svg>
                Hapus
            </button>
        `;
                list.appendChild(listItem);
            });
        }


        async function addFodCode() {
            const name = document.getElementById('new_fod_name').value.trim();
            const errorDiv = document.getElementById('fod-add-error');
            errorDiv.classList.add('hidden');

            if (!name) {
                errorDiv.innerText = 'Nama FOD wajib diisi.';
                errorDiv.classList.remove('hidden');
                return;
            }

            try {
                const response = await fetch('{{ route('api.fod-code.store') }}', {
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
                    alert('FOD Code berhasil ditambahkan!');
                    document.getElementById('new_fod_name').value = '';

                    // Update dropdown dan list delete
                    updateFodDropdown(result.fod_codes);
                    updateFodDeleteList(result.fod_codes);

                } else {
                    errorDiv.innerText = result.message || 'Gagal menyimpan FOD Code. Mungkin sudah ada.';
                    errorDiv.classList.remove('hidden');
                }
            } catch (error) {
                errorDiv.innerText = 'Terjadi kesalahan jaringan/server.';
                errorDiv.classList.remove('hidden');
                console.error('Error:', error);
            }
        }

        async function deleteFodCode(name) {
            if (!confirm(`Apakah Anda yakin ingin menghapus FOD Code "${name}"?`)) return;

            try {
                const response = await fetch('{{ route('api.fod-code.delete') }}', {
                    method: 'POST', // Menggunakan POST untuk melewati batasan DELETE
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
                    alert('FOD Code berhasil dihapus.');

                    // Update dropdown dan list delete
                    updateFodDropdown(result.fod_codes);
                    updateFodDeleteList(result.fod_codes);

                } else {
                    alert('Gagal menghapus FOD Code: ' + result.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan saat menghapus FOD Code.');
                console.error('Error:', error);
            }
        }

        // Tambahkan event listener untuk menutup modal FOD dengan klik di luar
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('fod-manager-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    hideFodModal();
                }
            });
        });

        function addManualWellToTable(wellData) {
            // Cek apakah well sudah ada
            if (document.getElementById(`manual-well-${wellData.well_code}`)) {
                return;
            }

            const wellDataJson = JSON.stringify(wellData);
            const newRow = document.createElement('tr');

            newRow.classList.add('well-row', 'bg-yellow-50', 'hover:bg-yellow-100', 'transition', 'duration-100',
                'border-l-4', 'border-green-600');
            newRow.setAttribute('data-cluster', wellData.cluster);
            newRow.setAttribute('data-well',
                `${wellData.well_name.toLowerCase()} ${wellData.well_code.toLowerCase()} ${wellData.cluster.toLowerCase()}`
            );
            newRow.setAttribute('data-source', 'manual');
            newRow.setAttribute('data-json', wellDataJson);
            newRow.id = `manual-well-${wellData.well_code}`;

            newRow.innerHTML = `
                <td class="px-4 py-3 text-center">
                    <input type="checkbox" 
                        class="well-checkbox rounded text-indigo-600 focus:ring-indigo-500 h-5 w-5" 
                        checked onchange="updateTotalWells()">
                </td>
                <td class="px-4 py-3 font-semibold text-gray-900">
                    ${wellData.well_name} 
                    <span class="block text-gray-500 text-sm">${wellData.well_code}</span>
                </td>
                <td class="px-4 py-3 text-center text-indigo-600 font-medium">${wellData.cluster}</td>
                <td class="px-4 py-3 text-center">
                    <span class="inline-block px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-700 border-green-300">
                        AD-HOC
                    </span>
                    <span class="block text-xs text-gray-500 mt-1">${wellData.fod}</span>
                </td>
                <td class="px-4 py-3 text-center text-green-700 font-bold">
                    100.00%
                    <span class="block text-xs text-gray-400">(Prev: 100.00%)</span>
                </td>
                <td class="px-4 py-3 text-center">
                    <button type="button" onclick="removeManualWell('${wellData.well_code}')" class="text-red-500 hover:text-red-700 font-semibold text-sm">
                        Hapus
                    </button>
                </td>
            `;

            const wellListBody = document.getElementById('well-list-body');
            const firstAutoWell = wellListBody.querySelector('.well-row[data-source="auto"]');
            const emptyRow = document.getElementById('empty-row-message');

            if (firstAutoWell) {
                wellListBody.insertBefore(newRow, firstAutoWell);
            } else {
                wellListBody.appendChild(newRow);
            }

            if (emptyRow) {
                emptyRow.style.display = 'none';
            }
        }

        async function removeManualWell(wellCode) {
            if (!confirm('Apakah Anda yakin ingin menghapus well Ad-Hoc ini?')) {
                return;
            }

            const reportDate = document.querySelector('input[name="report_date"]').value;

            try {
                const response = await fetch('{{ route('assignment.remove-manual-well') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        report_date: reportDate,
                        well_code: wellCode
                    })
                });

                const result = await response.json();

                if (result.success) {
                    // Hapus dari tampilan
                    const wellRow = document.getElementById(`manual-well-${wellCode}`);
                    if (wellRow) {
                        wellRow.remove();
                    }
                    filterWells(); // Panggil filter untuk update hitungan
                } else {
                    alert('Gagal menghapus well: ' + result.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan saat menghapus well.');
                console.error('Error:', error);
            }
        }

        // Initialize manual wells dari session
        function initializeManualWells() {
            @foreach ($manualWells as $manualWell)
                // Ceklis manual well secara default
                const wellDataJson = JSON.stringify(@json($manualWell));
                addManualWellToTable(@json($manualWell));

                // Set checked status for the newly added manual well
                const newWellRow = document.getElementById(`manual-well-{{ $manualWell['well_code'] }}`);
                if (newWellRow) {
                    const checkbox = newWellRow.querySelector('.well-checkbox');
                    if (checkbox) {
                        checkbox.checked = true;
                    }
                }
            @endforeach
        }

        // --- FINAL SUBMISSION LOGIC ---
        async function prepareFormSubmission(event) {
            event.preventDefault();

            const submitContainer = document.getElementById('wells-to-submit-container');
            submitContainer.innerHTML = '';

            const checkedRows = document.querySelectorAll(
                '.well-row:not([style*="display: none"]) .well-checkbox:checked');

            if (checkedRows.length === 0) {
                alert("Harap pilih minimal satu Well untuk penugasan.");
                return;
            }

            // Kumpulkan data well yang dipilih
            checkedRows.forEach(checkbox => {
                const row = checkbox.closest('.well-row');
                const wellDataJson = row.getAttribute('data-json');

                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'wells_to_assign[]';
                hiddenInput.value = wellDataJson;

                submitContainer.appendChild(hiddenInput);
            });

            // Clear session manual wells setelah submit berhasil
            const reportDate = document.querySelector('input[name="report_date"]').value;

            try {
                // Kirim request untuk clear session manual wells
                await fetch('{{ route('assignment.clear-manual-wells') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        report_date: reportDate
                    })
                });

                // Submit form
                document.getElementById('assignment-form').submit();
            } catch (error) {
                console.error('Error clearing manual wells:', error);
                // Tetap submit form meskipun clear session gagal
                document.getElementById('assignment-form').submit();
            }
        }

        // Handle Enter key di modal
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Enter' && !document.getElementById('manual-well-modal').classList.contains(
                    'hidden')) {
                event.preventDefault();
                addManualWell();
            }
        });
    </script>
@endsection
