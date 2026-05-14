<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Analitik Penjualan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">
    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-gray-900 text-white transform -translate-x-full md:translate-x-0 transition-transform duration-200">
        <div class="p-6 border-b border-gray-700">
            <h1 class="text-xl font-bold">📊 Analitik</h1>
            <p class="text-xs text-gray-400 mt-1">Dashboard Penjualan</p>
        </div>
        <nav class="mt-4">
            <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('dashboard') ? 'bg-gray-800 border-r-4 border-blue-500' : '' }}">
                <span class="mr-3">🏠</span> Dashboard
            </a>
            <a href="{{ route('import.index') }}" class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('import.*') ? 'bg-gray-800 border-r-4 border-blue-500' : '' }}">
                <span class="mr-3">📥</span> Import Data
            </a>
            <a href="{{ route('data-understanding') }}" class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('data-understanding') ? 'bg-gray-800 border-r-4 border-blue-500' : '' }}">
                <span class="mr-3">📋</span> Data Understanding
            </a>
            <a href="{{ route('export.index') }}" class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('export.*') ? 'bg-gray-800 border-r-4 border-blue-500' : '' }}">
                <span class="mr-3">📤</span> Export Laporan
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 md:ml-64">
        <!-- Top Bar (mobile) -->
        <header class="bg-white shadow-sm md:hidden p-4 flex items-center">
            <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="text-gray-600 text-2xl mr-4">☰</button>
            <h1 class="font-semibold">Analitik Penjualan</h1>
        </header>

        <main class="p-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
