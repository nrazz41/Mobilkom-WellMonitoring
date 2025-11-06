<aside id="sidebar"
    class="fixed inset-y-0 left-0 transform -translate-x-full lg:translate-x-0 lg:flex lg:flex-col lg:w-64 bg-gradient-to-b from-blue-900 to-indigo-900 p-4 transition-transform duration-300 ease-in-out z-50 shadow-2xl border-r border-indigo-700 lg:fixed lg:inset-y-0 lg:left-0 lg:overflow-y-auto"> {{-- Tambahkan overflow-y-auto --}}

    {{-- Header dengan Logo --}}
    <div class="flex-shrink-0 flex items-center justify-between pb-4 border-b border-indigo-500">
        <div class="flex items-center space-x-3">
            {{-- Logo Perusahaan --}}
            <div class="flex items-center space-x-3">
                <div class="flex items-center justify-center bg-white rounded-lg p-2 shadow-lg">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="Mobilkom Logo" class="h-12 w-auto">
                    <div class="logo-fallback hidden w-12 h-12 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg flex items-center justify-center text-white font-bold text-sm">
                        MKM
                    </div>
                </div>
                
            </div>
        </div>
        <button id="close-sidebar" class="lg:hidden text-indigo-200 hover:text-white focus:outline-none transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Navigation Menu --}}
    <nav class="mt-6 flex-1 space-y-1">
        @php
            $currentRoute = Route::currentRouteName();
            $isDashboardActive = $currentRoute == 'dashboard.index';
            $isWellDataActive = Str::startsWith($currentRoute, 'welldata.index');
            $isAssignmentCreateActive = $currentRoute == 'assignment.create';
            $isAssignmentListActive =
                Str::startsWith($currentRoute, 'assignment.index') || Str::startsWith($currentRoute, 'assignment.show');
            $isHistoryActive = $currentRoute == 'welldata.history';
        @endphp

        {{-- Item 1: DASHBOARD UTAMA --}}
        <a href="{{ route('dashboard.index') }}"
            class="sidebar-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 group
                {{ $isDashboardActive ? 'bg-white text-blue-900 shadow-lg' : 'text-indigo-100 hover:bg-indigo-700 hover:text-white' }}">
            <span class="flex items-center justify-center w-5 h-5 mr-3">
                <svg class="w-4 h-4 {{ $isDashboardActive ? 'text-blue-900' : 'text-indigo-300 group-hover:text-white' }}" 
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2zM3 7l9-4 9 4M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                </svg>
            </span>
            <span class="flex-1">Dashboard Utama</span>
            @if($isDashboardActive)
                <span class="w-1.5 h-1.5 bg-blue-900 rounded-full ml-2"></span>
            @endif
        </a>

        {{-- Item 2: Well Availability --}}
        <a href="{{ route('welldata.index') }}"
            class="sidebar-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 group
                {{ $isWellDataActive ? 'bg-white text-blue-900 shadow-lg' : 'text-indigo-100 hover:bg-indigo-700 hover:text-white' }}">
            <span class="flex items-center justify-center w-5 h-5 mr-3">
                <svg class="w-4 h-4 {{ $isWellDataActive ? 'text-blue-900' : 'text-indigo-300 group-hover:text-white' }}" 
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {{-- Beam Pump Icon --}}
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                        d="M3 21h18M6 21v-4m12 4v-4"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M6 17l12-10M6 17V9a2 2 0 012-2h8a2 2 0 012 2v8"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                        d="M16 7h2m-2 4h2"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M18 17l-2-2m0 0l-2-2m2 2l-2 2m2-2l2 2"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" 
                        d="M9 13l3-3m0 0l3 3m-3-3v8"/>
                </svg>
            </span>
            <span class="flex-1">Well Availability</span>
            @if($isWellDataActive)
                <span class="w-1.5 h-1.5 bg-blue-900 rounded-full ml-2"></span>
            @endif
        </a>

        {{-- Item 3: Riwayat Well (Log) --}}
        <a href="{{ route('welldata.history') }}"
            class="sidebar-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 group
            {{ $isHistoryActive ? 'bg-white text-blue-900 shadow-lg' : 'text-indigo-100 hover:bg-indigo-700 hover:text-white' }}">
            <span class="flex items-center justify-center w-5 h-5 mr-3">
                <svg class="w-4 h-4 {{ $isHistoryActive ? 'text-blue-900' : 'text-indigo-300 group-hover:text-white' }}" 
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <span class="flex-1">Riwayat Well (Log)</span>
            @if($isHistoryActive)
                <span class="w-1.5 h-1.5 bg-blue-900 rounded-full ml-2"></span>
            @endif
        </a>

        {{-- Separator --}}
        <div class="py-1 border-t border-indigo-700 mt-3"></div>

        {{-- Item 4: Buat Penugasan --}}
        <a href="{{ route('assignment.create') }}"
            class="sidebar-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 group
                {{ $isAssignmentCreateActive ? 'bg-green-500 text-white shadow-lg' : 'text-indigo-100 hover:bg-indigo-700 hover:text-white' }}">
            <span class="flex items-center justify-center w-5 h-5 mr-3">
                <svg class="w-4 h-4 {{ $isAssignmentCreateActive ? 'text-white' : 'text-indigo-300 group-hover:text-white' }}" 
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </span>
            <span class="flex-1">Buat Penugasan Baru</span>
            @if($isAssignmentCreateActive)
                <span class="w-1.5 h-1.5 bg-white rounded-full ml-2"></span>
            @endif
        </a>

        {{-- Item 5: Daftar Laporan --}}
        <a href="{{ route('assignment.index') }}"
            class="sidebar-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 group
                {{ $isAssignmentListActive ? 'bg-white text-blue-900 shadow-lg' : 'text-indigo-100 hover:bg-indigo-700 hover:text-white' }}">
            <span class="flex items-center justify-center w-5 h-5 mr-3">
                <svg class="w-4 h-4 {{ $isAssignmentListActive ? 'text-blue-900' : 'text-indigo-300 group-hover:text-white' }}" 
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </span>
            <span class="flex-1">Daftar Laporan</span>
            @if($isAssignmentListActive)
                <span class="w-1.5 h-1.5 bg-blue-900 rounded-full ml-2"></span>
            @endif
        </a>

    </nav>

    {{-- Footer dengan User Info --}}
    <div class="mt-auto pt-3 border-t border-indigo-700">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="relative">
                    <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-blue-900 font-bold text-xs border-2 border-indigo-400 shadow-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="absolute -bottom-0.5 -right-0.5 w-2 h-2 bg-green-500 rounded-full border border-indigo-900"></div>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-white font-medium">Taftazani</span>
                    <span class="text-[10px] text-indigo-200">Online</span>
                </div>
            </div>
            <a href="#" class="text-indigo-200 hover:text-red-300 transition-colors duration-200 p-1 rounded-lg hover:bg-indigo-700" title="Logout">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </a>
        </div>
    </div>
</aside>

{{-- CSS untuk styling tambahan --}}
<style>
    #sidebar {
        background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 100%);
        backdrop-filter: blur(10px);
        height: 100vh; /* Pastikan sidebar full height */
        position: fixed; /* Fixed positioning */
        top: 0;
        left: 0;
    }
    
    .sidebar-item {
        position: relative;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .sidebar-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 3px;
        background: linear-gradient(to bottom, #60a5fa, #3b82f6);
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }
    
    .sidebar-item:hover::before {
        transform: scaleY(1);
    }
    
    .sidebar-item.active::before {
        transform: scaleY(1);
    }
    
    /* Animasi untuk logo fallback */
    @keyframes pulse-glow {
        0% { 
            box-shadow: 0 0 0 0 rgba(96, 165, 250, 0.4); 
        }
        70% { 
            box-shadow: 0 0 0 10px rgba(96, 165, 250, 0); 
        }
        100% { 
            box-shadow: 0 0 0 0 rgba(96, 165, 250, 0); 
        }
    }
    
    .logo-fallback {
        animation: pulse-glow 2s infinite;
        display: none;
    }

    /* Styling untuk icon SVG */
    .sidebar-item svg {
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .sidebar-item:hover svg {
        transform: scale(1.1);
    }

    /* Animasi khusus untuk beam pump */
    @keyframes pump-motion {
        0%, 100% { 
            transform: translateY(0) rotate(0deg); 
        }
        25% { 
            transform: translateY(-1px) rotate(1deg); 
        }
        75% { 
            transform: translateY(1px) rotate(-1deg); 
        }
    }

    .sidebar-item:nth-child(2):hover svg {
        animation: pump-motion 1.5s ease-in-out infinite;
    }

    .sidebar-item.active:nth-child(2) svg {
        animation: pump-motion 2s ease-in-out infinite;
    }

    /* Active state animation */
    .sidebar-item.active {
        transform: translateX(4px);
    }

    /* Smooth transitions */
    .sidebar-item {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Logo container styling */
    #sidebar .bg-white {
        background: rgba(255, 255, 255, 0.95) !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Hover effects */
    .sidebar-item:hover {
        background: rgba(255, 255, 255, 0.1) !important;
    }

    /* Text contrast improvements */
    #sidebar .text-indigo-100 {
        color: rgba(255, 255, 255, 0.9);
    }

    #sidebar .text-indigo-200 {
        color: rgba(255, 255, 255, 0.8);
    }

    #sidebar .text-indigo-300 {
        color: rgba(255, 255, 255, 0.7);
    }

    /* Untuk desktop - pastikan konten utama tidak tertutup sidebar */
    @media (min-width: 1024px) {
        body > div:last-child {
            margin-left: 16rem; /* 64 = w-64 */
        }
    }
</style>

{{-- Script untuk toggle sidebar mobile --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const closeButton = document.getElementById('close-sidebar');
        
        // Toggle sidebar untuk mobile
        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
        }
        
        // Event listener untuk close button
        if (closeButton) {
            closeButton.addEventListener('click', toggleSidebar);
        }
        
        // Close sidebar ketika klik di luar (untuk mobile)
        document.addEventListener('click', function(event) {
            if (window.innerWidth < 1024 && !sidebar.contains(event.target) && !sidebar.classList.contains('-translate-x-full')) {
                toggleSidebar();
            }
        });
        
        // Handle logo error
        const logoImg = document.querySelector('img[alt="Mobilkom Logo"]');
        const logoFallback = document.querySelector('.logo-fallback');
        
        if (logoImg && logoFallback) {
            logoImg.onerror = function() {
                this.style.display = 'none';
                logoFallback.style.display = 'flex';
            };
            
            logoImg.onload = function() {
                logoFallback.style.display = 'none';
            };
            
            if (logoImg.complete && logoImg.naturalHeight === 0) {
                logoImg.onerror();
            }
        }

        // Add active class to current menu item
        const currentPath = window.location.pathname;
        const menuItems = document.querySelectorAll('.sidebar-item');
        
        menuItems.forEach(item => {
            if (item.href && currentPath.includes(new URL(item.href).pathname)) {
                item.classList.add('active');
            }
        });
    });
</script>