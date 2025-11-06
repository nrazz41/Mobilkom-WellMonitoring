@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-6 lg:p-10 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-2xl rounded-xl border border-gray-100 p-8 lg:p-10">

            {{-- Header Section --}}
            <header class="mb-8 border-b-2 border-gray-200 pb-4">
                <h1 class="text-3xl font-extrabold text-gray-900 flex items-center">
                    <svg class="w-7 h-7 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Tambah Well ke Laporan Penugasan ID #{{ $report->id }}
                </h1>
                <p class="text-md text-gray-600 mt-2">
                    Well akan ditambahkan ke Laporan: <span
                        class="font-bold text-indigo-700">{{ $report->cluster_lead }}</span>
                    pada tanggal: <span class="font-bold text-indigo-700">{{ $displayDate }}</span>
                </p>
            </header>

            {{-- Tombol Kembali --}}
            <div class="mb-6">
                <a href="{{ route('assignment.show', $report->id) }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 font-medium rounded-lg shadow hover:bg-gray-300 transition duration-150">
                    ← Kembali ke Detail Laporan
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg border-l-4 border-red-500 shadow-md">
                    <span class="font-bold">Gagal:</span> Well tidak berhasil ditambahkan. {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('assignment.store-wells', $report->id) }}" id="assignment-form">
                @csrf
                <input type="hidden" name="report_date" value="{{ $reportDate }}">

                {{-- Container untuk hidden input Well --}}
                <div id="wells-to-submit-container"></div>

                {{-- COUNTER --}}
                <div
                    class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 p-6 bg-green-50 rounded-xl border border-green-200 shadow-md">
                    <div class="md:col-span-2">
                        <p class="text-md font-semibold text-gray-700 mb-1">Total Well di Laporan Saat Ini:</p>
                        <p class="text-3xl font-extrabold text-indigo-700">{{ $report->assignments->count() }} Well</p>
                    </div>
                    <div class="text-center border-l-4 border-green-600 pl-4 bg-green-100 rounded-lg p-3">
                        <label class="block text-sm font-semibold text-gray-700">Well Baru yang Dipilih</label>
                        <p id="total-wells" class="text-5xl font-extrabold text-green-700 mt-0.5">
                            {{ $availableWellCount }}</p>
                    </div>
                </div>

                {{-- 2. FILTER & SELEKSI WELL --}}
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.008 12.008 0 002 15c0 3.033 1.217 5.765 3.197 7.732l13.803-13.803z">
                        </path>
                    </svg>
                    Well Tersedia untuk Ditambahkan (Belum Ada di Laporan)
                </h2>

                {{-- Filter Section --}}
                <div
                    class="mb-6 p-4 bg-gray-50 rounded-xl shadow-inner grid grid-cols-1 md:grid-cols-5 gap-4 border border-gray-200 items-end">

                    {{-- INPUT TANGGAL (Disable, karena ini mode edit, tidak boleh ganti tanggal) --}}
                    <div>
                        <label for="date-filter" class="block text-sm font-semibold text-gray-700 mb-1">Tanggal
                            Data:</label>
                        <input type="date" id="date-filter" value="{{ $reportDate }}" disabled
                            class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 bg-gray-200 text-gray-500 shadow-sm">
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
                                <option value="{{ $prefix }}" @selected(request('prefix') == $prefix)>{{ $prefix }}
                                    ({{ $prefix }}xx)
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
                                            class="rounded text-green-500 focus:ring-green-400 h-4 w-4" checked
                                            onchange="toggleAllWells(this)">
                                        PILIH
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-white uppercase"
                                        style="width: 25%;">Well Name (RTU ID)</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-white uppercase"
                                        style="width: 15%;">Cluster</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-white uppercase"
                                        style="width: 15%;">Status & FOD</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-white uppercase"
                                        style="width: 20%;">Avail. Hari Ini</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-white uppercase"
                                        style="width: 20%;">Aksi/Hapus</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100" id="well-list-body">
                                {{-- Well Ad-Hoc akan di-inject di sini oleh JS --}}

                                {{-- Baris Well Otomatis (Urgent) --}}
                                @forelse ($finalWellList as $w)
                                    @php
                                        $well = $w['well_data'];

                                        $isDead = $w['is_dead'];
                                        $isCritical = $w['is_critical'];
                                        $isPreSelected = $isCritical || $isDead;

                                        if ($isDead) {
                                            $statusText = 'MATI TOTAL';
                                            $statusClass = 'bg-gray-700 text-white border-gray-800';
                                            $rowClass = 'bg-gray-50 border-l-4 border-red-700';
                                            $availColor = 'text-red-700 font-extrabold';
                                            $fod = $well->area ?? 'N/A';
                                        } else {
                                            $statusText = 'BAD AVAILABILITY';
                                            $statusClass = 'bg-red-100 text-red-700 border-red-300';
                                            $rowClass = 'bg-white border-l-4 border-amber-500';
                                            $availColor = 'text-amber-700 font-extrabold';
                                            $fod = $well->area ?? 'N/A';
                                        }

                                        $wellDataJson = json_encode([
                                            'well_code' => $well->well_code,
                                            'well_name' => $well->well_name,
                                            'cluster' => $well->cluster,
                                            'area' => $well->area, // Menggunakan area di sini
                                            'fod' => $fod, // Tambahkan FOD (diambil dari area)
                                            'availability_today' => (float) $w['availability_today'],
                                            'previous_availability' => (float) $w['prev_availability'],
                                            'source' => 'auto',
                                        ]);
                                    @endphp

                                    <tr class="well-row {{ $rowClass }} hover:bg-gray-100 transition duration-100"
                                        data-cluster="{{ $well->cluster }}" id="auto-well-{{ $well->well_code }}"
                                        data-well="{{ strtolower($well->well_name . ' ' . $well->well_code . ' ' . $well->cluster) }}"
                                        data-source="auto" data-json="{{ $wellDataJson }}">

                                        <td class="px-4 py-3 text-center">
                                            <input type="checkbox"
                                                class="well-checkbox rounded text-indigo-600 focus:ring-indigo-500 h-5 w-5"
                                                @checked($isPreSelected) onchange="updateTotalWells()">
                                        </td>

                                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $well->well_name }} (<span
                                                class="text-gray-500 text-sm">{{ $well->well_code }}</span>)</td>
                                        <td class="px-4 py-3 text-center text-indigo-600 font-medium">
                                            {{ $well->cluster }}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="inline-block px-3 py-1 text-xs font-bold rounded-full {{ $statusClass }}">
                                                {{ $statusText }}
                                            </span>
                                            <span class="block text-xs text-gray-500 mt-1">{{ $fod }}</span>
                                        </td>

                                        <td class="px-4 py-3 text-center {{ $availColor }}">
                                            {{ number_format($w['availability_today'], 2, '.', '') }}%
                                            <span class="block text-xs text-gray-400">(Prev:
                                                {{ number_format($w['prev_availability'], 2, '.', '') }}%)</span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="text-gray-400 text-xs">Otomatis</span>
                                        </td>
                                    </tr>
                                @empty
                                    {{-- Baris pesan kosong --}}
                                @endforelse

                                @if (count($finalWellList) == 0 && count($manualWells) == 0)
                                    <tr class="bg-white" id="empty-row-message">
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">
                                            Semua well bermasalah sudah ditugaskan atau tidak ada well bermasalah yang
                                            tersedia untuk tanggal
                                            {{ $displayDate }}.
                                            <br>Anda dapat menambahkan Well Ad-Hoc secara manual.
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
                        class="px-8 py-3 bg-green-600 text-white font-bold text-lg rounded-xl shadow-xl hover:bg-green-700 transition duration-150 transform hover:scale-[1.01] focus:ring-4 focus:ring-green-300">
                        <span id="submit-text">Tambahkan Well ke Laporan ({{ $availableWellCount }} Well)</span>
                    </button>
                    <p class="text-sm text-red-500 mt-2 hidden" id="disabled-message">Tombol dinonaktifkan. Pilih minimal
                        satu Well.</p>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL TAMBAH WELL MANUAL (AD-HOC) (Sama seperti di create.blade.php) --}}
    {{-- MODAL TAMBAH WELL MANUAL (AD-HOC) --}}
    {{-- MODAL TAMBAH WELL MANUAL (AD-HOC) --}}
    <div id="manual-well-modal" class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            
            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Tambah Well Ad-Hoc</h3>
            
            <div id="manual-form-container" class="space-y-4">
                
                {{-- FIELD 1: WELL NAME --}}
                <div>
                    <label for="manual_well_name" class="block text-sm font-medium text-gray-700">Well Name <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="manual_well_name"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm"
                        placeholder="Contoh: Well ABC-123">
                </div>
                
                {{-- FIELD 2: RTU ID (WELL CODE) --}}
                <div>
                    <label for="manual_well_code" class="block text-sm font-medium text-gray-700">RTU ID (Well Code) <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="manual_well_code"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm"
                        placeholder="Contoh: RTU12345">
                </div>

                {{-- FIELD 3 & 4: CLUSTER & FOD --}}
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
                        <p class="text-gray-500 text-sm italic p-2">Tidak ada FOD Code di database.</p>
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
        // Data well yang sudah ada di laporan (untuk mencegah duplikasi di Ad-Hoc)
        const ASSIGNED_WELL_CODES = @json($assignedWellCodes);

        document.addEventListener('DOMContentLoaded', () => {
            initializeManualWells();
            filterWells();
            updateTotalWells();
            document.getElementById('assignment-form').addEventListener('submit', prepareFormSubmission);
        });
        // --- FUNGSI CRUD FOD CODE ---

        function showFodModal() {
            document.getElementById('fod-manager-modal').classList.remove('hidden');
            // Tambahkan event listener untuk menutup modal ketika klik di luar area modal
            document.getElementById('fod-manager-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    hideFodModal();
                }
            });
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

            if (fodCodes.length === 0) {
                list.innerHTML = '<p class="text-gray-500 text-sm italic p-2">Tidak ada FOD Code di database.</p>';
                return;
            }

            // Gunakan fungsi PHP Str::slug() di sini tidak mungkin, tapi kita bisa buat slug sederhana
            fodCodes.forEach(code => {
                const listItem = document.createElement('li');
                const slug = code.toLowerCase().replace(/[^a-z0-9]+/g, '-');
                listItem.id = `fod-item-${slug}`;
                listItem.classList.add('flex', 'justify-between', 'items-center', 'text-sm', 'p-2', 'border-b',
                    'last:border-b-0', 'hover:bg-gray-100', 'rounded');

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
                    errorDiv.innerText = result.message || 'Gagal menambahkan FOD Code. Mungkin sudah ada.';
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
        // --- FUNGSI UTILITY & COUNTER ---
        function updateTotalWells() {
            const checkedVisibleCount = document.querySelectorAll(
                '.well-row:not([style*="display: none"]) .well-checkbox:checked').length;
            const totalVisibleRows = document.querySelectorAll('.well-row:not([style*="display: none"]) .well-checkbox')
                .length;

            document.getElementById('total-wells').innerText = checkedVisibleCount;
            document.getElementById('submit-text').innerText =
                `Tambahkan Well ke Laporan (${checkedVisibleCount} Well)`;

            const submitButton = document.getElementById('submit-button');
            submitButton.disabled = checkedVisibleCount === 0;

            const disabledMessage = document.getElementById('disabled-message');
            if (disabledMessage) {
                disabledMessage.style.display = checkedVisibleCount === 0 ? 'block' : 'none';
            }

            const checkAllControl = document.getElementById('check-all');
            if (totalVisibleRows > 0) {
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
                        // Untuk well otomatis: cek awal cluster code
                        matchesPrefix = clusterFullCode.startsWith(prefixSelect);
                    } else {
                        // Untuk well manual: cek cluster value
                        const clusterText = row.getAttribute('data-cluster');
                        matchesPrefix = clusterText.startsWith(prefixSelect) || clusterText.includes('MANUAL');
                    }
                }

                const isVisible = matchesText && matchesPrefix;
                row.style.display = isVisible ? '' : 'none';
            });

            updateTotalWells();
        }

        // Fungsi changeDateFilter dinonaktifkan di mode add-wells
        // function changeDateFilter(newDate) { /* disabled */ }


        // --- MANUAL WELL LOGIC DENGAN SESSION ---
        function showManualWellModal() {
            document.getElementById('manual-well-modal').classList.remove('hidden');
            document.getElementById('manual-error').classList.add('hidden');
            document.getElementById('manual_well_name').value = '';
            document.getElementById('manual_well_code').value = '';
            document.getElementById('manual_cluster').value = '';
            document.getElementById('manual_fod').value = '';
            document.getElementById('manual_well_name').focus();
        }

        function hideManualWellModal() {
            document.getElementById('manual-well-modal').classList.add('hidden');
        }

        async function addManualWell() {
            const name = document.getElementById('manual_well_name').value.trim();
            const code = document.getElementById('manual_well_code').value.trim();
            const cluster = document.getElementById('manual_cluster').value.trim() || 'MANUAL';
            const fod = document.getElementById('manual_fod').value;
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

            // Cek duplikasi di baris yang sudah ada
            if (document.getElementById(`manual-well-${code}`) || document.getElementById(`auto-well-${code}`)) {
                errorDiv.innerText = 'RTU ID sudah ada di daftar Well tersedia.';
                errorDiv.classList.remove('hidden');
                return;
            }

            // Cek duplikasi di well yang sudah di-assign ke laporan
            if (ASSIGNED_WELL_CODES.includes(code)) {
                errorDiv.innerText = 'RTU ID sudah ada di Laporan Penugasan.';
                errorDiv.classList.remove('hidden');
                return;
            }


            try {
                // Kirim request via AJAX untuk menyimpan di session (seperti di create)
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
                        fod: fod
                    })
                });

                const result = await response.json();

                if (result.success) {
                    // Tambahkan well ke tampilan
                    addManualWellToTable(result.well);
                    hideManualWellModal();
                    updateTotalWells();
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

        function addManualWellToTable(wellData) {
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
                        AD-HOC (100%)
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

            // Tambahkan ke awal tabel (sebelum well otomatis)
            const wellListBody = document.getElementById('well-list-body');
            const firstAutoWell = wellListBody.querySelector('.well-row[data-source="auto"]');

            if (firstAutoWell) {
                wellListBody.insertBefore(newRow, firstAutoWell);
            } else {
                wellListBody.appendChild(newRow);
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
                    filterWells(); // Panggil filter untuk update empty message dan total
                    updateTotalWells();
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
                addManualWellToTable(@json($manualWell));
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
                alert("Harap pilih minimal satu Well untuk ditambahkan ke laporan.");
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
                // Clear session wells di server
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
                // Tetap submit form meskipun clear session gagal (agar data tidak hilang)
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
