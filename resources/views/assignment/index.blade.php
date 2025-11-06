@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4 md:p-6 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto">

            {{-- HEADER --}}
            <header class="mb-8">
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-clipboard-list text-indigo-600 mr-3 text-2xl"></i>
                            Laporan Penugasan Lapangan
                        </h1>
                        <div class="flex items-center mt-3 gap-3">
                            <div class="flex items-center text-sm text-gray-600 bg-white px-3 py-1.5 rounded-lg border">
                                <i class="fas fa-calendar-alt text-indigo-500 mr-2"></i>
                                @if ($isFiltering)
                                    {{ $currentStart->isoFormat('D MMM Y') }} - {{ $currentEnd->isoFormat('D MMM Y') }}
                                @else
                                    Semua Periode
                                @endif
                            </div>
                            <span class="bg-indigo-100 text-indigo-800 text-sm font-semibold px-3 py-1.5 rounded-lg">
                                Total: {{ $reports->count() }} Laporan
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('assignment.create') }}"
                        class="inline-flex items-center px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition duration-200 shadow-md">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Buat Penugasan
                    </a>
                </div>
            </header>

            {{-- NOTIFICATION --}}
            @if (session('success') || session('error'))
                <div class="mb-6 p-4 rounded-lg flex items-start 
                    @if (session('success')) bg-green-50 border border-green-200 @else bg-red-50 border border-red-200 @endif">
                    <i class="fas @if (session('success')) fa-check-circle text-green-500 @else fa-times-circle text-red-500 @endif mt-1 mr-3"></i>
                    <div>
                        <p class="font-semibold @if (session('success')) text-green-800 @else text-red-800 @endif">
                            {{ session('success') ? 'Berhasil' : 'Terjadi Kesalahan' }}
                        </p>
                        <p class="text-sm @if (session('success')) text-green-700 @else text-red-700 @endif mt-1">
                            {{ session('success') ?? session('error') }}
                        </p>
                    </div>
                </div>
            @endif

            {{-- FILTER SECTION --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {{-- Date Filter --}}
                    <div class="lg:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-filter text-indigo-600 mr-2"></i>
                            Filter Periode
                        </h3>
                        <form method="GET" action="{{ route('assignment.index') }}" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                                    <input type="date" name="start_date" required 
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        value="{{ $inputStart }}">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                                    <input type="date" name="end_date" required 
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        value="{{ $inputEnd }}">
                                </div>
                                <div class="flex space-x-2 items-end">
                                    <button type="submit"
                                        class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition duration-200">
                                        <i class="fas fa-search mr-1"></i>
                                        Filter
                                    </button>
                                    <a href="{{ route('assignment.index') }}"
                                        class="px-3 py-2 border border-gray-300 text-gray-700 bg-white rounded-lg hover:bg-gray-50 transition duration-150"
                                        title="Reset">
                                        <i class="fas fa-sync-alt"></i>
                                    </a>
                                </div>
                            </div>
                        </form>

                        {{-- Quick Actions --}}
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <div class="flex flex-wrap gap-3 items-center">
                                <a href="{{ route('assignment.index', ['start_date' => $today, 'end_date' => $today]) }}"
                                    class="inline-flex items-center px-3 py-1.5 bg-amber-100 text-amber-800 rounded-lg text-sm font-semibold hover:bg-amber-200 transition duration-150 border border-amber-300">
                                    <i class="fas fa-clock mr-2"></i>
                                    Hari Ini
                                </a>
                                <div class="text-sm text-gray-600 bg-gray-100 px-3 py-1.5 rounded-lg border">
                                    <i class="fas fa-industry mr-1 text-purple-500"></i>
                                    Total Well: <strong>{{ $reports->sum('assignments_count') }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Export Options --}}
                    <div class="lg:col-span-1 lg:border-l lg:pl-6 border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-download text-indigo-600 mr-2"></i>
                            Ekspor Data
                        </h3>
                        <div class="space-y-3">
                            <form method="POST" action="{{ route('assignment.export') }}">
                                @csrf
                                <input type="hidden" name="start_date" value="{{ $inputStart }}">
                                <input type="hidden" name="end_date" value="{{ $inputEnd }}">
                                <button type="submit"
                                    class="w-full bg-emerald-600 text-white px-4 py-2.5 rounded-lg font-semibold hover:bg-emerald-700 transition duration-200 flex items-center justify-center">
                                    <i class="fas fa-file-excel mr-2"></i>
                                    Excel Detail
                                </button>
                            </form>
                            <form method="POST" action="{{ route('assignment.export-comprehensive') }}">
                                @csrf
                                <input type="hidden" name="start_date" value="{{ $inputStart }}">
                                <input type="hidden" name="end_date" value="{{ $inputEnd }}">
                                <button type="submit"
                                    class="w-full bg-blue-600 text-white px-4 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition duration-200 flex items-center justify-center">
                                    <i class="fas fa-file-export mr-2"></i>
                                    Rekap Lengkap
                                </button>
                            </form>
                            <p class="text-xs text-gray-500 text-center">
                                * Mengikuti filter periode aktif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- STATISTICS CARDS --}}
            @if ($reports->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    @php
                        $completedCount = $reports->where('status', 'Completed')->count();
                        $inProgressCount = $reports->where('status', 'In Progress')->count();
                        $totalWells = $reports->sum('assignments_count');
                    @endphp

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Laporan</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $reports->count() }}</p>
                            </div>
                            <div class="p-3 bg-indigo-100 rounded-lg">
                                <i class="fas fa-file-alt text-indigo-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Selesai</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $completedCount }}</p>
                            </div>
                            <div class="p-3 bg-green-100 rounded-lg">
                                <i class="fas fa-check-double text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Dalam Proses</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $inProgressCount }}</p>
                            </div>
                            <div class="p-3 bg-amber-100 rounded-lg">
                                <i class="fas fa-hourglass-half text-amber-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Well</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalWells }}</p>
                            </div>
                            <div class="p-3 bg-purple-100 rounded-lg">
                                <i class="fas fa-industry text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- PMCOW PERFORMANCE --}}
            @if (!empty($pmcowStats))
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-chart-line text-indigo-600 mr-2"></i>
                            Kinerja PMCOW
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach ($pmcowStats as $pmcow => $stats)
                                @php
                                    $visited = $stats['visited_well'] ?? 0;
                                    $total = $stats['total_well'] ?? 1;
                                    $percentage = $stats['percentage'] ?? 0;
                                    
                                    $progressColor = match (true) {
                                        $percentage >= 80 => 'bg-green-500',
                                        $percentage >= 60 => 'bg-blue-500',
                                        $percentage >= 40 => 'bg-amber-500',
                                        default => 'bg-red-500',
                                    };
                                    
                                    $statusColor = match (true) {
                                        $percentage >= 80 => 'text-green-600 bg-green-50 border-green-200',
                                        $percentage >= 60 => 'text-blue-600 bg-blue-50 border-blue-200',
                                        $percentage >= 40 => 'text-amber-600 bg-amber-50 border-amber-200',
                                        default => 'text-red-600 bg-red-50 border-red-200',
                                    };
                                @endphp
                                
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 bg-white rounded-lg border flex items-center justify-center">
                                            <i class="fas fa-user-tie text-indigo-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $pmcow }}</p>
                                            <p class="text-sm text-gray-500">{{ $visited }}/{{ $total }} Well</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <div class="w-32">
                                            <div class="flex justify-between text-sm mb-1">
                                                <span class="text-gray-600">{{ $percentage }}%</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="h-2 rounded-full {{ $progressColor }}" 
                                                     style="width: {{ $percentage }}%">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <span class="text-sm font-semibold px-3 py-1 rounded-full border {{ $statusColor }}">
                                            {{ $percentage }}%
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- REPORTS TABLE --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-table text-indigo-600 mr-2"></i>
                        Data Laporan Penugasan
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    PMCOW
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Kendaraan
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Well
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($reports as $report)
                                @php
                                    $statusConfig = [
                                        'Completed' => [
                                            'class' => 'bg-green-100 text-green-800 border-green-300',
                                            'icon' => 'fa-check-circle',
                                        ],
                                        'In Progress' => [
                                            'class' => 'bg-amber-100 text-amber-800 border-amber-300',
                                            'icon' => 'fa-spinner fa-spin',
                                        ],
                                        'Draft' => [
                                            'class' => 'bg-gray-100 text-gray-800 border-gray-300',
                                            'icon' => 'fa-pen',
                                        ],
                                    ];
                                    $statusInfo = $statusConfig[$report->status] ?? [
                                        'class' => 'bg-red-100 text-red-800 border-red-300',
                                        'icon' => 'fa-exclamation-triangle',
                                    ];
                                @endphp
                                <tr class="hover:bg-gray-50 transition duration-150">
                                  
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $report->cluster_lead }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-300">
                                            {{ $report->vehicle_code }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-purple-100 text-purple-800 rounded-lg text-sm font-semibold border border-purple-300">
                                            {{ $report->assignments_count }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusInfo['class'] }}">
                                            <i class="fas {{ $statusInfo['icon'] }} mr-1"></i>
                                            {{ $report->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                            <a href="{{ route('assignment.show', $report->id) }}"
                                                class="text-gray-400 hover:text-indigo-600 transition duration-150"
                                                title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('assignment.edit', $report->id) }}"
                                                class="text-gray-400 hover:text-blue-600 transition duration-150"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('assignment.destroy-report', $report->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus laporan #{{ $report->id }}?');"
                                                class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="text-gray-400 hover:text-red-600 transition duration-150"
                                                    title="Hapus">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-3 text-gray-300"></i>
                                            <p class="text-lg font-semibold text-gray-700 mb-2">Tidak Ada Data</p>
                                            <p class="text-sm text-gray-500 mb-4">Tidak ada laporan penugasan yang sesuai dengan filter.</p>
                                            <a href="{{ route('assignment.create') }}"
                                                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-200 font-semibold text-sm">
                                                <i class="fas fa-plus mr-2"></i>
                                                Buat Laporan Baru
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- FOOTER --}}
            <footer class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                    <div class="flex items-center space-x-4">
                        <span class="flex items-center">
                            <i class="fas fa-file-alt mr-1.5 text-indigo-500"></i>
                            Laporan: <strong class="ml-1 text-gray-700">{{ $reports->count() }}</strong>
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-industry mr-1.5 text-purple-500"></i>
                            Total Well: <strong class="ml-1 text-gray-700">{{ $reports->sum('assignments_count') }}</strong>
                        </span>
                    </div>
                    <div class="mt-2 md:mt-0">
                        Sistem Laporan Penugasan &copy; {{ date('Y') }}
                    </div>
                </div>
            </footer>
        </div>
    </div>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Filter Sync Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.querySelector('input[name="start_date"]');
            const endDateInput = document.querySelector('input[name="end_date"]');
            const exportForms = document.querySelectorAll('form[action*="export"]');
            
            function syncExportDates() {
                const startValue = startDateInput.value;
                const endValue = endDateInput.value;
                
                exportForms.forEach(form => {
                    form.querySelector('input[name="start_date"]').value = startValue;
                    form.querySelector('input[name="end_date"]').value = endValue;
                });
            }
            
            syncExportDates();
            startDateInput.addEventListener('change', syncExportDates);
            endDateInput.addEventListener('change', syncExportDates);
        });
    </script>
@endsection