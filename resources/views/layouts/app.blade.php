<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.css')
    <title>@yield('title', 'Dashboard Monitoring Sumur')</title>
</head>
<body class="flex min-h-screen">
    {{-- Sidebar --}}
    @include('layouts.sidebar')

    <div class="flex-1 flex flex-col overflow-hidden lg:ml-64"> {{-- Tambahkan margin untuk sidebar fixed --}}
        {{-- Header --}}
        @include('layouts.header')

        {{-- Content --}}
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-white p-6">
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('layouts.footer')
    </div>

    {{-- Script --}}
    @include('layouts.js')
</body>
</html>