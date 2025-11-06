@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4 lg:p-8 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-2xl rounded-xl border border-gray-100 p-8 lg:p-10">

            <header class="mb-10 border-b-2 border-gray-200 pb-4">
                <h1 class="text-4xl font-extrabold text-gray-900 flex items-center">
                    <svg class="w-8 h-8 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19V6l-2 2M16 5l-2 2l2 2m-5 3v6"></path>
                    </svg>
                    Sistem Monitoring Ketersediaan Well
                </h1>
                <p class="text-lg text-gray-600 mt-2">Data Kinerja Per: <span class="font-bold text-indigo-700"
                        id="display-date-header">{{ $displayDate }}</span></p>
            </header>

            {{-- 1. ZONA FILTER, SEARCH & IMPORT (Filter Umum) --}}
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 mb-10">

                {{-- Form Filter & Search (3/4 Kolom) --}}
                <div class="lg:col-span-3 bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v1a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM4 9h16l-3 10H7L4 9z">
                            </path>
                        </svg>
                        Pencarian & Filter Data
                    </h2>
                    <form method="GET" action="{{ route('welldata.index') }}" id="general-filter-form"
                        class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">

                        {{-- INPUT TANGGAL (Filter Utama Rekomendasi) --}}
                        <div class="col-span-1">
                            <label for="date_filter" class="block text-xs font-semibold text-gray-600 mb-1">Tanggal
                                Rekomendasi</label>
                            <input type="date" name="date" id="date_filter" value="{{ $date }}"
                                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 text-sm focus:ring-indigo-500 transition duration-150">
                        </div>

                        <div class="col-span-2">
                            <label for="search" class="block text-xs font-semibold text-gray-600 mb-1">Cari Well (Nama /
                                RTU ID)</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                placeholder="Contoh: 5M52A atau 3000..."
                                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 text-sm focus:ring-indigo-500 transition duration-150">
                        </div>

                        <div>
                            <label for="cluster" class="block text-xs font-semibold text-gray-600 mb-1">Filter
                                Cluster</label>
                            <select name="cluster" id="cluster"
                                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 text-sm focus:ring-indigo-500 transition duration-150">
                                <option value="">-- Semua Cluster --</option>
                                @foreach ($clusters as $c)
                                    <option value="{{ $c }}" {{ request('cluster') == $c ? 'selected' : '' }}>
                                        {{ $c }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex space-x-2">
                            <button type="submit"
                                class="w-full px-4 py-2.5 bg-indigo-600 text-white font-bold rounded-lg shadow-md hover:bg-indigo-700 transition duration-150">
                                Terapkan Filter
                            </button>
                            <a href="{{ route('welldata.index') }}"
                                class="px-3 py-2.5 bg-gray-300 text-gray-800 font-semibold rounded-lg shadow-md hover:bg-gray-400 transition duration-150"
                                title="Reset Filter">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Form Import & Delete (1/4 Kolom) --}}
                <div class="bg-white p-6 rounded-xl shadow-lg border border-green-200 grid grid-cols-1 gap-4">

                    {{-- Import CSV Form --}}
                    <div>
                        <h2 class="text-md font-bold text-green-700 mb-3 border-b pb-1">Import Data Kinerja</h2>
                        <form method="POST" action="{{ route('welldata.import') }}" enctype="multipart/form-data"
                            class="space-y-2">
                            @csrf
                            <input type="file" name="file"
                                class="block w-full text-sm text-gray-700 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-green-100 file:text-green-700 hover:file:bg-green-200 cursor-pointer"
                                required>
                            <button type="submit"
                                class="w-full px-4 py-2 bg-green-600 text-white font-bold rounded-lg shadow-md hover:bg-green-700 transition duration-150">
                                🚀 Mulai Import
                            </button>
                        </form>
                    </div>

                    {{-- Delete Data Form --}}
                    <div class="border-t pt-3 border-red-200">
                        <h2 class="text-md font-bold text-red-700 mb-3 border-b pb-1">Hapus Data per Tanggal</h2>
                        <form method="POST" action="{{ route('welldata.delete.date') }}"
                            onsubmit="return confirm('APAKAH ANDA YAKIN INGIN MENGHAPUS SEMUA data WellData untuk tanggal yang dipilih? Tindakan ini tidak dapat dibatalkan.');">
                            @csrf
                            @method('DELETE')
                            <input type="date" name="delete_date" required
                                class="w-full border border-red-300 rounded-lg shadow-sm p-1.5 text-xs mb-2 focus:ring-red-500">
                            <button type="submit"
                                class="w-full px-4 py-2 bg-red-600 text-white font-bold rounded-lg shadow-md hover:bg-red-700 transition duration-150">
                                🗑️ Hapus Data
                            </button>
                        </form>
                    </div>

                </div>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div
                    class="mb-6 p-4 bg-green-100 text-green-800 border-l-4 border-green-500 rounded-lg font-medium shadow-md">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any() || session('error'))
                <div class="mb-6 p-4 bg-red-100 text-red-800 border-l-4 border-red-500 rounded-lg font-medium shadow-md">
                    **Error:** {{ $errors->first() ?? session('error') }}
                </div>
            @endif

            {{-- 2. TABBED UI (REKOMENDASI vs HISTORICAL vs WELL MATI) --}}
            <div class="mb-8">
                <div class="flex border-b border-gray-300">
                    <button id="tab-recom" onclick="switchTab('recom')"
                        class="px-6 py-2 text-sm font-bold border-b-2 transition duration-200 ease-in-out text-indigo-600 border-indigo-600">
                        Tindak Lanjut Mendesak ({{ count($toVisit) }})
                    </button>
                    <button id="tab-dead" onclick="switchTab('dead')"
                        class="px-6 py-2 text-sm font-semibold border-b-2 transition duration-200 ease-in-out text-gray-600 border-transparent hover:border-gray-400">
                        Well Mati Total (<span id="dead-well-count">{{ count($deadWells) }}</span>)
                    </button>
                    <button id="tab-history" onclick="switchTab('history');"
                        class="px-6 py-2 text-sm font-semibold border-b-2 transition duration-200 ease-in-out text-gray-600 border-transparent hover:border-gray-400">
                        Data Historis Well (<span id="total-reports-display">{{ count($wellReports) }}</span>)
                    </button>
                </div>

                {{-- KONTEN TAB 1: REKOMENDASI --}}
                <div id="content-recom" class="pt-6">
                    <div class="p-6 rounded-xl shadow-lg border-l-4 border-red-600 bg-gray-50">
                        <h2 class="text-xl font-bold text-red-700 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 animate-pulse" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Well dengan Bad Availability ({{ count($toVisit) }})
                        </h2>

                        <div class="max-h-[400px] overflow-y-auto">
                            <ul id="recom-list" class="space-y-4 text-gray-700 pr-2">
                                @forelse($toVisit as $v)
                                    @php
                                        $todayAvail = $v['well_data']->availability;
                                        $prevAvail = $v['prev_availability'];
                                        $isDead = $todayAvail <= 1.0 && $prevAvail <= 1.0;
                                        $isCritical = $todayAvail < 95.0;

                                        if ($isDead) {
                                            $statusText = 'MATI TOTAL';
                                            $statusClass = 'text-white bg-gray-700 border-gray-800';
                                            $rowClass = 'border-l-4 border-red-700';
                                            $availColor = 'text-red-700 font-extrabold';
                                        } else {
                                            $statusText = 'BAD AVAILABILITY';
                                            $statusClass = 'text-red-700 bg-red-100 border-red-300';
                                            $rowClass = 'border-l-4 border-amber-500';
                                            $availColor = 'text-amber-700 font-extrabold';
                                        }
                                    @endphp
                                    <li
                                        class="recom-item p-4 bg-white rounded-lg border {{ $rowClass }} shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center transform hover:scale-[1.005] transition duration-150">
                                        <div class="flex-1 min-w-0 mb-2 md:mb-0">
                                            <span
                                                class="font-extrabold text-xl text-gray-900 truncate block">{{ $v['well_data']->well_name }}
                                                ({{ $v['well_data']->well_code }})</span>
                                            <span class="text-sm text-gray-500 block">Cluster:
                                                {{ $v['well_data']->cluster }} | Area: {{ $v['well_data']->area }}</span>
                                        </div>
                                        <div class="text-right flex items-center space-x-4">
                                            <div class="w-32 text-center flex-shrink-0">
                                                <span
                                                    class="inline-block px-3 py-1 text-xs font-bold rounded-full border {{ $statusClass }}">
                                                    {{ $statusText }}
                                                </span>
                                            </div>
                                            <div>
                                                <span class="text-xs font-semibold text-gray-500 block uppercase">Avail.
                                                    Hari Ini</span>
                                                <span
                                                    class="text-3xl font-black {{ $availColor }}">{{ number_format($v['well_data']->availability, 4, '.', '') }}%</span>
                                            </div>
                                            <div class="border-l pl-4">
                                                <span class="text-xs font-semibold text-gray-500 block uppercase">Avail.
                                                    Kemarin</span>
                                                <span
                                                    class="text-lg font-bold {{ $prevAvail < 95.0 ? 'text-amber-600' : 'text-gray-600' }}">
                                                    {{ number_format($v['prev_availability'], 4, '.', '') }}%
                                                </span>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li id="no-recom-message"
                                        class="p-6 text-center bg-green-50 text-green-800 rounded-lg font-semibold border border-green-300">
                                        ✅ Tidak ada well dengan bad availability untuk tanggal ini.
                                        <a href="{{ route('assignment.create', ['date' => $date]) }}"
                                            class="block mt-3 text-indigo-600 font-bold hover:text-indigo-800 underline">
                                            → Klik di sini untuk membuat Laporan Penugasan Manual
                                        </a>
                                    </li>
                                @endforelse
                            </ul>
                        </div>

                        {{-- Kontrol Pagination Rekomendasi & Tombol Assignment --}}
                        <div class="mt-6 p-4 border-t border-gray-200 flex justify-end items-center">
                            <div class="space-x-2 flex">
                                @if (count($toVisit) > 0)
                                    <a href="{{ route('assignment.create', ['date' => $date]) }}"
                                        class="px-4 py-2.5 bg-indigo-600 text-white font-bold rounded-lg shadow-md hover:bg-indigo-700 transition duration-150 transform hover:scale-[1.02]">
                                        Buat Laporan Penugasan Baru
                                    </a>
                                @endif
                                {{-- Pagination Buttons (Front-end JS logic handles these) --}}
                                <span id="recom-page-info" class="text-sm text-gray-600 flex items-center pr-2"></span>
                                <button type="button" id="recom-prev-btn" onclick="changeRecomPage(-1)" disabled
                                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition duration-150">
                                    ← Sebelumnya
                                </button>
                                <button type="button" id="recom-next-btn" onclick="changeRecomPage(1)"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700 transition duration-150">
                                    Berikutnya →
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KONTEN TAB 2: WELL MATI TOTAL --}}
                <div id="content-dead" class="pt-6 hidden">
                    <div class="p-6 rounded-xl shadow-lg border-l-4 border-gray-700 bg-gray-50">
                        <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z">
                                </path>
                            </svg>
                            Well Mati Total ({{ count($deadWells) }})
                        </h2>

                        <div class="max-h-[400px] overflow-y-auto">
                            <ul id="dead-well-list" class="space-y-4 text-gray-700 pr-2">
                                @forelse($deadWells as $deadWell)
                                    <li
                                        class="dead-well-item p-4 bg-white rounded-lg border border-l-4 border-gray-700 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center transform hover:scale-[1.005] transition duration-150">
                                        <div class="flex-1 min-w-0 mb-2 md:mb-0">
                                            <span
                                                class="font-extrabold text-xl text-gray-900 truncate block">{{ $deadWell['well_data']->well_name }}
                                                ({{ $deadWell['well_data']->well_code }})</span>
                                            <span class="text-sm text-gray-500 block">Cluster:
                                                {{ $deadWell['well_data']->cluster }} | Area: {{ $deadWell['well_data']->area }}</span>
                                        </div>
                                        <div class="text-right flex items-center space-x-4">
                                            <div class="w-32 text-center flex-shrink-0">
                                                <span
                                                    class="inline-block px-3 py-1 text-xs font-bold rounded-full border text-white bg-gray-700 border-gray-800">
                                                    MATI TOTAL
                                                </span>
                                            </div>
                                            <div>
                                                <span class="text-xs font-semibold text-gray-500 block uppercase">Avail.
                                                    Hari Ini</span>
                                                <span
                                                    class="text-3xl font-black text-red-700">{{ number_format($deadWell['well_data']->availability, 4, '.', '') }}%</span>
                                            </div>
                                            <div class="border-l pl-4">
                                                <span class="text-xs font-semibold text-gray-500 block uppercase">Avail.
                                                    Kemarin</span>
                                                <span class="text-lg font-bold text-gray-600">
                                                    {{ number_format($deadWell['prev_availability'], 4, '.', '') }}%
                                                </span>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li id="no-dead-well-message"
                                        class="p-6 text-center bg-green-50 text-green-800 rounded-lg font-semibold border border-green-300">
                                        ✅ Tidak ada well yang mati total untuk tanggal ini.
                                    </li>
                                @endforelse
                            </ul>
                        </div>

                        {{-- Kontrol Pagination Well Mati --}}
                        <div class="mt-6 p-4 border-t border-gray-200 flex justify-end items-center">
                            <div class="space-x-2 flex">
                                <span id="dead-well-page-info" class="text-sm text-gray-600 flex items-center pr-2"></span>
                                <button type="button" id="dead-well-prev-btn" onclick="changeDeadWellPage(-1)" disabled
                                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition duration-150">
                                    ← Sebelumnya
                                </button>
                                <button type="button" id="dead-well-next-btn" onclick="changeDeadWellPage(1)"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700 transition duration-150">
                                    Berikutnya →
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KONTEN TAB 3: DATA HISTORIS --}}
                <div id="content-history" class="pt-6 hidden">
                    <div id="historical-content-area">

                        {{-- START: Filter Historis --}}
                        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 mb-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-4 4v10m-4-10h8"></path>
                                </svg>
                                Filter Rentang Data Historis
                            </h2>
                            <form id="historical-filter-form" onsubmit="event.preventDefault(); loadHistoricalData(true);"
                                class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                                <div>
                                    <label for="date_start_filter"
                                        class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Awal</label>
                                    <input type="date" name="date_start" id="date_start_filter"
                                        class="w-full border border-gray-300 rounded-lg p-2.5 text-sm shadow-sm">
                                </div>
                                <div>
                                    <label for="date_end_filter"
                                        class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Akhir</label>
                                    <input type="date" name="date_end" id="date_end_filter"
                                        class="w-full border border-gray-300 rounded-lg p-2.5 text-sm shadow-sm">
                                </div>
                                <div class="col-span-2">
                                    <button type="submit"
                                        class="w-full px-4 py-2.5 bg-indigo-600 text-white font-bold rounded-lg shadow-md hover:bg-indigo-700 transition duration-150">
                                        Tampilkan Rentang
                                    </button>
                                </div>
                            </form>
                        </div>
                        {{-- END: Filter Historis --}}

                        {{-- Konten Tabel Historis (AJAX Target) --}}
                        <div id="historical-table-container"
                            class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                            {{-- AJAX WILL RENDER HERE --}}
                            <h2 class="text-xl font-bold text-gray-800 mb-4">Detail Data Historis Well</h2>
                            <div class="relative shadow-md rounded-lg border overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead class="bg-gray-800 text-white sticky top-0 shadow-md">
                                        <tr>
                                            <th
                                                class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider sticky left-0 bg-gray-800 z-20 border-r border-gray-600 w-40">
                                                WELL NAME (RTU ID)</th>
                                            <th
                                                class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider w-16">
                                                AREA</th>
                                            <th
                                                class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider w-20">
                                                CLUSTER</th>

                                            @foreach ($dateHeaders as $dateHeader)
                                                @php
                                                    $colDate = \Carbon\Carbon::parse($dateHeader);
                                                    $isToday = $colDate->toDateString() === $date;
                                                @endphp
                                                <th
                                                    class="px-3 py-3 text-center text-xs font-extrabold uppercase tracking-wider border-l border-gray-600 whitespace-nowrap w-24 {{ $isToday ? 'bg-indigo-600' : '' }}">
                                                    {{ $colDate->isoFormat('D MMM') }}
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-100" id="historical-tbody">
                                        @forelse ($wellReports as $r)
                                            <tr
                                                class="history-item well-history-row hover:bg-gray-50 transition duration-100">
                                                <td
                                                    class="px-4 py-3 whitespace-nowrap text-sm font-bold text-gray-900 sticky left-0 bg-white z-10 border-r border-gray-200">
                                                    {{ $r['well_name'] }} ({{ $r['well_code'] }})
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                                    {{ $r['area'] }}</td>
                                                <td
                                                    class="px-4 py-3 whitespace-nowrap text-sm font-medium text-indigo-700">
                                                    {{ $r['cluster'] }}</td>

                                                @foreach ($dateHeaders as $dateHeader)
                                                    @php
                                                        $availability = $r['history'][$dateHeader] ?? null;
                                                        $isLow = $availability !== null && $availability < 95.0;
                                                        $isTodayCol =
                                                            \Carbon\Carbon::parse($dateHeader)->toDateString() ===
                                                            $date;

                                                        $cellClass = '';
                                                        if ($availability === null) {
                                                            $cellClass = 'text-gray-400 bg-gray-100 font-light';
                                                        } elseif ($isLow) {
                                                            $cellClass =
                                                                'text-red-800 font-extrabold bg-red-100/70 shadow-inner';
                                                        } else {
                                                            $cellClass = 'text-green-700 font-semibold';
                                                        }
                                                        // Highlight kolom Hari Ini
                                                        if ($isTodayCol) {
                                                            $cellClass .= ' border-2 border-indigo-400';
                                                        }
                                                    @endphp
                                                    <td
                                                        class="px-3 py-2 text-sm text-center border-l border-gray-200 whitespace-nowrap {{ $cellClass }}">
                                                        @if ($availability !== null)
                                                            {{ number_format($availability, 4, '.', '') }}%
                                                        @else
                                                            <span title="Data tidak tersedia">-</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ count($dateHeaders) + 3 }}"
                                                    class="p-8 text-center text-gray-500 bg-gray-50 font-medium text-lg">
                                                    ❌ Tidak ada data Well yang ditemukan. Silakan import CSV.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Kontrol Pagination Historis --}}
                            <div id="history-pagination-controls"
                                class="p-3 bg-white border-t border-gray-200 flex justify-between items-center mt-4">
                                <span id="history-page-info" class="text-sm text-gray-600"></span>
                                <div class="space-x-2">
                                    <button type="button" id="history-prev-btn" onclick="changeHistoryPage(-1)" disabled
                                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition duration-150">
                                        ← Sebelumnya
                                    </button>
                                    <button type="button" id="history-next-btn" onclick="changeHistoryPage(1)"
                                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700 transition duration-150">
                                        Berikutnya →
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ROWS_PER_PAGE = 10;
        let currentRecomPage = 1;
        let currentDeadWellPage = 1;
        let currentHistoryPage = 1;

        let recomItems = [];
        let deadWellItems = [];
        let historyItems = [];

        let totalRecomPages = 0;
        let totalDeadWellPages = 0;
        let totalHistoryPages = 0;

        // --- INISIASI DAN LOAD DATA ---
        document.addEventListener('DOMContentLoaded', () => {
            recomItems = document.querySelectorAll('.recom-item');
            deadWellItems = document.querySelectorAll('.dead-well-item');
            historyItems = document.querySelectorAll('#historical-table-container .history-item');
            
            totalRecomPages = Math.ceil(recomItems.length / ROWS_PER_PAGE);
            totalDeadWellPages = Math.ceil(deadWellItems.length / ROWS_PER_PAGE);
            totalHistoryPages = Math.ceil(historyItems.length / ROWS_PER_PAGE);

            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab') || 'recom';

            updateRecomControls();
            updateDeadWellControls();
            updateHistoryControls();

            // Panggil loadHistoricalData() jika tab history aktif untuk filter rentang
            if (activeTab === 'history') {
                loadHistoricalData(false);
            } else if (activeTab === 'dead') {
                switchTab('dead', false);
            } else {
                switchTab('recom', false);
            }
        });

        // --- LOGIC TAB SWITCHING ---
        function switchTab(tabId, triggerAjax = true) {
            const tabs = ['recom', 'dead', 'history'];

            // Simpan state tab ke URL
            const url = new URL(window.location.href);
            url.searchParams.set('tab', tabId);
            window.history.pushState({}, '', url.toString());

            tabs.forEach(id => {
                const btn = document.getElementById(`tab-${id}`);
                const content = document.getElementById(`content-${id}`);

                const isActive = (id === tabId);

                btn.classList.toggle('text-indigo-600', isActive);
                btn.classList.toggle('border-indigo-600', isActive);
                btn.classList.toggle('font-bold', isActive);
                btn.classList.toggle('text-gray-600', !isActive);
                btn.classList.toggle('border-transparent', !isActive);
                btn.classList.toggle('font-semibold', !isActive);

                content.classList.toggle('hidden', !isActive);
            });

            if (tabId === 'recom') {
                displayRecomPage(currentRecomPage);
            } else if (tabId === 'dead') {
                displayDeadWellPage(currentDeadWellPage);
            } else if (triggerAjax) {
                loadHistoricalData(false);
            }
        }

        // --- FUNGSI AJAX UTAMA ---
        function loadHistoricalData(isFilterRangeClicked) {
            // Ambil filter umum
            const search = document.getElementById('search').value;
            const cluster = document.getElementById('cluster').value;

            // Ambil tanggal aktif utama dari filter Rekomendasi (untuk default view historis)
            const activeDate = document.getElementById('date_filter').value;

            const params = new URLSearchParams();

            let dateStart = document.getElementById('date_start_filter').value;
            let dateEnd = document.getElementById('date_end_filter').value;

            // Logika Filter: Jika tombol rentang ditekan ATAU salah satu field rentang terisi
            if (isFilterRangeClicked || dateStart || dateEnd) {
                params.set('date_start', dateStart);
                params.set('date_end', dateEnd);

                // Validasi sederhana
                if (dateStart && dateEnd && new Date(dateStart) > new Date(dateEnd)) {
                    alert("Tanggal Akhir tidak boleh sebelum Tanggal Awal.");
                    return;
                }
            } else {
                // Jika tidak ada filter rentang, gunakan TANGGAL AKTIF UTAMA sebagai filter tunggal (sesuai permintaan)
                params.set('active_date', activeDate);
            }

            // Selalu kirim filter pencarian umum
            if (search) params.set('search', search);
            if (cluster) params.set('cluster', cluster);


            const url = "{{ route('welldata.historical.ajax') }}";
            const container = document.getElementById('historical-table-container');

            // Tampilkan loading state
            container.innerHTML =
                '<div class="text-center p-8 text-indigo-600 font-semibold text-lg"><svg class="animate-spin h-5 w-5 mr-3 inline" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none" class="opacity-25"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memuat data historis...</div>';

            fetch(url + "?" + params.toString())
                .then(response => response.json())
                .then(data => {
                    const activeDateForHighlight = document.getElementById('date_filter').value;
                    container.innerHTML = renderHistoricalTable(data.wellReports, data.dateHeaders,
                        activeDateForHighlight);

                    document.getElementById('total-reports-display').innerText = data.totalReports;

                    // Re-initialize pagination for the new content
                    historyItems = document.querySelectorAll('#historical-table-container .history-item');
                    totalHistoryPages = Math.ceil(historyItems.length / ROWS_PER_PAGE);
                    currentHistoryPage = 1;
                    displayHistoryPage(currentHistoryPage);

                })
                .catch(error => {
                    console.error('Error fetching historical data:', error);
                    container.innerHTML =
                        '<div class="p-8 text-center bg-red-100 text-red-800 rounded-lg">Gagal memuat data historis. Silakan coba lagi.</div>';
                });
        }

        // --- FUNGSI RENDERING TABLE DARI JAVASCRIPT ---
        function renderHistoricalTable(wellReports, dateHeaders) {
            let headerHtml = '';
            dateHeaders.forEach(date => {
                const dateDisplay = new Date(date).toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'short'
                }).toUpperCase().replace(/\./g, '');
                // Highlight kolom tanggal yang sama dengan tanggal aktif di header utama
                const isActiveCol = (new Date(date)).toDateString() === (new Date(document.getElementById(
                    'date_filter').value)).toDateString();
                const headerClass = isActiveCol ? 'bg-indigo-600' : '';

                headerHtml +=
                    `<th class="px-3 py-3 text-center text-xs font-extrabold uppercase tracking-wider border-l border-gray-600 whitespace-nowrap w-24 ${headerClass}">${dateDisplay}</th>`;
            });

            let bodyHtml = '';
            if (wellReports.length === 0) {
                const colspanCount = dateHeaders.length + 3;
                bodyHtml =
                    `<tr><td colspan="${colspanCount}" class="p-8 text-center text-gray-500 bg-gray-50 font-medium text-lg">❌ Tidak ada data Well yang ditemukan dalam rentang ini.</td></tr>`;
            } else {
                wellReports.forEach(r => {
                    let cellHtml = '';
                    dateHeaders.forEach(dateKey => {
                        const availability = r.history[dateKey];
                        let cellClass = '';
                        let cellContent = '-';
                        const isLow = availability !== null && availability < 95.0;
                        const isTodayCol = (new Date(dateKey)).toDateString() === (new Date(document
                            .getElementById('date_filter').value)).toDateString();

                        if (availability !== null) {
                            const formattedAvail = parseFloat(availability).toFixed(4) + '%';
                            cellContent = formattedAvail;

                            if (availability < 95.0) {
                                cellClass = 'text-red-800 font-extrabold bg-red-100/70 shadow-inner';
                            } else {
                                cellClass = 'text-green-700 font-semibold';
                            }
                        } else {
                            cellClass = 'text-gray-400 bg-gray-100 font-light';
                        }

                        // Highlight kolom Hari Ini
                        if (isTodayCol) {
                            cellClass += ' border-2 border-indigo-400';
                        }

                        cellHtml +=
                            `<td class="px-3 py-2 text-sm text-center border-l border-gray-200 whitespace-nowrap ${cellClass}">${cellContent}</td>`;
                    });

                    bodyHtml += `
                    <tr class="history-item well-history-row hover:bg-blue-50 transition duration-100">
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-bold text-gray-900 sticky left-0 bg-white z-10 border-r border-gray-200">
                            ${r.well_name} (${r.well_code})
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">${r.area}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-indigo-700">${r.cluster}</td>
                        ${cellHtml}
                    </tr>
                `;
                });
            }


            // Mengembalikan markup HTML penuh
            return `
            <h2 class="text-xl font-bold text-gray-800 mb-4">Detail Data Historis Well</h2>
            <div class="relative shadow-md rounded-lg border overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-800 text-white sticky top-0 shadow-md">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider sticky left-0 bg-gray-800 z-20 border-r border-gray-600 w-40">WELL NAME (RTU ID)</th>
                            <th class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider w-16">AREA</th>
                            <th class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider w-20">CLUSTER</th>
                            ${headerHtml}
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100" id="historical-tbody">
                        ${bodyHtml}
                    </tbody>
                </table>
            </div>
            
            <div id="history-pagination-controls" class="p-3 bg-white border-t border-gray-200 flex justify-between items-center mt-4">
                <span id="history-page-info" class="text-sm text-gray-600"></span>
                <div class="space-x-2">
                    <button type="button" id="history-prev-btn" onclick="changeHistoryPage(-1)" disabled class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition duration-150">
                        ← Sebelumnya
                    </button>
                    <button type="button" id="history-next-btn" onclick="changeHistoryPage(1)" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700 transition duration-150">
                        Berikutnya →
                    </button>
                </div>
            </div>
        `;
        }

        // --- PAGINATION LOGIC: REKOMENDASI ---
        function displayRecomPage(page) {
            currentRecomPage = page;
            const start = (page - 1) * ROWS_PER_PAGE;
            const end = start + ROWS_PER_PAGE;

            recomItems.forEach((item, index) => {
                item.style.display = (index >= start && index < end) ? 'flex' : 'none';
            });

            updateRecomControls();
        }

        function changeRecomPage(step) {
            let newPage = currentRecomPage + step;
            if (newPage >= 1 && newPage <= totalRecomPages) {
                displayRecomPage(newPage);
            }
        }

        function updateRecomControls() {
            const prevBtn = document.getElementById('recom-prev-btn');
            const nextBtn = document.getElementById('recom-next-btn');
            const pageInfo = document.getElementById('recom-page-info');

            if (recomItems.length === 0) {
                if (pageInfo) pageInfo.innerText = "0 Well ditampilkan.";
                if (prevBtn) prevBtn.disabled = true;
                if (nextBtn) nextBtn.disabled = true;
                return;
            }

            const endDisplay = Math.min(recomItems.length, currentRecomPage * ROWS_PER_PAGE);

            if (prevBtn) prevBtn.disabled = currentRecomPage === 1;
            if (nextBtn) nextBtn.disabled = currentRecomPage === totalRecomPages;

            if (pageInfo) pageInfo.innerText =
                `Menampilkan ${endDisplay} dari ${recomItems.length} Well. (Halaman ${currentRecomPage}/${totalRecomPages})`;
        }

        // --- PAGINATION LOGIC: WELL MATI ---
        function displayDeadWellPage(page) {
            currentDeadWellPage = page;
            const start = (page - 1) * ROWS_PER_PAGE;
            const end = start + ROWS_PER_PAGE;

            deadWellItems.forEach((item, index) => {
                item.style.display = (index >= start && index < end) ? 'flex' : 'none';
            });

            updateDeadWellControls();
        }

        function changeDeadWellPage(step) {
            let newPage = currentDeadWellPage + step;
            if (newPage >= 1 && newPage <= totalDeadWellPages) {
                displayDeadWellPage(newPage);
            }
        }

        function updateDeadWellControls() {
            const prevBtn = document.getElementById('dead-well-prev-btn');
            const nextBtn = document.getElementById('dead-well-next-btn');
            const pageInfo = document.getElementById('dead-well-page-info');

            if (deadWellItems.length === 0) {
                if (pageInfo) pageInfo.innerText = "0 Well ditampilkan.";
                if (prevBtn) prevBtn.disabled = true;
                if (nextBtn) nextBtn.disabled = true;
                return;
            }

            const endDisplay = Math.min(deadWellItems.length, currentDeadWellPage * ROWS_PER_PAGE);

            if (prevBtn) prevBtn.disabled = currentDeadWellPage === 1;
            if (nextBtn) nextBtn.disabled = currentDeadWellPage === totalDeadWellPages;

            if (pageInfo) pageInfo.innerText =
                `Menampilkan ${endDisplay} dari ${deadWellItems.length} Well. (Halaman ${currentDeadWellPage}/${totalDeadWellPages})`;
        }

        // --- PAGINATION LOGIC: HISTORICAL DATA ---
        function displayHistoryPage(page) {
            currentHistoryPage = page;
            const start = (page - 1) * ROWS_PER_PAGE;
            const end = start + ROWS_PER_PAGE;

            historyItems.forEach((item, index) => {
                item.style.display = (index >= start && index < end) ? '' : 'none';
            });

            updateHistoryControls();
        }

        function changeHistoryPage(step) {
            let newPage = currentHistoryPage + step;
            if (newPage >= 1 && newPage <= totalHistoryPages) {
                displayHistoryPage(newPage);
            }
        }

        function updateHistoryControls() {
            const prevBtn = document.getElementById('history-prev-btn');
            const nextBtn = document.getElementById('history-next-btn');
            const pageInfo = document.getElementById('history-page-info');

            if (historyItems.length === 0) {
                if (pageInfo) pageInfo.innerText = "0 Well ditampilkan.";
                if (prevBtn) prevBtn.disabled = true;
                if (nextBtn) nextBtn.disabled = true;
                return;
            }

            const endDisplay = Math.min(historyItems.length, currentHistoryPage * ROWS_PER_PAGE);

            if (prevBtn) prevBtn.disabled = currentHistoryPage === 1;
            if (nextBtn) nextBtn.disabled = currentHistoryPage === totalHistoryPages;

            if (pageInfo) pageInfo.innerText =
                `Menampilkan ${endDisplay} dari ${historyItems.length} Well. (Halaman ${currentHistoryPage}/${totalHistoryPages})`;
        }
    </script>
@endsection