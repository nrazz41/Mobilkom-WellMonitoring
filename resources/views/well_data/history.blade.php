@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 lg:p-8 bg-white shadow-2xl rounded-xl border border-gray-100">
    
    <header class="mb-8 border-b-2 border-indigo-200 pb-4">
        <h1 class="text-3xl font-extrabold text-gray-900 flex items-center">
            <svg class="w-7 h-7 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.523 5.754 18 7.5 18s3.332.477 4.5 1.247m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.523 18.246 18 16.5 18s-3.332.477-4.5 1.247"></path></svg>
            Riwayat Well: 
            <span class="text-indigo-600 ml-2">{{ $wellName ?? ($searchTerm ? 'Pencarian' : 'Well Bermasalah') }}</span>
        </h1>
    </header>
    
    {{-- Form Pencarian Well (Fokus Utama) --}}
    <div class="mb-8 p-6 bg-indigo-50 rounded-xl shadow-md border border-indigo-200">
        <form method="GET" action="{{ route('welldata.history') }}" class="flex flex-col md:flex-row space-y-3 md:space-y-0 md:space-x-4 items-end">
            <div class="flex-1 w-full">
                <label for="well_code_search" class="block text-sm font-semibold text-gray-700 mb-1">Cari Well (RTU ID, Cluster, Nama):</label>
                <input type="text" name="well_code" id="well_code_search" value="{{ $searchTerm }}" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" placeholder="Masukkan RTU ID, Cluster Code, atau Well Name">
            </div>
            <button type="submit" class="w-full md:w-auto px-6 py-2.5 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition duration-150 shadow-lg">
                Tampilkan Riwayat
            </button>
        </form>
    </div>

    {{-- 🚨 LOGIC TAMPILAN DEFAULT (Well Bermasalah Historis) --}}
    @if (!$wellCode || $problematicWells->isNotEmpty())
        <h2 class="text-xl font-bold text-red-700 mb-4">
            @if ($searchTerm)
                Hasil Pencarian:
            @else
                Well Bermasalah Historis (< 95%)
            @endif
        </h2>
        <p class="text-gray-600 mb-6">
            @if ($searchTerm)
                Daftar Well yang sesuai dengan kata kunci **"{{ $searchTerm }}"** dan pernah memiliki Availabilitas rendah.
            @else
                Daftar berikut menunjukkan Well yang pernah mengalami masalah. Masukkan Well Code di atas atau klik tombol untuk melihat log lengkap.
            @endif
        </p>

        <div class="relative overflow-x-auto shadow-lg rounded-xl border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-indigo-500 text-white shadow-inner">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase">Well Name (Code)</th>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase">Cluster</th>
                        <th class="px-4 py-3 text-center text-xs font-extrabold uppercase">Terakhir Bermasalah</th>
                        <th class="px-4 py-3 text-center text-xs font-extrabold uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse ($problematicWells as $well)
                        <tr class="hover:bg-red-50">
                            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{ $well->well_name }} (<span class="text-gray-500 font-normal">{{ $well->well_code }}</span>)</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $well->cluster }}</td>
                            <td class="px-4 py-3 text-center text-sm text-red-600 font-semibold">
                                {{ $well->last_issue_date ? \Carbon\Carbon::parse($well->last_issue_date)->isoFormat('D MMMM Y') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-center text-sm font-medium">
                                <a href="{{ route('welldata.history', ['well_code' => $well->well_code]) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-semibold transition">
                                    Lihat Log
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-gray-500 italic 
                                @if ($searchTerm) bg-yellow-50 @else bg-green-50 @endif">
                                @if ($searchTerm)
                                    Tidak ada Well dengan Availabilitas rendah yang sesuai dengan kata kunci Anda.
                                @else
                                    🎉 Tidak ada Well yang tercatat memiliki Availability di bawah 95%.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    @elseif ($wellCode && !empty($log)) 
        
        {{-- TAMPILAN DETAIL LOG KRONOLOGIS (Well Code ditemukan dan memiliki log) --}}
        <h2 class="text-xl font-bold text-gray-800 mb-4">Log Kunjungan Lapangan & Tindak Lanjut</h2>
        
        <div class="relative overflow-x-auto shadow-lg rounded-xl border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-800 text-white sticky top-0 shadow-sm">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase" style="width: 10%;">TANGGAL</th>
                        <th class="px-4 py-3 text-center text-xs font-extrabold uppercase" style="width: 5%;">AVAIL. %</th>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase" style="width: 15%;">PMCOW</th>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase" style="width: 20%;">FINDING</th>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase" style="width: 25%;">ACTION</th>
                        <th class="px-4 py-3 text-center text-xs font-extrabold uppercase" style="width: 10%;">STATUS</th>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase" style="width: 15%;">REMARKS</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    
                    {{-- Loop melalui setiap entri log (tanggal) --}}
                    @foreach ($log as $entry)
                        @php
                            $isLow = $entry['status'] === 'RENDAH';
                            $assignments = $entry['assignments'];
                        @endphp

                        {{-- Loop melalui setiap assignment untuk tanggal tersebut --}}
                        @foreach ($assignments as $index => $assign)
                            @php
                                $rowClass = $assign->is_visited 
                                    ? 'bg-white hover:bg-gray-100' 
                                    : 'bg-yellow-50 hover:bg-yellow-100 border-l-4 border-yellow-500';

                                $statusText = $assign->is_visited ? 'VISITED' : 'NOT VISITED';
                                $statusColor = $assign->is_visited ? 'text-green-600 bg-green-100' : 'text-red-600 bg-red-100';
                            @endphp
                            
                            <tr class="{{ $rowClass }}">
                                {{-- Kolom statis (Tanggal dan Avail.) yang muncul di setiap baris assignment --}}
                                <td class="px-4 py-3 text-sm font-bold text-gray-800">
                                    {{ $entry['date']->isoFormat('D MMM Y') }}
                                </td>
                                <td class="px-4 py-3 text-center text-sm font-extrabold {{ $isLow ? 'text-red-700' : 'text-green-700' }}">
                                    {{ number_format($entry['availability'], 2, '.', '') }}%
                                </td>
                                
                                {{-- FIELD REPORT DATA --}}
                                <td class="px-4 py-3 text-sm font-semibold">{{ $assign->report->cluster_lead }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 max-w-xs truncate" title="{{ $assign->finding ?? 'N/A' }}">{{ $assign->finding ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 max-w-xs truncate" title="{{ $assign->action ?? 'N/A' }}">{{ $assign->action ?? '-' }}</td>
                                
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-block px-3 py-1 text-xs font-bold rounded-full {{ $statusColor }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-500 max-w-[100px] truncate" title="{{ $assign->remarks ?? 'N/A' }}">{{ $assign->remarks ?? '-' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        {{-- TAMPILAN JIKA WELL DICARI TAPI TIDAK ADA RIWAYAT PENUGASAN/WELL TIDAK DITEMUKAN --}}
        <div class="p-6 text-center text-gray-600 bg-red-50 rounded-lg border border-red-300">
            <p class="font-bold text-xl text-red-800 mb-2">Riwayat Kunjungan Tidak Ditemukan ⚠️</p>
            <p>Well Code/Pencarian **{{ $searchTerm }}** tidak ditemukan atau tidak memiliki catatan penugasan lapangan (*assignment*) yang dibuat.</p>
            <p class="mt-2">Silakan coba kata kunci lain atau masukkan **RTU ID** yang valid.</p>
        </div>
    @endif
</div>
@endsection