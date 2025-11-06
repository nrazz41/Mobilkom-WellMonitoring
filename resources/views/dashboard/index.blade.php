@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4 md:p-8 lg:p-12 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-2xl rounded-xl border border-gray-100 p-8 lg:p-10">

            {{-- Header Dashboard --}}
            <header class="mb-8 border-b-2 border-gray-200 pb-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <h1 class="text-4xl font-extrabold text-gray-900 flex items-center mb-2 md:mb-0">
                        <svg class="w-8 h-8 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 8v8m-4-5v5m-4-2v2m-2-12h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z">
                            </path>
                        </svg>
                        Dashboard Utama Monitoring Well
                    </h1>
                    <div class="text-right mt-1">
                        {{-- Tanggal Data Terakhir dari DB (Statis - Menunjukkan data yang dihitung) --}}
                        <p class="text-sm text-gray-500">Data Terakhir Per: <span
                                class="font-bold text-gray-700">{{ $displayDate }}</span></p>

                        {{-- JAM REAL-TIME (Dynamic JS Clock - Menunjukkan Waktu Sekarang) --}}
                        <p class="text-md font-semibold text-indigo-700"><span id="live-clock" class="text-lg"></span> WIB
                        </p>
                    </div>
                </div>
            </header>

            {{-- 1. KPI UTAMA (Tiles - Fokus pada Keterbacaan dan Urgensi) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

                {{-- KPI 1: Total Well (Foundation) --}}
                <div
                    class="p-6 bg-white rounded-xl shadow-lg border-l-4 border-gray-400 transform hover:scale-[1.02] transition duration-300">
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Well Terdaftar</p>
                    <p class="text-4xl font-extrabold text-gray-900 mt-2">
                        {{ number_format($totalWells) }}
                    </p>
                    <p class="text-xs text-gray-500 mt-2">Jumlah keseluruhan well unik.</p>
                </div>

                {{-- KPI 2: Well Mendesak (< 95%) - Highlighting Urgency --}}
                <div
                    class="p-6 bg-white rounded-xl shadow-2xl border-l-4 border-red-600 transform hover:shadow-red-300/50 hover:scale-[1.02] transition duration-300">
                    <p class="text-sm font-bold text-red-600 uppercase tracking-wider">Well Perlu Tindak Lanjut</p>
                    <p class="text-4xl font-extrabold text-red-700 mt-2 flex items-baseline">
                        {{ number_format($lowAvailWellsCount ?? 0) }}
                        <span class="text-base font-normal ml-2 text-gray-600">Well</span>
                    </p>
                    <p class="text-xs text-gray-500 mt-2">Availabilitas di bawah ambang batas 95%.</p>
                </div>

                {{-- KPI 3: Laporan Aktif (Action/Workload) --}}
                <div
                    class="p-6 bg-white rounded-xl shadow-lg border-l-4 border-yellow-500 transform hover:scale-[1.02] transition duration-300">
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Laporan Aktif / Draft</p>
                    <p class="text-4xl font-extrabold text-yellow-700 mt-2">
                        {{ number_format($activeReportsCount ?? 0) }}
                    </p>
                    <p class="text-xs text-gray-500 mt-2">Laporan penugasan yang belum selesai.</p>
                </div>
            </div>

            {{-- Garis Pemisah --}}
            <div class="border-t border-gray-200 mb-8"></div>

            {{-- 2. CHART DAN AKTIVITAS TERBARU --}}
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

                {{-- Kolom Kiri: Visualisasi Data (3/5 Kolom) --}}
                <div class="lg:col-span-3 space-y-6">

                    {{-- Card 1: Top Common Remarks --}}
                    <div class="p-6 bg-white rounded-xl shadow-xl border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 8h10M7 12h10M7 16h10M9 4h6a2 2 0 012 2v12a2 2 0 01-2 2H9a2 2 0 01-2-2V6a2 2 0 012-2z">
                                </path>
                            </svg>
                            5 Remark Lapangan Paling Sering Ditemukan
                        </h2>
                        <div class="space-y-4">
                            @forelse ($topRemarks as $remark)
                                @php
                                    $totalAllRemarks = $topRemarks->sum('count');
                                    $percentage = $totalAllRemarks > 0 ? ($remark->count / $totalAllRemarks) * 100 : 0;
                                    $percentageDisplay = number_format($percentage, 0);
                                @endphp
                                <div class="flex items-center space-x-4">
                                    <span class="font-semibold text-gray-700 w-56 truncate text-sm"
                                        title="{{ $remark->remarks }}">{{ $remark->remarks }}</span>
                                    <div class="flex-1 bg-indigo-100 rounded-full h-3">
                                        <div class="h-3 rounded-full bg-indigo-600 transition-all duration-500"
                                            style="width: {{ $percentageDisplay }}%"></div>
                                    </div>
                                    <span
                                        class="text-sm font-bold text-indigo-700 w-10 text-right">{{ $remark->count }}x</span>
                                </div>
                            @empty
                                <p class="text-gray-500 italic p-4 bg-gray-50 rounded-lg">Belum ada data remark yang
                                    tersimpan.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Card 2: Clusters Paling Bermasalah (Urgency Visual) --}}
                    <div class="p-6 bg-white rounded-xl shadow-xl border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Top Cluster dengan Availabilitas Rendah (Hari Ini)
                        </h2>

                        <div id="cluster-list-container" class="space-y-4 min-h-[150px]">
                            @forelse ($clusterLowAvail as $cluster)
                                @php
                                    $percentage =
                                        $lowAvailWellsCount > 0 ? ($cluster->total_low / $lowAvailWellsCount) * 100 : 0;
                                    $percentageDisplay = number_format($percentage, 0);
                                @endphp
                                <div class="cluster-item flex items-center space-x-4">
                                    <span class="font-bold text-gray-800 w-24">{{ $cluster->cluster }}</span>
                                    <div class="flex-1 bg-red-100 rounded-full h-3">
                                        <div class="h-3 rounded-full bg-red-600 transition-all duration-500"
                                            style="width: {{ $percentageDisplay }}%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-red-700 w-16 text-right">{{ $cluster->total_low }}
                                        Well</span>
                                </div>
                            @empty
                                <p id="no-cluster-message" class="text-gray-500 italic p-4 bg-gray-50 rounded-lg">Semua
                                    cluster dalam kondisi baik hari ini (Avail. > 95%).</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Aktivitas Terbaru (2/5 Kolom) --}}
                <div class="lg:col-span-2 p-6 bg-white rounded-xl shadow-xl border border-gray-100 h-fit">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Aktivitas Penugasan Terbaru
                    </h2>
                    <div class="space-y-4">
                        @forelse ($recentReports as $report)
                            <div
                                class="border-l-4 p-4 rounded-lg flex flex-col transition duration-150 hover:shadow-md
                            {{ $report->status == 'Completed' ? 'border-green-500 bg-green-50' : 'border-yellow-500 bg-yellow-50' }}">

                                <a href="{{ route('assignment.show', $report->id) }}"
                                    class="font-bold text-md text-gray-800 hover:text-indigo-600">
                                    Report #{{ $report->id }} - {{ $report->cluster_lead }}
                                </a>

                                <p class="text-xs text-gray-600 mt-1">
                                    Status: <span
                                        class="font-bold {{ $report->status == 'Completed' ? 'text-green-700' : 'text-yellow-700' }}">{{ $report->status }}</span>
                                    • {{ $report->assignments_count }} Well ditugaskan.
                                </p>

                                <span
                                    class="text-xs text-gray-500 mt-1">{{ $report->created_at->setTimezone('Asia/Jakarta')->isoFormat('D MMM Y, HH:mm') }}</span>
                            </div>
                        @empty
                            <p class="text-gray-500 italic p-4 bg-gray-50 rounded-lg">Belum ada laporan penugasan yang
                                dibuat.</p>
                        @endforelse
                    </div>

                    <div class="mt-6 text-center">
                        <a href="{{ route('assignment.index') }}"
                            class="inline-flex items-center text-indigo-600 font-semibold text-sm hover:text-indigo-800 transition duration-150 p-2 rounded-lg hover:bg-indigo-50">
                            Lihat Semua Laporan
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- JS CLOCK LOGIC (Fix untuk menampilkan TANGGAL dan WAKTU saat ini) ---
        function updateClock() {
            const now = new Date();

            // Format waktu (HH:mm:ss)
            const timeOptions = {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
                timeZone: 'Asia/Jakarta'
            };
            const timeString = now.toLocaleTimeString('id-ID', timeOptions);

            // Format tanggal (Hanya hari, tanggal, bulan)
            const dateOptions = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                timeZone: 'Asia/Jakarta'
            };
            const dateString = now.toLocaleDateString('id-ID', dateOptions);

            const clockElement = document.getElementById('live-clock');
            if (clockElement) {
                // Gabungkan Hari, Tanggal, dan Waktu
                clockElement.innerText = dateString + ' - ' + timeString;
            }
        }

        // Jalankan clock segera setelah DOM dimuat dan set interval 1 detik
        document.addEventListener('DOMContentLoaded', () => {
            updateClock();
            setInterval(updateClock, 1000);
        });
    </script>
@endsection
