@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4 sm:p-6 lg:p-10 bg-gray-100 min-h-screen">
        <div class="max-w-6xl mx-auto">

            {{-- Di bagian tombol aksi --}}
            <div class="flex flex-wrap gap-3 mb-6">
                <a href="{{ route('assignment.index') }}"
                    class="px-4 py-2 bg-gray-200 text-gray-700 font-medium rounded-lg shadow hover:bg-gray-300 transition duration-150">
                    ← Kembali ke Daftar
                </a>
                {{-- TOMBOL BARU: Tambah Well --}}
                <a href="{{ route('assignment.add-wells', $report->id) }}"
                    class="px-4 py-2 bg-green-600 text-white font-medium rounded-lg shadow-md hover:bg-green-700 transition duration-150">
                    ➕ Tambah Well
                </a>
                
                
                <a href="{{ route('assignment.edit', $report->id) }}"
                    class="px-4 py-2 bg-yellow-500 text-white font-medium rounded-lg shadow-md hover:bg-yellow-600 transition duration-150">
                    ✏️ Edit Data Lapangan
                </a>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div
                    class="mb-4 p-4 bg-green-100 text-green-800 border-l-4 border-green-500 rounded-lg font-medium shadow-sm no-print">
                    ✅ {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div
                    class="mb-4 p-4 bg-red-100 text-red-800 border-l-4 border-red-500 rounded-lg font-medium shadow-sm no-print">
                    ❌ Gagal: {{ session('error') }}
                </div>
            @endif

            {{-- KONTEN LAPORAN (Clean Document Style) --}}
            <div id="report-content" class="bg-white p-6 md:p-10 lg:p-12 shadow-2xl rounded-lg border border-gray-200">

                <div class="header-section text-center mb-8 border-b border-gray-300 pb-4">
                    <h1 class="text-2xl font-extrabold text-gray-900 uppercase tracking-wider">REPORT LAPORAN PENUGASAN
                        MONITORING</h1>
                    <p class="text-sm text-gray-500 mt-1">Status:
                        <span
                            class="font-bold 
                    @if ($report->status === 'Completed') text-green-600 
                    @elseif($report->status === 'In Progress') text-yellow-600 
                    @else text-gray-600 @endif">
                            {{ $report->status }}
                        </span>
                    </p>
                </div>

                {{-- Info Detail Penugasan --}}
                <div class="grid grid-cols-2 gap-x-6 gap-y-2 mb-8 text-sm">

                    {{-- Baris 1 --}}
                    <div class="flex justify-between items-start border-b border-gray-100 pb-1">
                        <span class="font-medium text-gray-500 w-1/3">Tanggal Tugas:</span>
                        <span
                            class="font-semibold text-gray-800 w-2/3 text-right">{{ $report->report_date->isoFormat('D MMMM Y') }}</span>
                    </div>
                    <div class="flex justify-between items-start border-b border-gray-100 pb-1">
                        <span class="font-medium text-gray-500 w-1/3">Dibuat Pada:</span>
                        <span
                            class="font-semibold text-gray-800 w-2/3 text-right">{{ $report->created_at->setTimezone('Asia/Jakarta')->isoFormat('D MMMM Y, HH:mm') }}
                            WIB</span>
                    </div>

                    {{-- Baris 2 --}}
                    <div class="flex justify-between items-start border-b border-gray-100 pb-1">
                        <span class="font-medium text-gray-500 w-1/3">PMCOW:</span>
                        <span class="font-semibold text-indigo-700 w-2/3 text-right">{{ $report->cluster_lead }}</span>
                    </div>
                    <div class="flex justify-between items-start border-b border-gray-100 pb-1">
                        <span class="font-medium text-gray-500 w-1/3">Vehicle Code:</span>
                        <span class="font-semibold text-gray-800 w-2/3 text-right">{{ $report->vehicle_code }}</span>
                    </div>

                </div>

                {{-- Tabel Detail Well --}}
                <h3 class="text-lg font-bold text-gray-800 mt-8 mb-4 border-b pb-2">Detail Well yang Ditugaskan (Total:
                    {{ $report->assignments->count() }})</h3>

                <div class="overflow-x-auto border border-gray-300 rounded-lg shadow-inner">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-3 py-2 text-center text-xs font-bold text-gray-600 uppercase tracking-wider w-[3%]">
                                    NO</th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-bold text-gray-600 uppercase tracking-wider w-[10%]">
                                    Well Name</th>
                                <th
                                    class="px-3 py-2 text-center text-xs font-bold text-gray-600 uppercase tracking-wider w-[7%]">
                                    ID</th>
                                <th
                                    class="px-3 py-2 text-center text-xs font-bold text-gray-600 uppercase tracking-wider w-[7%]">
                                    Cluster</th>
                                
                                <th
                                    class="px-3 py-2 text-left text-xs font-bold text-gray-600 uppercase tracking-wider w-[10%]">
                                    Remarks</th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-bold text-gray-600 uppercase tracking-wider w-[15%]">
                                    Finding</th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-bold text-gray-600 uppercase tracking-wider w-[15%]">
                                    Action</th>
                                <th
                                    class="px-3 py-2 text-center text-xs font-bold text-gray-600 uppercase tracking-wider w-[7%]">
                                    Result</th>
                                <th
                                    class="px-3 py-2 text-center text-xs font-bold text-gray-600 uppercase tracking-wider w-[7%]">
                                    Note</th>
                                <th
                                    class="px-3 py-2 text-center text-xs font-bold text-gray-600 uppercase tracking-wider w-[5%]">
                                    Status</th>
                                {{-- KOLOM AKSI BARU (Hanya untuk non-print) --}}
                                <th
                                    class="px-3 py-2 text-center text-xs font-bold text-red-600 uppercase tracking-wider w-[3%] no-print">
                                    HAPUS</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100 text-gray-700 text-xs">
                            @forelse ($report->assignments as $index => $detail)
                                <tr>
                                    <td class="px-3 py-2 text-center">{{ $index + 1 }}</td>
                                    <td class="px-3 py-2 font-medium">{{ $detail->well_name }}</td>
                                    <td class="px-3 py-2 text-center text-gray-600">{{ $detail->well_code }}</td>
                                    <td class="px-3 py-2 text-center">{{ $detail->cluster }}</td>
                                    
                                    <td class="px-3 py-2 text-xs">
                                        @if ($detail->remarks)
                                            <span class="bg-blue-50 px-2 py-1 rounded border border-blue-200 inline-block">
                                                {{ $detail->remarks }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 italic">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-xs">
                                        @if ($detail->finding)
                                            <span
                                                class="bg-orange-50 px-2 py-1 rounded border border-orange-200 inline-block">
                                                {{ $detail->finding }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 italic">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-xs">
                                        @if ($detail->action)
                                            <span
                                                class="bg-purple-50 px-2 py-1 rounded border border-purple-200 inline-block">
                                                {{ $detail->action }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 italic">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-center text-xs">
                                        @if ($detail->result)
                                            <span
                                                class="bg-green-50 px-2 py-1 rounded border border-green-200 inline-block">
                                                {{ $detail->result }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 italic">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-center text-xs">

                                        {{ $detail->note }}

                                    </td>
                                    <td class="px-3 py-2 text-center font-bold">
                                        <span
                                            class="px-2 inline-flex leading-5 rounded-full 
                                        @if ($detail->is_visited) bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-600 @endif">
                                            {{ $detail->is_visited ? 'V' : 'NV' }}
                                        </span>
                                    </td>

                                    {{-- TOMBOL HAPUS BARU --}}
                                    <td class="px-3 py-2 text-center no-print">
                                        <form action="{{ route('assignment.destroy-detail', $detail->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus Well {{ $detail->well_name }} ({{ $detail->well_code }}) dari laporan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-500 hover:text-red-700 transition duration-150">
                                                <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="px-6 py-4 text-center text-gray-500 italic">
                                        Tidak ada well yang ditugaskan dalam laporan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Bagian Tanda Tangan --}}
                <div class="mt-20 text-right">
                    <p class="mb-10 text-gray-700">Diperiksa Oleh,</p>
                    <div class="inline-block pt-1 border-t border-gray-500 font-bold text-gray-800">
                        {{-- MODIFIKASI DIMULAI DI SINI --}}
                        <div class="text-center">
                            <span class="block text-base">Taftazani</span>
                            <span
                                class="block text-sm font-normal text-gray-600">(Planner)</span>
                            </div>
                        {{-- MODIFIKASI BERAKHIR DI SINI --}}
                        </div>
                    </div>

            </div>
        </div>
    </div>

    {{-- MODAL QUICK ADD WELL --}}
    <div id="quick-add-modal"
        class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 hidden no-print">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Tambah Well Cepat</h3>

            <div class="space-y-4">
                <div>
                    <label for="quick_well_name" class="block text-sm font-medium text-gray-700">Well Name <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="quick_well_name"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm"
                        placeholder="Contoh: Well ABC-123">
                </div>
                <div>
                    <label for="quick_well_code" class="block text-sm font-medium text-gray-700">RTU ID (Well Code) <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="quick_well_code"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm"
                        placeholder="Contoh: RTU12345">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="quick_cluster" class="block text-sm font-medium text-gray-700">Cluster</label>
                        <input type="text" id="quick_cluster" placeholder="Opsional"
                            class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm">
                    </div>
                    <div>
                        <label for="quick_fod" class="block text-sm font-medium text-gray-700">FOD <span
                                class="text-red-500">*</span></label>
                        <select id="quick_fod" class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-sm">
                            <option value="">Pilih FOD</option>
                            <option value="FOD1">FOD 1</option>
                            <option value="FOD2">FOD 2</option>
                            <option value="FOD3">FOD 3</option>
                            <option value="FOD4">FOD 4</option>
                            <option value="FOD5">FOD 5</option>
                            <option value="FOD6">FOD 6</option>
                            <option value="FOD7">FOD 7</option>
                            <option value="FOD8">FOD 8</option>
                            <option value="FOD9">FOD 9</option>
                            <option value="FOD10">FOD 10</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="hideQuickAddModal()"
                    class="px-4 py-2 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transition duration-150">Batal</button>
                <button type="button" onclick="quickAddWell()"
                    class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition duration-150">Tambahkan</button>
            </div>

            <div id="quick-add-error" class="text-red-500 text-sm mt-3 hidden"></div>
        </div>
    </div>

    {{-- Style Tambahan untuk Print --}}
    <style>
        @media print {

            /* Sembunyikan semua elemen non-cetak */
            .no-print {
                display: none !important;
            }

            /* Atur margin halaman saat mencetak */
            @page {
                margin: 1cm;
            }

            /* Reset background dan shadow untuk tampilan dokumen */
            body {
                background-color: white !important;
            }

            #report-content {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
            }

            /* Pastikan warna latar belakang tabel header tercetak (jika browser diizinkan) */
            .bg-gray-50,
            .bg-green-100,
            .bg-yellow-100 {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
@endsection

@push('scripts')
    <script>
        function showQuickAddModal() {
            document.getElementById('quick-add-modal').classList.remove('hidden');
            document.getElementById('quick-add-error').classList.add('hidden');
            document.getElementById('quick_well_name').value = '';
            document.getElementById('quick_well_code').value = '';
            document.getElementById('quick_cluster').value = '';
            document.getElementById('quick_fod').value = '';
            document.getElementById('quick_well_name').focus();
        }

        function hideQuickAddModal() {
            document.getElementById('quick-add-modal').classList.add('hidden');
        }

        async function quickAddWell() {
            const name = document.getElementById('quick_well_name').value.trim();
            const code = document.getElementById('quick_well_code').value.trim();
            const cluster = document.getElementById('quick_cluster').value.trim();
            const fod = document.getElementById('quick_fod').value;
            const errorDiv = document.getElementById('quick-add-error');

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
                const response = await fetch('{{ route('assignment.quick-add-well', $report->id) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        well_name: name,
                        well_code: code,
                        cluster: cluster,
                        fod: fod
                    })
                });

                const result = await response.json();

                if (result.success) {
                    hideQuickAddModal();
                    // Reload halaman untuk menampilkan well baru
                    window.location.reload();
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

        // Handle Enter key di modal
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Enter' && !document.getElementById('quick-add-modal').classList.contains('hidden')) {
                event.preventDefault();
                quickAddWell();
            }
        });
    </script>
@endpush
