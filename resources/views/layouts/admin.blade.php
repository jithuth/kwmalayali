<!DOCTYPE html>
<html lang="en">
<head>
<script src="https://unpkg.com/heroicons@2.0.16/dist/heroicons.min.js" defer></script>
<script src="https://kit.fontawesome.com/your-kit.js" crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <title>Admin | @yield('title', 'Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Ribbon (Topbar) -->
    <header class="bg-gray-800 text-white flex items-center justify-between px-6 py-4 shadow">
        <div class="text-lg font-semibold tracking-wide">
            🇰🇼 Kuwait Malayalies Admin Panel
        </div>
        <div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-600 px-4 py-2 rounded hover:bg-red-700">
                    🔒 Logout
                </button>
            </form>
        </div>
    </header>

    <!-- Main Layout: Sidebar + Content -->
    <div class="flex flex-1">

        <!-- Sidebar Menu -->
        <aside class="w-64 bg-white border-r border-gray-200 p-4 space-y-2">
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-200 font-bold' : '' }}">
                <i class="fas fa-chart-line"></i>Dashboard
                </a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">
                    🏢 Business Listings
                </a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">
                    📢 Classifieds
                </a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">
                    📰 News Portal
                </a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">
                    ⚙️ Settings
                </a>
            </nav>
        </aside>

        <!-- Page Content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

</body>
</html>
